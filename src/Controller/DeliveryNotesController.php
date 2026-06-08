<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\NotFoundException;
use Cake\Http\Exception\ForbiddenException;
use App\Service\StockService;
use Cake\Datasource\ConnectionManager;
use Exception;
use Cake\I18n\FrozenTime;

/**
 * DeliveryNotes Controller
 *
 * @property \App\Model\Table\DeliveryNotesTable $DeliveryNotes
 */
class DeliveryNotesController extends AppController
{
    protected $StockService;

    public function initialize(): void
    {
        parent::initialize();
        $this->StockService = new StockService();
    }


    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->DeliveryNotes->find()
            ->contain(['Customers', 'Orders', 'Agencies']);

        // Logique de filtrage
        if ($this->request->getQuery('delivery_date')) {
            $query->where(['delivery_date' => $this->request->getQuery('delivery_date')]);
        }
        if ($this->request->getQuery('customer_id')) {
            $query->where(['DeliveryNotes.customer_id' => $this->request->getQuery('customer_id')]);
        }
        if ($this->request->getQuery('agency_id')) {
            $query->where(['DeliveryNotes.agency_id' => $this->request->getQuery('agency_id')]);
        }
        // Filtrage par produit (via la table de liaison delivery_note_items)
        if ($this->request->getQuery('product_id')) {
            $query->matching('DeliveryNoteItems', function($q) {
                return $q->where(['DeliveryNoteItems.product_id' => $this->request->getQuery('product_id')]);
            });
        }
        $query->orderBy(['delivery_date' => 'DESC']);

        $deliveryNotes = $this->paginate($query);
        
        // Listes pour les dropdowns du formulaire
        $customers = $this->DeliveryNotes->Customers->find('list', limit: 200)->all();
        $agencies = $this->DeliveryNotes->Agencies->find('list')->all();
        $productTable = $this->fetchTable('Products');
        $identity = $this->request->getAttribute('identity');

        // On initialise la requête
        $productsQuery = $productTable->find('list', keyField: 'id', valueField: 'name');

        // Si l'utilisateur appartient à une agence spécifique, on filtre.
        // Sinon (Patron/Siège), on ne joint pas la table AgenciesProducts pour voir tout le stock.
        if (!empty($identity->agency_id)) {
            $productsQuery
                ->innerJoinWith('AgenciesProducts')
                ->where(['AgenciesProducts.agency_id' => $identity->agency_id]);
        } else {
            // Optionnel : Pour le patron, on peut quand même filtrer par company_id 
            // pour éviter de voir les produits d'autres entreprises si ton app est multi-tenant
            $productsQuery->where(['Products.company_id' => $identity->company_id]);
        }

        $products = $productsQuery->all();

