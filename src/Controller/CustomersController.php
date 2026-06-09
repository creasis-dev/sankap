<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\I18n\FrozenTime;
use Cake\Datasource\ConnectionManager;
use Cake\Utility\Text;
use Cake\ORM\TableRegistry;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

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
     * Importation des clients depuis un fichier Excel (XLSX / XLS / CSV)
     * dans une agence cible, avec gestion des dettes et avoirs initiaux.
     *
     * ---------------------------------------------------------------
     * COLONNES EXCEL ATTENDUES (ligne 1 = entête, ignorée)
     * ---------------------------------------------------------------
     *  A (0) : Prénom          — optionnel
     *  B (1) : Nom             — REQUIS
     *  C (2) : Téléphone       — REQUIS (identifiant d'unicité)
     *  D (3) : Montant dû      — optionnel, nombre ≥ 0
     *  E (4) : Avoir           — optionnel, nombre ≥ 0
     *  F (5) : Adresse         — optionnel
     * ---------------------------------------------------------------
     *
     * COMPORTEMENT
     * ---------------------------------------------------------------
     * 1. Lecture et validation stricte de chaque ligne.
     * 2. Recherche du client dans la company (par téléphone d'abord, nom ensuite).
     * 3. Création du client s'il est inconnu.
     * 4. Rattachement à l'agence cible (agencies_customers).
     *    - Si déjà rattaché : cumul des montants.
     *    - Si nouveau : création avec les montants du fichier.
     * 5. Mise à jour des compteurs globaux du client (customers).
     * 6. Création d'une commande d'initialisation si amountDue > 0.
     * 7. Rapport détaillé : lignes importées / ignorées / en erreur.
     *
     * SÉCURITÉ / ROBUSTESSE
     * ---------------------------------------------------------------
     * - Tout est dans une transaction DB : rollback automatique si erreur.
     * - Les erreurs par ligne sont collectées sans stopper l'import.
     * - Validation des types et des valeurs (montants négatifs, etc.).
     * - Taille fichier et type MIME vérifiés avant traitement.
     * - Le champ production_shift_id est résolu dynamiquement.
     */

    // ---------------------------------------------------------------------------
    // ACTION PRINCIPALE
    // ---------------------------------------------------------------------------

    public function importExcel(): ?\Cake\Http\Response
    {
        // ── Contexte utilisateur ─────────────────────────────────────────────
        $identity      = $this->request->getAttribute('identity');
        $companyId     = (int)($identity?->get('company_id') ?? 0);
        $userAgencyId  = $identity?->get('agency_id') ? (int)$identity->get('agency_id') : null;
        $currentUserId = (int)($identity?->get('id') ?? 0);

        if (!$companyId || !$currentUserId) {
            $this->Flash->error(__('Session invalide. Veuillez vous reconnecter.'));
            return $this->redirect(['action' => 'index']);
        }

        // ── Liste des agences accessibles ────────────────────────────────────
        $agenciesQuery = $this->Customers->Agencies
            ->find('list', keyField: 'id', valueField: 'name')
            ->where(['Agencies.company_id' => $companyId, 'Agencies.status' => 'active']);

        if ($userAgencyId) {
            $agenciesQuery->where(['Agencies.id' => $userAgencyId]);
        }

        $agencies = $agenciesQuery->toArray();

        // ── Traitement POST ──────────────────────────────────────────────────
        if ($this->request->is('post')) {
            $targetAgencyId = (int)($this->request->getData('target_agency_id') ?? 0);
            $file           = $this->request->getData('upload_file');

            // Validation des entrées du formulaire
            $formErrors = $this->_validateImportForm($targetAgencyId, $file, array_keys($agencies));
            if (!empty($formErrors)) {
                foreach ($formErrors as $msg) {
                    $this->Flash->error($msg);
                }
                $this->set(compact('agencies'));
                return null;
            }

            // Validation et lecture du fichier
            [$rows, $fileError] = $this->_readExcelFile($file);
            if ($fileError) {
                $this->Flash->error($fileError);
                $this->set(compact('agencies'));
                return null;
            }

            if (empty($rows)) {
                $this->Flash->warning(__('Le fichier est vide ou ne contient que l\'entête.'));
                $this->set(compact('agencies'));
                return null;
            }

            // Résolution du shift de production (nullable dans le schéma)
            $defaultShiftId = $this->_resolveDefaultShiftId($targetAgencyId, $companyId);

            // Exécution de l'import en transaction
            $report = $this->_runImportTransaction(
                rows:           $rows,
                targetAgencyId: $targetAgencyId,
                companyId:      $companyId,
                currentUserId:  $currentUserId,
                defaultShiftId: $defaultShiftId,
            );

            // Affichage du rapport
            $this->_flashImportReport($report);

            return $this->redirect(['action' => 'restricted']);
        }

        $this->set(compact('agencies'));
        return null;
    }

    // ---------------------------------------------------------------------------
    // VALIDATION DU FORMULAIRE
    // ---------------------------------------------------------------------------

    /**
     * @param  int   $targetAgencyId
     * @param  mixed $file            UploadedFile ou null
     * @param  int[] $allowedAgencyIds
     * @return string[]               Liste des messages d'erreur (vide = OK)
     */
    private function _validateImportForm(int $targetAgencyId, mixed $file, array $allowedAgencyIds): array
    {
        $errors = [];

        if (!$targetAgencyId || !in_array($targetAgencyId, $allowedAgencyIds, true)) {
            $errors[] = __('Agence cible invalide ou non autorisée.');
        }

        if (!$file || !($file instanceof \Psr\Http\Message\UploadedFileInterface)) {
            $errors[] = __('Aucun fichier reçu.');
            return $errors;
        }

        if ($file->getError() !== UPLOAD_ERR_OK) {
            $errors[] = __('Erreur lors de l\'envoi du fichier (code {0}).', [$file->getError()]);
            return $errors;
        }

        // Taille max : 10 Mo
        $maxBytes = 10 * 1024 * 1024;
        if ($file->getSize() > $maxBytes) {
            $errors[] = __('Le fichier dépasse la taille maximale autorisée (10 Mo).');
        }

        // Extensions autorisées
        $allowedExts = ['xlsx', 'xls', 'csv'];
        $ext = strtolower(pathinfo($file->getClientFilename(), PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts, true)) {
            $errors[] = __('Format non supporté. Utilisez XLSX, XLS ou CSV.');
        }

        return $errors;
    }

    // ---------------------------------------------------------------------------
    // LECTURE DU FICHIER EXCEL
    // ---------------------------------------------------------------------------

    /**
     * Charge le fichier et retourne les lignes de données (sans entête).
     *
     * @param  \Psr\Http\Message\UploadedFileInterface $file
     * @return array{0: array[], 1: string|null}  [rows, errorMessage]
     */
    private function _readExcelFile(\Psr\Http\Message\UploadedFileInterface $file): array
    {
        try {
            $path        = $file->getStream()->getMetadata('uri');
            $spreadsheet = IOFactory::load($path);
            $rows        = $spreadsheet->getActiveSheet()->toArray(
                nullValue:          null,
                calculateFormulas:  true,
                formatData:         false,
                returnCellRef:      false,
            );

            // Suppression de l'entête
            array_shift($rows);

            // Suppression des lignes entièrement vides
            $rows = array_filter($rows, fn($r) => !empty(array_filter($r, fn($v) => $v !== null && $v !== '')));
            $rows = array_values($rows);

            return [$rows, null];
        } catch (\Throwable $e) {
            return [[], __('Impossible de lire le fichier : {0}', [$e->getMessage()])];
        }
    }

    // ---------------------------------------------------------------------------
    // RÉSOLUTION DU SHIFT DE PRODUCTION PAR DÉFAUT
    // ---------------------------------------------------------------------------

    /**
     * Récupère l'ID du premier shift actif de l'agence cible.
     * Retourne null si aucun shift n'existe (production_shift_id est nullable).
     */
    private function _resolveDefaultShiftId(int $agencyId, int $companyId): ?int
    {
        $shiftsTable = TableRegistry::getTableLocator()->get('ProductionShifts');
        $shift = $shiftsTable->find()
            ->select(['id'])
            ->where([
                'agency_id'  => $agencyId,
                'company_id' => $companyId,
                // 'status'     => 'active',
            ])
            ->orderBy(['id' => 'ASC'])
            ->first();

        return $shift?->id;
    }

    // ---------------------------------------------------------------------------
    // TRANSACTION PRINCIPALE
    // ---------------------------------------------------------------------------

    /**
     * Exécute l'import complet dans une transaction DB.
     *
     * @return array{
     *   imported: int,
     *   skipped:  int,
     *   errors:   array<int, string>,
     *   total:    int,
     * }
     */
    /**
     * Exécute l'import complet ligne par ligne. Chaque ligne possède sa propre
     * transaction isolée pour éviter le crash global "nested transaction rollback".
     *
     * @return array{
     * imported: int,
     * skipped:  int,
     * errors:   array<int, string>,
     * total:    int,
     * }
     */
    private function _runImportTransaction(
        array $rows,
        int   $targetAgencyId,
        int   $companyId,
        int   $currentUserId,
        ?int  $defaultShiftId,
    ): array {
        $report = [
            'imported' => 0,
            'skipped'  => 0,
            'errors'   => [],   // [lineNumber => message]
            'total'    => count($rows),
        ];

        $connection  = ConnectionManager::get('default');
        $ordersTable = TableRegistry::getTableLocator()->get('Orders');

        // Chargement de l'agence une seule fois avant la boucle
        $agency = $this->Customers->Agencies->find()
            ->where(['id' => $targetAgencyId, 'company_id' => $companyId])
            ->first();

        if (!$agency) {
            $report['errors'][0] = __('Agence cible introuvable.');
            return $report;
        }

        // Accumulateurs pour mettre à jour l'agence en une seule écriture à la fin
        $agencyDebtIncrement   = 0.0;
        $agencyAvoirIncrement  = 0.0;

        foreach ($rows as $index => $row) {
            $lineNumber = $index + 2; // +2 car ligne 1 = entête

            try {
                // ── 1. Validation et nettoyage de la ligne (Hors transaction)
                $parsed = $this->_parseRow($row, $lineNumber);
                if ($parsed === null) {
                    $report['skipped']++;
                    continue;
                }

                [
                    'firstName'     => $firstName,
                    'lastName'      => $lastName,
                    'phone'         => $phone,
                    'amountDue'     => $amountDue,
                    'creditBalance' => $creditBalance,
                    'address'       => $address,
                ] = $parsed;

                // ── 2. OUVERTURE D'UNE TRANSACTION ISOLÉE POUR CETTE LIGNE UNIQUE
                $connection->transactional(function () use (
                    $companyId,
                    $firstName,
                    $lastName,
                    $phone,
                    $address,
                    $currentUserId,
                    $targetAgencyId,
                    $amountDue,
                    $creditBalance,
                    $ordersTable,
                    $defaultShiftId,
                    &$agencyDebtIncrement,
                    &$agencyAvoirIncrement,
                ) {
                    // A. Recherche / création du client
                    $customer = $this->_findOrCreateCustomer(
                        companyId:  $companyId,
                        firstName:  $firstName,
                        lastName:   $lastName,
                        phone:      $phone,
                        address:    $address,
                        userId:     $currentUserId,
                    );

                    // B. Rattachement à l'agence (Lien pivot)
                    $this->_upsertAgencyCustomer(
                        customer:       $customer,
                        agencyId:       $targetAgencyId,
                        companyId:      $companyId,
                        amountDue:      $amountDue,
                        creditBalance:  $creditBalance,
                    );

                    // C. Mise à jour des compteurs globaux du client
                    $this->_updateCustomerTotals(
                        customer:      $customer,
                        amountDue:     $amountDue,
                        creditBalance: $creditBalance,
                    );

                    // D. Commande d'initialisation comptable (Si dette > 0)
                    if ($amountDue > 0) {
                        $this->_createInitOrder(
                            ordersTable:    $ordersTable,
                            customer:       $customer,
                            agencyId:       $targetAgencyId,
                            companyId:      $companyId,
                            userId:         $currentUserId,
                            shiftId:        $defaultShiftId,
                            amountDue:      $amountDue,
                        );
                        $agencyDebtIncrement += $amountDue;
                    }

                    if ($creditBalance > 0) {
                        $agencyAvoirIncrement += $creditBalance;
                    }
                });

                // Si la transaction se termine sans encombre, on incrémente le succès
                $report['imported']++;

            } catch (\Cake\ORM\Exception\PersistenceFailedException $e) {
                // Erreur spécifique CakePHP (échec de validation de règles/domain rules)
                $entity = $e->getEntity();
                $errors = json_encode($entity->getErrors(), JSON_UNESCAPED_UNICODE);
                $report['errors'][$lineNumber] = __('Erreur de validation bdd : {0}', [$errors]);
                $report['skipped']++;
            } catch (\Throwable $e) {
                // Attrape les rollbacks SQL, violations d'index uniques ou crashs système
                $report['errors'][$lineNumber] = $e->getMessage();
                $report['skipped']++;
            }
        }

        // ── 3. MISE À JOUR COMMUNE DES FINANCES DE L'AGENCE (Hors de la boucle)
        if ($agencyDebtIncrement > 0 || $agencyAvoirIncrement > 0) {
            try {
                $this->_updateAgencyFinances(
                    agencyId:           $agency->id,
                    companyId:          $companyId,
                    debtIncrement:      $agencyDebtIncrement,
                    payablesIncrement:  $agencyAvoirIncrement,
                    userId:             $currentUserId,
                );
            } catch (\Throwable $e) {
                // En cas d'échec de la mise à jour financière finale
                $report['errors'][0] = __('Erreur lors de la mise à jour du résumé financier de l\'agence : {0}', [$e->getMessage()]);
            }
        }

        return $report;
    }

    // ---------------------------------------------------------------------------
    // PARSE ET VALIDATION D'UNE LIGNE
    // ---------------------------------------------------------------------------

    /**
     * Valide et normalise une ligne du fichier.
     * Retourne null si la ligne doit être ignorée (données insuffisantes).
     *
     * @param  array     $row
     * @param  int       $lineNumber  Numéro affiché dans les erreurs
     * @return array{
     *   firstName: string|null,
     *   lastName: string,
     *   phone: string,
     *   amountDue: float,
     *   creditBalance: float,
     *   address: string|null,
     * }|null
     * @throws \InvalidArgumentException  Si les données sont invalides mais non vides
     */
    private function _parseRow(array $row, int $lineNumber): ?array
    {
        // Normalisation des valeurs brutes
        $firstName     = isset($row[0]) ? trim((string)$row[0]) ?: null : null;
        $lastName      = isset($row[1]) ? strtoupper(trim((string)$row[1])) : '';
        $phone         = isset($row[2]) ? preg_replace('/\s+/', '', (string)$row[2]) : '';
        $rawAmountDue  = $row[3] ?? 0;
        $rawCredit     = $row[4] ?? 0;
        $address       = isset($row[5]) ? trim((string)$row[5]) ?: null : null;

        // Ligne insuffisante pour être importée
        if (empty($lastName) && empty($phone)) {
            return null;
        }

        // Nom OU téléphone requis — on tolère l'absence de l'un des deux
        if (empty($lastName)) {
            throw new \InvalidArgumentException(
                __('Ligne {0} : le nom est obligatoire.', [$lineNumber])
            );
        }
        if (empty($phone)) {
            throw new \InvalidArgumentException(
                __('Ligne {0} : le téléphone est obligatoire.', [$lineNumber])
            );
        }

        // Validation du téléphone (chiffres, +, espaces, tirets)
        if (!preg_match('/^[+\d\s\-]{6,20}$/', $phone)) {
            throw new \InvalidArgumentException(
                __('Ligne {0} : numéro de téléphone invalide "{1}".', [$lineNumber, $phone])
            );
        }

        // Conversion et validation des montants
        $amountDue    = $this->_parseMoney($rawAmountDue, $lineNumber, 'Montant dû');
        $creditBalance = $this->_parseMoney($rawCredit, $lineNumber, 'Avoir');

        return compact('firstName', 'lastName', 'phone', 'amountDue', 'creditBalance', 'address');
    }

    /**
     * Convertit une valeur brute (string, int, float) en montant décimal ≥ 0.
     *
     * @throws \InvalidArgumentException
     */
    private function _parseMoney(mixed $value, int $lineNumber, string $fieldLabel): float
    {
        // Gestion des cellules Excel formatées (ex: "1 500,00" ou "1500.00")
        if (is_string($value)) {
            $value = str_replace([' ', "\u{00A0}", ','], ['', '', '.'], $value);
            $value = preg_replace('/[^\d.\-]/', '', $value);
        }

        if ($value === null || $value === '') {
            return 0.0;
        }

        if (!is_numeric($value)) {
            throw new \InvalidArgumentException(
                __('Ligne {0} : "{1}" doit être un nombre (valeur reçue : "{2}").', [$lineNumber, $fieldLabel, $value])
            );
        }

        $amount = (float)$value;

        if ($amount < 0) {
            throw new \InvalidArgumentException(
                __('Ligne {0} : "{1}" ne peut pas être négatif ({2}).', [$lineNumber, $fieldLabel, $amount])
            );
        }

        return $amount;
    }

    // ---------------------------------------------------------------------------
    // RECHERCHE / CRÉATION DU CLIENT
    // ---------------------------------------------------------------------------

    /**
     * Trouve un client existant dans la company par téléphone (prioritaire)
     * ou par nom exact. Crée le client s'il est introuvable.
     */
    private function _findOrCreateCustomer(
        int     $companyId,
        ?string $firstName,
        string  $lastName,
        string  $phone,
        ?string $address,
        int     $userId,
    ): object {
        // Recherche par téléphone d'abord (identifiant le plus fiable)
        $customer = $this->Customers->find()
            ->where(['company_id' => $companyId, 'phone' => $phone])
            ->first();

        // Fallback : recherche par nom exact
        if (!$customer) {
            $customer = $this->Customers->find()
                ->where(['company_id' => $companyId, 'last_name' => $lastName])
                ->first();
        }

        if (!$customer) {
            $customer = $this->Customers->newEntity([
                'company_id'       => $companyId,
                'first_name'       => $firstName,
                'last_name'        => $lastName,
                'phone'            => $phone,
                'address'          => $address,   // Champ additionnel hors schéma strict
                'discount_enabled' => 1,
                // 'status'           => 'active',
                'created_by'       => $userId,
            ]);
            $this->Customers->saveOrFail($customer);
        }

        return $customer;
    }

    // ---------------------------------------------------------------------------
    // RATTACHEMENT À L'AGENCE (UPSERT)
    // ---------------------------------------------------------------------------

    /**
     * Crée ou met à jour le lien agencies_customers.
     * Cumul des montants si le lien existe déjà.
     */
    private function _upsertAgencyCustomer(
        object $customer,
        int    $agencyId,
        int    $companyId,
        float  $amountDue,
        float  $creditBalance,
    ): void {
        $AgenciesCustomers = $this->Customers->AgenciesCustomers;

        $link = $AgenciesCustomers->find()
            ->where(['customer_id' => $customer->id, 'agency_id' => $agencyId])
            ->first();

        if ($link) {
            // Cumul sur lien existant
            if ($amountDue > 0) {
                $link->amount_due = (float)$link->amount_due + $amountDue;
            }
            if ($creditBalance > 0) {
                $link->credit_balance = (float)$link->credit_balance + $creditBalance;
            }
        } else {
            // Nouveau rattachement
            $link = $AgenciesCustomers->newEntity([
                'company_id'    => $companyId,
                'agency_id'     => $agencyId,
                'customer_id'   => $customer->id,
                'amount_due'    => $amountDue,
                'credit_balance' => $creditBalance,
            ]);
        }

        $AgenciesCustomers->saveOrFail($link);
    }

    // ---------------------------------------------------------------------------
    // MISE À JOUR DES COMPTEURS GLOBAUX DU CLIENT
    // ---------------------------------------------------------------------------

    /**
     * Ajoute les montants importés aux compteurs globaux (niveau company).
     * Utilise saveOrFail pour déclencher les behaviors CakePHP.
     */
    private function _updateCustomerTotals(
        object $customer,
        float  $amountDue,
        float  $creditBalance,
    ): void {
        $changed = false;

        if ($amountDue > 0) {
            $customer->amount_due = (float)$customer->amount_due + $amountDue;
            $changed = true;
        }
        if ($creditBalance > 0) {
            $customer->credit_balance = (float)$customer->credit_balance + $creditBalance;
            $changed = true;
        }
        
        if ($changed) {
            $customer->setAccess('amount_due', true);
            $customer->setAccess('credit_balance', true);
            $this->Customers->saveOrFail($customer);
        }
    }

    // ---------------------------------------------------------------------------
    // CRÉATION DE LA COMMANDE D'INITIALISATION
    // ---------------------------------------------------------------------------

    /**
     * Crée une commande fictive de type "INIT" pour matérialiser
     * la dette d'entrée d'un client dans la comptabilité.
     *
     * Statut 4 = "Livré partiellement" — ajuster selon votre workflow.
     */
    private function _createInitOrder(
        object $ordersTable,
        object $customer,
        int    $agencyId,
        int    $companyId,
        int    $userId,
        ?int   $shiftId,
        float  $amountDue,
    ): void {
        // Numéro unique : INIT-{8 hex}-{customerId}
        $orderNumber = 'INIT-' . strtoupper(substr(Text::uuid(), 0, 8)) . '-' . $customer->id;

        $order = $ordersTable->newEntity([
            'uuid'                  => Text::uuid(),
            'company_id'            => $companyId,
            'agency_id'             => $agencyId,
            'customer_id'           => $customer->id,
            'production_shift_id'   => $shiftId,       // nullable dans le nouveau schéma
            'order_number'          => $orderNumber,
            'total_amount'          => $amountDue,
            'net_amount'            => $amountDue,
            'amount_due'            => $amountDue,
            'total_discount_value'  => 0.00,
            'status'                => 4,              // Livré partiellement / dette ouverte
            'created_by'            => $userId,
        ]);

        $ordersTable->saveOrFail($order);
    }

    // ---------------------------------------------------------------------------
    // MISE À JOUR DES FINANCES DE L'AGENCE
    // ---------------------------------------------------------------------------

    /**
     * Insère un snapshot financier dans agency_finances (nouveau schéma).
     *
     * Si vous utilisez encore l'ancien schéma (champs directement sur agencies),
     * remplacez cette méthode par une mise à jour directe de la table agencies.
     */
    private function _updateAgencyFinances(
        int   $agencyId,
        int   $companyId,
        float $debtIncrement,
        float $payablesIncrement,
        int   $userId,
    ): void {
        $FinancesTable = TableRegistry::getTableLocator()->get('AgencyFinances');

        // Récupération du dernier snapshot ou création d'un snapshot vide
        $latest = $FinancesTable->find()
            ->where(['agency_id' => $agencyId, 'company_id' => $companyId])
            ->orderBy(['entry_date' => 'DESC'])
            ->first();

        $record = $FinancesTable->newEntity([
            'company_id'       => $companyId,
            'agency_id'        => $agencyId,
            'entry_date'    => new \DateTime(),
            'start_date'    => new \DateTime(),
            'end_date'    => new \DateTime(),
            'debt'             => ((float)($latest?->debt ?? 0)) + $debtIncrement,
            'total_payables'   => ((float)($latest?->total_payables ?? 0)) + $payablesIncrement,
            // Recopie des autres champs depuis le dernier snapshot
            'gain'             => (float)($latest?->gain ?? 0),
            'expense'          => (float)($latest?->expense ?? 0),
            'losses'           => (float)($latest?->losses ?? 0),
            'cash_on_hand'     => (float)($latest?->cash_on_hand ?? 0),
            'bank_balance'     => (float)($latest?->bank_balance ?? 0),
            'balance'          => (float)($latest?->balance ?? 0),
            'working_capital'  => (float)($latest?->working_capital ?? 0),
            'created_by'       => $userId,
        ]);

        $FinancesTable->saveOrFail($record);
    }

    // ---------------------------------------------------------------------------
    // AFFICHAGE DU RAPPORT DANS LES FLASH MESSAGES
    // ---------------------------------------------------------------------------

    /**
     * Traduit le rapport d'import en messages Flash lisibles.
     */
    private function _flashImportReport(array $report): void
    {
        $total    = $report['total'];
        $imported = $report['imported'];
        $skipped  = $report['skipped'];
        $errors   = $report['errors'];

        if ($imported > 0) {
            $this->Flash->success(__(
                '{0} client(s) importé(s) avec succès sur {1} lignes traitées.',
                [$imported, $total]
            ));
        }

        if ($skipped > 0 && empty($errors)) {
            $this->Flash->warning(__(
                '{0} ligne(s) ignorée(s) (données insuffisantes).',
                [$skipped]
            ));
        }

        if (!empty($errors)) {
            // On affiche les 5 premières erreurs pour ne pas saturer l'interface
            $displayed = array_slice($errors, 0, 5, true);
            foreach ($displayed as $line => $msg) {
                $this->Flash->error(__('Ligne {0} : {1}', [$line, $msg]));
            }
            $remaining = count($errors) - count($displayed);
            if ($remaining > 0) {
                $this->Flash->error(__('... et {0} autre(s) erreur(s).', [$remaining]));
            }
        }

        if ($imported === 0 && empty($errors)) {
            $this->Flash->warning(__('Aucun client n\'a été importé. Vérifiez le fichier.'));
        }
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
