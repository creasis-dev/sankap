<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Utility\Text;
use Cake\Datasource\ConnectionManager;

/**
 * Payments Controller
 *
 * @property \App\Model\Table\PaymentsTable $Payments
 */
class PaymentsController extends AppController
{
    // payments cibles
    public function index()
    {
        $user = $this->Authentication->getIdentity()->getOriginalData();
        $data = $this->request->getQueryParams(); // Récupère les filtres passés en URL (?search=...&start_date=...)

        $query = $this->Payments->find()
            ->contain(['Orders', 'Customers', 'Users', 'PaymentMethods', 'Agencies'])
            ->where([
                'Payments.deleted_at IS' => null,  'Payments.order_id IS NOT' => null]);

        $agencies_query = $this->fetchTable('Agencies')->find('list', keyField: 'id', valueField: 'name');
        if (!is_null($user->current_agency_id)) {
            // code...
            $agencies_query->where(['id' => $user->current_agency_id]);
            $query->where(['Payments.agency_id' => $user->current_agency_id]);
            // debug($user->agency_id);
        }

        // Application stricte de la sécurité et des filtres
        $query = $this->_applyFilters($query, $data);

        $payments = $this->paginate($query);

        // Chargement de la liste des agences pour le formulaire de filtrage de la vue
        $session = $this->request->getSession();
        $user = $session->read('Auth.User');
        
        if (empty($user['agency_id']) && empty($user['current_agency_id'])) {
            // Siège : Peut choisir parmi toutes les agences
        } else {
            // Agence locale : Le select se limite uniquement à son agence
            $userAgencyId = $user['current_agency_id'] ?? $user['agency_id'];
            $agencies = $this->fetchTable('Agencies')
                ->find('list', keyField: 'id', valueField: 'name')
                ->where(['id' => $userAgencyId])
                ->toArray();
        }

        $agencies = $agencies_query->toArray();
        $paymentMethods = $this->fetchTable('PaymentMethods')->find('list')->toArray();

        $this->set(compact('payments', 'agencies', 'paymentMethods'));
    }
    
    // paiements directs
    public function due()
    {
        $user = $this->Authentication->getIdentity()->getOriginalData();
        $data = $this->request->getQueryParams(); // Récupère les filtres passés en URL (?search=...&start_date=...)

        $query = $this->Payments->find()
                        ->contain(['Orders', 'Customers', 'Users', 'PaymentMethods', 'Agencies'])
                        // La condition est injectée directement dans la clause ON du LEFT JOIN
                        // ->leftJoinWith('Orders', function ($q) {
                        //     return $q->where(['Orders.net_amount' => 0]);
                        // })
                        ->where([
                            'Payments.status !=' => 'cancelled', // Sécurité pour exclure explicitement les annulés si besoin
                            'Payments.deleted_at IS' => null,
                            'Payments.order_id IS' => null
                        ]);

        $agencies_query = $this->fetchTable('Agencies')->find('list', keyField: 'id', valueField: 'name');
        if (!is_null($user->current_agency_id)) {
            // code...
            $agencies_query->where(['id' => $user->current_agency_id]);
            $query->where(['Payments.agency_id' => $user->current_agency_id]);
            // debug($user->agency_id);
        }

        // Application stricte de la sécurité et des filtres
        $query = $this->_applyFilters($query, $data);

        $payments = $this->paginate($query);

        // Chargement de la liste des agences pour le formulaire de filtrage de la vue
        $session = $this->request->getSession();
        $user = $session->read('Auth.User');
        
        if (empty($user['agency_id']) && empty($user['current_agency_id'])) {
            // Siège : Peut choisir parmi toutes les agences
        } else {
            // Agence locale : Le select se limite uniquement à son agence
            $userAgencyId = $user['current_agency_id'] ?? $user['agency_id'];
            $agencies = $this->fetchTable('Agencies')
                ->find('list', keyField: 'id', valueField: 'name')
                ->where(['id' => $userAgencyId])
                ->toArray();
        }

        $agencies = $agencies_query->toArray();
        $paymentMethods = $this->fetchTable('PaymentMethods')->find('list')->toArray();

        $this->set(compact('payments', 'agencies', 'paymentMethods'));
    }

