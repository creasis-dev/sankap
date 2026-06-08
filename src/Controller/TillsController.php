<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Datasource\ConnectionManager;
use Cake\Http\Response;
use Cake\Http\Exception\NotFoundException;


/**
 * Tills Controller
 *
 * @property \App\Model\Table\TillsTable $Tills
 */
class TillsController extends AppController
{
    /**
     * Action d'ajout d'une caisse liée à une agence via son UUID
     * URL : /tills/add/{agencyUuid}
     */
    public function add($agencyUuid = null)
    {
        $check = $this->allowOnlyRoles(['owner', 'manager']);
        if ($check) {
            return $check; // Déclenche la redirection immédiate
        }

        if (empty($agencyUuid)) {
            $this->Flash->error(__('Paramètre UUID de l\'agence manquant.'));
            return $this->redirect(['controller' => 'Agencies', 'action' => 'index']);
        }

        // 1. Récupération de l'agence concernée
        $agenciesTable = $this->fetchTable('Agencies');
        $agency = $agenciesTable->find()
            ->where(['uuid' => $agencyUuid])
            ->select(['id', 'uuid', 'name', 'company_id'])
            ->first();

        if (!$agency) {
            $this->Flash->error(__('Agence introuvable ou inexistante.'));
            return $this->redirect(['controller' => 'Agencies', 'action' => 'index']);
        }

        $till = $this->Tills->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            // Injection automatique des données de contexte structurel
            $data['agency_id'] = $agency->id;
            $data['company_id'] = $agency->company_id;
            
            // Conversion de la checkbox "is_main" (si cochée = 1, sinon null pour l'index unique de la BD)
            $data['is_main'] = !empty($data['is_main']) ? 1 : null;

            $till = $this->Tills->patchEntity($till, $data);

            // Gestion de la traçabilité (Optionnel selon votre infrastructure)
            if ($this->Authentication->getIdentity()) {
                $till->created_by = $this->Authentication->getIdentity()->get('id');
            }

            // Transaction de sécurité : Si cette nouvelle caisse devient la principale, 
            // on rétrograde l'ancienne caisse principale de cette agence pour éviter de faire planter la contrainte UNIQUE SQL
            if ($till->is_main === 1) {
                $this->Tills->updateAll(
                    ['is_main' => null],
                    ['agency_id' => $agency->id, 'is_main' => 1]
                );
            }

            if ($this->Tills->save($till)) {
                $this->Flash->success(__('La caisse {0} a été configurée avec succès pour l\'agence {1}.', $till->name, $agency->name));
                
                // Redirection obligatoire vers la vue de l'agence parente à la fin
                return $this->redirect(['controller' => 'Agencies', 'action' => 'view', $agency->uuid]);
            }
            
            $this->Flash->error(__('Impossible d\'enregistrer la caisse. Veuillez vérifier les erreurs du formulaire.'));
        }

