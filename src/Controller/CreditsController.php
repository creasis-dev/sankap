<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Credits Controller
 *
 * @property \App\Model\Table\CreditsTable $Credits
 */
class CreditsController extends AppController
{

    /**
     * Vue centrée uniquement sur les avoirs (Crédits) des clients
     * Conformément aux spécifications CakePHP 5.3+
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $session = $this->request->getSession();
        $isContextAgency = $session->check('Config.agency_id');

        // 1. Initialisation de la requête de base
        $query = $this->Credits->Customers->find()
            ->where(['Customers.credit_balance >' => 0]);

        if ($isContextAgency) {
            $agencyId = $session->read('Config.agency_id');
            $query->contain(['Agencies'])
                  ->innerJoinWith('Agencies', function ($q) use ($agencyId) {
                      return $q->where(['Agencies.id' => $agencyId]);
                  });
        } else {
            $query->contain(['Agencies']);
        }

        // 2. Extraction des données (Clonage pour préserver la requête d'origine pour les stats)
        $customers = $query->all();

        // 3. Calcul des statistiques en base de données selon l'API CakePHP 5.x
        $totalClients = $query->count();
        
        $globalCreditAmount = 0;
        $maxCreditAllocated = 0;

        if ($totalClients > 0) {
            // Utilisation correcte des fonctions SQL de CakePHP 5 pour éviter le sumOf() obsolète
            $statsQuery = $this->Credits->Customers->find();
            $statsQuery->select([
                'total_sum' => $statsQuery->func()->sum('Customers.credit_balance'),
                'max_val' => $statsQuery->func()->max('Customers.credit_balance')
            ])->where(['Customers.credit_balance >' => 0]);
            
            if ($isContextAgency) {
                $agencyId = $session->read('Config.agency_id');
                $statsQuery->innerJoinWith('Agencies', function ($q) use ($agencyId) {
                    return $q->where(['Agencies.id' => $agencyId]);
                });
            }

            $statsResult = $statsQuery->first();
            if ($statsResult) {
                $globalCreditAmount = $statsResult->get('total_sum') ?? 0;
                $maxCreditAllocated = $statsResult->get('max_val') ?? 0;
            }
        }

        $stats = [
            'total_clients_with_credit' => $totalClients,
            'global_credit_amount' => $globalCreditAmount,
            'max_credit_allocated' => $maxCreditAllocated
        ];

        $this->set(compact('customers', 'stats', 'isContextAgency'));
    }

    /**
     * Liste des avoirs - Étanche en agence, libre au siège
     */
    public function list()
    {
        $identity = $this->Authentication->getIdentity();
        $companyId = (int)$identity->get('company_id');
        $userRole = $identity->get('role');
        $userAgencyId = $identity->get('agency_id');

        // 1. Définition des conditions de base (Multi-tenant)
        $conditions = [
            'Credits.company_id' => $companyId,
            'Credits.deleted_at IS' => null
        ];

        // 2. FORCE L'ÉTANCHÉITÉ : Si c'est un manager, on restreint STRICTEMENT à son agence
        $isManager = ($userRole === 'manager' && !empty($userAgencyId));
        if ($isManager) {
            $conditions['Credits.agency_id'] = (int)$userAgencyId;
        } else {
            // Contexte siège (Libre) : On permet de filtrer par agence via un formulaire GET
            $filterAgencyId = $this->request->getQuery('agency_id');
            if (!empty($filterAgencyId)) {
                $conditions['Credits.agency_id'] = (int)$filterAgencyId;
            }
        }

        // 3. Récupération des données avec pagination ou liste simple
        $query = $this->Credits->find()
            ->contain(['Customers', 'Agencies', 'Users']) // Jointures nécessaires
            ->where($conditions)
            ->orderBy(['Credits.created' => 'DESC']);

        $credits = $this->paginate($query, ['limit' => 25]);

        // 4. Si contexte siège, on récupère la liste des agences pour le menu déroulant de filtrage
        $agencies = [];
        if (!$isManager) {
            $agencies = $this->Credits->Agencies->find('list', keyField: 'id', valueField: 'name')
                ->where(['company_id' => $companyId])
                ->toArray();
        }

        $this->set(compact('credits', 'agencies', 'isManager'));
    }

