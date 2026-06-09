<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\I18n\FrozenTime;
use Cake\I18n\DateTime;
use Cake\Datasource\ConnectionManager;
use Cake\Http\Exception\ForbiddenException;

/**
 * Orders Controller
 *
 * @property \App\Model\Table\OrdersTable $Orders
 */
class OrdersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $identity = $this->request->getAttribute('identity')->getOriginalData();

        if ($identity->agency_id != null) {
            return $this->redirect(['action' => 'restricted']);
        }

        $companyId = $this->request->getSession()->read('Config.company_id');

        // 1. Initialisation de la requête principale pour la liste
        $query = $this->Orders->find()
            ->contain(['Customers', 'Agencies'])
            ->where(['Orders.company_id' => $companyId]);

        // 2. Calcul du CA Mensuel (Correction func())
        $caQuery = $this->Orders->find();
        $caMensuel = $caQuery->select([
                'sum' => $caQuery->func()->sum('net_amount')
            ])
            ->where([
                'company_id' => $companyId, 
                'MONTH(Orders.created)' => date('m'),
                'YEAR(Orders.created)' => date('Y')
            ])
            ->first();

        // toutes les commandes sauf celles annulee
        $caTotal = $caQuery->select([
                'sum' => $caQuery->func()->sum('net_amount')
            ])
            ->where([
                'company_id' => $companyId, 
                'status >= ' => 4, 
                'status < ' => 9
            ])
            ->first();
        // 3. Calcul de la Dette Totale (Correction func())
        $acTable = $this->fetchTable('AgenciesCustomers');
        $detteQuery = $acTable->find();
        $detteTotale = $detteQuery->select([
                'sum' => $detteQuery->func()->sum('amount_due')
            ])
            ->where(['company_id' => $companyId])
            ->first();

        // 4. Calcul de la Top Agence (Correction func())
        $agenciesTable = $this->fetchTable('Agencies');
        $topQuery = $agenciesTable->find();
        $topAgence = $topQuery->select([
                'Agencies.name',
                'total' => $topQuery->func()->sum('Orders.net_amount')
            ])
            ->innerJoinWith('Orders')
            ->where(['Agencies.company_id' => $companyId])
            ->groupBy(['Agencies.id', 'Agencies.name'])
            ->orderByDesc('total')
            ->first();

        // On prépare le tableau de stats pour la vue
        $stats = [
            'ca_mensuel' => $caMensuel->sum ?? 0,
            'dette_totale' => $detteTotale->sum ?? 0,
            'ca_delivered' => $caTotal -> sum ?? 0,
            'top_agence' => $topAgence
        ];

        $orders = $this->paginate($query, ['order' => ['created' => 'DESC']]);
        $this->set(compact('orders', 'stats'));
    }

    //la methode d'ajout pour le patron
    public function add()
    {
        $order = $this->Orders->newEmptyEntity();
        $companyId = $this->request->getSession()->read('Config.company_id');

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $agencyId = $data['agency_id'];
            $customerId = $data['customer_id'];

            // --- LOGIQUE DE LIAISON AUTOMATIQUE ---
            if (!empty($customerId) && !empty($agencyId)) {
                $pivotTable = $this->fetchTable('AgenciesCustomers');
                
                // On vérifie si la liaison existe déjà
                $exists = $pivotTable->exists([
                    'agency_id' => $agencyId, 
                    'customer_id' => $customerId
                ]);

                if (!$exists) {
                    $newLink = $pivotTable->newEntity([
                        'agency_id' => $agencyId,
                        'customer_id' => $customerId,
                        'company_id' => $companyId,
                        'amount_due' => 0,
                        'total_amount' => 0
                    ]);
                    $pivotTable->save($newLink);
                }
            }

            $order = $this->Orders->patchEntity($order, $data, ['associated' => ['OrderItems']]);
            $order->company_id = $companyId;
            $order->status = 3;
            $order->uuid = \Cake\Utility\Text::uuid();
            $order->created_by = $this->request->getAttribute('identity')->getOriginalData()->get('id');


            // debug($order);
            // exit;

            if ($this->Orders->save($order)) {

                $this->Flash->success(__('Vente enregistrée et client lié à l\'agence.'));
                return $this->redirect(['action' => 'view', $order->uuid]);
            }
            $this->Flash->error(__('Erreur lors de l\'enregistrement.'));
        }

        // On récupère TOUS les clients de l'entreprise
        $customers = $this->Orders->Customers->find('list')->where(['company_id' => $companyId])->orderBy(['last_name' => 'ASC'])->all();

        $agencies = $this->Orders->Agencies->find('list')->where(['company_id' => $companyId])->all();
        $this->set(compact('order', 'agencies', 'customers'));
    }

    /**
     * Liste des commandes à régler / solder
     * Spécifications : status >= 3 ET status < 5 ET amount_due > 0
     */
    public function pendingOrders()
    {
        $session = $this->getRequest()->getSession();
        $user = $session->read('Auth');
        
        // Sécurité fallback pour les sessions d'authentification CakePHP
        if (!$user && $this->request->getAttribute('identity')) {
            $user = $this->request->getAttribute('identity')->getOriginalData()->toArray();
        }

        $currentAgencyId = $user['current_agency_id'] ?? $user['agency_id'] ?? null;
        $currentCompanyId = $user['current_company_id'] ?? $user['company_id'] ?? null;
        
        $isMultiAgencyUser = in_array($user['role'] ?? '', ['owner', 'admin', 'superadmin']);

        $search = $this->getRequest()->getQuery('search');
        $selectedAgencyId = $this->getRequest()->getQuery('agency_id');

        $ordersTable = $this->fetchTable('Orders');
        
        // Application des filtres stricts demandés
        $query = $ordersTable->find()
            ->contain(['Customers', 'Agencies'])
            ->where([
                'Orders.company_id' => $currentCompanyId,
                'Orders.amount_due >' => 0,
                'Orders.status >=' => 3,
                'Orders.status <' => 5,
            ]);

        // Restriction d'agence selon le rôle
        if (!$isMultiAgencyUser) {
            $query->where(['Orders.agency_id' => $currentAgencyId]);
        } elseif (!empty($selectedAgencyId)) {
            $query->where(['Orders.agency_id' => $selectedAgencyId]);
        }

        // Recherche unifiée (Code, Nom, Prénom, Téléphone)
        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Orders.order_number LIKE' => '%' . $search . '%',
                    'Customers.first_name LIKE' => '%' . $search . '%',
                    'Customers.last_name LIKE' => '%' . $search . '%',
                    'Customers.phone LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        // Tri par commande la plus ancienne en souffrance (priorité de recouvrement)
        $pendingOrders = $this->paginate($query->orderBy(['Orders.created' => 'ASC']));

        $agencies = [];
        if ($isMultiAgencyUser) {
            $agencies = $this->fetchTable('Agencies')->find('list', keyField: 'id', valueField: 'name')
                ->where(['company_id' => $currentCompanyId, 'deleted_at IS' => null])
                ->toArray();
        }

        $this->set(compact('pendingOrders', 'agencies', 'isMultiAgencyUser', 'search', 'selectedAgencyId'));
    }

    /**
     * Action AJAX pour récupérer les données liées à une agence
     */
    public function getAgencyData(int $agencyId)
    {
        $this->request->allowMethod(['get']);
        $companyId = $this->request->getSession()->read('Config.company_id');

        // 1. Récupérer les Shifts actifs de l'agence
        $shifts = $this->fetchTable('ProductionShifts')->find('list')
            ->where(['agency_id' => $agencyId])
            ->toArray();

        // 2. Récupérer les Produits avec stock dans cette agence
        $products = $this->fetchTable('AgenciesProducts')->find()
            ->select([
                'id' => 'Products.id', 
                'name' => 'Products.name', 
                'price' => 'AgenciesProducts.price',
                'weight' => 'AgenciesProducts.mass_grams',
                'discount' => 'AgenciesProducts.discount_value'
            ])
            ->contain(['Products'])
            ->where(['AgenciesProducts.agency_id' => $agencyId])
            ->toArray();

        return $this->response->withType('application/json')
            ->withStringBody(json_encode([
                'shifts' => $shifts,
                'products' => $products
            ]));
    }

    public function view($uuid = null)
    {
        $order = $this->Orders->findByUuid($uuid)->contain([
            'Agencies', 
            'Customers', 
            // 'Users', 
            'ProductionShifts', // Pour savoir quel shift a produit
            'OrderItems' => ['Products'],
             // AJOUT : On récupère les BL et les détails de chaque BL
            'DeliveryNotes' => [
                'sort' => ['DeliveryNotes.delivery_date' => 'DESC'],
                'DeliveryNoteItems'
            ]
        ])->firstOrFail();
        $this->set(compact('order'));
    }

    public function print($uuid = null)
    {
        // On désactive le layout par défaut pour utiliser le layout thermique
        $this->viewBuilder()->setLayout('thermal');
        
        $order = $this->Orders->findByUuid($uuid)->contain([
            'Agencies' => ['Companies'], 
            'Customers', 
            'OrderItems' => ['Products'],
            // 'Users'
        ])->first();
        $order->user = $this->fetchTable('Users')->get($order->created_by);
        $this->set(compact('order'));
    }

    // le point d'entree pour le personnel en agence
    public function restricted()
    {
        $user = $this->request->getAttribute('identity')->getOriginalData();
        $q = $this->request->getQuery('q');
        $agencyFilter = $this->request->getQuery('agency_id');

        // 1. Initialisation de la requête de base
        $query = $this->Orders->find()
            ->contain(['Customers', 'Agencies'])
            ->where(['Orders.status NOT IN' => [0, 9]])
            ->where(['Orders.status IN' => [1, 2]]);

        // 2. Filtre de Recherche (Numéro de commande ou Nom client)
        if (!empty($q)) {
            $query->where([
                'OR' => [
                    'Orders.order_number LIKE' => '%' . $q . '%',
                    'Customers.last_name LIKE' => '%' . $q . '%',
                    'Customers.first_name LIKE' => '%' . $q . '%'
                ]
            ]);
        }

        // 3. Logique d'Agence (Si admin, on peut filtrer, sinon c'est forcé)
        $showAgencySelect = false;
        if ($user->role === 'admin' || empty($user->agency_id)) {
            $showAgencySelect = true;
            $agencies = $this->Orders->Agencies->find('list', ['limit' => 200])->all();
            $this->set(compact('agencies'));
            
            if (!empty($agencyFilter)) {
                $query->where(['Orders.agency_id' => $agencyFilter]);
            }
        } else {
            $query->where(['Orders.agency_id' => $user->agency_id]);
        }

        $orders = $query->orderBy(['Orders.created' => 'DESC'])->all();

        // 4. Calcul des Stats (on garde tes filtres de CA mais on les rend dynamiques)
        $statsConditions = [
            'Orders.company_id' => $user->company_id,
            'Orders.status >= ' => 4,
            'Orders.status < ' => 9
        ];
        
        // On applique le filtre d'agence aux stats aussi pour la cohérence
        if (!$showAgencySelect) {
            $statsConditions['Orders.agency_id'] = $user->agency_id;
        } elseif (!empty($agencyFilter)) {
            $statsConditions['Orders.agency_id'] = $agencyFilter;
        }

        $caMensuel = $this->Orders->find()
            ->select(['sum' => $this->Orders->find()->func()->sum('net_amount')])
            ->where($statsConditions)
            ->where(['MONTH(Orders.created)' => date('m'), 'YEAR(Orders.created)' => date('Y')])
            ->first();

        $caTotal = $this->Orders->find()
            ->select(['sum' => $this->Orders->find()->func()->sum('net_amount')])
            ->where($statsConditions)
            ->first();

        // Dette Totale
        $acTable = $this->fetchTable('AgenciesCustomers');
        $detteQuery = $acTable->find()->where(['company_id' => $user->company_id]);
        if (isset($statsConditions['Orders.agency_id'])) {
            $detteQuery->where(['agency_id' => $statsConditions['Orders.agency_id']]);
        }
        
        $totals = $detteQuery->select(['due' => $detteQuery->func()->sum('amount_due')])->first();

        $stats = [
            'ca_mensuel' => $caMensuel->sum ?? 0,
            'dette_totale' => $totals->due ?? 0,
            'ca_delivered' => $caTotal->sum ?? 0
        ];

        $this->set(compact('orders', 'stats', 'showAgencySelect'));
    }

    // le les commandes livrees pour le personnel en agence
    public function delivered()
    {
        $user = $this->request->getAttribute('identity')->getOriginalData();
        
        // Initialisation de la requête
        $query = $this->Orders->find()
            ->contain(['Customers', 'Agencies'])
            ->where(['Orders.status' => 4]);

        // SI l'utilisateur n'est pas un ADMIN (Patron), on filtre par son agence
        if ($user->role !== 'admin' || $user->role !== 'owner') {
            $query->where(['Orders.agency_id' => $user->agency_id]);
        }

        $query->orderBy(['Orders.created' => 'DESC']);

        $orders = $this->paginate($query);

        $this->set(compact('orders'));
    }

    // ajout de commande pour le personnel en agence
    public function addStaff()
    {
        $this->viewBuilder()->setLayout('pos');
        $order = $this->Orders->newEmptyEntity();
        $user = $this->request->getAttribute('identity')->getOriginalData();
        $user->agency = $this->Orders->Agencies->get($user->agency_id);
        $agencyId = $user->agency_id;

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            try {
                $this->Orders->getConnection()->transactional(function () use ($order, $data, $user, $agencyId) {
                    // 1. Logique Client "Express"
                    $customerId = $data['customer_id'] ?? null;
                    // Création à la volée si nouveau client
                    if ($data['customer_type'] === 'new' && !empty($data['new_customer_name'])) {
                        $customer = $this->Orders->Customers->newEntity([
                            'last_name' => $data['new_customer_name'],
                            'phone' => $data['new_customer_phone'],
                            'company_id' => $user->agency->company_id
                        ]);
                        $this->Orders->Customers->saveOrFail($customer);
                        $customerId = $customer->id;
                    }

                    // 2. Règle : Liaison automatique Agence-Client
                    if ($customerId) {
                        $acTable = $this->fetchTable('AgenciesCustomers');
                        $acTable->findOrCreate(['company_id' => $user->agency->company_id, 'agency_id' => $agencyId, 'customer_id' => $customerId]);
                    }

                    // debug($data);
                    // exit;
                    // 3. Sauvegarde Order + Items (Règles 3 et 4 déjà gérées par beforeSave)
                    $order = $this->Orders->patchEntity($order, $data, ['associated' => ['OrderItems']]);
                    $order->customer_id = $customerId ?: null;
                    $order->agency_id = $agencyId;
                    $order->created_by = $user->id;
                    $order->company_id =  $user->company_id;
                    $order->uuid = \Cake\Utility\Text::uuid(); 
                    $order->status = 2; // acceptee

                    $this->Orders->saveOrFail($order);
                });
                $this->Flash->success('Commande validée.');
                return $this->redirect(['action' => 'printStaff', $order->uuid]);
            } catch (\Exception $e) {
                $this->Flash->error('Erreur lors de l\'enregistrement : ' . $e->getMessage());
            }
        }

        // Données filtrées pour l'agence (Règles 3 & 4)
        $shifts = $this->Orders->ProductionShifts->find('list')->where(['agency_id' => $agencyId])->all();
        $agencyProducts = $this->fetchTable('AgenciesProducts')->find()
            ->where([
                'AgenciesProducts.agency_id' => $agencyId,
                'AgenciesProducts.to_be_produced' => True
            ])
            ->contain(['Products'])->all();

        $customers = $this->fetchTable('Customers')->find('list')
                                ->innerJoinWith('AgenciesCustomers', function ($q) use ($agencyId) {
                                    return $q->where(['AgenciesCustomers.agency_id' => $agencyId]);
                                })
                                ->toArray();

        
        $this->set(compact('order', 'shifts', 'agencyProducts', 'customers', 'user'));
    }

    public function editStaff($uuid = null)
    {
        $this->viewBuilder()->setLayout('pos');
        
        // 1. Récupération de la commande avec ses articles et clients
        $order = $this->Orders->find()
            ->where(['Orders.uuid' => $uuid])
            ->contain(['OrderItems.Products', 'Customers'])
            ->firstOrFail();

        // 2. Récupération de l'identité
        $user = $this->request->getAttribute('identity')->getOriginalData();
        $role = $user->role;
        $agencyId = $user->agency_id;

        // 3. Vérification du statut (Uniquement 1: Brouillon ou 2: Nouveau)
        if (!in_array($order->status, [1, 2, 3])) {
            $this->Flash->error(__('Cette commande est déjà confirmée ou livrée et ne peut plus être modifiée.'));
            return $this->redirect(['action' => 'orderList', 'accepted']);
        }

        // 4. Restriction des rôles
        $allowedRoles = ['manager', 'producer', 'cashier'];
        if (!in_array($role, $allowedRoles)) {
            $this->Flash->error(__("Vous n'avez pas l'autorisation de modifier cette commande."));
            return $this->redirect(['controller' => 'Orders', 'action' => 'pointer']);
        }

        // 5. Traitement du formulaire
        if ($this->request->is(['post', 'put', 'patch'])) {
            $data = $this->request->getData();
            
            try {
                $this->Orders->getConnection()->transactional(function () use ($order, $data) {
                    // ÉTAPE CRUCIALE : On supprime les anciens articles en base
                    $this->Orders->OrderItems->deleteAll(['order_id' => $order->id]);

                    // ÉTAPE CRUCIALE : On détache les anciens items de l'objet Order 
                    // pour que CakePHP traite les données du formulaire comme de nouveaux records
                    $order->set('order_items', []);
                    $order->setDirty('order_items', true);

                    // Patch de l'entité avec les nouvelles données
                    $order = $this->Orders->patchEntity($order, $data, [
                        'associated' => ['OrderItems']
                    ]);

                    // Forcer le statut à 2 (Nouveau) et l'agence
                    $order->status = 2;
                    $order->agency_id = $order->agency_id; // On garde l'agence d'origine

                    // Sauvegarde avec levée d'exception en cas d'erreur de validation
                    if (!$this->Orders->save($order)) {
                        $errors = $this->flattenErrors($order->getErrors());
                        throw new \Exception(__('Erreurs de validation : ') . $errors);
                    }
                });

                $this->Flash->success(__('Commande # {0} mise à jour avec succès.', $order->order_number));
                return $this->redirect(['action' => 'printStaff', $order->uuid]);

            } catch (\Exception $e) {
                $this->Flash->error(__('Erreur lors de la modification : ') . $e->getMessage());
            }
        }

        // 6. Préparation des données pour la vue
        
        // Liste des horaires de production
        $shifts = $this->Orders->ProductionShifts->find('list')
            ->where(['agency_id' => $agencyId])
            ->all();

        // Liste des produits avec ID de liaison (Indispensable pour checkAgencyMatch)
        $agencyProducts = $this->fetchTable('Products')->find()
            ->select([
                'id' => 'Products.id',
                'name' => 'Products.name',
                'price' => 'AgenciesProducts.price',
                'agency_product_id' => 'AgenciesProducts.id' // Requis pour votre validation
            ])
            ->innerJoinWith('AgenciesProducts', function ($q) use ($agencyId) {
                return $q->where(['AgenciesProducts.agency_id' => $agencyId]);
            })
            ->enableHydration(false)
            ->toArray();

        // Liste des clients
        $customers = $this->fetchTable('Customers')->find('list')
            ->innerJoinWith('AgenciesCustomers', function ($q) use ($agencyId) {
                return $q->where(['AgenciesCustomers.agency_id' => $agencyId]);
            })->toArray();

        // Liste des agences
        $ag_query = $this->fetchTable('Agencies')->find('list')
            ->where(['company_id' => $user->company_id]);
        if (!is_null($agencyId)) {
            $ag_query->where(['id' => $agencyId]);
        }
        $agencies = $ag_query->all();

        $this->set(compact('order', 'shifts', 'agencyProducts', 'customers', 'user', 'agencies'));
    }

    /**
     * Méthode utilitaire pour transformer le tableau d'erreurs CakePHP en chaîne lisible
     */
    protected function flattenErrors($errors)
    {
        $messages = [];
        foreach ($errors as $field => $error) {
            if (is_array($error)) {
                foreach ($error as $rule => $msg) {
                    if (is_array($msg)) {
                        foreach ($msg as $m) $messages[] = "$field: $m";
                    } else {
                        $messages[] = "$field: $msg";
                    }
                }
            } else {
                $messages[] = "$field: $error";
            }
        }
        return implode(' | ', $messages);
    }

    public function printStaff($uuid = null)
    {
        // On désactive le layout par défaut pour utiliser le layout thermique
        $this->viewBuilder()->setLayout('pos_thermal');
        
        $order = $this->Orders->findByUuid($uuid)->contain([
            'Agencies' => ['Companies'], 
            'Customers', 
            'OrderItems' => ['Products'],
            // 'Users'
        ])->first();
        $order->user = $this->fetchTable('Users')->get($order->created_by);
        $this->set(compact('order'));
    }

    public function deliveryList()
    {
        $this->viewBuilder()->setLayout('pos'); // On garde le layout épuré
        $user = $this->request->getAttribute('identity')->getOriginalData();
        $agencyId = $user->agency_id;

        $query = $this->Orders->find()
            ->contain(['Customers', 'ProductionShifts'])
            ->where([
                'Orders.agency_id' => $agencyId,
                'Orders.status IN' => [2, 3], // 2: Accepté, 3: Confirmé (Prêt)
            ])
            ->orderBy(['Orders.created' => 'DESC']);

        $orders = $this->paginate($query);

        $this->set(compact('orders'));
    }

    public function deliver($uuid = null)
    {
        $this->request->allowMethod(['post', 'put']);
        $user = $this->request->getAttribute('identity')->getOriginalData();
        $agencyId = $user->agency_id;
        $order = $this->Orders->findByUuid($uuid)->first();
        
        $order->status = 4; // 4: Livré
        $order->delivered_by = $user->id; //le livreur
        $order->delivered_at = \Cake\I18n\FrozenTime::now(); // l'heure de livraison

        if ($this->Orders->save($order)) {
            $this->Flash->success(__('Commande # {0} marquée comme livrée.', $order->order_number));
        } else {
            $this->Flash->error(__('Erreur lors de la livraison.'));
        }

        return $this->redirect(['action' => 'deliveryList']);
    }
    
    // le rapport de livraison du pointeur
    public function deliveryReport()
    {
        $this->viewBuilder()->setLayout('pos');
        $user = $this->request->getAttribute('identity')->getOriginalData();
        
        $reportData = [];
        $startDate = $this->request->getQuery('start_date');
        $endDate = $this->request->getQuery('end_date');

        if ($startDate && $endDate) {
            // Chargement des items livrés par ce pointeur sur la période
            $reportData = $this->fetchTable('OrderItems')->find()
                ->select([
                    'product_name' => 'Products.name',
                    'total_qty' => 'SUM(OrderItems.quantity)',
                    // 'unit' => 'Products.weight' // ou autre unité
                ])
                ->contain(['Orders', 'Products'])
                ->where([
                    'Orders.agency_id' => $user->agency_id,
                    'Orders.delivered_by' => $user->id,
                    'Orders.status >=' => 4, // Statut Livré
                    'Orders.delivered_at >=' => $startDate,
                    'Orders.delivered_at <=' => $endDate
                ])
                ->groupBy(['OrderItems.product_id'])
                ->all();
        }

        $this->set(compact('reportData', 'startDate', 'endDate'));
    }

    /**
     * Change le statut d'une commande de manière sécurisée.
     *
     * @param string|null $uuid L'identifiant unique de la commande
     * @param string|null $action L'action à mener (accept, cancel, confirm, etc.)
     */
    public function changeStatus(?string $uuid = null, ?string $action = null)
    {
        $this->request->allowMethod(['post', 'put']);

        // 1. Récupération de l'identité et de l'agence de l'utilisateur
        $user = $this->Authentication->getIdentity()->getOriginalData();
        $agencyId = $user['agency_id'] ?? null;

        if (!$agencyId) {
            $this->Flash->error(__("Action impossible : vous n'êtes rattaché à aucune agence."));
            return $this->redirect($this->referer());
        }

        // 2. Récupération sécurisée et cloisonnée de la commande (Multi-tenant)
        $order = $this->Orders->find()
            ->where([
                'Orders.uuid' => $uuid,
                'Orders.agency_id' => $agencyId // Sécurité critique
            ])
            ->first();

        if (!$order) {
            $this->Flash->error(__("La commande demandée est introuvable ou vous n'avez pas les droits pour y accéder."));
            return $this->redirect($this->referer());
        }

        // 3. Mapping strict des statuts cibles
        $statusMap = [
            'cancel'    => 0, // Annulé
            'restore'   => 2, // Restauré (revient à Accepté)
            'accept'    => 2, // Accepté / En préparation
            'confirm'   => 3, // Confirmé / Prêt pour livraison
            'delivered' => 4, // Livré
            'delete'    => 9  // Supprimé (Logique)
        ];

        if (!array_key_exists($action, $statusMap)) {
            $this->Flash->error(__("L'action demandée n'est pas reconnue par le système."));
            return $this->redirect($this->referer());
        }

        $currentStatus = (int)$order->status;
        $targetStatus = $statusMap[$action];

        // 4. Règles métier et sécurité des transitions de statut
        if ($action === 'restore' && $currentStatus !== 0) {
            $this->Flash->error(__("Impossible de restaurer une commande qui n'est pas annulée."));
            return $this->redirect($this->referer());
        }

        if ($action === 'cancel') {
            if ($currentStatus === 4) {
                $this->Flash->error(__("Impossible d'annuler une commande déjà totalement livrée."));
                return $this->redirect($this->referer());
            }
            if ($currentStatus === 3 && (float)($order->amount_due ?? 0) > 0) {
                $this->Flash->error(__("Action refusée : cette commande est confirmée et possède un montant dû."));
                return $this->redirect($this->referer());
            }
        }

        // 5. CONTRÔLE STRICT LIVRAISON : Empêcher 'delivered' sans Bon de Livraison (BL) actif
        if ($action === 'delivered') {
            // On vérifie en BDD si un BL lié à cette commande existe
            // Adapte le nom de l'association 'DeliveryNotes' si nécessaire dans ton OrdersTable
            $hasDeliveryNote = $this->Orders->DeliveryNotes->exists([
                'order_id' => $order->id
                // 'status !=' => 'cancelled' // Optionnel: ignore les BL annulés
            ]);

            if (!$hasDeliveryNote) {
                $this->Flash->error(__("Action bloquée : Aucun bon de livraison (BL) n'a été généré pour cette commande."));
                return $this->redirect($this->referer());
            }

            // Injection des données de traçabilité pour la livraison
            $order->delivered_by = $user['id'];
            $order->delivered_at = DateTime::now();
        }

        // 6. Application du nouveau statut et des indicateurs associés
        $order->status = $targetStatus;

        switch ($targetStatus) {
            case 0: // Annulé
                $order->is_new = false;
                $order->is_accepted = false;
                $order->is_confirmed = false;
                $order->is_delivered = false;
                $order->is_paid = false;
                break;
            case 2: // Accepté / Restauré
                $order->is_new = false;
                $order->is_accepted = true;
                $order->is_confirmed = false;
                $order->is_delivered = false;
                break;
            case 3: // Confirmé
                $order->is_new = false;
                $order->is_accepted = true;
                $order->is_confirmed = true;
                $order->is_delivered = false;
                break;
            case 4: // Livré
                $order->is_new = false;
                $order->is_accepted = true;
                $order->is_confirmed = true;
                $order->is_delivered = true;
                if ((float)($order->amount_due ?? 0) <= 0) {
                    $order->is_paid_before = true;
                    $order->is_paid = true;
                } else {
                    $order->is_paid_before = false;
                    $order->is_paid = false;
                }
                break;
            case 9: // Supprimé
                $order->is_new = false;
                $order->is_accepted = false;
                $order->is_confirmed = false;
                $order->is_delivered = false;
                $order->is_paid = false;
                break;
        }

        if ($this->Orders->save($order)) {
            $successMessages = [
                'accept'    => __('La commande a été acceptée et entrée en préparation.'),
                'cancel'    => __('La commande a été annulée avec succès.'),
                'delete'    => __('La commande a été supprimée du système.'),
                'delivered' => __('La commande est désormais marquée comme livrée.'),
                'confirm'   => __('La commande est confirmée et prête pour la livraison.'),
                'restore'   => __('La commande a été restaurée et remise en préparation.')
            ];
            $this->Flash->success($successMessages[$action]);
        } else {
            // Extraction des erreurs de validation de l'entité si le save échoue
            $errors = $order->getErrors();
            if (!empty($errors)) {
                $this->Flash->error(__("Erreur de validation : Veuillez vérifier la cohérence des données."));
            } else {
                $this->Flash->error(__("Une erreur technique est survenue lors de la mise à jour de la commande."));
            }
        }

        return $this->redirect($this->referer());
    }

    /**
     * Réinitialise au statut 3 toutes les commandes sans Bon de Livraison (Delivery Notes).
     *
     * @return \Cake\Http\Response|null|void Redirige vers l'index.
     */

    public function resetOrdersWithoutDeliveryNotes()
    {
        // Sécurité : autoriser uniquement le POST pour éviter les déclenchements accidentels via URL
        $this->request->allowMethod(['post']);

        // 1. Récupérer les commandes de l'agence de l'utilisateur qui n'ont AUCUN bon de livraison attaché
        $user = $this->Authentication->getIdentity()->getOriginalData();
        $agencyId = $user['agency_id'] ?? null;

        if (!$agencyId) {
            $this->Flash->error(__("Action impossible : vous n'êtes rattaché à aucune agence."));
            return $this->redirect($this->referer());
        }

        // Requête de détection des commandes orphelines de BL
        $query = $this->Orders->find();
        $ordersToUpdate = $query->select(['id'])
            ->leftJoinWith('DeliveryNotes') 
            ->where([
                'Orders.agency_id' => $agencyId, // Cloisonnement multi-tenant (Sécurité critique)
                'DeliveryNotes.id IS' => null
            ])
            // On cible celles qui n'ont pas le bon statut OU qui ont un montant dû incohérent (> 0)
            ->andWhere([
                'OR' => [
                    'Orders.status !=' => 3,
                    'Orders.amount_due >' => 0
                ]
            ]) 
            ->all();

        if ($ordersToUpdate->isEmpty()) {
            $this->Flash->default(__('Aucune commande incohérente à réinitialiser.'));
            return $this->redirect($this->request->referer() ?: ['action' => 'index']);
        }

        // 2. Extraction des IDs pour la mise à jour groupée
        $orderIds = [];
        foreach ($ordersToUpdate as $order) {
            $orderIds[] = $order->id;
        }

        // 3. Exécution de la correction de masse (Statut + Montant) dans une transaction
        $connection = ConnectionManager::get('default');
        $connection->begin();

        try {
            $count = $this->Orders->updateAll(
                [
                    'status' => 3,       // Retour à l'étape "Confirmé"
                    'amount_due' => 0.00 // RECORRECTION : Pas de marchandise livrée = Aucun montant dû !
                ], 
                ['id IN' => $orderIds]   // Uniquement sur les commandes sélectionnées
            );

            $connection->commit();
            $this->Flash->success(__('{0} commande(s) ont été nettoyées (Remises au statut 3 et montants dus corrigés à 0).', $count));
        } catch (\Exception $e) {
            $connection->rollback();
            $this->Flash->error(__('Une erreur technique est survenue lors de la recorrection des commandes.'));
        }

        return $this->redirect($this->request->referer() ?: ['action' => 'index']);
    }

    public function editDetails($uuid = null)
    {
        // 1. Chargement complet avec les relations nécessaires
        $order = $this->Orders->findByUuid($uuid)
            ->contain([
                'OrderItems' => ['Products', 'DeliveryNoteItems'], 
                'Agencies', 
                'ProductionShifts', 
                'Customers'
            ])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $currentUserId = $this->Authentication->getIdentity()->get('id');

            // 2. Patch de l'entité (fusion des données du formulaire)
            $order = $this->Orders->patchEntity($order, $data, [
                'associated' => ['OrderItems']
            ]);

            $totalOrderAmount = 0;      // Nouvelle valeur totale théorique de la commande
            $totalDeliveredValue = 0;   // Valeur réelle des marchandises sorties
            $errors = [];

            // 3. Analyse ligne par ligne
            foreach ($order->order_items as $item) {
                // Calcul du cumul livré pour cet item
                $alreadyDelivered = 0;
                if (!empty($item->delivery_note_items)) {
                    $alreadyDelivered = array_sum(array_column($item->delivery_note_items, 'quantity_delivered'));
                }

                // Règle Métier : On ne peut pas descendre en dessous du livré
                if ($item->quantity < $alreadyDelivered) {
                    $errors[] = __("Article {0} : Impossible de réduire à {1} car {2} sont déjà livrés.", 
                        $item->product->name, $item->quantity, $alreadyDelivered);
                    continue;
                }

                // Logique d'Audit (Ajustement)
                if ($item->isDirty('quantity')) {
                    $oldQty = $item->getOriginal('quantity');
                    
                    // On fixe la quantité initiale lors du premier ajustement
                    if (empty($item->initial_quantity)) {
                        $item->initial_quantity = $oldQty;
                    }
                    
                    // Calcul de l'écart (positif ou négatif)
                    $item->ajusted_quantity = $item->quantity - $oldQty;
                    $item->ajusted_by = $currentUserId;
                }

                // Calculs Financiers
                $item->subtotal = $item->unit_price * $item->quantity;
                $totalOrderAmount += $item->subtotal;
                
                // Valeur livrée = Prix Unitaire * Quantité réellement reçue
                $totalDeliveredValue += ($item->unit_price * $alreadyDelivered);
            }

            // 4. Validation et Sauvegarde
            if (empty($errors)) {
                try {
                    $this->Orders->getConnection()->transactional(function () use ($order, $totalOrderAmount, $totalDeliveredValue) {
                        // Le montant total de la commande (facture finale potentielle)
                        $order->total_amount = $totalOrderAmount;
                        
                        // RÈGLE CORRIGÉE : Le montant dû est basé sur le LIVRÉ moins ce qui est PAYÉ
                        // Si le client a déjà trop payé, le montant dû sera négatif (créance client)
                        $order->amount_due = $totalDeliveredValue - ($order->amount_paid ?? 0);

                        return $this->Orders->saveOrFail($order);
                    });

                    $this->Flash->success(__('La commande a été ajustée et le montant dû a été recalculé sur la base des livraisons.'));
                    return $this->redirect(['action' => 'view', $order->uuid]);

                } catch (\Exception $e) {
                    $this->Flash->error(__('Erreur lors de la sauvegarde : ') . $e->getMessage());
                }
            } else {
                // Affichage des erreurs de règle de gestion
                foreach ($errors as $error) {
                    $this->Flash->error($error);
                }
            }
        }

        $this->set(compact('order'));
    }

    public function pointer()
    {
        $companyId = $this->request->getSession()->read('Config.company_id');
        $agencyId = $this->request->getSession()->read('Config.agency_id');
        $user = $this->request->getAttribute('identity')->getOriginalData();

        $user = $this->request->getAttribute('identity')->getOriginalData();
        // $agencyId = $user->agency_id;

        // 2. Vérification des contraintes (Sécurité)
        if ($agencyId == null) {
            $this->Flash->error(__("Vous ne pouvez accéder à cette interface car vous devez être en contexte agence."));
            return $this->redirect($this->request->referer());
        }
        // 1. Statistiques du jour (Shift actuel)
        $today = FrozenTime::today();
        
        $stats = [
            'bl_count' => $this->Orders->DeliveryNotes->find()
                ->where([
                    'delivery_date >=' => $today,
                    'agency_id' => $agencyId,
                    'user_id' => $user->id,
                    'company_id' => $companyId
                    ])
                ->count(),
                
            'items_delivered' => $this->Orders->DeliveryNotes->DeliveryNoteItems->find()
                ->select(['total' => 'SUM(quantity_delivered)'])
                ->where([
                        'DeliveryNotes.delivery_date >=' => $today->format('Y-m-d H:i:s'),
                        'DeliveryNotes.agency_id' => $agencyId,
                        'DeliveryNotes.user_id' => $user->id,
                        'DeliveryNotes.company_id' => $companyId
                    ])
                ->contain(['DeliveryNotes'])
                ->first()->total ?? 0,

            'pending_orders' => $this->Orders->find()
                ->where([
                    'status IN' => [3],
                    'agency_id' => $agencyId,
                    'company_id' => $companyId
                    ]) // Accepté ou Confirmé
                ->count(),
        ];

        // 2. Liste des commandes en attente de chargement
        // On ne prend que les commandes qui ont encore des articles non livrés
        $pendingOrders = $this->Orders->find()
            ->contain(['Customers', 'OrderItems.DeliveryNoteItems'])
            ->where([
                    'Orders.status IN' => [3],
                    'Orders.agency_id' => $agencyId,
                    'Orders.company_id' => $companyId
                ])
            ->orderBy(['Orders.created' => 'DESC'])
            ->all()
            ->filter(function ($order) {
                // Filtre logique : il reste quelque chose à livrer ?
                foreach ($order->order_items as $item) {
                    $delivered = array_sum(array_column($item->delivery_note_items, 'quantity_delivered'));
                    if ($delivered < $item->quantity) return true;
                }
                return false;
            });

        $this->set(compact('stats', 'pendingOrders'));
    }

    /**
     * Liste des commandes filtrable par statut et recherche.
     * 
     * @param string|null $status Le slug du statut (new, accepted, etc.)
     */
    public function orderList(?string $status = null)
    {
        // 1. Mapping sécurisé des statuts
        $statusValue = match ($status) {
            'canceled'  => 0,
            'new'       => 1,
            'accepted'  => 2,
            'confirmed' => 3,
            'delivered' => 4,
            'paid'      => 5,
            default     => null,
        };

        $identity = $this->request->getAttribute('identity');
        $agencyId = $identity ? $identity->get('agency_id') : null;

        // 2. Base de la requête (Contain indispensable pour la vue)
        $query = $this->Orders->find()
            ->contain(['Customers', 'Agencies']);

        // 3. Sécurité Multitenant : Restriction stricte par agence
        if ($agencyId) {
            $query->where(['Orders.agency_id' => $agencyId]);
        } else {
            // Si l'utilisateur n'a pas d'agence et n'est pas admin, liste vide par sécurité
            $query->where(['Orders.id IS' => null]);
        }

        // 4. Logique de filtrage par statut
        if ($status && $status !== 'all') {
            if ($status === 'delivered') {
                // Logique complexe : Livré si somme livrée >= somme commandée
                $query->innerJoinWith('OrderItems.DeliveryNoteItems')
                    // pour laisser CakePHP gérer l'hydratation automatique de Contain
                    ->enableAutoFields(true)
                    ->group(['Orders.id'])
                    ->having([
                        $this->Orders->query()->newExpr()
                            ->gte('SUM(DISTINCT DeliveryNoteItems.quantity_delivered)', 'SUM(OrderItems.quantity)')
                    ]);
            } elseif ($statusValue !== null) {
                $query->where(['Orders.status' => $statusValue]);
            }
        }

        // 5. Moteur de recherche robuste
        $search = $this->request->getQuery('q');
        if (!empty($search)) {
            $search = trim($search);
            $query->where([
                'OR' => [
                    'Orders.order_number LIKE' => "%$search%",
                    'Customers.last_name LIKE' => "%$search%",
                    'Customers.first_name LIKE' => "%$search%",
                    // Optionnel : recherche sur le téléphone si présent
                    'Customers.phone LIKE' => "%$search%",
                ]
            ]);
        }

        // 6. Pagination sécurisée (évite de charger 10 000 lignes en RAM)
        try {
            $this->paginate = [
                'limit' => 100,
                'order' => ['Orders.created' => 'DESC']
            ];
            $orders = $this->paginate($query);
        } catch (\Exception $e) {
            // En cas de page demandée inexistante
            return $this->redirect(['action' => 'orderList', $status]);
        }

        $this->set(compact('orders', 'status', 'search'));
    }

    // les rapports detailles
    public function reports(): void
    {
        // 1. Identité et sécurité
        $identity = $this->request->getAttribute('identity');
        $userAgencyId = $identity ? $identity->get('agency_id') : null;

        // 2. Construction de la requête principale
        /** @var SelectQuery $query */
        $query = $this->Orders->find()
            ->contain(['Customers', 'Agencies'])
            ->orderByDesc('Orders.created');

        $filters = $this->request->getQueryParams();

        // 3. Application des filtres par portée (Scope)
        $query->where(function ($exp, $q) use ($userAgencyId, $filters) {
            // Restriction forcée si non-siège
            if ($userAgencyId !== null) {
                $exp->eq('Orders.agency_id', $userAgencyId);
            } elseif (!empty($filters['agency_id'])) {
                $exp->eq('Orders.agency_id', $filters['agency_id']);
            }

            // Filtres de dates (utilisation de l'expression builder)
            if (!empty($filters['date_debut'])) {
                $exp->gte('Orders.created', $filters['date_debut'] . ' 00:00:00');
            }
            if (!empty($filters['date_fin'])) {
                $exp->lte('Orders.created', $filters['date_fin'] . ' 23:59:59');
            }

            // Autres filtres simples
            if (!empty($filters['customer_id'])) {
                $exp->eq('Orders.customer_id', $filters['customer_id']);
            }
            if (isset($filters['status']) && $filters['status'] !== '') {
                $exp->eq('Orders.status', $filters['status']);
            }

            return $exp;
        });

        // Filtre Produit (Jointure complexe)
        if (!empty($filters['product_id'])) {
            $query->innerJoinWith('OrderItems', fn($q) => $q->where(['OrderItems.product_id' => $filters['product_id']]))
                  ->distinct();
        }

        // 4. Calcul des Statistiques (Optimisé)
        // On crée une copie propre sans les fioritures d'affichage (contain/order)
        $statsData = (clone $query)
            ->contain([]) 
            ->select([
                'count' => $query->func()->count('*'),
                'brut' => $query->func()->sum('Orders.total_amount'),
                'discount' => $query->func()->sum('Orders.total_discount_value')
            ])
            ->first();

        $stats = [
            'count' => $statsData->count ?? 0,
            'total_brut' => $statsData->brut ?? 0,
            'total_net' => ($statsData->brut ?? 0) - ($statsData->discount ?? 0)
        ];

        // 5. Formatage et Pagination
        $format = $this->request->getQuery('format');
        if ($format === 'print') {
            $this->viewBuilder()->setLayout('ajax');
            $orders = $query->all();
        } else {
            $orders = $this->paginate($query);
        }

        // 6. Données pour les filtres de la vue
        $agencies = $this->fetchTable('Agencies')->find('list');
        if ($userAgencyId !== null) {
            $agencies->where(['id' => $userAgencyId]);
        }

        $customers = $this->fetchTable('Customers')->find('list');
        if ($userAgencyId !== null) {
            $customers->innerJoinWith('AgenciesCustomers', fn($q) => $q->where(['AgenciesCustomers.agency_id' => $userAgencyId]));
        }

        $products = $this->fetchTable('Products')->find('list');
        if ($userAgencyId !== null) {
            $products->innerJoinWith('AgenciesProducts', fn($q) => $q->where(['AgenciesProducts.agency_id' => $userAgencyId]));
        }


        $this->set([
            'orders' => $orders,
            'agencies' => $agencies->toArray(),
            'customers' => $customers->toArray(),
            'products' => $products->toArray(),
            'statuses' => [
                '1' => 'Nouveau', '2' => 'Accepté', '3' => 'Confirmé', 
                '4' => 'Livré', '5' => 'Payé', '0' => 'Annulé'
            ],
            'stats' => $stats,
            'userAgencyId' => $userAgencyId,
            'format' => $format
        ]);
    }

    protected function _applyReportFilters($query, $data) {
        if (!empty($data['date_debut'])) {
            $query->where(['Orders.created >=' => $data['date_debut'] . ' 00:00:00']);
        }
        if (!empty($data['date_fin'])) {
            $query->where(['Orders.created <=' => $data['date_fin'] . ' 23:59:59']);
        }
        if (!empty($data['customer_id'])) {
            $query->where(['Orders.customer_id' => $data['customer_id']]);
        }
        if (!empty($data['agency_id'])) {
            $query->where(['Orders.agency_id' => $data['agency_id']]);
        }
        if (!empty($data['status'])) {
            $query->where(['Orders.status' => $data['status']]);
        }
        if (!empty($data['user_id'])) {
            $query->where(['Orders.user_id' => $data['user_id']]);
        }
        return $query->where(['Orders.deleted_at IS' => null]);
    }

    // le rapport detailles goupe par client 
    public function reportDetailed() {
        $userAgencyId = $this->Authentication->getIdentity()->get('agency_id');
        $query = $this->fetchTable('OrderItems')->find();
        
        // 5. Formatage et Pagination
        $format = $this->request->getQuery('format');
        if ($format === 'print') {
            $this->viewBuilder()->setLayout('ajax');
            $orders = $query->all();
        }
        // Configuration de la requête
        $query->select([
            'date' => 'DATE(Orders.created)',
            'customer_name' => 'Customers.last_name',
            'customer_first' => 'Customers.first_name',
            'qty' => $query->func()->sum('OrderItems.quantity'),
            'total' => $query->func()->sum('OrderItems.subtotal'),
            'discount' => $query->func()->sum('OrderItems.discount_value')
        ])
        ->contain(['Orders' => ['Customers']])
        ->groupBy(['DATE(Orders.created)', 'Customers.id'])
        ->orderBy(['Customers.last_name' => 'ASC', 'date' => 'DESC']);
        if ($userAgencyId !== null) {
            $query->where(['Orders.agency_id' => $userAgencyId]);
        }
        // Application des filtres
        $query = $this->_applyReportFilters($query, $this->request->getQuery());

        // 6. Données pour les filtres de la vue
        $agencies = $this->fetchTable('Agencies')->find('list');
        if ($userAgencyId !== null) {
            $agencies->where(['id' => $userAgencyId]);
        }

        $customers = $this->fetchTable('Customers')->find('list');
        if ($userAgencyId !== null) {
            $customers->innerJoinWith('AgenciesCustomers', fn($q) => $q->where(['AgenciesCustomers.agency_id' => $userAgencyId]));
        }

        $products = $this->fetchTable('Products')->find('list');
        if ($userAgencyId !== null) {
            $products->innerJoinWith('AgenciesProducts', fn($q) => $q->where(['AgenciesProducts.agency_id' => $userAgencyId]));
        }
        $this->set([
                    'orders' => $query->toArray(),
                    'agencies' => $agencies->toArray(),
                    'customers' => $customers->toArray(),
                    'products' => $products->toArray(),
                    'statuses' => [
                        '1' => 'Nouveau', '2' => 'Accepté', '3' => 'Confirmé', 
                        '4' => 'Livré', '5' => 'Payé', '0' => 'Annulé'
                    ],
                    'userAgencyId' => $userAgencyId,
                    'format' => $format]);
    }

    // le rapport groupe par produit
    public function reportProducts() {
        $userAgencyId = $this->Authentication->getIdentity()->get('agency_id');
        $users = $this->fetchTable('Users')->find('list',
                                            keyField: 'id',
                                            valueField: 'last_name' // Ou 'username', etc.
                                        )
                                        ->innerJoinWith('UserAgencies') // Crée la jointure SQL pour rendre la colonne accessible
                                        ->where(['UserAgencies.agency_id' => $userAgencyId])
                                        ->all();

        $query = $this->fetchTable('OrderItems')->find();
        // 5. Formatage et Pagination
        $format = $this->request->getQuery('format');
        if ($format === 'print') {
            $this->viewBuilder()->setLayout('ajax');
            $orders = $query->all();
        }

        $query->select([
            'p_name' => 'Products.name',
            'p_id' => 'Products.id',
            'total_qty' => $query->func()->sum('OrderItems.quantity'),
            'total_delivered' => $query->func()->sum('OrderItems.quantity_delivered'),
            'total_revenue' => $query->func()->sum('OrderItems.subtotal')
        ])
        ->contain(['Products', 'Orders'])
        ->group(['Products.id', 'Products.name'])
        ->orderBy(['total_qty' => 'DESC']);

        // Application des filtres
        $query = $this->_applyReportFilters($query, $this->request->getQuery());

        
        // 6. Données pour les filtres de la vue
        $agencies = $this->fetchTable('Agencies')->find('list');
        if ($userAgencyId !== null) {
            $agencies->where(['id' => $userAgencyId]);
        }

        $customers = $this->fetchTable('Customers')->find('list');
        if ($userAgencyId !== null) {
            $customers->innerJoinWith('AgenciesCustomers', fn($q) => $q->where(['AgenciesCustomers.agency_id' => $userAgencyId]));
        }

        $products = $this->fetchTable('Products')->find('list');
        if ($userAgencyId !== null) {
            $products->innerJoinWith('AgenciesProducts', fn($q) => $q->where(['AgenciesProducts.agency_id' => $userAgencyId]));
        }
        $this->set([
                    'orders' => $query->toArray(),
                    'agencies' => $agencies->toArray(),
                    'customers' => $customers->toArray(),
                    'products' => $products->toArray(),
                    'users' => $users,
                    'statuses' => [
                        '1' => 'Nouveau', '2' => 'Accepté', '3' => 'Confirmé', 
                        '4' => 'Livré', '5' => 'Payé', '0' => 'Annulé'
                    ],
                    'userAgencyId' => $userAgencyId,
                    'format' => $format]);
    }

    /**
     * Assistant de génération de rapports
     * 
     * @return \Cake\Http\Response|null|void
     */
    /*public function reportWizard()
    {
        // Chargement des tables nécessaires
        $agenciesTable = $this->fetchTable('Agencies');
        $customersTable = $this->fetchTable('Customers');
        $usersTable = $this->fetchTable('Users');
        $productsTable = $this->fetchTable('Products');
        $deliveryNotesTable = $this->fetchTable('DeliveryNotes');

        // Liste des Agences
        $agencies = $agenciesTable->find('list')->orderBy(['name' => 'ASC'])->all();

        // Liste des Clients (Nom Complet)
        $customers = $customersTable->find('list',
            valueField: fn($c) => trim("{$c->last_name} {$c->first_name}")
        )->orderBy(['last_name' => 'ASC'])->all();

        // Liste des Utilisateurs (Créateurs des commandes)
        $users = $usersTable->find('list', valueField: 'username')
            ->orderBy(['username' => 'ASC'])->all();

        // Liste des Produits
        $products = $productsTable->find('list')->orderBy(['name' => 'ASC'])->all();

        if ($this->request->is('post')) {
            return $this->redirect([
                'action' => 'generateReport',
                '_ext' => 'pdf',
                '?' => $this->request->getData()
            ]);
        }

        $this->set(compact('agencies', 'customers', 'users', 'products'));
    }*/

    /**
     * Génération du rapport d'activité et extraction PDF
     */
    public function listing()
    {
        $agenciesTable = $this->fetchTable('Agencies');
        $productsTable = $this->fetchTable('Products');
        $customersTable = $this->fetchTable('Customers');

        // 1. Récupération sécurisée de l'identité
        $user = $this->request->getAttribute('identity')->getOriginalData();
        $agencyId = $user->agency_id ?? $user->current_agency_id;

        // 2. Traitement du POST (Génération du PDF officiel)
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            $query = $this->Orders->find()
                ->contain(['Customers', 'Agencies', 'OrderItems.Products'])
                ->where(['Orders.agency_id' => $data['agency_id']]);

            // Application des filtres personnalisés
            $query = $this->_applyFilters($query, $data);

            $orders = $query->orderBy([
                'Customers.last_name' => 'ASC',
                'Orders.created' => 'DESC'
            ])->all();

            // Groupement des résultats par Client
            $groupedOrders = $orders->groupBy(fn($order) => $order->customer->last_name . ' ' . $order->customer->first_name);

            // --- CALCULS DES KPIS PAR PRODUIT (EN MÉMOIRE - ÉCONOMIE BDD) ---
            $productStats = [];
            foreach ($orders as $order) {
                if (!empty($order->order_items)) {
                    foreach ($order->order_items as $item) {
                        $pId = $item->product->id;
                        if (!isset($productStats[$pId])) {
                            $productStats[$pId] = [
                                'name' => $item->product->name,
                                'code' => $item->product->code,
                                'quantity' => 0,
                                'total_amount' => 0
                            ];
                        }
                        $productStats[$pId]['quantity'] += $item->quantity;
                        // Calcule le sous-total de la ligne de commande (quantité * prix unitaire appliqué)
                        $productStats[$pId]['total_amount'] += ($item->quantity * ($item->unit_price ?? 0));
                    }
                }
            }
            
            // Tri des produits par volume de vente décroissant
            uasort($productStats, fn($a, $b) => $b['quantity'] <=> $a['quantity']);

            // Données transmises à la vue PDF
            $this->set(compact('groupedOrders', 'productStats', 'data'));

            // Configuration du moteur PDF (Optimisation Portrait)
            $this->viewBuilder()->setClassName('CakePdf.Pdf');
            $this->viewBuilder()->setOptions([
                'pdfConfig' => [
                    'engine' => 'CakePdf.DomPdf',
                    'orientation' => 'portrait', // Passage en Portrait requis
                    'filename' => 'Rapport_Synthese_Agence_' . $data['agency_id'] . '.pdf',
                    'download' => true,
                    'options' => [
                        'isRemoteEnabled' => true,
                        'isHtml5ParserEnabled' => true,
                    ]
                ]
            ]);

            return;
        }

        // 3. Préparation des listes du formulaire (GET)
        $aquery = $agenciesTable->find('list');
        $pquery = $productsTable->find('list', keyField: 'id', valueField: 'name');
        $cquery = $customersTable->find('list', valueField: fn($c) => "{$c->last_name} {$c->first_name}");

        if ($agencyId) {
            $aquery->where(['id' => $agencyId]);
            $pquery->innerJoinWith('AgenciesProducts')->where(['AgenciesProducts.agency_id' => $agencyId]);
            $cquery->innerJoinWith('AgenciesCustomers')->where(['AgenciesCustomers.agency_id' => $agencyId]);
        }

        $agencies = $aquery->all();
        $products = $pquery->all();
        $customers = $cquery->all();

        $now = FrozenTime::now();
        $defaultStart = $now->subDays(1)->format('Y-m-d\TH:i');
        $defaultEnd = $now->format('Y-m-d\TH:i');
        
        $statuses = [
            '1' => 'Nouveau', '2' => 'Accepté', '3' => 'Confirmé', 
            '4' => 'Livré', '5' => 'Payé', '0' => 'Annulé'
        ];

        $this->set(compact('agencies', 'products', 'customers', 'defaultEnd', 'defaultStart', 'statuses'));
    }

    /**
     * Génération du bordereau de préparation (Picking List)
     */
    public function pickingList()
    {
        $agenciesTable = $this->fetchTable('Agencies');
        $productsTable = $this->fetchTable('Products');
        $customersTable = $this->fetchTable('Customers');

        // 1. Récupération sécurisée de l'identité
        $user = $this->request->getAttribute('identity')->getOriginalData();
        $agencyId = $user->agency_id ?? $user->current_agency_id;

        // 2. Traitement du POST (Génération du PDF)
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            $query = $this->Orders->find()
                ->contain([
                    'Customers', 
                    'OrderItems' => ['Products']
                ])
                ->where(['Orders.agency_id' => $data['agency_id']]);

            $query = $this->_applyFilters($query, $data);
            
            // Ajout d'un tri par nom de client pour stabiliser l'affichage
            $query = $query->orderBy([
                'Customers.last_name' => 'ASC',
                'Customers.first_name' => 'ASC'
            ]);
            
            $orders = $query->all();

            // Extraction des totaux cumulés par produit (KPIs Globaux)
            $totalsByProduct = [];
            foreach ($orders as $order) {
                foreach ($order->order_items as $item) {
                    $pName = $item->product->name;
                    if (!isset($totalsByProduct[$pName])) {
                        $totalsByProduct[$pName] = 0;
                    }
                    $totalsByProduct[$pName] += $item->quantity;
                }
            }
            
            // Tri décroissant par quantité pour mettre en avant les gros volumes à préparer
            arsort($totalsByProduct); 

            // Groupement par nom complet du client pour la liste détaillée
            $groupedOrders = $orders->groupBy(function ($order) {
                return trim($order->customer->last_name . ' ' . $order->customer->first_name);
            });

            // Configuration du moteur PDF (Optimisation Portrait & Économie)
            $this->viewBuilder()->setClassName('CakePdf.Pdf');
            $this->viewBuilder()->setOptions([
                'pdfConfig' => [
                    'engine' => 'CakePdf.DomPdf',
                    'orientation' => 'portrait', // Passage en Portrait
                    'filename' => 'Bordereau_Preparation_' . date('d-m-Y') . '.pdf',
                    'download' => true,
                    'options' => [
                        'isRemoteEnabled' => true,
                        'isHtml5ParserEnabled' => true,
                    ]
                ]
            ]);

            $this->set(compact('orders', 'totalsByProduct', 'data', 'groupedOrders'));
            return;
        }

        // 3. Préparation du formulaire (GET)
        $aquery = $agenciesTable->find('list');
        $pquery = $productsTable->find('list', keyField: 'id', valueField: 'name');
        $cquery = $customersTable->find('list', valueField: fn($c) => "{$c->last_name} {$c->first_name}");

        if ($agencyId) {
            $aquery->where(['id' => $agencyId]);
            $pquery->innerJoinWith('AgenciesProducts')->where(['AgenciesProducts.agency_id' => $agencyId]);
            $cquery->innerJoinWith('AgenciesCustomers')->where(['AgenciesCustomers.agency_id' => $agencyId]);
        }

        $agencies = $aquery->all();
        $products = $pquery->all();
        $customers = $cquery->all();

        $now = FrozenTime::now();
        $defaultStart = $now->subDays(1)->format('Y-m-d\TH:i');
        $defaultEnd = $now->format('Y-m-d\TH:i');
        $statuses = ['3' => 'Confirmé'];
        
        $this->set(compact('agencies', 'products', 'customers', 'defaultEnd', 'defaultStart', 'statuses'));
    }

    protected function _applyFilters($query, $data)
    {
        if (!empty($data['start_date'])){
            $sdate = new DateTime($data['start_date']);
            $query->where(['Orders.created >=' => $sdate->format('Y-m-d H:i:00')]);
        } 
        if (!empty($data['end_date'])){
            $edate = new DateTime($data['end_date']);
            $query->where(['Orders.created <=' => $edate->format('Y-m-d H:i:59')]);
        } 
        if (!empty($data['agency_id'])) $query->where(['Orders.agency_id' => $data['agency_id']]);
        if (!empty($data['user_id'])) $query->where(['Orders.user_id' => $data['user_id']]);
        if (!empty($data['customer_id'])) $query->where(['Orders.customer_id' => $data['customer_id']]);
        if (!empty($data['status'])) $query->where(['Orders.status' => $data['status']]);

        // Filtre spécifique sur produit (Inner Join si product_id est présent)
        if (!empty($data['product_id'])) {
                // On utilise matching pour filtrer les BL qui possèdent au moins ce produit
                $query->matching('OrderItems', function ($q) use ($data) {
                    return $q->where(['OrderItems.product_id' => $data['product_id']]);
                });
                
                // IMPORTANT : Si tu veux que dans ton rapport détaillé, 
                // SEUL le produit filtré apparaisse (et pas les autres produits du même BL), 
                // il faut aussi filtrer le contain :
                $query->contain(['OrderItems' => function ($q) use ($data) {
                    return $q->where(['OrderItems.product_id' => $data['product_id']])
                             ->contain(['Products']);
                }]);
        }
        // Ajoute les autres filtres ici...
        return $query;
    }

    /**
     * Déclenche la mise à jour de masse des statuts de commandes incomplètes
     */
    public function fixIncompleteOrders()
    {
        // 1. Sécurisation de la méthode HTTP
        $this->request->allowMethod(['post']);

        // 2. Contrôle d'accès strict selon le rôle
        $identity = $this->request->getAttribute('identity');
        $role = $identity ? $identity->get('role') : 'user';
        $agencyId = $identity ? $identity->get('agency_id') : null;

        if (!in_array($role, ['admin', 'owner', 'manager'])) {
            throw new ForbiddenException(__("Vous n'avez pas les droits requis pour exécuter cette opération de maintenance."));
        }

        // 3. Exécution de la méthode selon le périmètre de l'utilisateur
        // Un manager d'agence ne nettoie que son agence. Un owner/admin nettoie tout (null)
        $targetAgencyId = in_array($role, ['admin', 'owner']) ? null : $agencyId;

        try {
            $count = $this->Orders->forceStatusForIncompleteOrders($targetAgencyId);
            
            if ($count > 0) {
                $this->Flash->success(__("Opération réussie : {0} commandes incomplètes ont été basculées au statut 3.", $count));
            } else {
                $this->Flash->info(__("Aucune commande n'avait besoin d'être corrigée."));
            }
        } catch (\Exception $e) {
            $this->Flash->error(__("Une erreur est survenue lors de la mise à jour de masse."));
        }

        return $this->redirect($this->referer() ?? ['action' => 'orderList']);
    }