        $this->set(compact('till', 'agency'));
    }

    /**
     * Vue détaillée d'une caisse via son UUID
     * URL : /tills/view/{uuid}
     */
    public function view($uuid = null)
    {
        if (empty($uuid)) {
            $this->Flash->error(__('Caisse non spécifiée.'));
            return $this->redirect(['controller' => 'Agencies', 'action' => 'index']);
        }

        // 1. Chargement de la caisse avec ses sessions ET ses utilisateurs attitrés
        $till = $this->Tills->find()
            ->where(['Tills.uuid' => $uuid])
            ->contain([
                'Agencies', 
                'Users', // Charge les utilisateurs liés à cette caisse
                'Sessions' => function ($q) {
                    return $q->order(['Sessions.created' => 'DESC'])->limit(10);
                }
            ])
            ->first();

        if (!$till) {
            $this->Flash->error(__('Caisse introuvable.'));
            return $this->redirect(['controller' => 'Agencies', 'action' => 'index']);
        }

        // 2. Récupérer uniquement les employés de la MÊME agence dont le champ till_id est NULL
        // (Pour alimenter la boîte de dialogue d'assignation)
        $availableUsers = $this->fetchTable('Users')->find('list', 
                keyField: 'id',
                valueField: function ($user) {
                    return $user->first_name . ' ' . $user->last_name . ' (' . $user->role . ')';
                }
            )
            ->where([
                'agency_id' => $till->agency_id,
                'till_id IS' => null,
                'company_id IS NOT' => NULL // Uniquement le personnel actif
            ])
            ->all();

        // les 10 derniers trqnsferts
        $recentTransfers = $this->fetchTable('TillTransfers')->find()
            ->where([
                'OR' => [
                    'source_till_id' => $till->id,
                    'destination_till_id' => $till->id
                ]
            ])
            ->contain(['SourceTills', 'DestinationTills']) // Ajuste selon le nom de tes relations
            ->order(['TillTransfers.created' => 'DESC'])
            ->limit(10)
            ->all();

        // --- PRÉPARATION DES DONNÉES DU GRAPHIQUE ---
        $paymentsTable = $this->fetchTable('Payments'); 
        $expensesTable = $this->fetchTable('Expenses'); 

        // Définition des périodes
        $currentMonth = (int)date('m');
        $currentYear = (int)date('Y');

        $lastMonth = date('m', strtotime('-1 month'));
        $lastMonthYear = date('Y', strtotime('-1 month'));

        // Générer un tableau de 1 à 31 pour les jours du mois
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
        $daysArray = range(1, $daysInMonth);

        // Initialisation des tableaux de données avec des 0 pour chaque jour
        $currentMonthIncome = array_fill_keys($daysArray, 0);
        $lastMonthIncome = array_fill_keys($daysArray, 0);
        $currentMonthExpense = array_fill_keys($daysArray, 0);
        $lastMonthExpense = array_fill_keys($daysArray, 0);

        // 1. REQUÊTE POUR LE MOIS EN COURS
        // les encaissements
        $currentPayments = $paymentsTable->find()
            ->select([
                'day' => 'DAY(payment_date)',
                'total' => 'SUM(amount)'
            ])
            ->where([
                'till_id' => $till->id,
                'MONTH(payment_date)' => $currentMonth,
                'YEAR(payment_date)' => $currentYear,
                'status' => 'completed' // Uniquement les flux validés
            ])
            ->group(['DAY(payment_date)'])
            ->all();
        // les depenses
        $currentExpenses = $expensesTable->find()
            ->select([
                'day' => 'DAY(executed_at)',
                'total' => 'SUM(amount)'
            ])
            ->where([
                'till_id' => $till->id,
                'MONTH(executed_at)' => $currentMonth,
                'YEAR(executed_at)' => $currentYear,
                'status' => 'completed' // Uniquement les flux validés
            ])
            ->group(['DAY(executed_at)'])
            ->all();

        foreach ($currentPayments as $tx) {
            $day = (int)$tx->day;
            $currentMonthIncome[$day] = (float)$tx->total;
        }

        foreach ($currentExpenses as $tx) {
            $day = (int)$tx->day;
            $currentMonthExpense[$day] = (float)$tx->total;
        }

        // 2. REQUÊTE POUR LE MOIS PRÉCÉDENT
        // les encaissements
        $lastMonthPayments = $paymentsTable->find()
            ->select([
                'day' => 'DAY(payment_date)',
                'total' => 'SUM(amount)'
            ])
            ->where([
                'till_id' => $till->id,
                'MONTH(payment_date)' => $lastMonth,
                'YEAR(payment_date)' => $lastMonthYear
            ])
            ->group(['DAY(payment_date)'])
            ->all();
        // les depenses
        $lastMonthExpenses = $expensesTable->find()
            ->select([
                'day' => 'DAY(executed_at)',
                'total' => 'SUM(amount)'
            ])
            ->where([
                'till_id' => $till->id,
                'MONTH(executed_at)' => $lastMonth,
                'YEAR(executed_at)' => $lastMonthYear
            ])
            ->group(['DAY(executed_at)'])
            ->all();

        foreach ($lastMonthPayments as $tx) {
            $day = (int)$tx->day;
            $lastMonthIncome[$day] = (float)$tx->total;
        }

        foreach ($lastMonthExpenses as $tx) {
            $day = (int)$tx->day;
            $lastMonthExpense[$day] = (float)$tx->total;
        }

        // Emballage final des données pour la vue
        $chartData = [
            'days' => $daysArray,
            'current_month_income' => array_values($currentMonthIncome),
            'last_month_income' => array_values($lastMonthIncome),
            'current_month_expense' => array_values($currentMonthExpense),
            'last_month_expense' => array_values($lastMonthExpense),
        ];

        // --- FIN PRÉPARATION DES GRAPHIQUES ---

        // Envoi final à la vue
        $this->set(compact('till', 'availableUsers', 'recentTransfers', 'chartData'));
    }

    /**
     * Tableau de bord de la caisse de l'utilisateur connecté
     * * @return \Cake\Http\Response|null|void
     */
    public function myTill()
    {
        // 1. Récupérer l'utilisateur connecté
        $currentUser = $this->Authentication->getResult()->getData();
        
        if (!$currentUser || empty($currentUser->till_id)) {
            $this->Flash->error(__('Vous n\'avez aucune caisse attitrée pour le moment. Veuillez contacter un administrateur.'));
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $tillId = $currentUser->till_id;

        // 2. Chargement de la caisse avec ses sessions ET ses utilisateurs attitrés
        $till = $this->Tills->find()
            ->where(['Tills.id' => $tillId])
            ->contain([
                'Agencies', 
                'Users',
                'Sessions' => function ($q) {
                    return $q->order(['Sessions.created' => 'DESC'])->limit(10);
                }
            ])
            ->first();

        if (!$till) {
            $this->Flash->error(__('Caisse introuvable.'));
            return $this->redirect(['controller' => 'Agencies', 'action' => 'index']);
        }

        // 3. Récupérer uniquement les employés de la MÊME agence sans caisse
        $availableUsers = $this->fetchTable('Users')->find('list', 
                keyField: 'id',
                valueField: function ($user) {
                    return $user->first_name . ' ' . $user->last_name . ' (' . $user->role . ')';
                }
            )
            ->where([
                'agency_id' => $till->agency_id,
                'till_id IS' => null,
                'company_id IS NOT' => null
            ])
            ->all();

        // 4. Liste des caisses de destination valides (Même agence, SAUF la caisse actuelle, et actives)
        $destinationTills = $this->Tills->find('list', ['keyField' => 'id', 'valueField' => 'name'])
            ->where([
                'agency_id' => $till->agency_id,
                'id !=' => $till->id,
                'status' => 1
            ])
            ->all();

        // 5. Les 10 derniers transferts
        $recentTransfers = $this->fetchTable('TillTransfers')->find()
            ->where([
                'OR' => [
                    'source_till_id' => $till->id,
                    'destination_till_id' => $till->id
                ]
            ])
            ->contain(['SourceTills', 'DestinationTills'])
            ->order(['TillTransfers.created' => 'DESC'])
            ->limit(10)
            ->all();

        // 6. Les 10 derniers encaissements (Payments)
        $recentPayments = $this->fetchTable('Payments')->find()
            ->where(['till_id' => $till->id])
            ->contain(['Customers', 'PaymentMethods'])
            ->order(['Payments.created' => 'DESC'])
            ->limit(10)
            ->all();

        // 7. Les 10 dernières dépenses (Expenses)
        $recentExpenses = $this->fetchTable('Expenses')->find()
            ->where(['till_id' => $till->id])
            ->order(['Expenses.created' => 'DESC'])
            ->limit(10)
            ->all();

        // --- PRÉPARATION DES DONNÉES DES GRAPHIQUES COMPARES (N vs N-1) ---
        $paymentsTable = $this->fetchTable('Payments'); 
        $expensesTable = $this->fetchTable('Expenses'); 

        $currentMonth = (int)date('m');
        $currentYear = (int)date('Y');
        
        $lastMonthTime = strtotime('-1 month');
        $lastMonth = (int)date('m', $lastMonthTime);
        $lastMonthYear = (int)date('Y', $lastMonthTime);

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
        $daysArray = range(1, $daysInMonth);

        $currentMonthIncome = array_fill_keys($daysArray, 0);
        $lastMonthIncome = array_fill_keys($daysArray, 0);
        $currentMonthExpense = array_fill_keys($daysArray, 0);
        $lastMonthExpense = array_fill_keys($daysArray, 0);

        // Evolution N : Mois en Cours
        $currentPayments = $paymentsTable->find()
            ->select(['day' => 'DAY(payment_date)', 'total' => 'SUM(amount)'])
            ->where(['till_id' => $till->id, 'MONTH(payment_date)' => $currentMonth, 'YEAR(payment_date)' => $currentYear, 'status' => 'completed'])
            ->group(['DAY(payment_date)'])->all();

        $currentExpenses = $expensesTable->find()
            ->select(['day' => 'DAY(executed_at)', 'total' => 'SUM(amount)'])
            ->where(['till_id' => $till->id, 'MONTH(executed_at)' => $currentMonth, 'YEAR(executed_at)' => $currentYear, 'status' => 'executed'])
            ->group(['DAY(executed_at)'])->all();

        foreach ($currentPayments as $tx) { $currentMonthIncome[(int)$tx->day] = (float)$tx->total; }
        foreach ($currentExpenses as $tx) { $currentMonthExpense[(int)$tx->day] = (float)$tx->total; }

        // Evolution N-1 : Mois Précédent
        $lastMonthPayments = $paymentsTable->find()
            ->select(['day' => 'DAY(payment_date)', 'total' => 'SUM(amount)'])
            ->where(['till_id' => $till->id, 'MONTH(payment_date)' => $lastMonth, 'YEAR(payment_date)' => $lastMonthYear, 'status' => 'completed'])
            ->group(['DAY(payment_date)'])->all();

        $lastMonthExpenses = $expensesTable->find()
            ->select(['day' => 'DAY(executed_at)', 'total' => 'SUM(amount)'])
            ->where(['till_id' => $till->id, 'MONTH(executed_at)' => $lastMonth, 'YEAR(executed_at)' => $lastMonthYear, 'status' => 'completed'])
            ->group(['DAY(executed_at)'])->all();

        foreach ($lastMonthPayments as $tx) { $lastMonthIncome[(int)$tx->day] = (float)$tx->total; }
        foreach ($lastMonthExpenses as $tx) { $lastMonthExpense[(int)$tx->day] = (float)$tx->total; }

        // Répartition par Mode de Paiement N (Mois en cours)
        $methodDistributionN = $paymentsTable->find()
            ->select(['method_name' => 'PaymentMethods.name', 'total' => 'SUM(Payments.amount)'])
            ->contain(['PaymentMethods'])
            ->where(['Payments.till_id' => $till->id, 'MONTH(Payments.payment_date)' => $currentMonth, 'YEAR(Payments.payment_date)' => $currentYear, 'Payments.status' => 'completed'])
            ->group(['PaymentMethods.name'])->all();

        // Répartition par Mode de Paiement N-1 (Mois précédent)
        $methodDistributionN1 = $paymentsTable->find()
            ->select(['method_name' => 'PaymentMethods.name', 'total' => 'SUM(Payments.amount)'])
            ->contain(['PaymentMethods'])
            ->where(['Payments.till_id' => $till->id, 'MONTH(Payments.payment_date)' => $lastMonth, 'YEAR(Payments.payment_date)' => $lastMonthYear, 'Payments.status' => 'completed'])
            ->group(['PaymentMethods.name'])->all();

        // Unification des structures de clés pour le graphique comparatif des modes
        $methodsData = [];
        foreach ($methodDistributionN as $item) {
            $methodsData[$item->method_name]['N'] = (float)$item->total;
        }
        foreach ($methodDistributionN1 as $item) {
            $methodsData[$item->method_name]['N1'] = (float)$item->total;
        }

        $methodsLabels = array_keys($methodsData);
        $methodsValuesN = [];
        $methodsValuesN1 = [];

        foreach ($methodsLabels as $label) {
            $methodsValuesN[] = $methodsData[$label]['N'] ?? 0.0;
            $methodsValuesN1[] = $methodsData[$label]['N1'] ?? 0.0;
        }

        $chartData = [
            'days' => $daysArray,
            'current_month_income' => array_values($currentMonthIncome),
            'last_month_income' => array_values($lastMonthIncome),
            'current_month_expense' => array_values($currentMonthExpense),
            'last_month_expense' => array_values($lastMonthExpense),
            'methods_labels' => $methodsLabels,
            'methods_values_n' => $methodsValuesN,
            'methods_values_n1' => $methodsValuesN1,
        ];

        $this->set(compact('till', 'availableUsers', 'destinationTills', 'recentTransfers', 'recentPayments', 'recentExpenses', 'chartData'));
    }

    public function createTransfer($tillUuid = null)
    {
        $this->request->allowMethod(['post']);
        $currentUser = $this->Authentication->getResult()->getData();
        
        // 1. Récupérer la caisse source avec un verrou ou de manière stricte
        $sourceTill = $this->Tills->findByUuid($tillUuid)->firstOrFail();

        $transfersTable = \Cake\ORM\TableRegistry::getTableLocator()->get('TillTransfers');
        $transfer = $transfersTable->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $amount = (float)($data['amount'] ?? 0);
            $destinationTillId = $data['destination_till_id'] ?? null;

            // Sécurité : Validation basique du montant
            if ($amount <= 0) {
                $this->Flash->error(__('Le montant du transfert doit être supérieur à 0.'));
                return $this->redirect(['action' => 'myTill']);
            }

            // Sécurité : On ne peut pas transférer vers la même caisse
            if ((int)$destinationTillId === $sourceTill->id) {
                $this->Flash->error(__('La caisse de destination ne peut pas être identique à la caisse de départ.'));
                return $this->redirect(['action' => 'myTill']);
            }

            // 2. Récupérer la caisse de destination
            try {
                $destinationTill = $this->Tills->get($destinationTillId);
            } catch (\Cake\Datasource\Exception\RecordNotFoundException $e) {
                $this->Flash->error(__('La caisse de destination sélectionnée n\'existe pas.'));
                return $this->redirect(['action' => 'myTill']);
            }

            // Sécurité : Vérifier le solde de la caisse émettrice
            if ($sourceTill->net_balance < $amount) {
                $this->Flash->error(__('Solde insuffisant dans la caisse de départ. Solde disponible : ' . number_format($sourceTill->net_balance) . ' FCFA.'));
                return $this->redirect(['action' => 'myTill']);
            }

            // Sécurité : Est-ce que les caisses appartiennent à la même agence / compagnie ?
            if ($destinationTill->agency_id !== $sourceTill->agency_id) {
                $this->Flash->error(__('Les transferts inter-agences ne sont pas autorisés via ce guichet.'));
                return $this->redirect(['action' => 'myTill']);
            }

            // 3. Préparer les données pour l'historique TillTransfers
            // Génération d'une référence unique si non fournie
            $data['reference'] = $data['reference'] ?? 'TRF-' . strtoupper(uniqid());
            $data['company_id'] = $sourceTill->company_id;
            $data['agency_id'] = $sourceTill->agency_id;
            $data['source_till_id'] = $sourceTill->id;
            $data['status'] = 'completed'; // Directement complété car validé par les soldes
            $data['created_by'] = $currentUser->id;

            $transfer = $transfersTable->patchEntity($transfer, $data);

            // 4. Lancement de la Transaction Atomique (Tout passe ou tout échoue)
            $connection = $this->Tills->getConnection();
            $connection->begin();

            try {
                // Étape A : Sauvegarder l'enregistrement du transfert
                if (!$transfersTable->save($transfer)) {
                    throw new \Exception(__('Erreur lors de l\'enregistrement du transfert.'));
                }

                // Étape B : Mettre à jour la caisse de départ (Sortie)
                $sourceTill->total_transfers_out += $amount;
                $sourceTill->net_balance -= $amount; // Diminution du solde net global
                if (!$this->Tills->save($sourceTill)) {
                    throw new \Exception(__('Impossible de mettre à jour le solde de la caisse source.'));
                }

                // Étape C : Mettre à jour la caisse d'arrivée (Entrée)
                $destinationTill->total_transfers_in += $amount;
                $destinationTill->net_balance += $amount; // Augmentation du solde net global
                if (!$this->Tills->save($destinationTill)) {
                    throw new \Exception(__('Impossible de mettre à jour le solde de la caisse de destination.'));
                }

                // Si toutes les étapes se sont déroulées sans encombre -> Validation en BDD
                $connection->commit();
                $this->Flash->success(__('Le transfert de ' . number_format($amount) . ' FCFA a été effectué avec succès de la caisse "' . $sourceTill->name . '" vers "' . $destinationTill->name . '".'));

            } catch (\Exception $e) {
                // En cas de bug, on annule tout l'argent revient à sa place initiale
                $connection->rollback();
                $this->Flash->error($e->getMessage() ?: __('Une erreur technique est survenue lors du transfert.'));
            }
        }
        
        return $this->redirect(['action' => 'myTill']);
    }

    /**
     * Assigner un utilisateur à la caisse
     */
    public function assignUser($tillUuid = null)
    {
        $check = $this->allowOnlyRoles(['owner', 'manager']);
        if ($check) {
            return $check; // Déclenche la redirection immédiate
        }

        $this->request->allowMethod(['post']);
        $till = $this->Tills->findByUuid($tillUuid)->select(['id', 'uuid'])->firstOrFail();
        $userId = $this->request->getData('user_id');

        if (!empty($userId)) {
            $usersTable = $this->fetchTable('Users');
            $user = $usersTable->get($userId);
            $user->till_id = $till->id; // On lui attribue la caisse
            
            if ($usersTable->save($user)) {
                $this->Flash->success(__('L\'utilisateur a été affecté à cette caisse.'));
            } else {
                $this->Flash->error(__('Erreur lors de l\'affectation.'));
            }
        }
        return $this->redirect(['action' => 'view', $till->uuid]);
    }

    /**
     * Dissocier un utilisateur de la caisse
     */
    public function removeUser($tillUuid = null, $userId = null)
    {
        $check = $this->allowOnlyRoles(['owner', 'manager']);
        if ($check) {
            return $check; // Déclenche la redirection immédiate
        }
        $this->request->allowMethod(['post', 'delete']);
        $till = $this->Tills->findByUuid($tillUuid)->select(['uuid'])->firstOrFail();
        
        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->get($userId);
        $user->till_id = null; // On libère l'utilisateur

        if ($usersTable->save($user)) {
            $this->Flash->success(__('L\'utilisateur a été détaché de cette caisse.'));
        } else {
            $this->Flash->error(__('Impossible de détacher l\'utilisateur.'));
        }
        return $this->redirect(['action' => 'view', $till->uuid]);
    }

    /**
     * Modification et configuration d'une caisse via son UUID
     * URL : /tills/edit/{uuid}
     */
    public function edit($uuid = null)
    {
        $check = $this->allowOnlyRoles(['owner', 'manager']);
        if ($check) {
            return $check; // Déclenche la redirection immédiate
        }

        if (empty($uuid)) {
            $this->Flash->error(__('Caisse non spécifiée.'));
            return $this->redirect(['controller' => 'Agencies', 'action' => 'index']);
        }

        // 1. Récupération de la caisse et de son agence liée
        $till = $this->Tills->find()
            ->where(['Tills.uuid' => $uuid])
            ->contain(['Agencies'])
            ->first();

        if (!$till) {
            $this->Flash->error(__('Caisse introuvable.'));
            return $this->redirect(['controller' => 'Agencies', 'action' => 'index']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            // Gestion de l'index unique de la caisse principale (1 = Oui, null = Non)
            $data['is_main'] = !empty($data['is_main']) ? 1 : null;

            $till = $this->Tills->patchEntity($till, $data);

            if ($this->Authentication->getIdentity()) {
                $till->modified_by = $this->Authentication->getIdentity()->get('id');
            }

            // Sécurité : Si cette caisse devient la principale, on met à null l'ancienne caisse principale
            if ($till->is_main === 1) {
                $this->Tills->updateAll(
                    ['is_main' => null],
                    ['agency_id' => $till->agency_id, 'is_main' => 1, 'id !=' => $till->id]
                );
            }

            if ($this->Tills->save($till)) {
                $this->Flash->success(__('Les configurations de la caisse ont été mises à jour.'));
                
                // Redirection logique vers le tableau de bord de CETTE caisse
                return $this->redirect(['action' => 'view', $till->uuid]);
            }
            
            $this->Flash->error(__('Impossible de modifier la caisse. Veuillez vérifier les données saisies.'));
        }

        $this->set(compact('till'));
    }

    /**
     * Alterne le statut d'activation (Active / Désactive) d'une caisse
     * URL : /tills/toggle-status/{uuid}
     */
    public function toggleStatus($uuid = null)
    {
        $check = $this->allowOnlyRoles(['owner', 'manager']);
        if ($check) {
            return $check; // Déclenche la redirection immédiate
        }

        $this->request->allowMethod(['post']);
        
        $till = $this->Tills->findByUuid($uuid)->firstOrFail();

        // Règle métier de sécurité : Empêcher le blocage si une session est active sur le terrain
        if ($till->status == 1 && $till->is_open) {
            $this->Flash->error(__('Impossible de désactiver cette caisse car une session de travail est actuellement ouverte dessus. Veuillez d\'abord clore la session.'));
            return $this->redirect(['action' => 'view', $till->uuid]);
        }

        // Inversion du statut (1 devient 0, 0 devient 1)
        $till->status = ($till->status == 1) ? 0 : 1;
        
        if ($this->Authentication->getIdentity()) {
            $till->modified_by = $this->Authentication->getIdentity()->get('id');
        }

        if ($this->Tills->save($till)) {
            if ($till->status == 1) {
                $this->Flash->success(__('La caisse {0} a été réactivée avec succès.', $till->name));
            } else {
                $this->Flash->success(__('La caisse {0} a été désactivée et temporairement bloquée.', $till->name));
            }
        } else {
            $this->Flash->error(__('Une erreur est survenue lors du changement de statut de la caisse.'));
        }

        return $this->redirect(['action' => 'view', $till->uuid]);
    }

    /**
     * Dashboard Centralisé et Filtré
     *
     * @param string|null $uuid UUID de la caisse cible
     * @return \Cake\Http\Response|null
     */
    public function dashboard(?string $uuid = null): ?Response
    {
        $check = $this->allowOnlyRoles(['owner', 'admin', 'manager', 'auditor', 'cashier']);
        if ($check instanceof Response) {
            return $check;
        }

        $identity = $this->Authentication->getIdentity();
        $currentUserRole = $identity->get('role');
        $companyId = $identity->get('company_id');

        $agencyFilter = $this->request->getQuery('agency_id');
        $tillFilter = $this->request->getQuery('till_id');

        $tillsData = [];
        $selectedTill = null;
        $currentSession = null;
        $recentClosures = [];
        $isConsolidatedView = false;

        $sessionsTable = $this->fetchTable('Sessions');

        // Détermination du contexte (Vue mono-caisse ou vue consolidée)
        if ($uuid !== null || !empty($tillFilter)) {
            $isConsolidatedView = false;
            
            $tillQuery = $this->Tills->find();
            if ($uuid !== null) {
                $tillQuery->where(['Tills.uuid' => $uuid]);
            } else {
                $tillQuery->where(['Tills.id' => $tillFilter]);
            }
            
            $selectedTill = $tillQuery->where(['Tills.company_id' => $companyId])->firstOrFail();

            // Bloc 1 : Récupération de la session active et du caissier
            if ($selectedTill->is_open) {
                $currentSession = $sessionsTable->find()
                    ->contain(['Users'])
                    ->where(['till_id' => $selectedTill->id, 'Sessions.status' => 1])
                    ->first();
            }

            // Bloc 4 : Récupération des 5 dernières clôtures pour l'audit
            $recentClosures = $sessionsTable->find()
                ->contain(['Users'])
                ->where(['Sessions.till_id' => $selectedTill->id, 'Sessions.status' => 0])
                ->order(['Sessions.closing_date' => 'DESC'])
                ->limit(5)
                ->all();
        } else {
            $isConsolidatedView = true;

            if ($currentUserRole === 'cashier') {
                $this->Flash->error(__("Accès refusé au mode consolidé."));
                return $this->redirect(['action' => 'index']);
            }

            $query = $this->Tills->find()->where(['Tills.company_id' => $companyId]);
            if (!empty($agencyFilter)) {
                $query->where(['Tills.agency_id' => $agencyFilter]);
            }
            $tillsData = $query->all();
        }

        // Listes pour l'entonnoir Owner
        $agencies = [];
        $tillsList = [];
        if (in_array($currentUserRole, ['owner', 'admin', 'manager', 'auditor'])) {
            $agenciesTable = $this->fetchTable('Agencies');
            $agencies = $agenciesTable->find('list', ['keyField' => 'id', 'valueField' => 'name'])
                ->where(['company_id' => $companyId])
                ->toArray();

            if (!empty($agencyFilter)) {
                $tillsList = $this->Tills->find('list', ['keyField' => 'id', 'valueField' => 'name'])
                    ->where(['agency_id' => $agencyFilter])
                    ->toArray();
            }
        }

        $this->set(compact(
            'selectedTill', 'tillsData', 'isConsolidatedView', 'currentSession', 
            'recentClosures', 'agencies', 'tillsList', 'agencyFilter', 'tillFilter', 'currentUserRole'
        ));
        return null;
    }

    /**
     * API JSON : Alimentation asynchrone des caisses par agence
     */
    public function getTillsByAgency(): ?Response
    {
        $this->request->allowMethod(['get']);
        $agencyId = $this->request->getQuery('agency_id');
        $companyId = $this->Authentication->getIdentity()->get('company_id');

        if (empty($agencyId)) {
            return $this->response->withType('application/json')->withStringBody(json_encode([]));
        }

        $tills = $this->Tills->find()
            ->select(['id', 'name'])
            ->where(['agency_id' => $agencyId, 'company_id' => $companyId])
            ->toArray();

        return $this->response->withType('application/json')->withStringBody(json_encode($tills));
    }
    
    /**
     * Génère le Livre de Caisse Chronologique (Strict CakePHP 5.3)
     *
     * @param string|null $uuid UUID de la caisse
     * @return \Cake\Http\Response|null
     */
    public function cashJournal(?string $uuid = null): ?Response
    {
        $check = $this->allowOnlyRoles(['admin', 'manager', 'auditor']);
        if ($check instanceof Response) {
            return $check;
        }

        $till = $this->Tills->findByUuid($uuid)->firstOrFail();

        $dateA = $this->request->getQuery('date_a') ?: date('Y-m-d', strtotime('-30 days'));
        $dateB = $this->request->getQuery('date_b') ?: date('Y-m-d');

        $startDateTime = $dateA . ' 00:00:00';
        $endDateTime = $dateB . ' 23:59:59';

        $sessionsTable = $this->fetchTable('Sessions');
        $paymentsTable = $this->fetchTable('Payments');
        $transfersTable = $this->fetchTable('TillTransfers');

        // --- REQUÊTE 1 : Ouvertures de Session ---
        $qSessionsOpen = $sessionsTable->find();
        $qSessionsOpen->select([
            'id' => 'id',
            'date_action' => 'created',
            'type_action' => $qSessionsOpen->newExpr('"Ouverture Session"'),
            'debit' => 'opening_balance',
            'credit' => $qSessionsOpen->newExpr('0'),
            'description' => $qSessionsOpen->newExpr('"Initialisation session"'),
            'reference' => 'reference'
        ])->where(['till_id' => $till->id, 'created >=' => $startDateTime, 'created <=' => $endDateTime]);

        // --- REQUÊTE 2 : Clôtures de Session ---
        $qSessionsClose = $sessionsTable->find();
        $qSessionsClose->select([
            'id' => 'id',
            'date_action' => 'closed_at',
            'type_action' => $qSessionsClose->newExpr('"Clôture Session"'),
            'debit' => $qSessionsClose->newExpr('0'),
            'credit' => 'closing_balance',
            'description' => $qSessionsClose->newExpr('"Fermeture de session"'),
            'reference' => 'reference'
        ])->where(['till_id' => $till->id, 'closed_at IS NOT NULL', 'closed_at >=' => $startDateTime, 'closed_at <=' => $endDateTime]);

        // --- REQUÊTE 3 : Flux standards (Payments) ---
        $qPayments = $paymentsTable->find();
        
        // Nouvelle syntaxe CakePHP 5 : $query->case()
        $typeCase = $qPayments->case(
            [$qPayments->newExpr()->eq('type', 'income')], // Condition
            ['Encaissement', 'Dépense'],                  // [Value if true, Value if false]
            ['string', 'string']                          // Types renvoyés
        );

        $debitCase = $qPayments->case(
            [$qPayments->newExpr()->eq('type', 'income')],
            [$qPayments->newExpr()->identifier('amount'), 0],
            ['float', 'float']
        );

        $creditCase = $qPayments->case(
            [$qPayments->newExpr()->eq('type', 'expense')],
            [$qPayments->newExpr()->identifier('amount'), 0],
            ['float', 'float']
        );

        $qPayments->select([
            'id' => 'id',
            'date_action' => 'created',
            'type_action' => $typeCase,
            'debit' => $debitCase,
            'credit' => $creditCase,
            'description' => 'description',
            'reference' => 'reference'
        ])->where(['till_id' => $till->id, 'status' => 'completed', 'created >=' => $startDateTime, 'created <=' => $endDateTime]);

        // --- REQUÊTE 4 : Transferts Sortants (Émis) ---
        $qTransfersOut = $transfersTable->find();
        $qTransfersOut->select([
            'id' => 'id',
            'date_action' => 'created',
            'type_action' => $qTransfersOut->newExpr('"Transfert Émis"'),
            'debit' => $qTransfersOut->newExpr('0'),
            'credit' => 'amount',
            'description' => $qTransfersOut->newExpr()->concat(['Vers la caisse #', 'destination_till_id']),
            'reference' => 'reference'
        ])->where(['source_till_id' => $till->id, 'status' => 'completed', 'created >=' => $startDateTime, 'created <=' => $endDateTime]);

        // --- REQUÊTE 5 : Transferts Entrants (Reçus) ---
        $qTransfersIn = $transfersTable->find();
        $qTransfersIn->select([
            'id' => 'id',
            'date_action' => 'created',
            'type_action' => $qTransfersIn->newExpr('"Transfert Reçu"'),
            'debit' => 'amount',
            'credit' => $qTransfersIn->newExpr('0'),
            'description' => $qTransfersIn->newExpr()->concat(['Depuis la caisse #', 'source_till_id']),
            'reference' => 'reference'
        ])->where(['destination_till_id' => $till->id, 'status' => 'completed', 'created >=' => $startDateTime, 'created <=' => $endDateTime]);

        // Combinaison logique via UNION
        $finalQuery = $qSessionsOpen
            ->unionAll($qSessionsClose)
            ->unionAll($qPayments)
            ->unionAll($qTransfersOut)
            ->unionAll($qTransfersIn);

        // Tri unifié de la collection
        $movements = $finalQuery->all()->sortBy('date_action', SORT_ASC, SORT_REGULAR)->toArray();

        $this->set(compact('till', 'movements', 'dateA', 'dateB'));
        return null;
    }


    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Tills->find()
            ->contain(['Companies', 'Agencies']);
        $tills = $this->paginate($query);

        $this->set(compact('tills'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Till id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $till = $this->Tills->get($id);
        if ($this->Tills->delete($till)) {
            $this->Flash->success(__('The till has been deleted.'));
        } else {
            $this->Flash->error(__('The till could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Parcourt les agences SME, extrait leur ID et génère automatiquement
     * leurs 5 caisses réglementaires avec les codes formatés.
     *
     * @return \Cake\Http\Response|null
     */
    public function generateSmeTills()
    {
        $this->getRequest()->allowMethod(['post', 'get']);

        $agenciesTable = $this->fetchTable('Agencies');
        $tillsTable = $this->fetchTable('Tills');

        // 1. Récupérer toutes les agences dont le code commence par "sme" (insensible à la casse)
        $smeAgencies = $agenciesTable->find()
            ->where(['code LIKE' => 'sme%'])
            ->toArray();

        if (empty($smeAgencies)) {
            $this->Flash->info(__('Aucune agence possédant un code "SME" n\'a été trouvée.'));
            return $this->redirect($this->referer());
        }

        // Définition de la configuration des 5 caisses à créer par agence
        // Le suffixe du code sera combiné avec l'identifiant extrait de l'agence
        $tillsTemplates = [
            [
                'name' => 'Caisse centrale',
                'code_suffix' => 'CC',
                'is_main' => true, // Flag pour indiquer que c'est la caisse centrale principale
                'description' => 'Caisse centrale de l\'agence pour la centralisation des flux.'
            ],
            [
                'name' => 'Caisse principale d\'encaissement',
                'code_suffix' => 'C1',
                'is_main' => false,
                'description' => 'Guichet principal pour les encaissements clients courants.'
            ],
            [
                'name' => 'Caisse de jour',
                'code_suffix' => 'C2',
                'is_main' => false,
                'description' => 'Caisse dédiée aux opérations de la journée.'
            ],
            [
                'name' => 'Caisse de nuit',
                'code_suffix' => 'C3',
                'is_main' => false,
                'description' => 'Caisse affectée aux versements et opérations nocturnes.'
            ],
            [
                'name' => 'Caisse de veille pour encaissement tardif',
                'code_suffix' => 'C4',
                'is_main' => false,
                'description' => 'Caisse de garde pour la prise en charge des dépôts tardifs.'
            ],
        ];

        // Démarrage de la transaction globale
        $connection = \Cake\Datasource\ConnectionManager::get('default');
        $connection->begin();

        try {
            $agenciesProcessed = 0;
            $tillsCreated = 0;

            foreach ($smeAgencies as $agency) {
                // 2. Extraction des deux derniers caractères du code de l'agence (ex: "sme01" -> "01")
                $agencyCodeClean = trim($agency->code);
                $suffixId = substr($agencyCodeClean, -2);

                // Sécurité : On vérifie qu'on a bien récupéré 2 caractères
                if (strlen($suffixId) !== 2) {
                    continue; // Passe à l'agence suivante si le code est mal formé (ex: juste "sme")
                }

                $agenciesProcessed++;

                // 3. Boucle de création des 5 caisses pour cette agence
                foreach ($tillsTemplates as $template) {
                    // Construction du code final (ex: "01" + "CC" = "01CC")
                    $finalTillCode = $suffixId . $template['code_suffix'];

                    // Sécurité : Éviter les doublons si la méthode est exécutée deux fois
                    $existingTill = $tillsTable->find()
                        ->where([
                            'code' => $finalTillCode,
                            'agency_id' => $agency->id
                        ])
                        ->first();

                    if ($existingTill) {
                        continue; // Si la caisse existe déjà avec ce code, on ne la recrée pas
                    }

                    // Initialisation de la nouvelle entité Caisse
                    $till = $tillsTable->newEmptyEntity();
                    
                    $till->agency_id = $agency->id;
                    $till->company_id = $agency->company_id; // Héritage de la compagnie de l'agence
                    $till->name = $template['name'];
                    $till->code = $finalTillCode; // Attribution du code propre (ex: 01CC, 01C1)
                    $till->is_main = $template['is_main'];
                    $till->description = $template['description'];
                    
                    // États par défaut à la création
                    $till->net_balance = 0.00;
                    $till->status = true;    // Active par défaut
                    $till->is_open = false;  // Fermée par défaut
                    $till->type = 'mixed';  // peut recevoir tout type de paiement
                    
                    // Génération d'un UUID si votre schéma l'exige
                    $till->uuid = \Cake\Utility\Text::uuid();

                    if (!$tillsTable->save($till)) {
                        // Récupération des erreurs pour le débogage en cas de faille de validation
                        $errors = json_encode($till->getErrors());
                        throw new \Exception(__("Erreur de validation lors de la création de la caisse '{0}' ({1}) : {2}", $template['name'], $finalTillCode, $errors));
                    }

                    $tillsCreated++;
                }
            }

            // Validation finale de toutes les insertions en BDD
            $connection->commit();

            $this->Flash->success(__(
                "Génération terminée avec succès ! {0} agence(s) traitée(s). {1} caisse(s) créée(s) au total.",
                $agenciesProcessed,
                $tillsCreated
            ));

        } catch (\Exception $e) {
            // Annulation totale en cas de problème technique
            $connection->rollback();
            $this->Flash->error(__('Échec de la génération des caisses : ') . $e->getMessage());
        }

        return $this->redirect($this->referer());
    }
}
