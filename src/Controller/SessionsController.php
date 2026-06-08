<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;
use Cake\Chronos\Chronos;
use Cake\I18n\FrozenTime;
use Cake\I18n\DateTime;
use Cake\Collection\Collection;


class SessionsController extends AppController
{
    /**
     * Dashboard Financier Complet
     *
     * @return \Cake\Http\Response|null|void
     */
    public function dashboard()
    {
        // Extraction de l'identité connectée (Authentication Plugin)
        $user = $this->request->getAttribute('identity');
        $userAgencyId = $user->agency_id ?? $user->current_agency_id;
        $companyId = $user->current_company_id;

        // Collecte et assainissement des critères de filtrage
        $selectedAgencyId = $this->request->getQuery('agency_id');
        
        // Période par défaut : les 30 derniers jours si non spécifiée
        $fromDate = $this->request->getQuery('from_date', Chronos::now()->subDays(30)->format('Y-m-d'));
        $toDate = $this->request->getQuery('to_date', Chronos::now()->format('Y-m-d'));

        // Sécurité stricte : Un agent d'agence ne peut pas manipuler le paramètre d'URL de l'agence
        if ($userAgencyId !== null) {
            $selectedAgencyId = (string)$userAgencyId;
        }

        // 1. Extraction des Métriques Globales (KPI du Bilan / Structure)
        $financialData = null;
        $isConsolidated = false;

        if ($userAgencyId === null && (empty($selectedAgencyId))) {
            // Profil Siège sans filtre = Consolidation de l'entreprise complète
            $financialData = $this->Sessions->Companies->find()->where(['id' => $companyId])->first();
            $isConsolidated = true;
        } else {
            // Scope restreint à une agence
            $targetAgencyId = !empty($selectedAgencyId) ? (int)$selectedAgencyId : $userAgencyId;
            $financialData = $this->Sessions->Agencies->find()->where(['id' => $targetAgencyId, 'company_id' => $companyId])->first();
        }

        // 2. Requête filtrée des Sessions de caisse Actives
        $activeSessions = $this->Sessions->find('financialScope', [
                'user' => $user,
                'selected_agency_id' => $selectedAgencyId
            ])
            ->contain(['Users', 'Agencies'])
            ->where(['Sessions.status' => 1]) // 1 = Ouverte
            ->orderBy(['Sessions.opening_date' => 'DESC'])
            ->all();

        // 3. Calcul des flux financiers chronologiques pour Chart.js
        $currentScopeAgencyId = (empty($selectedAgencyId)) ? null : (int)$selectedAgencyId;
        $chartFlowData = $this->Sessions->getDailyFlows($companyId, $currentScopeAgencyId, (string)$fromDate, (string)$toDate);

        // 4. Chargement de la liste d'agences pour le sélecteur d'en-tête (Uniquement pour le siège)
        $agenciesList = [];
        if ($userAgencyId === null) {
            $agenciesList = $this->Sessions->Agencies->find('list', 
                keyField: 'id',
                valueField: 'name'
            )
            ->where(['company_id' => $companyId, 'status' => 'active'])
            ->toArray();
        }

        $this->set(compact(
            'financialData',
            'activeSessions',
            'chartFlowData',
            'agenciesList',
            'userAgencyId',
            'selectedAgencyId',
            'isConsolidated',
            'fromDate',
            'toDate'
        ));
    }