        $this->set(compact('deliveryNotes', 'customers', 'agencies', 'products'));
    }

    /**
     * View method
     *
     * @param string|null $id Delivery Note id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($uuid = null)
    {
        $deliveryNote = $this->DeliveryNotes->find()
            ->where(['DeliveryNotes.uuid' => $uuid])
            ->contain([
                'Orders.Customers', 
                'Orders.Agencies', 
                'Users', // Celui qui a créé le BL
                'DeliveryNoteItems.Products'
            ])
            ->firstOrFail();

        $this->set(compact('deliveryNote'));
    }


    public function download($uuid = null)
    {
        $this->viewBuilder()->enableAutoLayout(false); // Désactive le layout par défaut
        
        $deliveryNote = $this->DeliveryNotes->find()
            ->where(['DeliveryNotes.uuid' => $uuid])
            ->contain(['Orders.Companies', 'Orders.Agencies', 'Orders.Customers', 'DeliveryNoteItems.OrderItems.Products'])
            ->firstOrFail();

        // Configuration CakePDF
        $this->viewBuilder()->setClassName('CakePdf.Pdf');
        $this->viewBuilder()->setOptions([
            'pdfConfig' => [
                'orientation' => 'portrait',
                'pageSize' => 'A4',
                'download' => true, // Force le téléchargement
                'filename' => 'BL_' . $deliveryNote->delivery_number . '.pdf'
            ]
        ]);

        $this->set(compact('deliveryNote'));
    }

    public function print($uuid = null)
    {
        $this->viewBuilder()->setLayout('print');
        $deliveryNote = $this->DeliveryNotes->findByUuid($uuid)
                                    ->contain([
                                            'Orders' => ['Agencies', 'Companies'], 
                                            'Customers',  
                                            'DeliveryNoteItems' => ['OrderItems' => 'Products']
                                        ])
                                        ->first();

        // debug($deliveryNote);
        // exit;

        // On récupère aussi l'utilisateur qui a fait le pointage (si configuré)
        $this->set(compact('deliveryNote'));
    }

    public function reports()
    {        
        // 1. Récupération des filtres
        $start = $this->request->getQuery('start_date') ?: date('Y-m-d');
        $end = $this->request->getQuery('end_date') ?: date('Y-m-d');
        $customerId = $this->request->getQuery('customer_id');
        $productId = $this->request->getQuery('product_id');
        
        $user = $this->request->getAttribute('identity');
        $compagnyId = $user->company_id;

        // 2. Initialisation de la requête principale avant les filtres
        $query = $this->DeliveryNotes->find()
            ->contain(['Customers', 'Orders', 'DeliveryNoteItems.OrderItems.Products'])
            ->where([
                'DeliveryNotes.company_id' => $compagnyId,
                'DeliveryNotes.delivery_date >=' => $start . ' 00:00:00',
                'DeliveryNotes.delivery_date <=' => $end . ' 23:59:59'
            ]);

        // 3. Logique de filtrage de l'agence réajustée
        if ($user->current_agency_id) {
            $agencyId = $user->agency_id;
            $query->innerJoinWith('Orders', function($q) use ($agencyId) {
                return $q->where(['Orders.agency_id' => $agencyId]);
            });
        } else {
            $agencyId = $this->request->getQuery('agency_id');
            if (!empty($agencyId)) {
                $query->innerJoinWith('Orders', function($q) use ($agencyId) {
                    return $q->where(['Orders.agency_id' => $agencyId]);
                });
            }
        }

        // Filtres optionnels
        if (!empty($customerId)) {
            $query->where(['DeliveryNotes.customer_id' => $customerId]);
        }
        
        if (!empty($productId)) {
            $query->innerJoinWith('DeliveryNoteItems.OrderItems', function($q) use ($productId) {
                return $q->where(['OrderItems.product_id' => $productId]);
            });
        }

        $deliveries = $query->orderBy(['DeliveryNotes.delivery_date' => 'DESC'])->all();

        // 4. Gestion du téléchargement PDF natif
        if ($this->request->getQuery('download_pdf') === '1') {
            $this->viewBuilder()->setClassName('CakePdf.Pdf');
            $this->viewBuilder()->setOption('pdfConfig', [
                'orientation' => 'landscape', // Format paysage automatique
                'filename' => 'Rapport_Logistique_' . $start . '_au_' . $end . '.pdf'
            ]);
            // Optionnel : utiliser un layout épuré pour le PDF
            // $this->viewBuilder()->setLayout('ajax'); 
        }

        // Listes pour les menus déroulants
        $customers = $this->DeliveryNotes->Customers->find('list', limit: 200)->where(['company_id' => $compagnyId])->all();
        
        $productTable = $this->fetchTable('Products');
        $productsQuery = $productTable->find('list', keyField: 'id', valueField: 'name');
        if (!empty($agencyId)) {
            $productsQuery->innerJoinWith('AgenciesProducts')->where(['AgenciesProducts.agency_id' => $agencyId]);
        }
        $products = $productsQuery->all();
        
        $agencies = $this->fetchTable('Agencies')->find('list')->where(['company_id' => $compagnyId])->all();

        $this->set(compact('deliveries', 'customers', 'products', 'agencies', 'start', 'end')); 
    }

    /**
     * Méthode Add mise à jour pour CakePHP 5.3
     */
    public function add(?string $orderUuid = null)
    {
        // 1. Récupération de l'identité de l'utilisateur connecté
        $user = $this->request->getAttribute('identity');

        // 2. Récupération de la commande avec ses relations
        $order = $this->DeliveryNotes->Orders->findByUuid($orderUuid)
            ->contain([
                    'Customers', 
                    'OrderItems' => ['Products', 'DeliveryNoteItems'] // Crucial pour le calcul du déjà livré
                ])
            ->firstOrFail();

        $deliveryNote = $this->DeliveryNotes->newEmptyEntity();

        if ($this->request->is('post')) {
            // Mapping des données du formulaire
            $deliveryNote = $this->DeliveryNotes->patchEntity($deliveryNote, $this->request->getData());

            // Initialisation des données système obligatoires (Contourne l'erreur 1452)
            $deliveryNote->company_id      = $user->company_id;
            $deliveryNote->agency_id       = $user->agency_id;
            $deliveryNote->user_id         = $user->id;
            $deliveryNote->customer_id     = $order->customer_id;
            $deliveryNote->order_id        = $order->id;
            $deliveryNote->delivery_number = $this->_generateBLNumber();
            $deliveryNote->delivery_date   = new \Cake\I18n\DateTime();

            try {
                // Utilisation de la méthode de Table que nous avons créée
                // Elle gère la transaction, les items, et les dettes clients
                $success = $this->DeliveryNotes->getConnection()->transactional(function () use ($deliveryNote, $order, $user) {
                    
                    // Sauvegarde de l'entête du BL
                    if (!$this->DeliveryNotes->save($deliveryNote)) {
                        throw new Exception(__("Erreur lors de la création du Bon de Livraison."));
                    }

                    // Appel de la logique métier stricte (Items + Dettes)
                    $itemsData = $this->request->getData('items') ?? [];
                    return $this->DeliveryNotes->processPartialDelivery($deliveryNote, $itemsData, $user);
                });

                if ($success) {
                    $this->Flash->success(__('Le Bon de Livraison {0} a été validé et la dette client mise à jour.', $deliveryNote->delivery_number));
                    return $this->redirect(['controller' => 'Orders', 'action' => 'pointer']);
                }

            } catch (Exception $e) {
                // Capture les erreurs (ex: quantité dépassant le reste à livrer)
                $this->Flash->error($e->getMessage());
            }
        }

        $this->set(compact('deliveryNote', 'order'));
    }


    /**
     * Création d'un Bon de Livraison avec mise à jour automatique des reliquats
     */
    public function addStaff($orderUuid = null)
    {
        $deliveryNote = $this->DeliveryNotes->newEmptyEntity();
        $user = $this->request->getAttribute('identity');
        $agencyId = $user ? $user->get('agency_id') : null;
        $companyId = $user ? $user->get('company_id') : null;
        $userId = $user ? $user->get('id') : null;


        if (!$agencyId) {
            $this->Flash->error(__('Votre compte n\'est lié à aucune agence. Accès refusé.'));
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $ordersTable = $this->fetchTable('Orders');
        $order = null;

        // SCÉNARIO A : Si l'UUID est passé dans l'URL
        if ($orderUuid) {
            $order = $ordersTable->find()
                ->where([
                    'Orders.uuid' => $orderUuid,
                    'Orders.agency_id' => $agencyId
                ])
                ->contain(['Customers', 'Agencies', 'OrderItems' => ['Products', 'DeliveryNoteItems']])
                ->first();

            if (!$order) {
                $this->Flash->error(__('Commande introuvable ou accès non autorisé.'));
                return $this->redirect(['action' => 'addStaff']);
            }
        }

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            // Si on n'avait pas d'order via l'URL, on le cherche via le champ du formulaire
            if (!$order && !empty($data['order_uuid'])) {
                $order = $ordersTable->find()
                    ->where(['Orders.uuid' => $data['order_uuid'], 'Orders.agency_id' => $agencyId])
                    ->first();
            }

            if ($order) {
                // Préparation des données globales du Bon de Livraison
                $data['order_id'] = $order->id;
                $data['customer_id'] = $order->customer_id;
                $data['agency_id'] = $agencyId;
                $data['company_id'] = $companyId;
                $data['user_id'] = $userId;
                $data['delivery_number'] = $this->_generateBLNumber(); // Votre méthode interne

                // Injection des IDs dans les lignes du bon de livraison
                if (!empty($data['delivery_note_items'])) {
                    foreach ($data['delivery_note_items'] as $key => $item) {
                        $data['delivery_note_items'][$key]['order_id'] = $order->id;
                        $data['delivery_note_items'][$key]['customer_id'] = $order->customer_id;
                    }
                }

                $deliveryNote = $this->DeliveryNotes->patchEntity($deliveryNote, $data, [
                    'associated' => ['DeliveryNoteItems']
                ]);

                // --- TRANSACTION GLOBALE ---
                // On s'assure que si le stock échoue, le BL n'est pas créé
                $conn = ConnectionManager::get('default');
                try {
                    $success = $conn->transactional(function () use ($deliveryNote, $user) {
                        // 1. Sauvegarde du Bon de Livraison et de ses items
                        if (!$this->DeliveryNotes->save($deliveryNote)) {
                            throw new Exception("Erreur lors de la sauvegarde du bordereau.");
                        }


                        // On extrait les lignes brutes envoyées par le formulaire ('delivery_note_items')
                        $rawItems = $this->request->getData('delivery_note_items') ?? [];
                        $itemsData = [];

                        foreach ($rawItems as $item) {
                            $itemId = isset($item['order_item_id']) ? (int)$item['order_item_id'] : 0;
                            // On supporte à la fois 'quantity' ou 'quantity_delivered' selon ton HTML
                            $qty = isset($item['quantity_delivered']) ? (int)$item['quantity_delivered'] : (int)($item['quantity'] ?? 0);

                            if ($itemId > 0 && $qty > 0) {
                                // On reconstruit le format associatif exact attendu : [id => ['quantity' => X]]
                                $itemsData[$itemId] = [
                                    'quantity' => $qty
                                ];
                            }
                        }
                        // Appel de la logique métier stricte (Items + Dettes)
                        return $this->DeliveryNotes->processPartialDelivery($deliveryNote, $itemsData, $user);
                    });

                    if ($success) {
                        $this->Flash->success(__('Bordereau de livraison créé et reliquats mis à jour.'));
                        return $this->redirect(['controller' => 'Orders', 'action' => 'orderList', 'confirmed']);
                    }
                } catch (Exception $e) {
                    // Capture l'erreur de "Sur-livraison" de votre Service ou erreur SQL
                    $this->Flash->error(__('Échec de la livraison : ' . $e->getMessage()));
                }
            } else {
                $this->Flash->error(__('Veuillez sélectionner une commande valide.'));
            }
        }

        // Liste des commandes en attente pour le sélecteur (Numéro + Nom Client)
        $pendingOrders = $ordersTable->find()
            ->select([
                'Orders.uuid',
                // On crée un champ virtuel combiné : "N° COMMANDE - NOM CLIENT"
                'display_label' => $ordersTable->query()->func()->concat([
                    'Orders.order_number' => 'identifier',
                    ' - ',
                    'Customers.first_name' => 'identifier',
                    ' ',
                    'Customers.last_name' => 'identifier'
                ])
            ])
            ->join([
                'table' => 'customers',
                'alias' => 'Customers',
                'type' => 'INNER',
                'conditions' => 'Customers.id = Orders.customer_id',
            ])
            ->where([
                'Orders.agency_id' => $agencyId,
                'Orders.status IN' => [3] // Vos statuts applicables
            ])
            ->orderBy(['Orders.created' => 'DESC'])
            ->all()
            // On transforme le résultat en un tableau clé/valeur associatif [uuid => display_label]
            ->combine('uuid', 'display_label')
            ->toArray();

        $this->set(compact('deliveryNote', 'order', 'pendingOrders'));
    }

    /**
     * Liste des bons de livraison avec filtrage contextuel.
     * 
     * @param string|null $filter Le type de liste (recent, mine, all)
     */
    public function deliveryList(?string $filter = 'all')
    {
        $identity = $this->request->getAttribute('identity');
        $userId = $identity ? $identity->get('id') : null;
        $agencyId = $identity ? $identity->get('current_agency_id') : null;
        $companyId = $identity ? $identity->get('current_company_id') : null;

        $query = $this->DeliveryNotes->find()
            ->contain(['Customers', 'Orders', 'Users', 'Agencies']);

        // --- LOGIQUE DE RESTRICTION ---
        if ($agencyId) {
            // SCÉNARIO A : L'utilisateur appartient à une agence (Employé)
            $query->where([
                'DeliveryNotes.company_id' => $companyId,
                'DeliveryNotes.agency_id' => $agencyId
            ]);
            $agencies = null; // On ne passe pas la liste des agences à la vue
        } else {
            // SCÉNARIO B : L'utilisateur n'a pas d'agence (Admin Société)
            // On restreint au moins à sa société pour ne pas voir les concurrents
            $query->where(['DeliveryNotes.company_id' => $companyId]);
            
            // On récupère la liste des agences de la société pour le filtre
            $agencies = $this->fetchTable('Agencies')->find('list')
                ->where(['company_id' => $companyId])
                ->toArray();

            // Si l'admin a choisi une agence spécifique dans le menu déroulant
            $selectedAgency = $this->request->getQuery('agency_id');
            if (!empty($selectedAgency)) {
                $query->where(['DeliveryNotes.agency_id' => $selectedAgency]);
            }
        }

        // --- FILTRES CONTEXTUELS ---
        match ($filter) {
            'recent' => $query->where(['DeliveryNotes.delivery_date >=' => new FrozenTime('-7 days')]),
            'mine'   => $query->where(['DeliveryNotes.user_id' => $userId]),
            default  => $query,
        };

        // --- RECHERCHE ---
        $search = $this->request->getQuery('q');
        if (!empty($search)) {
            $query->where(['OR' => [
                'DeliveryNotes.delivery_number LIKE' => "%$search%",
                'Orders.order_number LIKE' => "%$search%",
                'Customers.last_name LIKE' => "%$search%",
                'Customers.phone LIKE' => "%$search%",
            ]]);
        }

        $deliveries = $this->paginate($query->orderBy(['DeliveryNotes.delivery_date' => 'DESC']));

        $this->set(compact('deliveries', 'filter', 'search', 'agencies'));
    }


    public function getOrderItems($uuid = null)
    {
        $this->viewBuilder()->setLayout('ajax'); // Pas de layout (header/footer)
        
        $identity = $this->request->getAttribute('identity');
        $agencyId = $identity ? $identity->get('agency_id') : null;

        $order = $this->fetchTable('Orders')->find()
            ->where(['Orders.uuid' => $uuid, 'Orders.agency_id' => $agencyId])
            ->contain(['OrderItems.Products', 'Customers'])
            ->firstOrFail();

        $this->set(compact('order'));
    }

    /**
     * Générateur de numéro de BL unique
     */
    private function _generateBLNumber(): string
    {
        return 'BL-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
    }

    /**
     * Logique de mise à jour automatique du statut
     */
    private function updateOrderStatus($orderId) {
        $order = $this->DeliveryNotes->Orders->get($orderId, contain: ['OrderItems.DeliveryNoteItems']);
        $isFullyDelivered = true;

        foreach ($order->order_items as $item) {
            $delivered = array_sum(array_column($item->delivery_note_items, 'quantity_delivered'));
            if ($delivered < $item->quantity) {
                $isFullyDelivered = false;
                break;
            }
        }

        if ($isFullyDelivered) {
            $order->status = 4; // Statut Livré
            $order->delivered_at = new \DateTime();
            $order->delivered_by = $this->Authentication->getIdentity()->get('id');
            $this->DeliveryNotes->Orders->save($order);
        }
    }

    /**
     * Edit method
     *
     * @param string|null $id Delivery Note id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($uuid = null)
    {
        $deliveryNote = $this->DeliveryNotes->findByUuid($uuid)->first();
        if ($this->request->is(['patch', 'post', 'put'])) {
            $deliveryNote = $this->DeliveryNotes->patchEntity($deliveryNote, $this->request->getData());
            if ($this->DeliveryNotes->save($deliveryNote)) {
                $this->Flash->success(__('The delivery note has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The delivery note could not be saved. Please, try again.'));
        }
        $orders = $this->DeliveryNotes->Orders->find('list', limit: 200)->all();
        $customers = $this->DeliveryNotes->Customers->find('list', limit: 200)->all();
        $this->set(compact('deliveryNote', 'orders', 'customers'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Delivery Note id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $deliveryNote = $this->DeliveryNotes->get($id);
        if ($this->DeliveryNotes->delete($deliveryNote)) {
            $this->Flash->success(__('The delivery note has been deleted.'));
        } else {
            $this->Flash->error(__('The delivery note could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Méthode de modification sécurisée des quantités
     */
    public function editQuantities($uuid = null)
    {
        // 1. Sécurité : Identité et Rôles
        $identity = $this->request->getAttribute('identity');
        $role = $identity->get('role');
        $agencyId = $identity->get('agency_id');

        // 2. Récupération verrouillée par agence
        $deliveryNote = $this->DeliveryNotes->find()
            ->where([
                'DeliveryNotes.agency_id' => $agencyId, 
                'OR' => [
                    'Orders.uuid' => $uuid,
                    'DeliveryNotes.uuid' => $uuid
                ]
            ])
            ->contain(['DeliveryNoteItems.OrderItems.Products', 'Orders', 'Customers'])
            ->orderBy(['DeliveryNotes.delivery_date' => 'desc'])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            try {
                $this->DeliveryNotes->getConnection()->transactional(function () use ($deliveryNote, $role) {
                    $data = $this->request->getData();
                    $totalAdjustmentAmount = 0;

                    if (empty($data['delivery_note_items'])) {
                        throw new \Exception("Aucune donnée à modifier.");
                    }

                    foreach ($data['delivery_note_items'] as $itemData) {
                        // Récupération de l'item existant pour comparaison
                        $dnItem = $this->DeliveryNotes->DeliveryNoteItems->get($itemData['id'], [
                            'contain' => 'OrderItems'
                        ]);

                        $oldQty = (float)$dnItem->quantity_delivered;
                        $newQty = (float)$itemData['quantity_delivered'];

                        // Si aucune modification sur cet article, on passe
                        if ($oldQty === $newQty) continue;

                        // --- SÉCURITÉ 1 : RÔLES (Seul Manager peut réduire) ---
                        if ($newQty < $oldQty && !in_array($role, ['manager', 'admin'])) {
                            throw new \Exception("Action refusée : Seul un manager peut réduire une quantité livrée.");
                        }

                        // --- SÉCURITÉ 2 : LIMITE COMMANDE (Max autorisé) ---
                        // On calcule le max possible : Quantité commandée - Déjà livré par ailleurs
                        $maxAllowed = (float)$dnItem->order_item->quantity;
                        if ($newQty > $maxAllowed) {
                            throw new \Exception(sprintf(
                                "Dépassement interdit pour %s. Maximum commandé : %s", 
                                $dnItem->order_item->product->name, 
                                $maxAllowed
                            ));
                        }

                        // 3. Calcul impact financier (Delta * Prix Unitaire)
                        $unitPrice = (float)$dnItem->order_item->unit_price;
                        $lineDelta = ($newQty - $oldQty) * $unitPrice;
                        $totalAdjustmentAmount += $lineDelta;

                        // 4. Mise à jour de la ligne BL
                        $dnItem->quantity_delivered = $newQty;
                        $this->DeliveryNotes->DeliveryNoteItems->saveOrFail($dnItem);

                        // 5. Mise à jour du cumul dans OrderItems
                        $orderItem = $dnItem->order_item;
                        $orderItem->quantity_delivered = ($orderItem->quantity_delivered - $oldQty) + $newQty;
                        $this->DeliveryNotes->Orders->OrderItems->saveOrFail($orderItem);
                    }

                    // 6. Si impact financier, ajustement des soldes (dettes)
                    if (abs($totalAdjustmentAmount) > 0.001) {
                        $this->_adjustFinancialBalances($deliveryNote, $totalAdjustmentAmount);
                    }
                });

                $this->Flash->success(__('Corrections enregistrées. Soldes financiers recalculés.'));
                return $this->redirect(['controller' => 'Orders', 'action' => 'pointer']);

            } catch (\Exception $e) {
                $this->Flash->error(__("Erreur : ") . $e->getMessage());
            }
        }

        $this->set(compact('deliveryNote', 'role'));
    }

    
    /**
     * Ajuste les montants dus sur la commande et le compte client
     */
    protected function _adjustFinancialBalances($deliveryNote, $delta)
    {
        // A. Ajustement de la commande (Orders)
        $order = $this->DeliveryNotes->Orders->get($deliveryNote->order_id);
        $order->amount_due += $delta; 
        // Optionnel: si livraison totale, on peut changer le status ici
        $this->DeliveryNotes->Orders->saveOrFail($order);

        // B. Ajustement du Client Global (Customers)
        $customer = $this->DeliveryNotes->Customers->get($deliveryNote->customer_id);
        $customer->amount_due += $delta;
        $this->DeliveryNotes->Customers->saveOrFail($customer);

        // C. Ajustement du Client au niveau Agence (AgenciesCustomers)
        $acTable = $this->fetchTable('AgenciesCustomers');
        $agCustomer = $acTable->find()
            ->where([
                'agency_id' => $deliveryNote->agency_id,
                'customer_id' => $deliveryNote->customer_id
            ])
            ->first();

        if ($agCustomer) {
            $agCustomer->amount_due += $delta;
            $acTable->saveOrFail($agCustomer);
        }
    }

    
    /**
     * Ajuste les parametres de recherches pour les rapports de livraisons
     */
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

    /**
     * Affiche le formulaire de configuration du rapport
     */
    public function reportWizard()
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity ? $identity->get('company_id') : null;
        $agencyId = $identity ? $identity->get('agency_id') : null;

        // 2. Initialisation des tables
        $agenciesTable = $this->fetchTable('Agencies');
        $customersTable = $this->fetchTable('Customers');
        $usersTable = $this->fetchTable('Users');
        $productsTable = $this->fetchTable('Products');

        // 3. Préparation des requêtes de base
        $aquery = $agenciesTable->find('list')->where(['Agencies.company_id' => $companyId]);
        $cquery = $customersTable->find('list')->where(['Customers.company_id' => $companyId]);
        $uquery = $usersTable->find('list')->where(['Users.company_id' => $companyId]);
        $pquery = $productsTable->find('list')->where(['Products.company_id' => $companyId]);

        // 4. Application des restrictions d'agence (si applicable)
        if ($agencyId) {
            // Restriction Agence
            $aquery->where(['Agencies.id' => $agencyId]);

            // Clients liés à cette agence via AgenciesCustomers
            $cquery->innerJoinWith('Agencies', function ($q) use ($agencyId) {
                return $q->where(['Agencies.id' => $agencyId]);
            });

            // Utilisateurs liés à cette agence
            $uquery->innerJoinWith('Agencies', function ($q) use ($agencyId) {
                return $q->where(['Agencies.id' => $agencyId]);
            });

            // Produits liés à cette agence via AgenciesProducts
            $pquery->innerJoinWith('Agencies', function ($q) use ($agencyId) {
                return $q->where(['Agencies.id' => $agencyId]);
            });
        }

        // 5. Exécution des requêtes avec tri
        $agencies = $aquery->orderBy(['Agencies.name' => 'ASC'])->toArray();
        $customers = $cquery->orderBy(['last_name' => 'ASC'])->toArray();
        $users = $uquery->orderBy(['last_name' => 'ASC'])->toArray();
        
        // Correction ici : on utilise pquery et non uquery
        $products = $pquery->orderBy(['Products.name' => 'ASC'])->toArray();

        $this->set(compact('agencies', 'customers', 'users', 'products', 'agencyId'));
    }

    public function reportFinancialWizard()
    {
        $identity = $this->request->getAttribute('identity');
        
        // On récupère les agences (siège = toutes, agence = seulement la sienne)
        $agenciesQuery = $this->fetchTable('Agencies')->find('list');
        if (!empty($identity->agency_id)) {
            $agenciesQuery->where(['id' => $identity->agency_id]);
        }
        $agencies = $agenciesQuery->all();

        // Listes pour les filtres
        $customers = $this->DeliveryNotes->Customers->find('list', limit: 200)->all();
        
        // Produits : On réutilise la logique de filtrage par agence si nécessaire
        $productsQuery = $this->fetchTable('Products')->find('list');
        if (!empty($identity->agency_id)) {
            $productsQuery->innerJoinWith('AgenciesProducts')
                          ->where(['AgenciesProducts.agency_id' => $identity->agency_id]);
        }
        $products = $productsQuery->all();

        $this->set(compact('agencies', 'customers', 'products'));
    }

    public function getAgencyData($agencyId = null)
    {
        $this->request->allowMethod(['ajax', 'get']);
        
        $conditions = [];
        if ($agencyId) {
            $conditions = ['agency_id' => $agencyId];
        }

        $users = $this->fetchTable('Users')->find('list', ['conditions' => $conditions])->toArray();
        
        // Si vos produits sont liés aux agences via une table pivot ou agency_id
        $products = $this->fetchTable('Products')->find('list', ['conditions' => $conditions])->toArray();

        return $this->response->withType('application/json')
            ->withStringBody(json_encode(compact('users', 'products')));
    }


    public function generatePdfReport()
    {
        $data = $this->request->getData();
        if (!$data) return $this->redirect(['action' => 'reportWizard']);



        $company = $this->fetchTable('Companies')->get($this->request->getAttribute('identity')->get('current_company_id'));
        $agency = $this->fetchTable('Agencies')->get($this->request->getAttribute('identity')->get('current_agency_id'));
        $companyId = $company->id;

        // Délégation selon le type
        if ($data['report_type'] === 'detailed') {
            $viewData = $this->_getDetailedReportData($data, $companyId);
            $template = 'report_detailed';
        } else {
            $viewData = $this->_getGlobalReportData($data, $companyId);
            $template = 'report_global';
        }

        // Config PDF / Impression (identique à avant)
        $this->set(compact('company', 'agency'));
        $this->set($viewData);
        $this->set('data', $data);
        
        if ($data['output_format'] === 'pdf') {
            $this->viewBuilder()->setClassName('CakePdf.Pdf');
            $this->viewBuilder()->setOption('pdfConfig', ['orientation' => 'landscape', 'filename' => 'Rapport.pdf']);
        } else {
            $this->viewBuilder()->setLayout('ajax');
        }

        return $this->render($template);
    }

    /**
     * LOGIQUE DÉTAILLÉE
     */
    private function _getDetailedReportData(array $data, $companyId)
    {
        $query = $this->DeliveryNotes->find()->contain(['Agencies', 'Customers', 'Users', 'DeliveryNoteItems.Products'])
            ->where(['DeliveryNotes.company_id' => $companyId]);

        $query = $this->_applyFilters($query, $data);
        // debug($data);
        // debug($query);
        // exit;
        $results = $query->orderBy(['DeliveryNotes.delivery_date' => 'ASC'])->all()->toArray();

        return [
            'deliveries' => $results,
            'totalArticles' => array_sum(array_map(fn($row) => collection($row->delivery_note_items)->sumOf('quantity_delivered'), $results))
        ];
    }

    /**
     * LOGIQUE GLOBALE (Dynamique)
     */
    private function _getGlobalReportData(array $data, $companyId)
    {
        $groupBy = $data['group_by'] ?? 'product_id';
        $itemsTable = $this->fetchTable('DeliveryNoteItems');
        
        $query = $itemsTable->find()
            ->contain(['Products', 'DeliveryNotes.Customers', 'DeliveryNotes.Agencies', 'DeliveryNotes.Users'])
            ->where(['DeliveryNotes.company_id' => $companyId]);

        $query = $this->_applyFilters($query, $data);
        $allRows = $query->all()->toArray();

        // --- CALCUL DES STATS GLOBALES (Le bandeau supérieur) ---
        $totalQty = array_sum(array_column($allRows, 'quantity_delivered'));
        $distinctBL = count(array_unique(array_column($allRows, 'delivery_note_id')));
        $distinctProducts = count(array_unique(array_column($allRows, 'product_id')));
        
        // Trouver le produit le plus livré (Top Produit)
        $productCounts = [];
        foreach ($allRows as $row) {
            $name = $row->product->name;
            $productCounts[$name] = ($productCounts[$name] ?? 0) + $row->quantity_delivered;
        }
        arsort($productCounts);
        $topProductName = key($productCounts) ?: 'N/A';
        $topProductQty = current($productCounts) ?: 0;
        $topProductPercent = $totalQty > 0 ? round(($topProductQty / $totalQty) * 100, 1) : 0;

        // --- GROUPEMENT DYNAMIQUE (La hiérarchie) ---
        $groupedData = [];
        foreach ($allRows as $row) {
            // Détermination de la clé de groupe selon le choix user
            $groupKey = match($groupBy) {
                'customer_id' => $row->delivery_note->customer->last_name,
                'user_id' => $row->delivery_note->user->last_name,
                'agency_id' => $row->delivery_note->agency->name,
                'delivery_date' => $row->delivery_note->delivery_date->format('d/m/Y'),
                default => $row->product->name,
            };

            // Détermination du détail (ce qu'on affiche sous le groupe)
            $detailLabel = ($groupBy === 'product_id') 
                ? $row->delivery_note->customer->last_name // Si on groupe par produit, on détaille les clients
                : $row->product->name;                    // Sinon, on détaille les produits

            if (!isset($groupedData[$groupKey])) {
                $groupedData[$groupKey] = ['total' => 0, 'details' => []];
            }

            $groupedData[$groupKey]['total'] += $row->quantity_delivered;
            
            // On cumule par détail pour éviter les doublons si un client a plusieurs BL
            $groupedData[$groupKey]['details'][$detailLabel] = ($groupedData[$groupKey]['details'][$detailLabel] ?? 0) + $row->quantity_delivered;
        }

        return [
            'groupedData' => $groupedData,
            'stats' => [
                'totalQty' => $totalQty,
                'totalBL' => $distinctBL,
                'totalProducts' => $distinctProducts,
                'topProduct' => ['name' => $topProductName, 'percent' => $topProductPercent]
            ]
        ];
    }

    /**
     * HELPER DE FILTRAGE (Pour éviter la répétition)
     */
    private function _applyFilters($query, $data)
    {
        if (!empty($data['start_date'])) $query->where(['DeliveryNotes.delivery_date >=' => $data['start_date']. ' 00:00:00']);
        if (!empty($data['end_date'])) $query->where(['DeliveryNotes.delivery_date <=' => $data['end_date']. ' 23:59:59']);
        if (!empty($data['agency_id'])) $query->where(['DeliveryNotes.agency_id' => $data['agency_id']]);
        if (!empty($data['user_id'])) $query->where(['DeliveryNotes.user_id' => $data['user_id']]);
        if (!empty($data['customer_id'])) $query->where(['DeliveryNotes.customer_id' => $data['customer_id']]);

        // Filtre spécifique sur produit (Inner Join si product_id est présent)
        if (!empty($data['product_id'])) {
                // On utilise matching pour filtrer les BL qui possèdent au moins ce produit
                $query->matching('DeliveryNoteItems', function ($q) use ($data) {
                    return $q->where(['DeliveryNoteItems.product_id' => $data['product_id']]);
                });
                
                // IMPORTANT : Si tu veux que dans ton rapport détaillé, 
                // SEUL le produit filtré apparaisse (et pas les autres produits du même BL), 
                // il faut aussi filtrer le contain :
                $query->contain(['DeliveryNoteItems' => function ($q) use ($data) {
                    return $q->where(['DeliveryNoteItems.product_id' => $data['product_id']])
                             ->contain(['Products']);
                }]);
        }
        // Ajoute les autres filtres ici...
        return $query;
    }

}
