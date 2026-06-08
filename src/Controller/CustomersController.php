<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\I18n\FrozenTime;
use Cake\Datasource\ConnectionManager;
use Cake\Utility\Text;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/**
 * Customers Controller
 *
 * @property \App\Model\Table\CustomersTable $Customers
 */
class CustomersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $companyId = $this->request->getSession()->read('Config.company_id');
        $startOfMonth = FrozenTime::now()->startOfMonth()->format('Y-m-d H:i:s');

        $query = $this->Customers->find();
        
        $query->select([
                'Customers.id',
                'Customers.uuid',
                'Customers.last_name',
                'Customers.first_name',
                'Customers.phone',
                'total_revenue' => $query->func()->sum('Orders.total_amount'),
                'orders_count' => $query->func()->count('Orders.id'),
                'last_order_date' => $query->func()->max('Orders.created'),
                // Syntaxe corrigée pour CakePHP 5.3
                'monthly_revenue' => $query->func()->sum(
                    $query->expr()->case()
                        ->when(['Orders.created >=' => $startOfMonth])
                        ->then($query->identifier('Orders.total_amount')) // Note: identifier() est sur $query, pas sur newExpr()
                        ->else(0)
                )
            ])
            ->leftJoinWith('Orders')
            ->where(['Customers.company_id' => $companyId])
            ->groupBy(['Customers.id', 'Customers.uuid', 'Customers.last_name', 'Customers.phone'])
            ->orderByDesc('monthly_revenue');

        // Stats globales
        $ordersTable = $this->fetchTable('Orders');
        $qGlobal = $ordersTable->find();
        $globalStats = $qGlobal->select([
                'total_ca' => $qGlobal->func()->sum('total_amount'),
                'avg_basket' => $qGlobal->func()->avg('total_amount')
            ])
            ->where(['company_id' => $companyId])
            ->first();

        $customers = $this->paginate($query);
        $this->set(compact('customers', 'globalStats'));
    }

    // index pour le personnel en agence
    public function restricted()
    {
        $identity = $this->request->getAttribute('identity')->getOriginalData();
        $agencyId = $identity->get('agency_id'); // L'agence du personnel
        $companyId = $this->request->getSession()->read('Config.company_id');

        $agenciesCustomersTable = $this->fetchTable('AgenciesCustomers');

        // On part de la table pivot pour ne voir que les clients liés à cette agence
        $query = $agenciesCustomersTable->find()
            ->contain(['Customers']) // Récupère les infos de base (nom, tel)
            ->where([
                'AgenciesCustomers.agency_id' => $agencyId,
                'AgenciesCustomers.company_id' => $companyId,
                'AgenciesCustomers.status' => 1, // Uniquement les actifs
                'AgenciesCustomers.deleted_at IS' => null
            ]);

        // On peut quand même ajouter une logique de recherche simple
        $search = $this->request->getQuery('q');
        if ($search) {
            $query->innerJoinWith('Customers', function ($q) use ($search) {
                return $q->where(['Customers.last_name LIKE' => '%' . $search . '%']);
            });
        }

        $customers = $this->paginate($query);

        // Statistiques de l'agence (pour le moral de l'équipe)
        $agencyStats = $agenciesCustomersTable->find();
        $stats = $agencyStats->select([
                'total_due' => $agencyStats->func()->sum('amount_due'),
                'total_customers' => $agencyStats->func()->count('id')
            ])
            ->where(['agency_id' => $agencyId, 'status' => 1])
            ->first();

        $this->set(compact('customers', 'stats'));
    }

    /**
     * Liste les ristournes et la situation financière des clients
     * avec un cloisonnement strict par agence et par entreprise.
     */
    public function discount()
    {
        // 1. Récupération des informations de session / contexte
        $session = $this->request->getSession();
        $role = $session->read('Config.role');
        $companyId = $this->Authentication->getIdentity()->get('company_id');
        
        // Détection du contexte Agence (ex: via session ou paramètre d'URL)
        $agencyId = $this->Authentication->getIdentity()->get('agency_id') ?: $this->request->getQuery('agency_id');
        $isContextAgency = !empty($agencyId);

        // 2. Initialisation des requêtes de base
        $customersTable = $this->fetchTable('Customers');
        $stats = ['total' => 0, 'active' => 0, 'total_discounts' => 0];

        if ($isContextAgency) {
            // CONTEXTE AGENCE : On passe par la table de liaison
            $agenciesCustomersTable = $this->fetchTable('AgenciesCustomers');
            
            // Calcul des KPIs spécifiques à l'agence
            $statsData = $agenciesCustomersTable->find()
                ->select([
                    'total' => 'COUNT(AgenciesCustomers.id)',
                    'active' => 'SUM(CASE WHEN AgenciesCustomers.status = 1 THEN 1 ELSE 0 END)',
                    'total_discounts' => 'SUM(AgenciesCustomers.discount_value)'
                ])
                ->where([
                    'AgenciesCustomers.company_id' => $companyId,
                    'AgenciesCustomers.agency_id' => $agencyId,
                    'discount_enabled' => 1,
                    'Customers.discount_value >' => 0,
                    'AgenciesCustomers.status !=' => 9 // Exclure les supprimés selon ton commentaire SQL
                ])
                ->contain(['Customers'])
                ->first();

            if ($statsData) {
                $stats = [
                    'total' => (int)$statsData->total,
                    'active' => (int)$statsData->active,
                    'total_discounts' => (float)($statsData->total_discounts ?? 0)
                ];
            }

            // Récupération des clients avec les données de la table pivot correspondante
            $customers = $customersTable->find('notDeleted')
                ->innerJoinWith('Agencies', function ($q) use ($agencyId) {
                    return $q->where(['Agencies.id' => $agencyId]);
                })
                // Permet de récupérer les champs de la table pivot sous _matchingData
                ->select($customersTable)
                ->select([
                    'AgenciesCustomers.id',
                    'AgenciesCustomers.status',
                    'AgenciesCustomers.discount_value',
                    'AgenciesCustomers.amount_due'
                ])
                ->where([
                    'Customers.company_id' => $companyId,
                    'Customers.discount_value >' => 0,
                ])
                ->orderBy(['Customers.last_name' => 'ASC'])
                ->all();

        } else {
            // CONTEXTE GLOBAL / ENTREPRISE
            $statsData = $customersTable->find('notDeleted')
                ->select([
                    'total' => 'COUNT(id)',
                    'active' => 'SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END)',
                    'total_discounts' => 'SUM(discount_value)'
                ])
                ->where(['company_id' => $companyId])
                ->first();

            if ($statsData) {
                $stats = [
                    'total' => (int)$statsData->total,
                    'active' => (int)$statsData->active,
                    'total_discounts' => (float)($statsData->total_discounts ?? 0)
                ];
            }
            // Récupération globale des clients avec filtre strict
            $query = $customersTable->find('notDeleted')
                ->where([
                    'Customers.company_id' => $companyId,
                    'Customers.discount_enabled' => 1 // 1. Espace supprimé | 2. Préfixe "Customers." ajouté
                ]);
                
            if ($role === 'manager') {
                $query->innerJoinWith('Agencies', function ($q) use ($agencyId) {
                    return $q->where(['Agencies.id' => $agencyId]);
                });
            }

            $customers = $query->contain(['Agencies'])->all();
        }

        // Transmission des variables à la vue CakePHP
        $this->set(compact('customers', 'stats', 'isContextAgency'));
    }

    /**
     * Synchronise et recalcule les ristournes et données financières d'un ou de tous les clients.
     */
    public function syncAmountData(?string $uuid = null)
    {
        // Sécurité obligatoire demandée par ton Form->postLink
        $this->request->allowMethod(['post']);

        // 1. Récupérer l'ID de l'entreprise (Multi-tenant) depuis l'utilisateur connecté
        $companyId = (int)$this->Authentication->getIdentity()->get('company_id');
        $userAgencyId = (int)$this->Authentication->getIdentity()->get('agency_id');
        $userRole = $this->Authentication->getIdentity()->get('role');

        try {
            if (!empty($uuid)) {
                // TRAITEMENT INDIVIDUEL
                // Utilisation du Finder personnalisé 'notDeleted' présent dans ta table
                $customer = $this->Customers->find('notDeleted')
                    ->select(['id', 'last_name'])
                    ->where(['uuid' => $uuid, 'Customers.company_id' => $companyId])
                    ->first();

                if (!$customer) {
                    $this->Flash->error(__('Client introuvable ou non rattaché à votre entreprise.'));
                    return $this->redirect($this->referer());
                }

                // On lance le calcul pour ce client unique.
                // Si c'est un manager, on passe son agency_id pour ne recalculer que son agence à lui
                $agencyFilter = ($userRole === 'manager') ? (int)$userAgencyId : null;
                $result = $this->Customers->syncFinancialBalances($companyId, $customer->id, $agencyFilter);
                
                if ($result['success']) {
                    $this->Flash->success(__('Les finances de {0} ont été recalculées.', $customer->last_name));
                }
            } else {
                // TRAITEMENT GLOBAL (Tous les clients)
                if ($userRole === 'manager') {
                    // ----------------------------------------------------
                    // CAS 3 : C'est un chef d'agence -> TOUT LE MONDE dans SON agence uniquement
                    // ----------------------------------------------------
                    if (!$userAgencyId) {
                        $this->Flash->error(__('Erreur : Vous êtes manager mais aucune agence ne vous est affectée.'));
                        return $this->redirect($this->referer());
                    }

                    $result = $this->Customers->syncFinancialBalances($companyId, null, (int)$userAgencyId);
                    
                    // if ($result['success']) {
                    //     $this->Flash->success(__('Les {0} client(s) de votre agence ont été synchronisés.', $result['processed']));
                    // }

                } else {
                    // ----------------------------------------------------
                    // CAS 2 : C'est le grand Admin -> TOUT LE MONDE dans TOUTE l'entreprise
                    // ----------------------------------------------------
                    $result = $this->Customers->syncFinancialBalances($companyId);
                    
                    if ($result['success']) {
                        $this->Flash->success(__('Synchronisation globale réussie. {0} client(s) mis à jour.', $result['processed']));
                    }
                }
                $result = $this->Customers->syncFinancialBalances($companyId);
                
                if ($result['success']) {
                    $this->Flash->success(__('{0} client(s) ont été synchronisés avec succès.', $result['processed']));
                }
            }
        } catch (\Exception $e) {
            // En cas de crash dans la transaction (Erreur SQL, saveOrFail), CakePHP annule tout
            $this->Flash->error(__('Erreur lors de la synchronisation : {0}', $e->getMessage()));
        }

        // Redirection (Assure-toi que l'action 'discount' existe, sinon mets 'index')
        return $this->redirect(['action' => 'discount']);
    }

    /**
     * Affiche la liste des commandes avec ristournes pour un client spécifique
     * @param string|null $uuid UUID du client
     */
    public function discountOrders(?string $uuid = null)
    {
        // 1. Récupérer l'ID de l'entreprise (Multi-tenant) et de l'agence courante
        $identity = $this->Authentication->getIdentity();
        $companyId = (int)$identity->get('company_id');
        
        // On récupère l'agence courante (adaptez selon l'endroit où vous stockez cette info)
        $currentAgencyId = $identity->get('agency_id'); 

        if (empty($uuid)) {
            $this->Flash->error(__('Client non spécifié.'));
            return $this->redirect(['action' => 'index']);
        }

        // 2. Trouver le client
        $customer = $this->Customers->find('notDeleted')
            ->where(['uuid' => $uuid, 'company_id' => $companyId])
            ->first();

        if (!$customer) {
            $this->Flash->error(__('Client introuvable.'));
            return $this->redirect(['action' => 'index']);
        }

        // 3. Préparation des conditions de base pour les commandes
        $conditions = [
            'Orders.customer_id' => $customer->id,
            'Orders.company_id' => $companyId,
            'Orders.total_discount_value >' => 0.00,
            'Orders.status NOT IN' => [0, 9],
            'Orders.deleted_at IS' => null
        ];

        // L'AMÉLIORATION ICI : Si current_agency_id n'est pas vide/null, on filtre aussi sur l'agence
        if (!empty($currentAgencyId)) {
            $conditions['Orders.agency_id'] = (int)$currentAgencyId;
        }

        // 4. Exécution de la requête avec les conditions dynamiques
        $ordersTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Orders');
        
        $orders = $ordersTable->find()
            ->contain(['Agencies'])
            ->where($conditions) // On passe le tableau de conditions mis à jour
            ->orderBy(['Orders.created' => 'DESC'])
            ->all();

        // 5. Envoyer les données à la vue
        $this->set(compact('customer', 'orders'));
    }

    /**
     * Action pour payer les ristournes et les transformer en avoirs (Credits)
     * @param string|null $uuid UUID du client (Optionnel)
     */
    public function payDiscounts(?string $uuid = null)
    {
        // Sécurité impérative exigée par postLink
        $this->request->allowMethod(['post']);

        $identity = $this->Authentication->getIdentity();
        $companyId = (int)$identity->get('company_id');
        $currentUserId = (int)$identity->get('id');
        $userRole = $identity->get('role'); // 'manager', 'admin', etc.
        $userAgencyId = $identity->get('agency_id'); // null pour le siège, ID pour une agence

        // Détermination du contexte d'agence (Filtre si manager)
        $agencyFilter = ($userRole === 'manager') ? (int)$userAgencyId : null;
        $customerId = null;

        try {
            // Si un UUID est fourni, on cible un client particulier
            if (!empty($uuid)) {
                $customer = $this->Customers->find('notDeleted')
                    ->select(['id', 'last_name'])
                    ->where(['uuid' => $uuid, 'company_id' => $companyId])
                    ->first();

                if (!$customer) {
                    $this->Flash->error(__('Client introuvable ou non rattaché à votre entreprise.'));
                    return $this->redirect($this->referer());
                }
                $customerId = $customer->id;
            }

            // Appel de la méthode de traitement avec les bons filtres dynamiques
            $result = $this->Customers->payDiscountsToCredits($companyId, $currentUserId, $customerId, $agencyFilter);

            if ($result['success'] && $result['processed'] > 0) {
                $this->Flash->success($result['message']);
            } else {
                $this->Flash->info($result['message']);
            }

        } catch (\Exception $e) {
            $this->Flash->error(__('Erreur lors de la conversion des ristournes : {0}', $e->getMessage()));
        }

        return $this->redirect($this->referer());
    }

    /**
     * Rafraîchit la limite de dette d'un client
     * Accessible uniquement par :
     * - 'owner' : contexte global (traite TOUTES les agences de l'entreprise par défaut)
     * - 'manager' : contexte agence (limité STRICTEMENT à sa propre agence)
     *
     * @param int $customerId ID du client à rafraîchir
     * @return \Cake\Http\Response|null
     */
    public function refreshDebtLimit(string $uuid = null)
    {
        $this->request->allowMethod(['post', 'put']);

        // 1. Récupération de l'utilisateur connecté
        $identity = $this->request->getAttribute('identity');
        $user = $identity ? $identity->getOriginalData() : null;

        if (!$user) {
            $this->Flash->error(__("Vous devez être connecté pour effectuer cette action."));
            return $this->redirect(['action' => 'index']);
        }

        $role = $user->role; 
        $companyId = $user->company_id;
        
        // Tableau pour stocker les IDs des agences à traiter
        $agenciesToProcess = [];

        // 3. Vérification des droits et ciblage des agences
        if ($role === 'owner') {
            // L'owner n'a rien passé ? On récupère TOUTES les agences de son entreprise
            $agenciesTable = $this->fetchTable('Agencies');
            $agenciesToProcess = $agenciesTable->find()
                ->select(['id'])
                ->where(['company_id' => $companyId])
                ->extract('id')
                ->toArray();

            if (empty($agenciesToProcess)) {
                $this->Flash->error(__("Aucune agence trouvée pour votre entreprise."));
                return $this->redirect($this->referer(['action' => 'view', $customerId]));
            }
        } 
        elseif ($role === 'manager') {
            // Le Manager est verrouillé sur sa seule agence
            if (!$user->agency_id) {
                $this->Flash->error(__("Erreur : Votre profil manager n'est associé à aucune agence."));
                return $this->redirect(['action' => 'index']);
            }
            $agenciesToProcess[] = (int)$user->agency_id;
        } 
        else {
            $this->Flash->error(__("Accès refusé. Seuls les Managers et l'Owner peuvent rafraîchir la limite de dette."));
            return $this->redirect($this->referer(['action' => 'index']));
        }

        // 4. Exécution de la règle métier (Boucle sur les agences ciblées)
        $updatedCount = 0;


        $query = $this->Customers->find()->innerJoinWith('AgenciesCustomers')->where(['agency_id IN' => $agenciesToProcess]);

        if ($uuid) {
            $query->where(['Customers.uuid' => $uuid]);
        }

        $customers = $query->all();

        foreach ($customers as $customer) {
            foreach ($agenciesToProcess as $agencyId) {
                // Appel de la méthode de l'entité qu'on a créée précédemment
                if ($customer->adjustAgencyDebtLimit($agencyId)) {
                    $updatedCount++;
                }
            }
        }

        // 5. Message de retour adapté à la situation
        if ($role === 'owner') {
            $this->Flash->success(
                __("Analyse globale terminée pour {0}. Les limites ont été mises à jour dans {1} agence(s) sur un total de {2} agences analysées.", 
                $customer->last_name, $updatedCount, count($agenciesToProcess))
            );
        } else {
            if ($updatedCount > 0) {
                $this->Flash->success(__("La limite de dette de {0} a été mise à jour avec succès pour votre agence.", $customer->last_name));
            } else {
                $this->Flash->info(__("Le calcul a été fait, mais le ou les clients n'ont pas atteint les 11 commandes minimum requises sur les 30 derniers jours dans votre agence."));
            }
        }

        return $this->redirect($this->referer(['action' => 'restricted']));
    }

    /**
     * AJOUT PATRON : Crée un client et peut l'assigner à plusieurs agences
     */
    public function add()
    {
        $customer = $this->Customers->newEmptyEntity();
        $companyId = $this->request->getSession()->read('Config.company_id');
        
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $customer = $this->Customers->patchEntity($customer, $this->request->getData());
            $customer->company_id = $companyId;

            $conn = ConnectionManager::get('default');
            $conn->begin(); // Transaction pour garantir l'intégrité

            try {
                if ($this->Customers->saveOrFail($customer)) {
                    $agencyIds = $this->request->getData('agency_ids') ?? [];
                    $pivotTable = $this->fetchTable('AgenciesCustomers');

                    foreach ($agencyIds as $agencyId) {
                        $link = $pivotTable->newEmptyEntity();
                        $link->company_id = $companyId;
                        $link->agency_id = (int)$agencyId;
                        $link->customer_id = $customer->id;
                        $pivotTable->saveOrFail($link);
                    }
                    $conn->commit();
                    $this->Flash->success(__('Client créé et assigné aux agences avec succès.'));
                    return $this->redirect(['action' => 'index']);
                }
            } catch (\Exception $e) {
                $conn->rollback();
                $this->Flash->error(__('Erreur lors de l\'enregistrement.'));
            }
        }

        $agencies = $this->fetchTable('Agencies')->find('list')->where(['company_id' => $companyId])->all();
        $this->set(compact('customer', 'agencies'));
    }

    /**
     * AJOUT RESTREINT : Le personnel crée un client qui est FORCÉ dans leur agence
     */
    public function restrictedAdd()
    {
        $customer = $this->Customers->newEmptyEntity();
        $identity = $this->request->getAttribute('identity')->getOriginalData();
        $agencyId = $identity->get('agency_id');
        $companyId = $this->request->getSession()->read('Config.company_id');

        if ($this->request->is('post')) {
            $customer = $this->Customers->patchEntity($customer, $this->request->getData());
            $customer->company_id = $companyId;

            $conn = ConnectionManager::get('default');
            $conn->begin();

            try {
                if ($this->Customers->saveOrFail($customer)) {
                    $pivotTable = $this->fetchTable('AgenciesCustomers');
                    $link = $pivotTable->newEmptyEntity();
                    $link->company_id = $companyId;
                    $link->agency_id = $agencyId;
                    $link->customer_id = $customer->id;
                    $pivotTable->saveOrFail($link);

                    $conn->commit();
                    $this->Flash->success(__('Nouveau client ajouté à votre agence.'));
                    return $this->redirect(['action' => 'restricted']);
                }
            } catch (\Exception $e) {
                $conn->rollback();
                $this->Flash->error(__('Impossible d\'ajouter le client.'));
            }
        }
        $this->set(compact('customer'));
    }

    /**
     * VUE PATRON : Analyse Globale
     */
    public function view(string $uuid = null)
    {
        $companyId = $this->request->getSession()->read('Config.company_id');

        // 1. Récupération du client avec ses liens agences
        $customer = $this->Customers->find()
            ->where(['Customers.uuid' => $uuid, 'Customers.company_id' => $companyId])
            ->contain(['AgenciesCustomers.Agencies'])
            ->firstOrFail();

        $ordersTable = $this->fetchTable('Orders');
        
        // 2. Stats Globales (CA Total et Nb Commandes)
        $qStats = $ordersTable->find();
        $stats = $qStats->select([
                'total_spent' => $qStats->func()->sum('total_amount'),
                'order_count' => $qStats->func()->count('id')
            ])
            ->where(['customer_id' => $customer->id])
            ->first();

        // 3. Dette totale accumulée (AgenciesCustomers)
        $acTable = $this->fetchTable('AgenciesCustomers');
        $qDebt = $acTable->find();
        $totalDebt = $qDebt->select(['sum' => $qDebt->func()->sum('amount_due')])
            ->where(['customer_id' => $customer->id])
            ->first();

        // 4. TOP 5 PRODUITS (La partie qui manquait)
        $orderItemsTable = $this->fetchTable('OrderItems');

        // On crée d'abord la requête avec find()
        $topProductsQuery = $orderItemsTable->find();

        $topProducts = $topProductsQuery
            ->select([
                'total_qty' => $topProductsQuery->func()->sum('quantity'), // Ici on utilise la requête
                'product_id' => 'OrderItems.product_id'
            ])
            ->contain(['Products'])
            ->innerJoinWith('Orders')
            ->where(['Orders.customer_id' => $customer->id])
            ->groupBy(['OrderItems.product_id', 'Products.id', 'Products.name'])
            ->orderByDesc('total_qty')
            ->limit(5)
            ->all();

        // 5. 10 DERNIÈRES COMMANDES (La partie qui manquait)
        $recentOrders = $ordersTable->find()
            ->where(['customer_id' => $customer->id])
            ->orderByDesc('created')
            ->limit(10)
            ->all();

        // On envoie tout à la vue
        $this->set(compact('customer', 'stats', 'totalDebt', 'topProducts', 'recentOrders'));
    }

    /**
     * VUE RESTREINTE : Gestion Agence
     */
    public function restrictedView(string $uuid = null)
    {
        $identity = $this->request->getAttribute('identity')->getOriginalData();
        $agencyId = $identity->get('agency_id');
        $companyId = $this->request->getSession()->read('Config.company_id');

        $acTable = $this->fetchTable('AgenciesCustomers');

        $customer = $this->Customers->findByUuid($uuid)->first();
        
        // On récupère le lien spécifique agence-client
        $agencyData = $acTable->find()
            ->where([
                'AgenciesCustomers.customer_id' => $customer->id,
                'AgenciesCustomers.agency_id' => $agencyId
            ])
            ->contain(['Customers', 'Agencies'])
            ->firstOrFail();

        // Historique des 10 dernières commandes dans CETTE agence uniquement
        $ordersTable = $this->fetchTable('Orders');
        $recentOrders = $ordersTable->find()
            ->where([
                'customer_id' => $agencyData->customer_id,
                'agency_id' => $agencyId
            ])
            ->orderByDesc('created')
            ->limit(10)
            ->all();

        $this->set(compact('agencyData', 'recentOrders'));
    }

    public function searchAndAttach()
    {
        $identity = $this->request->getAttribute('identity')->getOriginalData();
        $agencyId = $identity->get('agency_id');
        $companyId = $this->request->getSession()->read('Config.company_id');

        $q = $this->request->getQuery('q');
        $customers = [];

        if (!empty($q)) {
            // 1. Trouver les IDs des clients déjà rattachés à cette agence
            $alreadyAttached = $this->fetchTable('AgenciesCustomers')
                ->find()
                ->select(['customer_id'])
                ->where(['agency_id' => $agencyId])
                ->extract('customer_id')
                ->toArray();

            // 2. Rechercher les clients de l'entreprise non rattachés
            $query = $this->Customers->find()
                ->where([
                    'Customers.company_id' => $companyId,
                    'Customers.name LIKE' => '%' . $q . '%'
                ]);
                
            if (!empty($alreadyAttached)) {
                $query->where(['Customers.id NOT IN' => $alreadyAttached]);
            }

            $customers = $this->paginate($query);
        }

        $this->set(compact('customers', 'q'));
    }

    /**
     * Action de rattachement (POST uniquement)
     */
    public function attach(string $uuid = null)
    {
        $this->request->allowMethod(['post']);
        
        $identity = $this->request->getAttribute('identity')->getOriginalData();
        $agencyId = $identity->get('agency_id');
        $companyId = $this->request->getSession()->read('Config.company_id');

        $customer = $this->Customers->find()
            ->where(['uuid' => $uuid, 'company_id' => $companyId])
            ->firstOrFail();

        $pivotTable = $this->fetchTable('AgenciesCustomers');
        
        $link = $pivotTable->newEmptyEntity();
        $link->company_id = $companyId;
        $link->agency_id = $agencyId;
        $link->customer_id = $customer->id;
        $link->amount_due = 0;
        $link->total_amount = 0;

        if ($pivotTable->save($link)) {
            $this->Flash->success(__('Le client {0} est désormais rattaché à votre agence.', $customer->name));
        } else {
            $this->Flash->error(__('Impossible de rattacher ce client.'));
        }

        return $this->redirect(['action' => 'restricted']);
    }

    /**
     * EDIT PATRON : Modification complète + Agences
     */
    public function edit(string $uuid = null)
    {
        $companyId = $this->request->getSession()->read('Config.company_id');
        
        $customer = $this->Customers->find()
            ->where(['Customers.uuid' => $uuid, 'Customers.company_id' => $companyId])
            ->contain(['AgenciesCustomers']) // On contient la table pivot, pas juste Agencies
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            // Si des agences sont sélectionnées dans le formulaire via 'agencies._ids'
            if (isset($data['agencies']['_ids'])) {
                $newPivotData = [];
                foreach ($data['agencies']['_ids'] as $agencyId) {
                    $newPivotData[] = [
                        'agency_id' => $agencyId,
                        'company_id' => $companyId,
                        // On peut ajouter ici d'autres valeurs par défaut si nécessaire
                    ];
                }
                // On remplace les données par la clé de l'association pivot
                $data['agencies_customers'] = $newPivotData;
                unset($data['agencies']);
            } else {
                // Si aucune agence n'est cochée, on vide la relation
                $data['agencies_customers'] = [];
            }

            // On patche avec l'association AgenciesCustomers
            $customer = $this->Customers->patchEntity($customer, $data, [
                'associated' => ['AgenciesCustomers']
            ]);

            if ($this->Customers->save($customer)) {
                $this->Flash->success(__('Le client et ses accès agences ont été mis à jour.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Erreur lors de la sauvegarde.'));
        }

        $agencies = $this->fetchTable('Agencies')->find('list', [
            'conditions' => ['company_id' => $companyId]
        ]);
        
        $this->set(compact('customer', 'agencies'));
    }

    /**
     * EDIT RESTREINT : L'employé modifie uniquement le profil
     */
    public function restrictedEdit(string $uuid = null)
    {
        $companyId = $this->request->getSession()->read('Config.company_id');
        $agencyId = $this->request->getSession()->read('Config.agency_id');
        
        // On récupère le client (l'employé peut modifier n'importe quel client du réseau)
        $customer = $this->Customers->find()
            ->where(['Customers.uuid' => $uuid, 'Customers.company_id' => $companyId])
            ->firstOrFail();

        $agenciesCustomersTable = $this->fetchTable('AgenciesCustomers');
        $agencyData = $agenciesCustomersTable->find()
            ->where([
                'AgenciesCustomers.customer_id' => $customer->id,
                'AgenciesCustomers.agency_id' => $agencyId
            ])
            ->contain(['Customers', 'Agencies'])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            // On limite les champs modifiables pour l'employé
            $customer = $this->Customers->patchEntity($customer, $data, [
                'fields' => ['name', 'phone', 'address', 'discount_enabled'] 
            ]);

            $agencyData->debt_limit = $data['debt_limit'];

            if ($agencyData->debt_limit > $agencyData->agency->customer_debt_limit) {
                $agencyData->debt_limit = $agencyData->agency->customer_debt_limit; 
            }

            if ($this->Customers->save($customer)) {
                $agenciesCustomersTable->save($agencyData);
                $this->Flash->success(__('Les informations du client ont été mises à jour.'));
                return $this->redirect(['action' => 'restricted']);
            }
            $this->Flash->error(__('Impossible de mettre à jour le client.'));
        }
        
        $this->set(compact('customer', 'agencyData'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Customer id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $customer = $this->Customers->get($id);
        if ($this->Customers->delete($customer)) {
            $this->Flash->success(__('The customer has been deleted.'));
        } else {
            $this->Flash->error(__('The customer could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function debts($uuid = null)
    {
        $user = $this->request->getAttribute('identity')->getOriginalData();
        $query = $this->Customers->find();

        // --- Même logique de filtrage (Siège vs Agence) ---
        if ($user->agency_id !== null) {
            $sourceField = 'AgenciesCustomers.amount_due';
            $query->innerJoinWith('AgenciesCustomers', fn($q) => $q->where([
                'AgenciesCustomers.agency_id' => $user->agency_id,
                'AgenciesCustomers.amount_due >' => 0
            ]));
        } else {
            $sourceField = 'Customers.amount_due';
            $query->where(['Customers.company_id' => $user->company_id, 'Customers.amount_due >' => 0]);
        }

        // --- Stats ---
        $statsQuery = clone $query;
        $stats = $statsQuery->select([
            'total_debt' => $query->func()->sum($sourceField),
            'count' => $query->func()->count('*')
        ])->first();
        $stats->avg_debt = ($stats->count > 0) ? round($stats->total_debt / $stats->count, 2) : 0;

        // --- Liste des clients ---
        $customers = $this->paginate($query->select($this->Customers)->select(['current_debt' => $sourceField]));

        // --- Détails du client sélectionné ---
        $selectedCustomer = null;
        if ($uuid) {
            $selectedCustomer = $this->Customers->findByUuid($uuid)
                ->contain(['Orders' => function($q) {
                    return $q->where([
                        'Orders.amount_due >' => 0,
                        'Orders.status >=' => 3
                        ])->orderBy(['Orders.created' => 'DESC']);
                }])
                // RÉPÉTER LA LOGIQUE DE SÉLECTION ICI :
                ->select($this->Customers);

            if ($user->agency_id !== null) {
                $selectedCustomer->innerJoinWith('AgenciesCustomers', fn($q) => $q->where([
                    'AgenciesCustomers.agency_id' => $user->agency_id
                ]))
                ->select(['current_debt' => 'AgenciesCustomers.amount_due']);
            } else {
                $selectedCustomer->select(['current_debt' => 'Customers.amount_due']);
            }

            $selectedCustomer = $selectedCustomer->first();
        }

        $paymentMethods = $this->fetchTable('PaymentMethods')
                                ->find('list', limit: 200)->all();
        $this->set(compact('customers', 'stats', 'selectedCustomer', 'paymentMethods'));
    }

    /**
     * Liste mobile des clients débiteurs
     */
    public function debtors()
    {
        $user = $this->getRequest()->getSession()->read('Auth');
        $currentAgencyId = $user['current_agency_id'] ?? $user['agency_id'];
        $currentCompanyId = $user['current_company_id'] ?? $user['company_id'];
        
        // Détermination du rôle (Ex: superadmin, dga, dg ont accès à tout)
        $isMultiAgencyUser = in_array($user['role'] ?? '', ['owner']);

        // Récupération des filtres de recherche
        $search = $this->getRequest()->getQuery('search');
        $selectedAgencyId = $this->getRequest()->getQuery('agency_id');

        // On part de la table de liaison Agences-Clients pour cibler les dettes locales
        $agenciesCustomersTable = $this->fetchTable('AgenciesCustomers');
        
        $query = $agenciesCustomersTable->find()
            ->contain(['Customers', 'Agencies'])
            ->where([
                'Agencies.company_id' => $currentCompanyId,
                'AgenciesCustomers.amount_due >' => 0, // Uniquement les débiteurs
                'AgenciesCustomers.deleted_at IS' => null
            ]);

        // Filtrage strict selon les droits d'accès
        if (!$isMultiAgencyUser) {
            // Utilisateur restreint à son agence actuelle
            $query->where(['AgenciesCustomers.agency_id' => $currentAgencyId]);
        } elseif (!empty($selectedAgencyId)) {
            // Administrateur ayant choisi une agence spécifique
            $query->where(['AgenciesCustomers.agency_id' => $selectedAgencyId]);
        }

        // Recherche textuelle mobile (Nom, Prénom, Téléphone)
        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Customers.first_name LIKE' => '%' . $search . '%',
                    'Customers.last_name LIKE' => '%' . $search . '%',
                    'Customers.phone LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        // Tri par dette la plus urgente/élevée
        $debtors = $query->orderBy(['AgenciesCustomers.amount_due' => 'DESC'])->all();

        // Si l'utilisateur est multi-agence, on charge la liste pour le menu déroulant
        $agencies = [];
        if ($isMultiAgencyUser) {
            $agencies = $this->fetchTable('Agencies')->find('list', ['keyField' => 'id', 'valueField' => 'name'])
                ->where(['company_id' => $currentCompanyId, 'deleted_at IS' => null]);
        }

        $this->set(compact('debtors', 'agencies', 'isMultiAgencyUser', 'search', 'selectedAgencyId'));
    }

    /**
     * Importation des clients via Excel et génération automatique
     * des dettes initiales sous forme de commandes d'initialisation.
     * Colonnes : A: Prénom, B: Nom, C: Téléphone, D: Montant Dû, E: Adresse
     */
    public function importExcel()
    {
        $identity = $this->request->getAttribute('identity');
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;
        $currentUserId = $identity ? $identity->get('id') : null;

        // 1. Récupération des agences avec arguments nommés (PHP 8+)
        $query = $this->Customers->Agencies->find('list', keyField: 'id', valueField: 'name');

        $conditions = ['Agencies.company_id' => $companyId];
        if ($userAgencyId) {
            $conditions['Agencies.id'] = $userAgencyId;
        }
        
        $agencies = $query->where($conditions)->toArray();

        if ($this->request->is('post')) {
            $targetAgencyId = $this->request->getData('target_agency_id');

            $file = $this->request->getData('upload_file');

            if (!$targetAgencyId || empty($file->getClientFilename())) {
                $this->Flash->error(__('Veuillez sélectionner une agence et un fichier.'));
                return $this->redirect($this->referer());
            }

            $connection = ConnectionManager::get('default');
            
            try {
                $spreadsheet = IOFactory::load($file->getStream()->getMetadata('uri'));
                $rows = $spreadsheet->getActiveSheet()->toArray();
                array_shift($rows); // Ignorer l'entête

                $connection->transactional(function () use ($rows, $targetAgencyId, $companyId, $currentUserId) {
                    // Instanciation de la table des commandes pour l'insertion
                    $ordersTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Orders');

                    foreach ($rows as $row) {
                        // Nom (B) et Téléphone (C) sont les identifiants minimaux
                        if (empty($row[1]) || empty($row[2])) {
                            continue; 
                        }

                        $lastName = strtoupper(trim((string)$row[1]));
                        $phone = trim((string)$row[2]);
                        $amountDue = (float)($row[3] ?? 0);

                        // A. Recherche ou Création du Client (Table 'customers')
                        $customer = $this->Customers->find()
                            ->where(['company_id' => $companyId])
                            ->where(['OR' => [['last_name' => $lastName], ['phone' => $phone]]])
                            ->first();

                        if (!$customer) {
                            $customer = $this->Customers->newEntity([
                                'company_id' => $companyId,
                                'first_name' => $row[0] ?? null,
                                'last_name' => $lastName,
                                'phone' => $phone,
                                'address' => $row[4] ?? null,
                                'discount_enabled' => 1 // Valeur par défaut
                            ]);
                            $this->Customers->saveOrFail($customer);
                        }

                        // B. Gestion de la liaison (Table 'agencies_customers')
                        $agencyCustomer = $this->Customers->AgenciesCustomers->find()
                            ->where([
                                'customer_id' => $customer->id, 
                                'agency_id' => $targetAgencyId
                            ])
                            ->first();

                        if ($agencyCustomer) {
                            // Cumul de la dette existante
                            $agencyCustomer->amount_due = (float)$agencyCustomer->amount_due + $amountDue;
                        } else {
                            // Nouveau rattachement à l'agence
                            $agencyCustomer = $this->Customers->AgenciesCustomers->newEntity([
                                'company_id' => $companyId,
                                'agency_id' => $targetAgencyId,
                                'customer_id' => $customer->id,
                                'amount_due' => $amountDue
                            ]);
                        }
                        $this->Customers->AgenciesCustomers->saveOrFail($agencyCustomer);

                        // C. Ajout immédiat sur la fiche globale du client (Somme de ses agences)
                        $customer->amount_due = (float)$customer->amount_due + $amountDue;
                        $this->Customers->saveOrFail($customer);

                        // D. CRÉATION DE LA COMMANDE COMPTABLE FICTIVE (Si la dette > 0)
                        if ($amountDue > 0) {
                            // Génération d'un numéro de commande unique d'initialisation
                            $orderNumber = 'INIT-' . strtoupper(substr(Text::uuid(), 0, 8)) . '-' . $customer->id;

                            $order = $ordersTable->newEntity([
                                'uuid' => Text::uuid(),
                                'customer_id' => $customer->id,
                                'agency_id' => $targetAgencyId,
                                'company_id' => $companyId,
                                'production_shift_id' => 1, // /!\ Remplacer par un ID valide ou dynamique selon vos règles
                                'order_number' => $orderNumber,
                                'total_discount_value' => 0.00,
                                'total_amount' => $amountDue, // Montant brut égal à la dette d'entrée
                                'amount_due' => $amountDue,   // Montant restant dû
                                // 'net_amount' => $amountDue,   // Montant net consommé
                                'status' => 4,                // 1: Nouveau (ou un statut adapté à vos encours de dette)
                                'created_by' => $currentUserId
                            ]);
                            
                            $ordersTable->saveOrFail($order);
                        }

                        // E. Mise à jour de la dette globale de l'agence (Table 'agencies')
                        if ($amountDue > 0) {
                            $agency = $this->Customers->Agencies->get($targetAgencyId);
                            $agency->debt += $amountDue;
                            $this->Customers->Agencies->saveOrFail($agency);
                        }
                    }
                });

                $this->Flash->success(__('L\'importation a été effectuée avec succès et les commandes de régularisation ont été créées.'));
            } catch (\Exception $e) {
                $this->Flash->error(__('Erreur : ' . $e->getMessage()));
            }

            return $this->redirect(['action' => 'restricted']);
        }

        $this->set(compact('agencies'));
    }
    /**
     * Exporte la liste des clients d'une agence au format Excel
     *
     * @param int|null $agencyId L'ID de l'agence à exporter
     * @return \Cake\Http\Response|null
     */
    public function exportExcel(?int $agencyId = null)
    {
        // 1. Sécurité et récupération du contexte utilisateur
        $session = $this->getRequest()->getSession();
        $user = $session->read('Auth');
        
        if (!$user && $this->request->getAttribute('identity')) {
            $user = $this->request->getAttribute('identity')->getOriginalData()->toArray();
        }

        // Si aucun ID d'agence n'est fourni, on prend l'agence actuelle de l'utilisateur
        if ($agencyId === null) {
            $agencyId = $user['current_agency_id'] ?? $user['agency_id'] ?? null;
        }

        if (!$agencyId) {
            $this->Flash->error(__('Erreur : Impossible de déterminer l\'agence pour l\'export.'));
            return $this->redirect($this->referer());
        }

        // 2. Récupération du nom de l'agence pour personnaliser le fichier
        $agenciesTable = $this->fetchTable('Agencies');
        $agency = $agenciesTable->find()->where(['id' => $agencyId])->first();
        $agencyName = $agency ? $agency->name : 'Agence_' . $agencyId;

        // 3. Extraction des clients de l'agence (Uniquement ceux non supprimés status != 9)
        $customersTable = $this->fetchTable('Customers');
        $customers = $customersTable->find('notDeleted')
            ->innerJoinWith('AgenciesCustomers', function ($q) use ($agencyId) {
                return $q->where([
                    'AgenciesCustomers.agency_id' => $agencyId,
                    'AgenciesCustomers.status !=' => 9 // Filtre les clients supprimés de l'agence
                ]);
            })
            ->select(['Customers.first_name', 'Customers.last_name', 'Customers.phone']) // Extraction ciblée
            ->all();

        if ($customers->isEmpty()) {
            $this->Flash->warning(__('Aucun client trouvé dans cette agence pour l\'export.'));
            return $this->redirect($this->referer());
        }

        // 4. Initialisation du tableur Excel avec PhpSpreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Liste Clients');

        // Styles pour l'en-tête (Optionnel mais professionnel)
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2C3E50'], // Couleur bleu foncé corporate
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];

        // 5. Écriture des en-têtes de colonnes
        $sheet->setCellValue('A1', __('Prénom'));
        $sheet->setCellValue('B1', __('Nom'));
        $sheet->setCellValue('C1', __('Téléphone'));
        
        // Appliquer le style aux en-têtes (Ligne 1, colonnes A à C)
        $sheet->getStyle('A1:C1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(30); // Donne de la hauteur à l'en-tête

        // 6. Remplissage des données des clients
        $row = 2; // On commence à écrire à la deuxième ligne
        foreach ($customers as $customer) {
            $sheet->setCellValue('A' . $row, $customer->first_name ?? '');
            $sheet->setCellValue('B' . $row, $customer->last_name ?? '');
            
            // Forcer le format texte pour le téléphone pour éviter que Excel ne supprime le "0" au début
            $phone = $customer->phone ?? '';
            $sheet->setCellValueExplicit('C' . $row, $phone, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            
            // Style d'alignement pour les données
            $sheet->getStyle('A' . $row . ':B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            
            $row++;
        }

        // Ajustement automatique de la largeur des colonnes par rapport au texte
        foreach (range('A', 'C') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // 7. Configuration de la réponse HTTP pour déclencher le téléchargement du fichier .xlsx
        $writer = new Xlsx($spreadsheet);
        
        // Nettoyer le nom du fichier des caractères spéciaux
        $safeAgencyName = Text::slug($agencyName, '_');
        $fileName = sprintf('clients_%s_%s.xlsx', $safeAgencyName, date('Y-m-d'));

        $response = $this->response->withType('xlsx')
            ->withHeader('Content-Disposition', 'attachment;filename="' . $fileName . '"')
            ->withHeader('Cache-Control', 'max-age=0');

        // Écriture du fichier directement dans le flux de sortie de la réponse CakePHP
        ob_start();
        $writer->save('php://output');
        $stream = ob_get_clean();
        
        return $response->withStringBody($stream);
    }
}