    /**
     * Tableau de bord de la session de l'utilisateur courant
     */
    public function mySession()
    {
        $user = $this->request->getAttribute('identity');
        $userId = $user->id;

        // 1. Récupérer la session active de l'utilisateur
        $currentSession = $this->Sessions->find()
            ->where([
                'user_id' => $userId,
                'close_by IS' => null,
                'closing_date IS' => null,
                // 'Sessions.status' => 1 // 1 = Ouverte
            ])
            ->contain(['Agencies'])
            ->first();

        if (!$currentSession) {
            $this->Flash->error(__('Vous n\'avez pas de session de caisse ouverte actuellement.'));
            return $this->redirect(['action' => 'index']);
        }

        // 2. Récupérer les données complémentaires associées à cette session
        // Short list des Paiements Récents (Top 5 décroissant)
        $recentPayments = $this->Sessions->Payments->find()
            ->where(['session_id' => $currentSession->id])
            ->orderBy(['payment_date' => 'DESC'])
            ->limit(5)
            ->all();

        // Short list des Dépenses Récentes (Top 5 décroissant)
        $recentExpenses = $this->Sessions->Expenses->find()
            ->where(['session_id' => $currentSession->id])
            ->orderBy(['created' => 'DESC'])
            ->limit(5)
            ->all();

        // Calcul spécifique des Avoirs émis/utilisés pendant cette session
        // Somme des avoirs générés (Entrées de type créance / engagement numérique)
        $totalCreditsIssued = (float)$this->Sessions->Credits->find()
            ->select(['total' => 'SUM(amount)'])
            ->where([
                'session_id' => $currentSession->id, 
                'type' => 1 // <-- Change la valeur ici selon ton schéma (1, 0, etc.)
            ])
            ->first()
            ->total ?? 0.0;

        // 3. Récupération des analytiques graphiques
        // Chargement du modèle de notre vue synthétique pms = PaymentMethodsSummaries
        $pmsTable = $this->fetchTable('PaymentMethodsSummaries');

        // Récupération directe des performances de paiement depuis la vue
        $results = $pmsTable->find()
            ->where(['session' => $currentSession->id])
            ->all();

        // Formatage rapide pour le graphique JavaScript (Nom => Montant)
        $methodLabels = [];
        $methodValues = [];
        foreach ($results as $row) {
            $methodLabels[] = $row->name;
            $methodValues[] = (float)$row->amount;
        }

        // debug($paymentMethods);
        // exit;
        // $paymentMethods = $this->Sessions->getPaymentMethodsPerformance($currentSession->id);
        
        // Comparaison N vs N-1 (par défaut sur la journée courante)
        $periodType = $this->request->getQuery('period', 'day');
        $comparisonData = $this->Sessions->getComparisonData($userId, $periodType);

        $this->set(compact(
            'user',
            'currentSession',
            'recentPayments',
            'recentExpenses',
            'totalCreditsIssued',
            'methodValues',
            'methodLabels',
            'comparisonData',
            'periodType'
        ));
    }

    /**
     * Verrouiller la session (Statut 2)
     *
     * @param string|null $id Session ID.
     * @return \Cake\Http\Response|null Redirects to my-session.
     */
    public function lock($uuid = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $session = $this->Sessions->findByUuid($uuid)->first();
        
        // Sécurité applicative : Vérification de sécurité côté serveur
        $sessionUser = $this->request->getAttribute('identity');
        if ($sessionUser->get('id') !== $session->user_id) {
            $this->Flash->error(__('Vous n\'êtes pas autorisé à modifier cette session.'));
            return $this->redirect(['action' => 'mySession']);
        }

        // Verification du statut anterieur
        if (!$session->is_opened) {
            $this->Flash->error(__('Vous n\'êtes pas autorisé à verrouiller cette session.'));
            return $this->redirect(['action' => 'mySession']);
        }

        // On passe simplement le statut à 2 (Verrouillé)
        $session->status = 2;
        $session->can_receive_payment = 0;

        if ($this->Sessions->save($session)) {
            $this->Flash->success(__('La session a été verrouillée avec succès.'));
        } else {
            $this->Flash->error(__('Impossible de verrouiller la session. Veuillez réessayer.'));
        }

        return $this->redirect(['action' => 'mySession']);
    }