    /**
     * View method
     *
     * @param string|null $id Credit id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $credit = $this->Credits->get($id, contain: ['Companies', 'Agencies', 'Customers', 'Sessions', 'Payments', 'Users']);
        $this->set(compact('credit'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $credit = $this->Credits->newEmptyEntity();
        if ($this->request->is('post')) {
            $credit = $this->Credits->patchEntity($credit, $this->request->getData());
            if ($this->Credits->save($credit)) {
                $this->Flash->success(__('The credit has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The credit could not be saved. Please, try again.'));
        }
        $companies = $this->Credits->Companies->find('list', limit: 200)->all();
        $agencies = $this->Credits->Agencies->find('list', limit: 200)->all();
        $customers = $this->Credits->Customers->find('list', limit: 200)->all();
        $sessions = $this->Credits->Sessions->find('list', limit: 200)->all();
        $payments = $this->Credits->Payments->find('list', limit: 200)->all();
        $users = $this->Credits->Users->find('list', limit: 200)->all();
        $this->set(compact('credit', 'companies', 'agencies', 'customers', 'sessions', 'payments', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Credit id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $credit = $this->Credits->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $credit = $this->Credits->patchEntity($credit, $this->request->getData());
            if ($this->Credits->save($credit)) {
                $this->Flash->success(__('The credit has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The credit could not be saved. Please, try again.'));
        }
        $companies = $this->Credits->Companies->find('list', limit: 200)->all();
        $agencies = $this->Credits->Agencies->find('list', limit: 200)->all();
        $customers = $this->Credits->Customers->find('list', limit: 200)->all();
        $sessions = $this->Credits->Sessions->find('list', limit: 200)->all();
        $payments = $this->Credits->Payments->find('list', limit: 200)->all();
        $users = $this->Credits->Users->find('list', limit: 200)->all();
        $this->set(compact('credit', 'companies', 'agencies', 'customers', 'sessions', 'payments', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Credit id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $credit = $this->Credits->get($id);
        if ($this->Credits->delete($credit)) {
            $this->Flash->success(__('The credit has been deleted.'));
        } else {
            $this->Flash->error(__('The credit could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }



    /**
     * Importation des clients via Excel et génération automatique
     * des avoirs initiales sous forme de commandes d'initialisation.
     * Colonnes : A: Prénom, B: Nom, C: Téléphone, D: Avoirs,
     */
    public function importCredits()
    {
        $identity = $this->request->getAttribute('identity');
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;
        $currentUserId = $identity ? $identity->get('id') : null;

        // 1. Récupération des agences avec arguments nommés (PHP 8+)
        $query = $this->Credits->Agencies->find('list', keyField: 'id', valueField: 'name');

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
                        $creditBalance = (float)($row[3] ?? 0);

                        // A. Recherche ou Création du Client (Table 'customers')
                        $customer = $this->Customers->find()
                            ->where(['company_id' => $companyId])
                            ->where(['OR' => [['last_name' => $lastName], ['phone' => $phone]]])
                            ->first();

                        if (!$customer) {
                            $customer = $this->Credits->Customers->newEntity([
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
                        $agencyCustomer = $this->fetchTable('AgenciesCustomers')->find()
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
                            $agencyCustomer = $this->fetchTable('AgenciesCustomers')->newEntity([
                                'company_id' => $companyId,
                                'agency_id' => $targetAgencyId,
                                'customer_id' => $customer->id,
                                'amount_due' => $amountDue,
                                'credit_balance' => $creditBalance,
                            ]);
                        }
                        $this->fetchTable('AgenciesCustomers')->saveOrFail($agencyCustomer);

                        // C. Ajout immédiat sur la fiche globale du client (Somme de ses agences)
                        $customer->amount_due = (float)$customer->amount_due + $amountDue;
                        $customer->credit_balance = (float)$customer->credit_balance + $creditBalance;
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
                            $agency = $this->Credits->Agencies->get($targetAgencyId);
                            $agency->debt += $amountDue;
                            $this->Credits->Agencies->saveOrFail($agency);
                        }

                        // f. Mise à jour de la dette en avoirs globale de l'agence (Table 'agencies')
                        if ($creditBalance > 0) {
                            $agency = $this->Credits->Agencies->get($targetAgencyId);
                            $agency->total_payables += $creditBalance;
                            $this->Credits->Agencies->saveOrFail($agency);
                        }
                    }
                });

                $this->Flash->success(__('L\'importation a été effectuée avec succès et les commandes de régularisation ont été créées.'));
            } catch (\Exception $e) {
                $this->Flash->error(__('Erreur : ' . $e->getMessage()));
            }

            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('agencies'));
    }
}