/**
     * Action pour corriger et basculer les statuts 4 vers 3 selon les critères stricts
     */
    public function fixPartialDeliveries()
    {
        $this->request->allowMethod(['post']);

        $identity = $this->request->getAttribute('identity');
        $role = $identity ? $identity->get('role') : 'user';
        $agencyId = $identity ? $identity->get('agency_id') : null;

        // Restriction de sécurité aux profils administratifs / managers
        if (!in_array($role, ['admin', 'owner', 'manager'])) {
            throw new \Cake\Http\Exception\ForbiddenException(__("Accès refusé."));
        }

        // Si admin/owner -> traite toutes les agences (null), si manager -> uniquement son agence
        $targetAgencyId = in_array($role, ['admin', 'owner']) ? null : $agencyId;

        try {
            $count = $this->Orders->revertPartialDeliveriesToConfirmed($targetAgencyId);
            
            if ($count > 0) {
                $this->Flash->success(__("Succès : {0} commandes (Statut 4) répondant aux critères ont été basculées au statut 3.", $count));
            } else {
                $this->Flash->info(__("Aucune commande ne correspondait exactement à ces critères."));
            }
        } catch (\Exception $e) {
            $this->Flash->error(__("Une erreur technique est survenue lors de la mise à jour."));
        }

        return $this->redirect($this->referer() ?? ['action' => 'orderList', 'confirmed']);
    }
}