    /**
     * Deverrouiller la session (Statut 1)
     *
     * @param string|null $id Session ID.
     * @return \Cake\Http\Response|null Redirects to my-session.
     */
    public function unlock($uuid = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $session = $this->Sessions->findByUuid($uuid)->first();
        
        // Sécurité applicative : Vérification de sécurité côté serveur
        $sessionUser = $this->request->getAttribute('identity');
        if ($sessionUser->get('id') !== $session->user_id) {
            $this->Flash->error(__('Vous n\'êtes pas autorisé à modifier cette session.'));
            return $this->redirect(['action' => 'mySession']);
        }

        // Verification du statut anterieur
        if (!$session->is_locked) {
            $this->Flash->error(__('Vous n\'êtes pas autorisé à dévérouiller cette session.'));
            return $this->redirect(['action' => 'mySession']);
        }

        // On passe simplement le statut à 2 (Verrouillé)
        $session->status = 1;
        $session->can_receive_payment = 1;

        if ($this->Sessions->save($session)) {
            $this->Flash->success(__('La session a été dévérouillée avec succès.'));
        } else {
            $this->Flash->error(__('Impossible de verrouiller la session. Veuillez réessayer.'));
        }

        return $this->redirect(['action' => 'mySession']);
    }
    
    
    /**
     * Listing des sessions avec filtres avancés et adaptation mobile
     * 
     * @param string $scope 'mine' pour l'utilisateur connecté, 'all' pour tous
     */
    public function index(string $scope = 'all')
    {
        $user = $this->getRequest()->getSession()->read('Auth');
        $currentAgencyId = $user['current_agency_id'] ?? $user['agency_id'];
        
        // Base de la requête avec les relations pour optimiser les performances (anti requêtes N+1)
        $query = $this->Sessions->find()
            ->where(['Sessions.company_id' => $user['company_id'], 'Sessions.deleted_at IS' => null])
            ->contain(['Users', 'Agencies']);

        // --- GESTION DU SCOPE (Mine vs All) & DES ROLES ---
        if ($scope === 'mine') {
            $query->where(['Sessions.user_id' => $user['id']]);
        } else {
            // Si l'utilisateur n'est pas "owner" ou "admin global", on le force à ne voir que son agence
            if (!empty($user['agency_id']) && (isset($user['role']) && $user['role'] !== 'owner')) {
                $query->where(['Sessions.agency_id' => $currentAgencyId]);
            }
        }

        // --- FILTRES DYNAMIQUES (Depuis le formulaire GET) ---
        $filters = $this->request->getQueryParams();

        // 1. Filtrage par Agence (uniquement si l'utilisateur a le droit de voir plusieurs agences)
        if (!empty($filters['agency_id']) && (empty($user['agency_id']) || $user['role'] === 'owner')) {
            $query->where(['Sessions.agency_id' => $filters['agency_id']]);
        }

        // 2. Filtrage par Utilisateur (dépend de l'agence si sélectionnée)
        if (!empty($filters['user_id'])) {
            $query->where(['Sessions.user_id' => $filters['user_id']]);
        }

        // 3. Filtrage par Statut
        if (!empty($filters['status'])) {
            $query->where(['Sessions.status' => $filters['status']]);
        }

        // 4. Filtrage par Période (Date de début et Date de fin)
        if (!empty($filters['start_date'])) {
            $query->where(['Sessions.opening_date >=' => $filters['start_date']]);
        }
        if (!empty($filters['end_date'])) {
            $query->where(['Sessions.opening_date <=' => $filters['end_date']]);
        }

        // Tri par date d'ouverture la plus récente
        // $query->where(['Sessions.deleted_at' => null]);
        $query->orderBy(['Sessions.opening_date' => 'DESC']);

        // Pagination CakePHP
        $sessions = $this->paginate($query, ['limit' => 15]);

        // --- DONNÉES POUR LES LISTES DÉROULANTES DES FILTRES ---
        $agenciesTable = $this->fetchTable('Agencies');
        $usersTable = $this->fetchTable('Users');

        // Liste des agences accessibles
        $agenciesQuery = $agenciesTable->find('list', ['keyField' => 'id', 'valueField' => 'name'])
            ->where(['company_id' => $user['company_id']]);
        if (!empty($user['agency_id']) && $user['role'] !== 'owner') {
            $agenciesQuery->where(['id' => $currentAgencyId]);
        }
        $agencies = $agenciesQuery->toArray();

        // Liste des utilisateurs (filtrée par l'agence sélectionnée dans le formulaire si applicable)
        $usersQuery = $usersTable->find('list', ['keyField' => 'id', 'valueField' => function($u) {
            return $u->first_name . ' ' . $u->last_name;
        }])->where(['company_id' => $user['company_id'], 'role IN' => ['manager', 'cashier']]);

        if (!empty($filters['agency_id'])) {
            $usersQuery->where(['agency_id' => $filters['agency_id']]);
        } elseif (!empty($user['agency_id']) && $user['role'] !== 'owner') {
            $usersQuery->where(['agency_id' => $currentAgencyId]);
        }
        $users = $usersQuery->toArray();

        $this->set(compact('sessions', 'agencies', 'users', 'scope', 'filters'));
    }