    /**
     * Applique de manière étanche les restrictions de sécurité d'agence 
     * et les filtres dynamiques (recherche, dates, montants, utilisateurs).
     *
     * @param \Cake\ORM\Query\SelectQuery $query La requête à filtrer
     * @param array $data Les données de filtrage (request->getQueryParams() ou request->getData())
     * @return \Cake\ORM\Query\SelectQuery
     */
    protected function _applyFilters(\Cake\ORM\Query\SelectQuery $query, array $data): \Cake\ORM\Query\SelectQuery
    {
        $session = $this->request->getSession();
        $user = $session->read('Auth.User'); // Adaptez selon votre gestion de session

        // ==========================================
        // 1. SÉCURITÉ & ÉTANCHÉITÉ DES AGENCES
        // ==========================================
        
        // Si l'employé n'est PAS du siège (il a une agence assignée)
        if (!empty($user['agency_id']) || !empty($user['current_agency_id'])) {
            $userAgencyId = $user['current_agency_id'] ?? $user['agency_id'];
            
            // On le force strictement à voir uniquement les données de son agence
            $query->where(['Payments.agency_id' => $userAgencyId]);
        } else {
            // L'employé est du siège : il peut voir tout, OU filtrer sur une agence spécifique si demandée
            if (!empty($data['agency_id'])) {
                $query->where(['Payments.agency_id' => $data['agency_id']]);
            }
        }

        // ==========================================
        // 2. FILTRE DE RECHERCHE GLOBAL (Texte libre)
        // ==========================================
        if (!empty($data['search'])) {
            $search = trim($data['search']);
            $query->where([
                'OR' => [
                    'Payments.reference LIKE' => '%' . $search . '%',
                    'Orders.id LIKE' => '%' . $search . '%',
                    'Customers.last_name LIKE' => '%' . $search . '%',
                    'Customers.first_name LIKE' => '%' . $search . '%',
                    'Customers.phone LIKE' => '%' . $search . '%',
                    'Users.last_name LIKE' => '%' . $search . '%', // Utilisateur ayant encaissé
                    'Users.first_name LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        // ==========================================
        // 3. FILTRES SPÉCIFIQUES & AVANCÉS
        // ==========================================

        // Filtre par Date (Période)
        if (!empty($data['start_date'])) {
            $query->where(['Payments.created >=' => $data['start_date'] . ' 00:00:00']);
        }
        if (!empty($data['end_date'])) {
            $query->where(['Payments.created <=' => $data['end_date'] . ' 23:59:59']);
        }

        // Filtre par Montant (Tranche)
        if (!empty($data['min_amount'])) {
            $query->where(['Payments.amount >=' => (float)$data['min_amount']]);
        }
        if (!empty($data['max_amount'])) {
            $query->where(['Payments.amount <=' => (float)$data['max_amount']]);
        }

        // Filtre direct par Utilisateur (Encaisseur)
        if (!empty($data['user_id'])) {
            $query->where(['Payments.user_id' => $data['user_id']]);
        }

        // Filtre par Mode de paiement
        if (!empty($data['payment_method_id'])) {
            $query->where(['Payments.payment_method_id' => $data['payment_method_id']]);
        }

        return $query;
    }

    /**
     * Imputer les avoirs d'un client sur ses dettes (Commandes ou solde débiteur)
     */
    public function imputer($customerUuid = null)
    {
        $this->getRequest()->allowMethod(['post', 'get']);
        
        $session = $this->getRequest()->getSession();
        $user = $session->read('Auth');
        
        // Sécurité fallback session
        if (!$user && $this->request->getAttribute('identity')) {
            $user = $this->request->getAttribute('identity')->getOriginalData()->toArray();
        }
        
        $agencyId = $user['current_agency_id'] ?? $user['agency_id'] ?? null;
        
        if (!$agencyId) {
            $this->Flash->error(__('Erreur : Impossible d\'imputer l\'avoir, votre agence est introuvable.'));
            return $this->redirect($this->referer());
        }

        $cTable = $this->fetchTable('Customers');
        $acTable = $this->fetchTable('AgenciesCustomers');
        $ordersTable = $this->fetchTable('Orders');
        $paymentsTable = $this->fetchTable('Payments');
        $methodsTable = $this->fetchTable('PaymentMethods');

        // --- 1. SÉCURITÉ : VÉRIFICATION DE LA CAISSE ET DE LA SESSION OUVERTE ---
        // On cherche une session ouverte (status = 1) pour cet utilisateur
        $sessionCaisse = $paymentsTable->Sessions->find()
            ->where([
                'user_id' => $user['id'],
                'status' => 1 // Session ouverte
            ])
            ->first();

        // Blocage si pas de session ouverte OU si la session n'est pas rattachée à une caisse (till_id)
        if (!$sessionCaisse || empty($sessionCaisse->till_id)) {
            $this->Flash->error(__('Opération refusée : Vous devez avoir une session de caisse active et être assigné à une caisse physique pour imputer un avoir.'));
            return $this->redirect($this->referer());
        }

        // --- 2. RÉCUPÉRATION DES AVANTAGES/AVOIRS DU CLIENT ---
        $customer = $cTable->findByUuid($customerUuid)->first();
        if (!$customer) {
            $this->Flash->error(__('Client introuvable.'));
            return $this->redirect($this->referer());
        }
        
        $customerId = $customer->id;
        $acustomer = $acTable->findByCustomerId($customer->id)->where(['agency_id' => $agencyId])->first();

        if (!$acustomer || $acustomer->credit_balance <= 0) {
            $this->Flash->error(__('Ce client ne possède aucun avoir disponible dans votre agence.'));
            return $this->redirect($this->referer());
        }

        // Récupération de l'ID du mode de paiement "Avoir"
        $paymentMethod = $methodsTable->find()
            ->where(['OR' => [
                'name LIKE' => '%AVOIR%',
                'short_name LIKE' => '%AVOIR%',
            ]])
            ->first();

        if (!$paymentMethod) {
            $this->Flash->error(__('Configuration manquante : Le mode de paiement "Avoir" n\'existe pas.'));
            return $this->redirect($this->referer());
        }

        // Début de la transaction financière sécurisée
        $connection = ConnectionManager::get('default');
        $connection->begin();

        try {
            $totalImputed = 0;

            // --- 3. RECHERCHE DES COMMANDES NON PAYÉES (amount_due > 0) ---
            $orders = $ordersTable->find()
                ->where([
                    'customer_id' => $customerId,
                    'agency_id' => $agencyId,
                    'amount_due >' => 0
                ])
                ->orderBy(['created' => 'ASC']) // Traitement par ordre d'ancienneté
                ->toArray();

            // --- 4. TRAITEMENT DES COMMANDES EN COURS ---
            if (!empty($orders)) {
                foreach ($orders as $order) {
                    if ($acustomer->credit_balance <= 0) {
                        break; 
                    }

                    $paymentAmount = 0;
                    if ($order->amount_due <= $acustomer->credit_balance) {
                        $paymentAmount = $order->amount_due;
                    } else {
                        $paymentAmount = $acustomer->credit_balance;
                    }

                    // Création du Paiement avec traçabilité Session + Caisse
                    $payment = $paymentsTable->newEmptyEntity();
                    $payment->uuid = Text::uuid();
                    $payment->customer_id = $customerId;
                    $payment->agency_id = $agencyId;
                    $payment->company_id = $customer->company_id;
                    $payment->order_id = $order->id;
                    $payment->payment_method_id = $paymentMethod->id;
                    
                    // Injection des identifiants requis pour la traçabilité comptable
                    $payment->session_id = $sessionCaisse->id;
                    $payment->till_id = $sessionCaisse->till_id; // <--- AJOUT SÉCURITÉ
                    
                    $payment->user_id = $user['id'];
                    $payment->created_by = $user['id'];
                    $payment->amount = $paymentAmount;
                    $payment->amount_tendered = $paymentAmount;
                    $payment->amount_refunded = 0;
                    $payment->amount_retained = 0;
                    $payment->payment_date = new \Cake\I18n\DateTime('now');
                    $payment->reference = 'IMP-AVOIR-' . strtoupper(Text::uuid());

                    if (!$paymentsTable->save($payment)) {
                        throw new \Exception(__('Impossible de générer le reçu de paiement d\'imputation.'));
                    }

                    // Déduction sur la Commande
                    $order->amount_due = max(0, $order->amount_due - $paymentAmount);
                    if ($order->amount_due == 0 && $order->status == 3) {
                        $order->status = 4; 
                    }
                    $ordersTable->save($order);

                    // Déduction des soldes d'avoir globaux et locaux
                    $acustomer->credit_balance = max(0, $acustomer->credit_balance - $paymentAmount);
                    $customer->credit_balance = max(0, $customer->credit_balance - $paymentAmount);

                    $totalImputed += $paymentAmount;
                }
            }

            // --- 5. CAS DU CLIENT DÉBITEUR DIRECT (SANS COMMANDE) ---
            if ($acustomer->credit_balance > 0 && $acustomer->amount_due > 0) {
                $debtAmount = 0;
                if ($acustomer->amount_due <= $acustomer->credit_balance) {
                    $debtAmount = $acustomer->amount_due;
                } else {
                    $debtAmount = $acustomer->credit_balance;
                }

                // Génération du paiement direct avec traçabilité Session + Caisse
                $payment = $paymentsTable->newEmptyEntity();
                $payment->uuid = Text::uuid();
                $payment->customer_id = $customerId;
                $payment->agency_id = $agencyId;
                $payment->company_id = $customer->company_id;
                $payment->order_id = null;
                $payment->payment_method_id = $paymentMethod->id;
                
                // Injection des identifiants requis pour la traçabilité comptable
                $payment->session_id = $sessionCaisse->id;
                $payment->till_id = $sessionCaisse->till_id; // <--- AJOUT SÉCURITÉ
                
                $payment->user_id = $user['id'];
                $payment->created_by = $user['id'];
                $payment->amount = $debtAmount;
                $payment->amount_tendered = $debtAmount;
                $payment->amount_refunded = 0;
                $payment->amount_retained = 0;
                $payment->payment_date = new \Cake\I18n\DateTime('now');
                $payment->reference = 'IMP-DEB-' . strtoupper(Text::uuid());

                if (!$paymentsTable->save($payment)) {
                    throw new \Exception(__('Impossible d\'enregistrer le paiement direct de la dette.'));
                }

                // Ajustement des comptes débiteurs
                $acustomer->amount_due = max(0, $acustomer->amount_due - $debtAmount);
                $customer->amount_due = max(0, $customer->amount_due - $debtAmount);

                // Ajustement des soldes d'avoir restants
                $acustomer->credit_balance = max(0, $acustomer->credit_balance - $debtAmount);
                $customer->credit_balance = max(0, $customer->credit_balance - $debtAmount);

                $totalImputed += $debtAmount;
            }

            // Sauvegarde définitive des états des comptes clients
            $acTable->save($acustomer);
            $cTable->save($customer);

            // Validation finale en BDD
            $connection->commit();
            
            $this->Flash->success(__('Succès : Un montant de {0} F a été imputé avec succès sur les dettes du client.', number_format($totalImputed, 0, ',', ' ')));

        } catch (\Exception $e) {
            // En cas de bug, annulation complète
            $connection->rollback();
            $this->Flash->error(__('Échec de l\'imputation : ') . $e->getMessage());
        }

        return $this->redirect($this->referer());
    }

    /**
     * View method
     *
     * @param string|null $id Payment id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $payment = $this->Payments->get($id, contain: ['Companies', 'Agencies', 'Users', 'Orders', 'Sessions', 'PaymentMethods']);
        $this->set(compact('payment'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Payment id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $payment = $this->Payments->get($id);
        if ($this->Payments->delete($payment)) {
            $this->Flash->success(__('The payment has been deleted.'));
        } else {
            $this->Flash->error(__('The payment could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Ajouter un paiement (Option Antidate réservée aux Managers)
     * @param string|null $orderUuid ID de la commande à solder
     */
    public function addBackdated(string $orderUuid = null)
    {
        $session = $this->getRequest()->getSession();
        $user = $session->read('Auth');

        if (!$user && $this->request->getAttribute('identity')) {
            $user = $this->request->getAttribute('identity')->getOriginalData()->toArray();
        }

        // Sécurité Rôle Manager
        $allowedRoles = ['manager'];
        if (!in_array($user['role'] ?? '', $allowedRoles)) {
            $this->Flash->error(__('Accès refusé. Seul le Manager est autorisé à enregistrer des paiements antidatés.'));
            return $this->redirect($this->referer(['controller' => 'Customers', 'action' => 'pendingOrders']));
        }

        $ordersTable = $this->fetchTable('Orders');
        $order = $ordersTable->findByUuid($orderUuid)->contain(['Customers', 'Agencies'])->firstOrFail();

        $payment = $this->fetchTable('Payments')->newEmptyEntity();

        if ($this->getRequest()->is('post')) {
            $data = $this->getRequest()->getData();
            
            $data['order_id'] = $order->id;
            $data['agency_id'] = $order->agency_id;
            $data['company_id'] = $order->company_id;
            $data['created_by'] = $user['id']; 

            $payment = $this->fetchTable('Payments')->patchEntity($payment, $data);

            if ($this->fetchTable('Payments')->save($payment)) {
                // Mise à jour du montant dû
                $order->amount_due = max(0, $order->amount_due - $payment->amount);
                if ($order->amount_due == 0 && $order->status == 3) {
                    $order->status = 4; 
                }
                $ordersTable->save($order);

                $this->Flash->success(__('Le paiement de {0} F a été enregistré avec succès.', number_format($payment->amount, 0, ',', ' ')));
                return $this->redirect(['controller' => 'Customers', 'action' => 'pendingOrders']);
            }
            $this->Flash->error(__('Impossible d\'enregistrer le paiement.'));
        }

        // CHARGEMENT DYNAMIQUE DEPUIS LA TABLE payment_methods
        // Adaptez 'keyField' (ex: 'id' ou 'code') et 'valueField' (ex: 'name' ou 'label') selon votre structure
        $paymentMethods = $this->fetchTable('PaymentMethods')
            ->find('list', 
                keyField: 'id', 
                valueField: 'name'
            )
            ->where([
                'PaymentMethods.company_id' => $order->company_id,
                'PaymentMethods.status' => 1 // Uniquement les méthodes actives
            ])
            ->orderBy(['PaymentMethods.name' => 'ASC'])
            ->toArray();

        $this->set(compact('payment', 'order', 'paymentMethods', 'user'));
    }

    /**
     * Action unique pour traiter les paiements normaux et antidatés (Modale)
     */
    public function processModalPayment()
    {
        $this->getRequest()->allowMethod(['post']);
        $session = $this->getRequest()->getSession();
        $user = $session->read('Auth');

        // Sécurité fallback session
        if (!$user && $this->request->getAttribute('identity')) {
            $user = $this->request->getAttribute('identity')->getOriginalData()->toArray();
        }

        $data = $this->getRequest()->getData();
        $paymentsTable = $this->fetchTable('Payments');
        $payment = $paymentsTable->newEmptyEntity();

        // 1. Détection et Sécurité Antidate
        $paymentDate = new \Cake\I18n\DateTime($data['date_paid'] ?? 'now');
        $isBackdated = !$paymentDate->isToday();
        
        if ($isBackdated) {
            $allowedRoles = ['manager'];
            if (!in_array($user['role'] ?? '', $allowedRoles)) {
                $this->Flash->error(__('Accès refusé : Seul un Manager peut enregistrer un paiement antidaté.'));
                return $this->redirect($this->referer());
            }
        }

        // 2. Préparation des données et forçage des types financiers
        $data['created_by'] = $user['id'];
        $data['user_id'] = $user['id'];
        $data['amount'] = floatval($data['amount'] ?? 0);
        $data['amount_tendered'] = floatval($data['amount_tendered'] ?? 0);
        $data['amount_refunded'] = floatval($data['amount_refunded'] ?? 0);

        if (isset($data['convert_to_credit']) && ($data['convert_to_credit'] == '1' || $data['convert_to_credit'] == 1)) {
            $data['amount_retained'] = $data['amount_refunded'];
            $data['amount_refunded'] = 0;
        } else {
            $data['amount_retained'] = 0;
        }

        $payment = $paymentsTable->patchEntity($payment, $data);
        $payment->payment_date = $paymentDate;

        // 3. LOGIQUE DES SCÉNARIOS (CONTEXTE ET SÉCURITÉ)
        $customerId = !empty($data['customer_id']) ? intval($data['customer_id']) : null;
        $agencyId = $user['current_agency_id'] ?? $user['agency_id'];

        if (!empty($data['order_id'])) {
            // --- SCÉNARIO 1 : Paiement lié à une commande ---
            $order = $this->fetchTable('Orders')->get($data['order_id']);
            
            // Sécurité critique : Vérifier que le client du formulaire est bien celui de la commande
            if ($customerId !== null && intval($order->customer_id) !== $customerId) {
                $this->Flash->error(__('Erreur de sécurité : Le client sélectionné ne correspond pas au propriétaire de la commande.'));
                return $this->redirect($this->referer());
            }

            // Correction : On charge le client et la relation agence qui manquaient dans le scénario 1
            $customer = $this->fetchTable('Customers')->get($order->customer_id);
            $acRelation = $this->fetchTable('AgenciesCustomers')->find()
                ->where(['customer_id' => $customer->id, 'agency_id' => $order->agency_id])
                ->first(); // <-- AJOUT DE first() ICI

            if (!$acRelation) {
                $this->Flash->error(__('Erreur : Ce client doit être attaché à votre agence pour la traçabilité du paiement.'));
                return $this->redirect($this->referer());
            } else {
                if ((float)$customer->amount_due < (float)$acRelation->amount_due) {
                    $error = (float)$acRelation->amount_due - (float)$customer->amount_due;
                    $customer->amount_due += $error;
                    $this->fetchTable('Customers')->save($customer);
                    $this->Flash->warning(__('Attention : Nous avons régularisé la dette globale de ce client, il y avait un écart de {0}.', $error));
                }
            }

            $payment->order_id = $order->id;
            $payment->agency_id = $order->agency_id;
            $payment->company_id = $order->company_id;
            $payment->customer_id = $order->customer_id; 
        } else {
            // --- SCÉNARIO 2 : Paiement libre / Acompte ---
            if (empty($customerId)) {
                $this->Flash->error(__('Erreur : Un client doit être spécifié pour un paiement libre.'));
                return $this->redirect($this->referer());
            }

            $customer = $this->fetchTable('Customers')->get($customerId);
            $payment->customer_id = $customer->id;
            $payment->agency_id = $agencyId;
            
            // Correction : Ajout de ->first() pour récupérer l'entité AgenciesCustomer
            $acRelation = $this->fetchTable('AgenciesCustomers')->find()
                ->where(['customer_id' => $customerId, 'agency_id' => $payment->agency_id])
                ->first(); // <-- AJOUT DE first() ICI

            if (!$acRelation) {
                $this->Flash->error(__('Erreur : Ce client doit être attaché à votre agence pour la traçabilité du paiement.'));
                return $this->redirect($this->referer());
            } else {
                if ((float)$customer->amount_due < (float)$acRelation->amount_due) {
                    $error = (float)$acRelation->amount_due - (float)$customer->amount_due;
                    $customer->amount_due += $error;
                    $this->fetchTable('Customers')->save($customer);
                    $this->Flash->warning(__('Attention : Nous avons régularisé la dette globale de ce client, il y avait un écart de {0}.', $error));
                }
            }

            $payment->company_id = $customer->company_id;
            $payment->order_id = null;
        }

        // 4. Vérification et association de la session de caisse ouverte
        $cashSession = $paymentsTable->Sessions->findByUserId($payment->user_id)
            ->where(['status IS' => 1])
            ->first();

        $payment->amount = $data['amount'];

        if ($payment->amount_tendered < $payment->amount) {
            $this->Flash->error(__('Toi même est ce que c\'est sérieux? : Tu veux encaisser plus que ce que tu as reçu?.'));
            return $this->redirect($this->referer());
        }

        if (!$cashSession) {
            $this->Flash->error(__('Accès refusé : Vous n\'avez pas de session de caisse ouverte.'));
            return $this->redirect($this->referer());
        }
        $payment->session_id = $cashSession->id;
        $payment->till_id = $user->till_id;
        $payment->uuid = \Cake\Utility\Text::uuid();


        // 5. Sauvegarde unique
        if ($paymentsTable->save($payment)) {
            $this->Flash->success(__('Paiement de {0} F enregistré avec succès.', number_format((float)$payment->amount, 0, ',', ' ')));
            return $this->redirect(['action' => 'receipt', $payment->uuid]);
        } else {
            $errors = $payment->getErrors();
            if (!empty($errors)) {
                $errorMsg = current(current($errors));
                $this->Flash->error($errorMsg);
            } else {
                $this->Flash->error(__('Erreur lors de l\'enregistrement du paiement.'));
            }
            return $this->redirect($this->referer());
        }
    }

    public function receipt($uuid = null)
    {
        // 1. Récupération du paiement avec toutes ses relations indispensables
        $payment = $this->Payments->find()
            ->where(['Payments.uuid' => $uuid])
            ->contain([
                'Orders', 
                'Customers', 
                'PaymentMethods', 
                'Users', 
                'Sessions',
                'Companies', // Optionnel : pour afficher le logo/nom de l'entreprise
                'Agencies'   // Optionnel : pour afficher l'adresse de la boutique
            ])
            ->firstOrFail(); // Renvoie une erreur 404 automatiquement si l'ID est invalide

        // 2. Désactivation du layout global de l'application (Sidebar, Navbar, etc.)
        // pour avoir une page blanche propre à l'impression
        $this->viewBuilder()->setLayout('ajax'); 

        $this->set(compact('payment'));
    }

    public function pointOfSale($uuid = null)
    {
        $this->viewBuilder()->setLayout('pos');
        $user = $this->request->getAttribute('identity')->getOriginalData();

        $session = $this->fetchTable('Sessions')->findByUuid($uuid)
            ->where([
                'Sessions.status' => 1,
                'Sessions.agency_id' => $user->agency_id,
                'Sessions.company_id' => $user->company_id,
                ])
            ->contain(['Users', 'Agencies'])
            ->firstOrFail();

        // On ne prend que les clients et les modes de paiement actifs
        $customers = $this->fetchTable('Customers')->find('list', keyField: 'id', valueField: 'last_name')->orderBy(['last_name' => 'ASC']);
        $paymentMethods = $this->fetchTable('PaymentMethods')->find('all')->where(['status' => 1]);


        $this->set(compact('session', 'customers', 'paymentMethods'));
    }

    public function searchPendingOrders()
    {
        $this->viewBuilder()->setLayout('ajax');
        $this->autoRender = false; // On ne veut pas de template .php

        $customerId = $this->request->getQuery('customer_id');
        $search = $this->request->getQuery('term');

        $query = $this->fetchTable('Orders')->find()
            ->where([
                'Orders.amount_due >' => 0,
                // 'Orders.status' => 4, // Ou ton code statut pour "Livré"
                'Orders.company_id' => $this->request->getAttribute('identity')->getOriginalData()->company_id
            ])
            ->contain(['Customers']);

        // Filtrage par client ou par numéro de commande
        if (!empty($customerId)) {
            $query->where(['Orders.customer_id' => $customerId]);
        }
        
        if (!empty($search)) {
            $query->where(['Orders.order_number LIKE' => '%' . $search . '%']);
        }

        $orders = $query->limit(10)->all();
        
        return $this->response->withType('application/json')
            ->withStringBody(json_encode($orders));
    }

    /**
     * Endpoint pour ajouter un paiement via AJAX depuis le POS
     */
    public function add()
    {
        $this->request->allowMethod(['post', 'ajax']);
        $paymentData = $this->request->getData();
        
        // On récupère la commande
        $ordersTable = $this->fetchTable('Orders');
        $order = $ordersTable->get($paymentData['order_id']);

        $payment = $this->Payments->newEmptyEntity();
        $paymentData['customer_id'] = $order->customer_id; // Assurez-vous qu'il n'est pas null
        $payment = $this->Payments->patchEntity($payment, $paymentData);

        $user = $this->request->getAttribute('identity')->getOriginalData();
        $payment->user_id = $user->id;
        $payment->company_id = $user->company_id;

        $conn = $this->Payments->getConnection();

        try {
            $result = $conn->transactional(function () use ($payment, $ordersTable, $order) {
                
                // 1. Sauvegarde du paiement (Lève une exception si erreur SQL)
                $this->Payments->saveOrFail($payment);

                // 2. Mise à jour de la commande
                $order->amount_due = $order->amount_due - $payment->amount;

                if ($order->amount_due === 0) {
                    $order->status = 5; 
                }

                // 3. Sauvegarde de la commande (Lève une exception si erreur)
                $ordersTable->saveOrFail($order);

                return true; // Succès total
            });

            $response = ['success' => true, 'message' => 'Paiement effectué'];

        } catch (\Exception $e) {
            // C'est ici que l'on capture l'erreur SQL ou le saveOrFail
            $response = [
                'success' => false, 
                'message' => "Erreur : " . $e->getMessage()
            ];
        }

        return $this->response->withType('application/json')
            ->withStringBody(json_encode($response));
    }

    public function quickAdd()
    {
        $this->request->allowMethod(['post', 'put']);
        $data = $this->request->getData();
        $paymentAmount = (float)$data['amount'];
        $orderId = $data['order_id'] ?? null;
        $customerId = $data['customer_id'];
        $user = $this->request->getAttribute('identity')->getOriginalData();

        $session = $this->fetchTable('Sessions')->findByUserId($user->id)->where(['status' => 1])->first();

        if ($session->can_receive_payment) {
            $ordersTable = $this->fetchTable('Orders');
            $acTable = $this->fetchTable('AgenciesCustomers');
            // 1. VERIFICATION : Le montant ne dépasse pas le dû de la commande
            if ($orderId) {
                $order = $ordersTable->get($orderId);//->contain(['Customers'])->first();
                if ($paymentAmount > $order->amount_due) {
                    $this->Flash->error(__("Erreur : Le montant ({0} CFA) dépasse le reste à payer de la commande ({1} CFA).", 
                        $paymentAmount, $order->amount_due));
                    return $this->redirect($this->request->referer());
                }
            }

            // $acData = $acTable->find()->where(['customer_id' => $order->customer_id, 'agency_id' => $user->agency_id])->first();
            // debug($order);
            // exit;
            // 2. ENREGISTRER LE PAIEMENT
            $payment = $this->Payments->newEntity($data);
            $payment->created_by = $user->id;
            $payment->user_id = $user->id;
            $payment->session_id = $session->id;
            $payment->company_id = $user->company_id;
            $payment->agency_id = $user->agency_id;
            
            if ($this->Payments->save($payment)) {
                $agency = $this->Payments->Agencies->get($payment->agency_id);

                $agency->gain += $payment->amount;
                $agency->cash_on_hand += $payment->amount;
                $agency->balance += $payment->amount;

                // $order->amount_due -= $payment->amount;
                // $order->customer->amount_due -= $payment->amount;
                // $acData->amount_due -= $payment->amount;

                $this->Payments->Agencies->save($agency);
                // $acTable->save($acData);
                // $ordersTable->save($order);
                // $ordersTable->Customers->save($order->customer);
                $this->Flash->success(__("Paiement de {0} CFA enregistré et dettes mises à jour.", $payment->amount));
                return $this->redirect($this->request->referer());
            }
            $this->Flash->error(__("Une erreur est survenue lors de la transaction"));
            return $this->redirect($this->request->referer());
        }
        
        $this->Flash->error(__("Vous n'avez pas de session ouverte pour pouvoir encaisser"));
    }

}
