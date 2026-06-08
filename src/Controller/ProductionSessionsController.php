<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\i18n\FrozenTime;

/**
 * ProductionSessions Controller
 *
 * @property \App\Model\Table\ProductionSessionsTable $ProductionSessions
 */
class ProductionSessionsController extends AppController
{
    public function index()
    {
        $activeSessions = $this->ProductionSessions->find()
            ->where(['ProductionSessions.status !=' => 'close'])
            ->contain(['ProductionShifts', 'Agencies', 'Users']) // Important pour le nom du shift et responsable
            ->all();

        // Calcul rapide des stats pour les cartes du haut
        $stats = [
            'total_flour' => $activeSessions->sumOf('total_flour_used'),
            'avg_yield' => $activeSessions->avg('total_session_yield')
        ];

        $this->set(compact('activeSessions', 'stats'));
    }

        /**
     * Démarre une session de production pour l'agence courante
     */
    public function start()
    {
        $sessionAuth = $this->request->getSession();
        $thisUser = $this->Authentication->getIdentity();
        $companyId = $sessionAuth->read('Config.company_id');
        $agencyId = $sessionAuth->read('Config.agency_id');

        if (!$agencyId) {
            $this->Flash->error(__('Action impossible : contexte agence manquant.'));
            return $this->redirect(['controller' => 'Users', 'action' => 'selectContext']);
        }

        // 1. Empêcher les doublons de session ouverte
        $existingSession = $this->ProductionSessions->find()
            ->where(['agency_id' => $agencyId, 'status' => 'open'])
            ->first();

        if ($existingSession) {
            $this->Flash->warning(__('Une session est déjà en cours.'));
            return $this->redirect(['action' => 'manage', $existingSession->uuid]);
        }

        $session = $this->ProductionSessions->newEmptyEntity();

        if ($this->request->is('post')) {
            // Récupération des données du formulaire (le shift choisi et la date confirmée)
            $session = $this->ProductionSessions->patchEntity($session, $this->request->getData());
            
            // 2. Validation de l'heure par rapport au Shift
            $shift = $this->ProductionSessions->ProductionShifts->get($this->request->getData('production_shift_id'));
            $currentTime = new \Cake\I18n\DateTime();
            $currentHour = $currentTime->format('H:i:s');

            if (!$this->_isTimeInShift($currentHour, $shift->start_hour->format('H:i:s'), $shift->end_hour->format('H:i:s'))) {
                $this->Flash->error(__("L'heure actuelle ({0}) ne correspond pas au shift choisi ({1} : {2} - {3}).", 
                    $currentHour, $shift->name, $shift->start_hour->format('H:i'), $shift->end_hour->format('H:i')));
            } else {
                // 3. Préparation des données techniques
                $session->uuid = \Cake\Utility\Text::uuid();
                $session->company_id = $companyId;
                $session->agency_id = $agencyId;
                $session->user_id = $thisUser->id;
                $session->open_by = $thisUser->id;
                $session->production_shift_id = $shift->id;
                $session->status = 'open';
                // Note : dough_value et avg_unit_weight sont supprimés car calculés par la BD

                if ($this->ProductionSessions->save($session)) {
                    $this->Flash->success(__('Atelier ouvert. Bonne production !'));
                    return $this->redirect(['action' => 'initializeStock', $session->uuid]);
                }
                $this->Flash->error(__('Erreur technique lors de l\'ouverture.'));
            }
        }

        // Liste des shifts configurés pour cette agence
        $shifts = $this->ProductionSessions->ProductionShifts->find('list', [
            'conditions' => ['agency_id' => $agencyId]
        ])->all();

        $this->set(compact('session', 'shifts'));
    }

    /**
     * Logique de vérification des plages horaires (gère le passage à minuit)
     */
    protected function _isTimeInShift($current, $start, $end)
    {
        if ($start <= $end) {
            return ($current >= $start && $current <= $end);
        }
        // Cas du shift de nuit (ex: 18:00 à 06:00)
        return ($current >= $start || $current <= $end);
    }