    /**
     * Vue détaillée d'une session
     */
    public function view($uuid = null)
    {
        $identity = $this->request->getAttribute('identity');
        
        // CORRECTION : Extraction dans une variable simple pour le bloc "use"
        $agencyId = $identity ? $identity->agency_id : null;

        $session = $this->Sessions->findByUuid($uuid)
            ->contain([
                'Users', 
                'Agencies', 
                'Companies', 
                'Tills',
                'Payments' => function ($q) use ($agencyId) { // Variable simple utilisée ici
                    return $q->where([
                        'Payments.status' => 'completed',
                        'Payments.agency_id' => $agencyId
                    ])->contain(['Customers', 'PaymentMethods'])->orderBy(['Payments.created' => 'ASC']);
                },
                'Expenses' => function ($q) use ($agencyId) { // Variable simple utilisée ici
                    return $q->where([
                        'Expenses.status' => 'executed',
                        'Expenses.agency_id' => $agencyId
                    ])->contain(['Categories'])->orderBy(['Expenses.created' => 'DESC']);
                }
            ])
            ->first();

        // 6. CALCULS EN MÉMOIRE (0 requêtes SQL supplémentaires - Gain de performance maximal)
        $totalPayments = collection($session->payments ?? [])->reduce(function ($sum, $payment) {
            return $sum + (float)$payment->amount;
        }, 0.0);

        $totalExpenses = collection($session->expenses ?? [])->reduce(function ($sum, $expense) {
            return $sum + (float)$expense->amount;
        }, 0.0);

        $this->set(compact('session', 'totalPayments', 'totalExpenses'));
    }


    /**
     * Ouvrir une nouvelle session de caisse
     */
    public function open()
    {
        $session = $this->Sessions->newEmptyEntity();
        $currentUser = $this->Authentication->getIdentity();
        $tillId = $currentUser->till_id;
        // je verifie s'il peut encaisser
        if (!$tillId) {
            $this->Flash->error(__('Vous ne pouvez encaisser car vous n\'êtes associé à aucune caisse.'));
            return $this->redirect($this->referer());
        }

        // 1. Charger la caisse et vérifier sa disponibilité
        $till = $this->Sessions->Tills->get($tillId);
            
        if ($till->status == 0) {
            $this->Flash->error(__('Cette caisse est désactivée ou bloquée.'));
            return $this->redirect($this->referer());
        }

        if ($till->is_open) {
            $this->Flash->error(__('Cette caisse est déjà ouverte dans une autre session active.'));
            return $this->redirect($this->referer());
        }

        // 2. Vérifier si l'utilisateur n'a pas déjà une autre session ouverte
        $activeUserSession = $this->Sessions->find()
                ->where(['user_id' => $currentUser->id, 'status' => 1])
                ->first();

        if ($activeUserSession) {
            $this->Flash->error(__('Vous avez déjà une session active en cours. Fermez-la avant d\'en ouvrir une autre.'));
            return $this->redirect(['action' => 'view', $activeUserSession->uuid]);
        }


        // 3. Préparer les données de la session
        // Le fond de caisse attendu est réglementairement le solde net actuel de cette caisse physique
        $openingBalance = $till->net_balance; 
        $defaultOpeningBalance = $till->net_balance; 

        $session = $this->Sessions->patchEntity($session, [
                'uuid' => \Cake\Utility\Text::uuid(),
                'user_id' => $currentUser->id,
                'agency_id' => $currentUser->agency_id,
                'company_id' => $currentUser->company_id,
                'till_id' => $currentUser->till_id,
                'open_by' => $currentUser->id,
                'opening_date' => new FrozenTime(),
                'opening_balance' => $openingBalance,
                'expected_balance' => $openingBalance, // Initialisé au fond de caisse
                'status' => 1, // 1 = Ouverte
                'can_receive_payment' => 1
        ]);


        // 4. RÉCUPÉRATION DE LA SESSION PRÉCÉDENTE (Pour le solde par défaut et la validation)
        $lastSession = $this->Sessions->find()
            ->where([
                'user_id' => $currentUser->id,
                'agency_id' => $currentUser->agency_id,
                'status' => 2, // Clôturée
                'deleted_at IS' => null
            ])
            ->orderBy(['closing_date' => 'DESC'])
            ->first();

        if ($this->request->is(['post'])) {

            $data = $this->request->getData();

            $session = $this->Sessions->patchEntity($session, $data);

            // 4. Sauvegarde conjointe (Session + Caisse) via une Transaction
            $connection = $this->Sessions->getConnection();
            $connection->begin();

            if ($this->Sessions->save($session)) {
                // Mettre à jour le statut de la caisse physique
                $till->is_open = 1;
                if ($this->Sessions->Tills->save($till)) {
                    $connection->commit();
                    $this->Flash->success(__('La session de la caisse "{0}" a été ouverte avec succès.', $till->name));
                    return $this->redirect(['action' => 'view', $session->uuid]);
                }
            }

            $connection->rollback();
            $this->Flash->error(__('Impossible d\'ouvrir la session. Veuillez réessayer.'));
        }
        $this->set(compact('session', 'defaultOpeningBalance', 'lastSession'));
    }

