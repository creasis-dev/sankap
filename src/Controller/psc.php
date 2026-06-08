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
     * View method
     *
     * @param string|null $id Production Session id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $productionSession = $this->ProductionSessions->get($id, contain: ['Companies', 'Agencies', 'Users', 'Ingredients', 'Products', 'Productions']);
        $this->set(compact('productionSession'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $session = $this->ProductionSessions->newEmptyEntity();
        $sessionInfo = $this->request->getSession()->read('Config');

        if ($this->request->is('post')) {
            $session = $this->ProductionSessions->patchEntity($session, $this->request->getData());
            
            // Données automatiques basées sur votre schéma SQL
            $session->company_id = $sessionInfo['company_id'];
            $session->user_id = $this->Authentication->getIdentity()->getIdentifier();
            $session->open_by = $this->Authentication->getIdentity()->getIdentifier();
            $session->status = 'open';
            $session->start_time = new \Cake\I18n\FrozenTime();
            $session->uuid = \Cake\Utility\Text::uuid();

            if ($this->ProductionSessions->save($session)) {
                $this->Flash->success(__('La session de production a été ouverte avec succès.'));
                return $this->redirect(['action' => 'manage', $session->uuid]);
            }
            $this->Flash->error(__('Impossible d\'ouvrir la session. Veuillez réessayer.'));
        }

        $agencies = $this->ProductionSessions->Agencies->find('list')
            ->where(['company_id' => $sessionInfo['company_id']]);
        
        // On récupère la liste des boulangers/utilisateurs de l'entreprise
        $users = $this->ProductionSessions->Users->find('list', ['keyField' => 'id', 'valueField' => 'first_name'])
            ->where(['company_id' => $sessionInfo['company_id']]);

        $this->set(compact('session', 'agencies', 'users'));
    }

    /**
     * Démarre une session de production pour l'agence courante
     */
    public function start()
    {
        // 1. Récupération des infos depuis la session et l'identité
        $sessionAuth = $this->request->getSession();
        $thisUser = $this->Authentication->getIdentity();
        
        // On récupère directement les IDs depuis la session Config (déjà validés au login)
        $companyId = $sessionAuth->read('Config.company_id');
        $agencyId = $sessionAuth->read('Config.agency_id');

        // 2. Validation stricte du contexte agence
        if (!$agencyId) {
            $this->Flash->error(__('Action impossible : vous n\'êtes pas connecté dans un contexte d\'agence.'));
            return $this->redirect(['controller' => 'Users', 'action' => 'selectContext']);
        }

        // 3. Vérification si une session est déjà ouverte pour cette agence (éviter les doublons)
        $existingSession = $this->ProductionSessions->find()
            ->where([
                'agency_id' => $agencyId,
                'status' => 'open'
            ])
            ->first();

        if ($existingSession) {
            $this->Flash->warning(__('Une session de production est déjà en cours pour cette agence.'));
            return $this->redirect(['action' => 'manage', $existingSession->uuid]);
        }

        // 4. Création de la session
        $session = $this->ProductionSessions->newEmptyEntity();
        
        // On prépare les données selon ton schéma SQL
        $data = [
            'uuid' => \Cake\Utility\Text::uuid(),
            'company_id' => $companyId,
            'agency_id' => $agencyId,
            'user_id' => $thisUser->id,    // Responsable par défaut
            'open_by' => $thisUser->id,    // Traceur de l'ouverture
            'start_time' => new \Cake\I18n\DateTime(),
            'status' => 'open',
            'dough_value' => 0.00,
            'avg_unit_weight' => 0.00
        ];

        $session = $this->ProductionSessions->patchEntity($session, $data);

        if ($this->ProductionSessions->save($session)) {
            $this->Flash->success(__('Atelier ouvert. Bonne production !'));
            // Redirection vers l'interface de gestion de la fournée
            return $this->redirect(['action' => 'manage', $session->uuid]);
        }

        $this->Flash->error(__('Erreur technique lors de l\'ouverture de la session.'));
        return $this->redirect(['action' => 'index']);
    }

    // la gestion des sessions ouvertes
    public function manage($uuid = null)
    {
        // 1. Récupération optimisée avec les relations nécessaires
        $session = $this->ProductionSessions->find()
        ->where(['ProductionSessions.uuid' => $uuid])
        ->contain([
            'Agencies',
            'Users',
            'ProductionSessionsIngredients.Ingredients', // Pour le tableau de droite
            'Productions' => [
                'sort' => ['Productions.created' => 'DESC'],
                'ProductionsProducts' => ['Products'] // <--- C'EST CETTE LIGNE QUI MANQUE
            ]
        ])
        ->firstOrFail();

        // 2. Vérification de l'initialisation du stock
        // Si la collection d'ingrédients liée à la session est vide, le stock n'est pas initialisé
        $isStockInitialized = !empty($session->production_sessions_ingredients);

        // 3. Calculs des KPI via les Collections CakePHP (plus rapide et lisible)
        $productions = collection($session->productions);
        
        $totalWeightProduced = $productions->sumOf('total_weight');
        $totalValue = $productions->sumOf('total_price');

        // Rendement : (Poids fini / Poids pâte engagée) * 100
        $yield = ($session->dough_value > 0) 
            ? ($totalWeightProduced / $session->dough_value) * 100 
            : 0;

        $this->set(compact(
            'session', 
            'totalWeightProduced', 
            'totalValue', 
            'yield', 
            'isStockInitialized'
        ));
    }

    public function finishProduction($uuid = null)
    {
        $production = $this->ProductionSessions->Productions->find()
            ->where(['Productions.uuid' => $uuid])
            ->contain(['ProductionSessions.Agencies']) // Ajout du contain pour l'agence
            ->firstOrFail();

        $agencyId = $production->production_session->agency_id;

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            $totalWeight = 0;
            $totalPrice = 0;
            $totalQty = 0;

            // On charge AgenciesProducts pour éviter les appels répétitifs dans la boucle si possible
            // Mais ici on reste sur ta logique de vérification par produit
            $agenciesProductsTable = $this->fetchTable('AgenciesProducts');

            if (!empty($data['productions_products'])) {
                foreach ($data['productions_products'] as $key => $item) {
                    if ($item['quantity'] > 0) {
                        $ap = $agenciesProductsTable->find()
                            ->where([
                                'product_id' => $item['product_id'], 
                                'agency_id' => $agencyId
                            ])->first();

                        if ($ap) {
                            $qty = (float)$item['quantity'];
                            $unitWeight = (float)$ap->mass_grams;
                            $unitPrice = (float)$ap->price; // Vérifie si c'est 'price' ou 'selling_price'

                            $data['productions_products'][$key]['unit_weight'] = $unitWeight;
                            $data['productions_products'][$key]['unit_price'] = $unitPrice;
                            $data['productions_products'][$key]['total_weight'] = $qty * $unitWeight;
                            $data['productions_products'][$key]['total_price'] = $qty * $unitPrice;

                            $totalWeight += ($qty * $unitWeight);
                            $totalPrice += ($qty * $unitPrice);
                            $totalQty += $qty;
                        }
                    } else {
                        unset($data['productions_products'][$key]);
                    }
                }
            }

            // 2. Hydratation des statistiques globales de la Production
            $data['end_time'] = date('Y-m-d H:i:s');
            $data['status'] = 'completed';
            $data['avg_produced_qty'] = $totalQty;
            $data['avg_unit_weight'] = $totalQty > 0 ? round($totalWeight / $totalQty) : 0;
            $data['avg_unit_price'] = $totalQty > 0 ? round($totalPrice / $totalQty) : 0;

            // Exemple calcul par sac (si 1 sac = 50kg soit 50000g)
            $dough = (float)($data['dough_value'] ?? 0);
            $data['avg_weight_per_bag'] = $dough > 0 ? ($totalWeight / ($dough / 50000)) : 0;

            $production = $this->ProductionSessions->Productions->patchEntity($production, $data, [
                'associated' => ['ProductionsProducts']
            ]);

            debug($production);
            exit;

            if ($this->ProductionSessions->Productions->save($production)) {
                // 3. Mise à jour des stocks cumulés de la Session
                $this->_updateSessionStocks($production, $data['productions_products'] ?? []);

                // 4. Recalcul des moyennes globales de la Session
                $this->_syncSessionStats($production->production_session_id);

                $this->Flash->success(__('Production et statistiques de session mises à jour.'));
                return $this->redirect(['action' => 'manage', $production->production_session->uuid]);
            }
            $this->Flash->error(__('Erreur lors de la sauvegarde de la production.'));
        }

        // Récupération des produits pour la vue (Hors du POST)
        $apTable = $this->fetchTable('AgenciesProducts');
        $agencyProducts = $apTable->find()
            ->contain(['Products'])
            ->where([
                'AgenciesProducts.agency_id' => $agencyId,
                'Products.status' => 'active'
            ])
            ->toArray();

        $this->set(compact('agencyProducts', 'production'));
    }

    /** 
     *  Met à jour ou crée le cumul par produit pour la session entière 
     */
    protected function _updateSessionStocks($production, $productsData) {
        $sessionTable = $this->getTableLocator()->get('ProductionSessionsProducts');
        foreach ($productsData as $item) {
            $stock = $sessionTable->find()
                ->where([
                    'production_session_id' => $production->production_session_id,
                    'product_id' => $item['product_id']
                ])->first() ?: $sessionTable->newEmptyEntity();

            $stock->production_session_id = $production->production_session_id;
            $stock->product_id = $item['product_id'];
            $stock->quantity += $item['quantity']; // On cumule
            $stock->unit_price = $item['unit_price'];
            $stock->unit_weight = $item['unit_weight'];
            $stock->total_price = $stock->quantity * $stock->unit_price;
            $stock->total_weight = $stock->quantity * $stock->unit_weight;
            
            $sessionTable->save($stock);
        }
    }

    /**
     * Recalcule les moyennes pondérées de la session en cours
     * @param int|string $sessionId ID de la session de production
     */
    protected function _syncSessionStats($sessionId)
    {
        $productionsTable = $this->fetchTable('Productions');
        
        // On récupère uniquement les productions terminées de cette session
        $productions = $productionsTable->find()
            ->where([
                'production_session_id' => $sessionId, 
                'status' => 'completed'
            ])
            ->toArray();

        if (empty($productions)) {
            return;
        }

        $totalProductions = count($productions);
        $cumulativeWeight = 0;
        $cumulativePrice = 0;
        $cumulativeQty = 0;
        $cumulativeBagWeight = 0;
        $cumulativeBagPrice = 0;

        foreach ($productions as $p) {
            // Somme des moyennes pour faire la moyenne des moyennes
            $cumulativeWeight += (float)$p->avg_unit_weight;
            $cumulativePrice += (float)$p->avg_unit_price;
            $cumulativeQty += (float)$p->avg_produced_qty;
            $cumulativeBagWeight += (float)$p->avg_weight_per_bag;
            $cumulativeBagPrice += (float)$p->avg_price_per_bag;
        }

        // Récupération de la session pour mise à jour
        $session = $this->ProductionSessions->get($sessionId);

        // Calcul des moyennes finales de session
        $session->avg_unit_weight = $cumulativeWeight / $totalProductions;
        $session->avg_unit_price = $cumulativePrice / $totalProductions;
        $session->avg_produced_qty = $cumulativeQty / $totalProductions;
        $session->avg_weight_per_bag = $cumulativeBagWeight / $totalProductions;
        $session->avg_price_per_bag = $cumulativeBagPrice / $totalProductions;

        // Sauvegarde des statistiques de session
        $this->ProductionSessions->save($session);
    }

    /**
     * Action pour démarrer une production concrète au sein d'une session
     */
    public function addProduction($uuid = null)
    {
        $session = $this->ProductionSessions->find()
            ->where(['ProductionSessions.uuid' => $uuid])
            ->firstOrFail();
            // 2. VÉRIFICATION : Existe-t-il une production en cours ?
            // On cherche une production liée à cette session qui n'a pas encore d'heure de fin (end_time)
            $ongoingProduction = $this->ProductionSessions->Productions->find()
                ->where([
                    'production_session_id' => $session->id,
                    'end_time IS' => null // Ou utilisez un champ 'status' != 'completed'
                ])
                ->first();

            if ($ongoingProduction) {
                $this->Flash->error(__('Impossible de lancer une nouvelle production : une fournée est déjà en cours.'));
                return $this->redirect(['action' => 'manage', $session->uuid]);
            }

        $production = $this->ProductionSessions->Productions->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $production = $this->ProductionSessions->Productions->patchEntity($production, $data);

            // Assignations contextuelles
            $production->production_session_id = $session->id;
            $production->agency_id = $session->agency_id;
            $production->company_id = $session->company_id;
            $production->user_id = $this->Authentication->getIdentity()->getIdentifier();
            $production->uuid = \Cake\Utility\Text::uuid();

            if ($this->ProductionSessions->Productions->save($production)) {
                
                // Si une recette est sélectionnée
                if (!empty($data['recipe_id'])) {
                    $recipe = $this->ProductionSessions->Productions->Recipes->get($data['recipe_id'], [
                        'contain' => ['RecipesIngredients']
                    ]);

                    foreach ($recipe->recipes_ingredients as $ri) {
                        // 1. Enregistrer le détail de consommation pour CETTE production
                        $prodIngTable = $this->fetchTable('ProductionsIngredients');
                        $prodIng = $prodIngTable->newEntity([
                            'production_id' => $production->id,
                            'ingredient_id' => $ri->ingredient_id,
                            'used_quantity' => $ri->standard_quantity // On peut multiplier par le nombre de fournées si nécessaire
                        ]);
                        $prodIngTable->save($prodIng);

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

                $this->Flash->success(__('Production enregistrée et stocks mis à jour.'));
                return $this->redirect(['action' => 'manage', $session->uuid]);
            }
            $this->Flash->error(__('Erreur lors de l\'enregistrement.'));
        }

        $recipes = $this->ProductionSessions->Productions->Recipes->find('list')
            ->where(['agency_id' => $session->agency_id, 'status' => 'active']);

        $this->set(compact('production', 'session', 'recipes'));
    }

    // affiche la liste des productions pour une session
    public function viewAllProductions($uuid = null)
    {
        $session = $this->ProductionSessions->find()
            ->where(['ProductionSessions.uuid' => $uuid])
            ->contain([
                'Agencies',
                // Utilisation du nom d'association reconnu : Productions
                'Productions' => ['Users',  'ProductionsProducts' => ['Products']]
            ])
            ->firstOrFail();

        $this->set(compact('session'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Production Session id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $productionSession = $this->ProductionSessions->get($id);
        if ($this->ProductionSessions->delete($productionSession)) {
            $this->Flash->success(__('The production session has been deleted.'));
        } else {
            $this->Flash->error(__('The production session could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }



    public function finish($id = null)
{
    $this->request->allowMethod(['post']);
    
    // On récupère la production avec ses produits
    $production = $this->Productions->get($id, [
        'contain' => ['ProductionsProducts']
    ]);

    $flourUsed = (float)$this->request->getData('final_flour_quantity');

        if ($flourUsed > 0) {
            // 1. Calcul des totaux à partir des produits enregistrés
            $totalPrice = 0;
            $totalWeight = 0;
            $totalQty = 0;

            foreach ($production->productions_products as $pProd) {
                // Note : Comme total_price est une colonne générée en BDD, 
                // CakePHP l'aura récupéré lors du 'get' si la ligne existait déjà.
                $totalPrice += $pProd->total_price;
                $totalWeight += $pProd->total_weight;
                $totalQty += $pProd->quantity;
            }

            // 2. Mise à jour de l'entité Production
            $production->status = 'completed';
            $production->end_time = new \DateTime();
            $production->total_flour_used = $flourUsed;
            
            // Champs demandés
            $production->total_production_price = $totalPrice;
            $production->total_production_weight = $totalWeight;
            $production->total_produced_qty = $totalQty;

            if ($this->Productions->save($production)) {
                $this->Flash->success(__('Production terminée et totaux enregistrés.'));
            } else {
                $this->Flash->error(__('Erreur lors de la clôture.'));
            }
        } else {
            $this->Flash->error(__('La quantité de farine est obligatoire pour terminer.'));
        }

    return $this->redirect(['action' => 'manage', $production->production_session->uuid]);
}
}