    // on initialise les stocks d'ingedients
    public function initializeStock($uuid = null)
    {
        $session = $this->ProductionSessions->find()
            ->where(['ProductionSessions.uuid' => $uuid])
            ->contain(['Agencies'])
            ->firstOrFail();

        $ingredients = $this->ProductionSessions->Agencies->Ingredients->find()
            ->matching('Agencies', function ($q) use ($session) {
                return $q->where(['Agencies.id' => $session->agency_id]);
            })
            ->where(['Ingredients.status' => 'active'])
            ->all();

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData('stocks');
            $entities = [];

            foreach ($data as $ingredientId => $values) {
                // Récupération de l'ingrédient pour connaître son packaging (poids d'un sac)
                $ingInfo = $this->ProductionSessions->Agencies->Ingredients->get($ingredientId);
                
                $packs = (float)($values['pack_quantity'] ?? 0);
                $extra = (float)($values['extra_quantity'] ?? 0);
                $unitWeight = (float)$ingInfo->packaging;

                // Calcul : (Nombre de sacs * Poids du sac) + Surplus
                $totalStock = ($packs * $unitWeight) + $extra;

                if ($totalStock > 0 || $ingInfo->is_mandatory) {
                    $entities[] = $this->ProductionSessions->ProductionSessionsIngredients->newEntity([
                        'production_session_id' => $session->id,
                        'ingredient_id' => $ingredientId,
                        'initial_stock_quantity' => $totalStock
                    ]);
                }
            }
            if ($this->ProductionSessions->ProductionSessionsIngredients->saveMany($entities)) {
                $this->Flash->success(__('Inventaire validé avec succès.'));
                return $this->redirect(['action' => 'manage', $session->uuid]);
            }
        }