    /**
     * Clôturer une session de caisse active
     */
    /*public function close($uuid = null)
    {
        $session = $this->Sessions->findByUuid($uuid)
                            ->contain(['Tills'])
                            ->firstOrFail();

        if ($session->close_by) {
            $this->Flash->error(__('Cette session est déjà clôturée.'));
            return $this->redirect(['controller' => 'Tills', 'action' => 'myTill']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $currentUser = $this->Authentication->getIdentity();
            $closingBalanceInput = (float)$this->request->getData('closing_balance');

            // 1. Calcul mathématique complet du solde théorique attendu (Expected Balance)
            // Formule : Fond Initial + Entrées (Payments) - Sorties (Expenses)
            
            // Cumul des paiements validés reçus durant cette session
            $totalPayments = (float)$this->Sessions->Payments->find()
                ->where(['session_id' => $session->id, 'status' => 'completed'])
                ->sumOf('amount');

            // Cumul des dépenses validées/exécutées décaissées durant cette session
            $totalExpenses = (float)$this->Sessions->Expenses->find()
                ->where(['session_id' => $session->id, 'status' => 'executed'])
                ->sumOf('amount');

            // Calcul final du attendu face au réel
            $expectedBalance = $session->opening_balance + $totalPayments - $totalExpenses;
            $cashError = $closingBalanceInput - $expectedBalance;

            // 2. Préparation de la mise à jour de la Session
            $session = $this->Sessions->patchEntity($session, [
                'closing_date' => new FrozenTime(),
                'close_by' => $currentUser->id,
                'expected_balance' => $expectedBalance,
                'closing_balance' => $closingBalanceInput,
                'cash_error' => $cashError,
                'status' => 2, // 2 = Clôturée
                'can_receive_payment' => 0
            ]);

            // 3. Préparation de la mise à jour de la Caisse physique (`tills`)
            $till = $session->till;
            $till->is_open = 0;
            $till->last_closed_at = new FrozenTime();
            $till->total_discrepancies += $cashError; // Cumul historique des écarts (+ ou -)

            // 4. Exécution de la transaction SQL sécurisée
            $connection = $this->Sessions->getConnection();
            $connection->begin();

            if ($this->Sessions->save($session)) {
                if ($this->Sessions->Tills->save($till)) {
                    $connection->commit();
                    $this->Flash->success(__('La session a été clôturée avec succès. Écart constaté : ' . number_format($cashError) . ' FCFA.'));
                    return $this->redirect(['action' => 'view', $session->id]);
                }
            }

            $connection->rollback();
            $this->Flash->error(__('Une erreur est survenue lors de la clôture de la session.'));
        }

        $this->set(compact('session'));
    }*/
    /**
     * Clôturer une session de caisse active
     *
     * @param string|null $uuid Identifiant unique de la session
     */
    public function close($uuid = null)
    {
        $user = $this->getRequest()->getSession()->read('Auth');
        
        // Sécurité fallback identité
        if (!$user && $this->request->getAttribute('identity')) {
            $user = $this->request->getAttribute('identity')->getOriginalData()->toArray();
        }

        $currentAgencyId = $user['current_agency_id'] ?? $user['agency_id'] ?? null;

        // SÉCURITÉ 1 : Restriction stricte au personnel en agence physique
        if (empty($currentAgencyId)) {
            $this->Flash->error(__('Accès refusé : Cette opération est réservée au personnel travaillant en agence.'));
            return $this->redirect(['action' => 'mySession']);
        }

        // Extraction et isolation de la session cible
        if ($uuid === null) {
            // Recherche de la session ouverte appartenant au caissier connecté
            $session = $this->Sessions->find()
                ->where([
                    'Sessions.user_id' => $user['id'],
                    'Sessions.agency_id' => $currentAgencyId,
                    // 'Sessions.status' => 1,
                    'Sessions.deleted_at IS' => null
                ])->first();

            if (!$session) {
                $this->Flash->error(__('Vous n\'avez aucune session de caisse active à clôturer.'));
                return $this->redirect(['action' => 'index']);
            }
        } else {
            // Recherche par UUID (Cas d'un Manager qui clôture la caisse d'un subordonné)
            $session = $this->Sessions->find()
                ->where([
                    'Sessions.uuid' => $uuid,
                    'Sessions.agency_id' => $currentAgencyId, 
                    'Sessions.deleted_at IS' => null
                ])->firstOrFail();
        }

        // SÉCURITÉ 2 : Droits d'accès et d'audit
        $isManager = isset($user['role']) && in_array($user['role'], ['manager', 'admin']);
        if (!$isManager && (int)$session->user_id !== (int)$user['id']) {
            $this->Flash->error(__('Accès refusé : Seul un manager ou un administrateur peut clôturer la session d\'un autre agent.'));
            return $this->redirect(['action' => 'index']);
        }

        // SÉCURITÉ 3 : Blocage si déjà fermée
        if ($session->is_closed) {
            $this->Flash->warning(__('Cette session de caisse a déjà été clôturée.'));
            return $this->redirect(['action' => 'view', $session->uuid]);
        }

        $paymentsTable = $this->fetchTable('Payments');
        $expensesTable = $this->fetchTable('Expenses');

        // --- OPTIMISATION : CALCUL DES ENTRÉES ET SORTIES BASÉ SUR L'ID DE SESSION ---
        $paymentsQuery = $paymentsTable->find();
        $totalPayments = $paymentsQuery
            ->where([
                'Payments.session_id' => $session->id, // Plus précis et sécurisé que la date !
                'Payments.status' => 'completed'
            ])
            ->select(['total' => $paymentsQuery->func()->sum('amount')])
            ->disableHydration()
            ->first()['total'] ?? 0;

        $expensesQuery = $expensesTable->find();
        $totalExpenses = $expensesQuery
            ->where([
                'Expenses.agency_id' => $currentAgencyId,
                'Expenses.created >=' => $session->opening_date, // Fallback si pas de relation session sur les dépenses
                'Expenses.status IN' => ['executed', 'completed']
            ])
            ->select(['total' => $expensesQuery->func()->sum('amount')])
            ->disableHydration()
            ->first()['total'] ?? 0;

        // Équation financière : Solde attendu (Théorique)
        $expectedBalance = ((float)$session->opening_balance + $totalPayments + (float)$session->total_credit_generated) - $totalExpenses - (float)$session->total_credit_refunded;
        // --- TRAITEMENT DE LA DEMANDE DE CLÔTURE (POST/PUT) ---
        if ($this->request->is(['patch', 'post', 'put'])) {
            $session = $this->Sessions->patchEntity($session, $this->request->getData());
            
            // Verrouillage des données système non modifiables par le formulaire
            $session->closing_date = new DateTime();
            $session->close_by = $user['id']; 
            $session->expected_balance = $expectedBalance;
            $session->status = 2; // 2: Statut figé à Clôturée
            
            // Calcul de l'écart de caisse (Réel saisi - Théorique attendu)
            $closingBalance = (float)$session->closing_balance;
            $session->cash_error = $closingBalance - $expectedBalance;

            if ($this->Sessions->save($session)) {
                $this->Flash->success(__('La session de caisse a été fermée avec succès et archivée.'));
                
                // 🚀 REDIRECTION VERS LA VUE DE DÉTAIL AVEC L'UUID
                return $this->redirect(['action' => 'view', $session->uuid]);
            }
            $this->Flash->error(__('Erreur lors de l\'enregistrement de la clôture. Veuillez vérifier vos saisies.'));
        }

        $this->set(compact('session', 'expectedBalance', 'totalPayments', 'totalExpenses', 'isManager'));
    }

