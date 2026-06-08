<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Ingredients Controller
 *
 * @property \App\Model\Table\IngredientsTable $Ingredients
 */
class IngredientsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        // Chargement des modèles nécessaires
        $this->Ingredients = $this->fetchTable('Ingredients');
        $this->AgenciesIngredients = $this->fetchTable('AgenciesIngredients');
        $this->IngredientTransfers = $this->fetchTable('IngredientTransfers');
        $this->IngredientTransferItems = $this->fetchTable('IngredientTransferItems');
        $this->IngredientInventories = $this->fetchTable('IngredientInventories');
    }
    
    public function dashboard()
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity ? $identity->get('company_id') : null;
        $userRole = $identity ? $identity->get('role') : 'manager'; 
        $userAgencyId = $identity ? $identity->get('agency_id') : null;

        // On charge le modèle des transferts pour pouvoir l'interroger

        // -----------------------------------------------------------------
        // SCOPE 1 : LE MANAGER D'AGENCE (Chef d'agence locale)
        // -----------------------------------------------------------------
        if ($userRole === 'manager') {
            if (!$userAgencyId) {
                $this->Flash->error(__('Aucune agence associée à votre compte.'));
                return $this->redirect('/');
            }

            // 1. État des stocks actuels de l'agence
            $currentStocks = $this->AgenciesIngredients->find()
                ->contain(['Ingredients'])
                ->where(['AgenciesIngredients.agency_id' => $userAgencyId])
                ->all();

            // 2. Alertes Stock Critique (< 10 unités)
            $criticalStocks = $this->AgenciesIngredients->find()
                ->contain(['Ingredients'])
                ->where([
                    'AgenciesIngredients.agency_id' => $userAgencyId,
                    'AgenciesIngredients.quantity <' => 10.00
                ])
                ->all();

            // 3. TRANSFERTS (Adapté au multi-produits avec les nouveaux statuts)
            $pendingTransfers = $this->IngredientTransfers->find()
                ->contain([
                    'SourceAgencies', 
                    'DestinationAgencies', 
                    'IngredientTransferItems' => ['Ingredients'] // Récupération via la table esclave
                ])
                ->where([
                    'OR' => [
                        'IngredientTransfers.source_agency_id' => $userAgencyId,
                        'IngredientTransfers.destination_agency_id' => $userAgencyId
                    ],
                    // Exclusion de 'completed' pour ne garder que les flux logistiques actifs
                    'IngredientTransfers.status IN' => ['pending', 'approved', 'ready_for_transport', 'in_transit']
                ])
                ->orderBy(['IngredientTransfers.created' => 'DESC'])
                ->all();

            // 4. Dernier inventaire de l'agence
            $latestInventory = $this->IngredientInventories->find()
                ->where(['agency_id' => $userAgencyId])
                ->orderBy(['inventory_date' => 'DESC'])
                ->first();

            $this->set(compact('currentStocks', 'criticalStocks', 'pendingTransfers', 'latestInventory'));
        }

        // -----------------------------------------------------------------
        // SCOPE 2 : LE PATRON / OWNER (Vue consolidée globale)
        // -----------------------------------------------------------------
        if ($userRole === 'owner') {
            
            // 1. Vue consolidée de tous les stocks par agence
            $globalStocks = $this->AgenciesIngredients->find()
                ->contain(['Ingredients', 'Agencies'])
                ->where(['Agencies.company_id' => $companyId])
                ->orderBy(['Agencies.name' => 'ASC', 'Ingredients.name' => 'ASC'])
                ->all();

            // 2. CALCUL DES PRODUITS EN TRANSIT (Adapté au multi-produits via Jointure)
            $totalInTransit = $this->IngredientTransferItems->find()
                ->select([
                    'ingredient_id',
                    'Ingredients.name',
                    'Ingredients.unit',
                    'total_quantity' => $this->IngredientTransferItems->find()->func()->sum('quantity')
                ])
                ->contain(['Ingredients', 'IngredientTransfers'])
                ->where([
                    'IngredientTransfers.company_id' => $companyId,
                    'IngredientTransfers.status' => 'in_transit'
                ])
                ->groupBy(['ingredient_id', 'Ingredients.id', 'Ingredients.name', 'Ingredients.unit'])
                ->all();

            // 3. Demandes globales en attente d'action/arbitrage
            $transfersToApprove = $this->IngredientTransfers->find()
                ->contain(['SourceAgencies', 'DestinationAgencies', 'IngredientTransferItems' => ['Ingredients']])
                ->where([
                    'IngredientTransfers.company_id' => $companyId,
                    'IngredientTransfers.status' => 'pending'
                ])
                ->all();

            $this->set(compact('globalStocks', 'totalInTransit', 'transfersToApprove'));
        }

        // -----------------------------------------------------------------
        // SCOPE 3 : LE CHAUFFEUR / DRIVER (Feuille de route mobile)
        // -----------------------------------------------------------------
        if ($userRole === 'driver') {
            
            // Le chauffeur doit voir tout ce qui est prêt sur le quai ou déjà dans son camion
            $driverRoute = $this->IngredientTransfers->find()
                ->contain(['SourceAgencies', 'DestinationAgencies', 'IngredientTransferItems' => ['Ingredients']])
                ->where([
                    'IngredientTransfers.company_id' => $companyId,
                    'IngredientTransfers.status IN' => ['ready_for_transport', 'in_transit']
                ])
                ->orderBy(['IngredientTransfers.status' => 'ASC', 'IngredientTransfers.created' => 'ASC'])
                ->all();

            $this->set(compact('driverRoute'));
        }

        $this->set(compact('userRole'));
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $ingredients = $this->Ingredients->find()
            ->contain(['Agencies']) // Important pour afficher les badges d'agences
            ->orderBy(['Ingredients.name' => 'ASC']);

        // Statistiques pour les KPIs
        $stats = [
            'total' => $ingredients->count(),
            'mandatory' => $this->Ingredients->find()->where(['is_mandatory' => true])->count(),
        ];

        $this->set(compact('ingredients', 'stats'));
    }

    public function restricted()
    {
        $session = $this->request->getSession();
        $companyId = $session->read('Config.company_id');
        // On suppose que l'agence du chef est stockée en session lors de la connexion
        $myAgencyId = $session->read('Auth.agency_id'); 

        $ingredients = $this->Ingredients->find()
            ->where([
                'Ingredients.company_id' => $companyId,
                'Ingredients.status' => 'active'
            ])
            ->matching('Agencies', function ($q) use ($myAgencyId) {
                return $q->where(['Agencies.id' => $myAgencyId]);
            })
            ->all();

        $this->set(compact('ingredients'));
    }

    // la vue de detail pour les chef d'agences
    public function restrictedView($uuid = null)
    {
        $session = $this->request->getSession();
        $myAgencyId = $session->read('Auth.agency_id'); // ID de l'agence du chef connecté
        $companyId = $session->read('Config.company_id');

        $ingredient = $this->Ingredients->find()
            ->where([
                'Ingredients.uuid' => $uuid,
                'Ingredients.company_id' => $companyId
            ])
            ->contain([
                // On vérifie que l'ingrédient appartient toujours à son agence
                'Agencies' => function ($q) use ($myAgencyId) {
                    return $q->where(['Agencies.id' => $myAgencyId]);
                },
                // Recettes liées à cet ingrédient
                'Recipes',
                // HISTORIQUE : Uniquement les consommations de SON agence
                'ProductionsIngredients' => function ($q) use ($myAgencyId) {
                    return $q->contain(['Productions'])
                            ->matching('Productions', function ($pq) use ($myAgencyId) {
                                return $pq->where(['Productions.agency_id' => $myAgencyId]);
                            })
                            ->limit(20)
                            ->orderBy(['Productions.start_time' => 'DESC']);
                }
            ])
            ->firstOrFail();

        $this->set(compact('ingredient'));
    }

    /**
     * View method
     *
     * @param string|null $id Ingredient id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($uuid = null)
    {
        $companyId = $this->request->getSession()->read('Config.company_id');

        $ingredient = $this->Ingredients->find()
            ->where([
                'Ingredients.uuid' => $uuid,
                'Ingredients.company_id' => $companyId,
                'Ingredients.deleted_at IS' => null
            ])
            ->contain([
                'Companies', 
                'Agencies', // Pour voir où l'ingrédient est déployé
                'Recipes',
                // On récupère les 10 dernières utilisations réelles en production
                'ProductionsIngredients' => function($q) {
                    return $q->contain(['Productions'])
                            ->limit(10)
                            ->orderBy(['Productions.start_time' => 'DESC']);
                }
            ])
            ->firstOrFail();

        $this->set(compact('ingredient'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $session = $this->request->getSession();
        $companyId = $session->read('Config.company_id');

        $ingredient = $this->Ingredients->newEmptyEntity();
        
        if ($this->request->is('post')) {            
            // Assignations automatiques sécurisées
            $ingredient->company_id = $companyId;
            $ingredient->uuid = \Cake\Utility\Text::uuid();
            $ingredient->status = 'active'; // Statut par défaut
            $ingredient = $this->Ingredients->patchEntity($ingredient, $this->request->getData(), [
                'associated' => ['Agencies'] // Force la prise en compte de l'association
            ]);
            
            if ($this->Ingredients->save($ingredient)) {
                $this->Flash->success(__('L\'ingrédient et ses affectations ont été enregistrés.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Erreur lors de l\'enregistrement. Veuillez vérifier les champs.'));
        }

        // On ne charge QUE les agences de la compagnie pour l'affectation
        $agencies = $this->Ingredients->Agencies->find('list')
            ->where(['company_id' => $companyId])
            ->orderBy(['name' => 'ASC']);

        $this->set(compact('ingredient', 'agencies'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Ingredient id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($uuid = null)
    {
        $session = $this->request->getSession();
        $companyId = $session->read('Config.company_id');

        $ingredient = $this->Ingredients->find()
            ->where(['Ingredients.uuid' => $uuid])
            ->contain(['Agencies']) // Charge les agences actuellement liées
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            // IMPORTANT: 'associated' force la mise à jour de la table pivot
            $ingredient = $this->Ingredients->patchEntity($ingredient, $this->request->getData(), [
                'associated' => ['Agencies']
            ]);

            if ($this->Ingredients->save($ingredient)) {
                $this->Flash->success(__('L\'ingrédient et ses affectations ont été mis à jour.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Erreur lors de la mise à jour. Veuillez réessayer.'));
        }
        
        // Liste des agences filtrée par compagnie
        $agencies = $this->Ingredients->Agencies->find('list')
            ->where(['company_id' => $companyId])
            ->orderBy(['name' => 'ASC']);

        $this->set(compact('ingredient', 'agencies'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Ingredient id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($uuid = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $ingredient = $this->Ingredients->findByUuid($uuid)->firstOrFail();
        
        // Soft Delete selon ton schéma (remplir deleted_at)
        $ingredient->deleted_at = new \DateTime();
        $ingredient->status = 'archived'; // Utilisation du statut 'archived' défini dans ton CHECK

        if ($this->Ingredients->save($ingredient)) {
            $this->Flash->success(__('L\'ingrédient a été retiré du référentiel.'));
        }
        return $this->redirect(['action' => 'index']);
    }
}