        $this->set(compact('session', 'ingredients'));
    }

    // la page de gestion des sessions de travail
    public function manage($uuid = null)
    {
        // 1. Récupération avec les nouvelles relations (Shifts inclus)
        $session = $this->ProductionSessions->find()
            ->where(['ProductionSessions.uuid' => $uuid])
            ->contain([
                'Agencies',
                'Users',
                'ProductionShifts', // Ajouté pour l'affichage
                'ProductionSessionsIngredients.Ingredients',
                'Productions' => [
                    'sort' => ['Productions.created' => 'DESC'],
                    'ProductionsProducts.Products'
                ]
            ])
            ->firstOrFail();

        // 2. Calcul des KPIs basé sur ton nouveau schéma SQL
        // On récupère les sommes directement via une petite requête agrégée
        $stats = $this->ProductionSessions->Productions->find()
            ->select([
                'total_flour' => $this->ProductionSessions->Productions->find()->func()->sum('flour_used'),
                'total_weight' => $this->ProductionSessions->Productions->find()->func()->sum('total_production_weight'),
                'total_price' => $this->ProductionSessions->Productions->find()->func()->sum('total_production_price')
            ])
            ->where(['production_session_id' => $session->id])
            ->first();

        // On utilise les colonnes calculées (STORED) de la session si elles sont déjà à jour
        // Sinon on utilise nos calculs frais ci-dessus
        $totalFlourUsed = $stats->total_flour ?? 0;
        $totalWeightProduced = $stats->total_weight ?? 0;
        $totalValue = $stats->total_price ?? 0;

        // Rendement dynamique (Poids total produit / Farine totale utilisée)
        $yield = ($totalFlourUsed > 0) ? ($totalWeightProduced / $totalFlourUsed) : 0;

        $isStockInitialized = !empty($session->production_sessions_ingredients);

        $this->set(compact(
            'session', 
            'totalFlourUsed',
            'totalWeightProduced', 
            'totalValue', 
            'yield', 
            'isStockInitialized'
        ));
    }

    /**
     * Action pour démarrer une production concrète au sein d'une session
     */
    public function addProduction($uuid = null)
    {
        $session = $this->ProductionSessions->find()
            ->where(['ProductionSessions.uuid' => $uuid])
            ->firstOrFail();

        // Vérification : pas de production en cours
        /*$ongoing = $this->ProductionSessions->Productions->find()
            ->where(['production_session_id' => $session->id, 'end_time IS' => null])
            ->first();

        if ($ongoing) {
            $this->Flash->error(__('Une fournée est déjà en cours.'));
            return $this->redirect(['action' => 'manage', $session->uuid]);
        }*/

        $production = $this->ProductionSessions->Productions->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            // --- VALIDATION DE LA DATE ---
            $startTime = new \Cake\I18n\FrozenTime($data['start_time']);
            if ($startTime < $session->start_time) {
                $this->Flash->error(__('L\'heure de début ne peut pas être antérieure au début de la session (' . $session->start_time->format('H:i') . ')'));
            } else {
                $production = $this->ProductionSessions->Productions->patchEntity($production, $data);
                $production->production_session_id = $session->id;
                $production->agency_id = $session->agency_id;
                $production->company_id = $session->company_id;
                $production->user_id = $this->Authentication->getIdentity()->getIdentifier();
                $production->uuid = \Cake\Utility\Text::uuid();

                if ($this->ProductionSessions->Productions->save($production)) {
                    if (!empty($data['recipe_id'])) {
                        $recipe = $this->fetchTable('Recipes')->get($data['recipe_id'], [
                            'contain' => ['RecipesIngredients']
                        ]);

                        $prodIngTable = $this->fetchTable('ProductionsIngredients');
                        foreach ($recipe->recipes_ingredients as $ri) {
                            $newIng = $prodIngTable->newEmptyEntity();
                            $newIng->production_id = $production->id;
                            $newIng->ingredient_id = $ri->ingredient_id;
                            $newIng->used_quantity = $ri->standard_quantity;
                            // On sauvegarde chaque ligne d'ingrédient
                            $prodIngTable->save($newIng);
                            // 2. MISE À JOUR du cumul de la session (Table pivot de session)
                            // On cherche la ligne créée lors de l'initialisation du stock
                            $sessionIngredient = $this->ProductionSessions->ProductionSessionsIngredients->find()
                                ->where([
                                    'production_session_id' => $session->id,
                                    'ingredient_id' => $ri->ingredient_id
                                ])->first();

                            if ($sessionIngredient) {
                                // On incrémente le utilisé
                                $sessionIngredient->used_quantity += $ri->standard_quantity;
                                $this->ProductionSessions->ProductionSessionsIngredients->save($sessionIngredient);
                            }
                        }
                    }
                    // Si recette choisie, on pourra charger les produits/ingrédients ici ou à la fermeture
                    $this->Flash->success(__('Production démarrée.'));
                    return $this->redirect(['action' => 'manage', $session->uuid]);
                }
                $this->Flash->error(__('Erreur lors du démarrage.'));
            }
        }

        $recipes = $this->ProductionSessions->Productions->Recipes->find('list')
            ->where(['agency_id' => $session->agency_id, 'status' => 'active']);

        $this->set(compact('production', 'session', 'recipes'));
    }

    /**
     * Modifier les détails d'une fournée (Ingrédients et Produits)
     */
    public function editProduction($uuid = null)
    {
        // 1. Récupération optimisée : on récupère tout en une seule requête
        // On utilise l'agency_id directement depuis la relation ProductionSessions
        $production = $this->ProductionSessions->Productions->find()
            ->where(['Productions.uuid' => $uuid])
            ->contain([
                'ProductionSessions',
                'ProductionsIngredients.Ingredients',
                'ProductionsProducts.Products'
            ])
            ->firstOrFail();

        $agencyId = $production->agency_id;

        // Récupération des ingrédients et produits (inchangé mais nécessaire)
        $ingredients = $this->fetchTable('Ingredients')->find('list')
            ->innerJoinWith('Agencies')
            ->where(['Agencies.id' => $agencyId])
            ->orderBy(['Ingredients.name' => 'ASC'])
            ->toArray();

        $fullProducts = $this->fetchTable('Products')->find()
            ->contain(['AgenciesProducts' => function($q) use ($agencyId) {
                return $q->where(['AgenciesProducts.agency_id' => $agencyId]);
            }])
            ->where(['Products.company_id' => $this->request->getSession()->read('Config')['company_id']])
            ->toArray();

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            $sdata = $this->request->getData();
            $db = $this->ProductionSessions->getConnection();

            $db->begin(); // On ouvre la transaction manuellement
            try {
                // 1. Sauvegarde de la Production (et Ingrédients/Produits)
                // On nettoie les totaux avant le patch
                if (!empty($data['productions_products'])) {
                    foreach ($data['productions_products'] as $k => $v) {
                        unset($data['productions_products'][$k]['total_price']);
                        unset($data['productions_products'][$k]['total_weight']);
                    }
                }

                $production = $this->ProductionSessions->Productions->patchEntity($production, $data, [
                    'associated' => ['ProductionsIngredients', 'ProductionsProducts']
                ]);

                if (!$this->ProductionSessions->Productions->save($production)) {
                    throw new \Exception("Erreur Production: " . json_encode($production->getErrors()));
                }

                // 2. MIROIR MANUEL : On gère la table production_sessions_products
                $sessionTable = $this->fetchTable('ProductionSessionsProducts');
                
                // On supprime d'abord TOUT ce qui existait pour cette session (Nettoyage propre)
                $sessionTable->deleteAll(['production_session_id' => $production->production_session_id]);

                // On prépare les nouvelles lignes
                if (!empty($sdata['productions_products'])) {
                    $newSessionRows = [];
                    foreach ($sdata['productions_products'] as $row) {
                        $newSessionRows[] = $sessionTable->newEntity([
                            'production_session_id' => $production->production_session_id,
                            'product_id' => $row['product_id'],
                            'quantity'   => $row['quantity'],
                            'unit_price' => $row['unit_price'],
                            'total_price' => $row['total_price'],
                            'unit_weight'=> $row['unit_weight'],
                            'total_weight'=> $row['total_weight']
                        ]);
                    }
                    
                    // Sauvegarde groupée
                    if (!$sessionTable->saveMany($newSessionRows)) {
                        throw new \Exception("Erreur Session Products");
                    }
                }

                $db->commit();
                $this->Flash->success(__('Tout a été enregistré avec succès (Miroir forcé).'));
                return $this->redirect(['action' => 'manage', $production->production_session->uuid]);

            } catch (\Exception $e) {
                $db->rollback();
                $this->Flash->error($e->getMessage());
            }
        }

        $this->set(compact('production', 'ingredients', 'fullProducts'));
    }

    // terminer la production
    public function finish($uuid = null)
    {
        $this->request->allowMethod(['post']);
        $production = $this->ProductionSessions->Productions->findByUuid($uuid)->first();
        $session = $this->ProductionSessions->get($production->production_session_id);
        
        $flourUsed = $this->request->getData('final_flour_quantity');
        
        if ($flourUsed > 0) {
            $production->status = 'completed'; // Assurez-vous que ce statut existe
            $production->end_time = new \DateTime();
            $production->flour_used = $flourUsed; // Champ à ajouter en BDD si absent

            if ($this->ProductionSessions->Productions->save($production)) {
                $this->Flash->success(__('Production terminée avec succès.'));
            }
        } else {
            $this->Flash->error(__('Veuillez saisir une quantité de farine valide.'));
        }

        return $this->redirect(['action' => 'manage', $session->uuid]);
    }
}