    /**
     * Rapport de session - Focus Comptable & Synthétique
     *
     * @param string|null $uuid UUID de la session
     * @return \Cake\Http\Response|null
     */
    public function report(?string $uuid = null): ?Response
    {
        $session = $this->Sessions->find()
            ->where(['Sessions.uuid' => $uuid])
            ->firstOrFail();

        $paymentsTable = $this->fetchTable('Payments');
        $payments = $paymentsTable->find()
            ->contain(['Customers'])
            ->where(['session_id' => $session->id])
            ->orderBy(['Payments.payment_date' => 'DESC'])
            ->toArray();

        $expensesTable = $this->fetchTable('Expenses');
        $expenses = $expensesTable->find()
            ->where(['session_id' => $session->id])
            ->orderBy(['Expenses.created' => 'ASC'])
            ->toArray();

        // Appel de ta table "credits"
        $creditsTable = $this->fetchTable('Credits'); 
        $credits = $creditsTable->find()
            ->where(['session_id' => $session->id])
            ->orderBy(['Credits.created' => 'ASC'])
            ->toArray();

        // Groupement des encaissements par Mode de Règlement (Points 2 et 3)
        $paymentsByMethod = (new Collection($payments))->groupBy(function($p) {
            return !empty($p->payment_method) ? strtoupper($p->payment_method) : 'NON SPÉCIFIÉ';
        })->toArray();

        // Groupement des dépenses par Catégorie (Points 4 et 5)
        $expensesByCategory = (new Collection($expenses))->groupBy(function($e) {
            return !empty($e->category) ? strtoupper($e->category) : 'EXPLOITATION / AUTRE';
        })->toArray();

        // Calculs des volumes globaux
        $totalPayments = (float)array_sum(array_column($payments, 'amount'));
        $totalExpenses = (float)array_sum(array_column($expenses, 'amount'));
        $totalAvoirs = (float)array_sum(array_column($credits, 'amount')); // Somme de la table credits
        
        // Indicateur de performance : Solde théorique attendu
        $expectedBalance = ((float)$session->opening_balance + $totalPayments + (float)$session->total_credit_generated) - $totalExpenses - $totalAvoirs;

        $this->set(compact(
            'session', 'totalPayments', 'totalExpenses', 'totalAvoirs', 'expectedBalance',
            'paymentsByMethod', 'expensesByCategory'
        ));

        $this->viewBuilder()->setClassName('CakePdf.Pdf');
        $this->viewBuilder()->setOptions([
            'pdfConfig' => [
                'engine' => 'CakePdf.DomPdf',
                'orientation' => 'portrait',
                'filename' => 'Rapport_Audit_Caisse_' . substr($session->uuid, 0, 8) . '.pdf',
                'download' => false,
                'options' => [
                    'isRemoteEnabled' => true,
                    'isHtml5ParserEnabled' => true,
                ]
            ]
        ]);

        return $this->render();
    }

    public function reportWizard(): ?Response
    {
        $agenciesTable = $this->fetchTable('Agencies');
        $customersTable = $this->fetchTable('Customers');
        $paymentMethodsTable = $this->fetchTable('PaymentMethods'); 
        $expenseCategoriesTable = $this->fetchTable('ExpenseCategories');
        $usersTable = $this->fetchTable('Users');

        $user = $this->request->getAttribute('identity')->getOriginalData();
        
        // Un utilisateur a accès à TOUT si : il est du siège OU s'il n'a pas d'agence (compte flottant)
        $isHeadquarter = ($user->agency_id == null || $user->current_agency_id == null);
        $myAgencyId = $user->agency_id ?: $user->current_agency_id;
        $hasFullAccess = ($isHeadquarter || empty($myAgencyId));

        // --- OPTIONNEL : INTERCEPTION AJAX POUR METTRE À JOUR LES AGENTS ---
        if ($this->request->is('ajax') && $this->request->getQuery('get_agents_by_agency')) {
            $this->viewBuilder()->setClassName('Json');
            $targetAgencyId = $this->request->getQuery('agency_id');
            
            $agentQuery = $usersTable->find()
                ->select(['id', 'last_name', 'first_name'])
                ->where(['role IN' => ['cashier', 'manager']]);
                
            if (!empty($targetAgencyId)) {
                $agentQuery->where(['agency_id' => $targetAgencyId]);
            }
            
            $formattedAgents = [];
            foreach ($agentQuery as $u) {
                $formattedAgents[] = [
                    'id' => $u->id,
                    'name' => trim(($u->last_name ?? '') . ' ' . ($u->first_name ?? ''))
                ];
            }
            
            // $this->set(['agents' => $formattedAgents, '_serialize' => 'agents']);
            // return $this->render();

            // Solution radicale et propre : On génère la réponse JSON directement sans passer par les vues CakePHP
            $response = $this->response->withType('application/json')
                ->withStringBody(json_encode($formattedAgents));
                
            return $response;
        }
        // -----------------------------------------------------------------

        // Initialisation des listes du formulaire (Vue GET)
        if ($hasFullAccess) {
            // Accès total : Toutes les agences et tous les caissiers/managers du réseau
            $agencies = $agenciesTable->find('list', keyField: 'id', valueField: 'name')->toArray();
            $agents = $usersTable->find('list', keyField: 'id', valueField: function($u) {
                return trim(($u->last_name ?? '') . ' ' . ($u->first_name ?? ''));
            })->where(['role IN' => ['cashier', 'manager']])->toArray();
        } else {
            // Accès restreint : Uniquement son agence et ses collègues
            $agencies = $agenciesTable->find('list', keyField: 'id', valueField: 'name')
                ->where(['id' => $myAgencyId])->toArray();
                
            $agents = $usersTable->find('list', keyField: 'id', valueField: function($u) {
                return trim(($u->last_name ?? '') . ' ' . ($u->first_name ?? ''));
            })->where([
                'agency_id' => $myAgencyId,
                'role IN' => ['cashier', 'manager']
            ])->toArray();
        }
        
        $customers = $customersTable->find('list', keyField: 'id', valueField: function($c) {
            return trim(($c->last_name ?? '') . ' ' . ($c->first_name ?? ''));
        })->toArray();

        $paymentMethods = $paymentMethodsTable->find('list', keyField: 'id', valueField: 'name')->toArray();
        $expenseCategories = $expenseCategoriesTable->find('list', keyField: 'id', valueField: 'name')->toArray();

        $this->set(compact('agencies', 'customers', 'paymentMethods', 'expenseCategories', 'agents', 'hasFullAccess'));

        // SOUMISSION DU FORMULAIRE (POST)
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $reportType = $data['report_type'] ?? 'payments';
            $groupBy = $data['group_by'] ?? 'agency';

            $conditions = [];

            // Filtrage adaptatif de l'agence
            if (!$hasFullAccess) {
                $conditions[$reportType === 'payments' ? 'Payments.agency_id' : 'Expenses.agency_id'] = $myAgencyId;
            } else {
                if (!empty($data['agency_id'])) {
                    $conditions[$reportType === 'payments' ? 'Payments.agency_id' : 'Expenses.agency_id'] = $data['agency_id'];
                }
            }

            // Filtre par Agent
            if (!empty($data['user_id'])) {
                $conditions[$reportType === 'payments' ? 'Payments.user_id' : 'Expenses.user_id'] = $data['user_id'];
            }

            // Filtres de dates
            if (!empty($data['start_date'])) {
                $conditions[$reportType === 'payments' ? 'Payments.created >=' : 'Expenses.created >='] = new FrozenTime($data['start_date'] . ' 00:00:00');
            }
            if (!empty($data['end_date'])) {
                $conditions[$reportType === 'payments' ? 'Payments.created <=' : 'Expenses.created <='] = new FrozenTime($data['end_date'] . ' 23:59:59');
            }

            if ($reportType === 'payments') {
                $table = $this->fetchTable('Payments');
                $contain = ['Customers', 'Agencies', 'PaymentMethods', 'Users']; 
                if (!empty($data['customer_id'])) {
                    $conditions['Payments.customer_id'] = $data['customer_id'];
                }
                if (!empty($data['payment_method_id'])) {
                    $conditions['Payments.payment_method_id'] = $data['payment_method_id'];
                }
            } else {
                $table = $this->fetchTable('Expenses');
                $contain = ['Agencies', 'ExpenseCategories', 'Users'];
                if (!empty($data['expense_category_id'])) {
                    $conditions['Expenses.expense_category_id'] = $data['expense_category_id'];
                }
            }

            $records = $table->find()->contain($contain)->where($conditions)->orderBy([$table->getAlias() . '.created' => 'ASC'])->toArray();

            $groupedRecords = (new Collection($records))->groupBy(function($item) use ($groupBy) {
                switch ($groupBy) {
                    case 'agency': return $item->agency->name ?? 'Agence Inconnue';
                    case 'date': return $item->created->format('d/m/Y');
                    case 'agent': return isset($item->user) ? trim(($item->user->last_name ?? '') . ' ' . ($item->user->first_name ?? '')) : 'Système';
                    case 'client': return isset($item->customer) ? trim(($item->customer->last_name ?? '') . ' ' . ($item->customer->first_name ?? '')) : 'Client Comptant';
                    case 'payment_method': return $item->payment_method->name ?? 'Non spécifié';
                    case 'category': return $item->expense_category->name ?? 'Générale';
                    default: return 'Consolidation Globale';
                }
            })->toArray();

            $grandTotal = (float)array_sum(array_column($records, 'amount'));
            $this->set(compact('groupedRecords', 'grandTotal', 'data', 'reportType', 'groupBy'));

            $this->viewBuilder()->setClassName('CakePdf.Pdf');
            $this->viewBuilder()->setOptions([
                'pdfConfig' => [
                    'engine' => 'CakePdf.DomPdf',
                    'orientation' => 'landscape',
                    'filename' => 'Rapport_Wizard_' . date('Ymd_His') . '.pdf',
                    'download' => false,
                    'options' => ['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]
                ]
            ]);

            return $this->render('/Sessions/pdf/wizard_result');
        }

        return null;
    }
}