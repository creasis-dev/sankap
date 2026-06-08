<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\I18n\FrozenTime;
use Cake\I18n\DateTime;
use Cake\Http\Response;
use Cake\Collection\Collection;

/**
 * Sessions Controller
 *
 * @property \App\Model\Table\SessionsTable $Sessions
 */
class SessionsController extends AppController
{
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
            $query->where(['Sessions.opening_date >=' => $filters['start_date'] . ' 00:00:00']);
        }
        if (!empty($filters['end_date'])) {
            $query->where(['Sessions.opening_date <=' => $filters['end_date'] . ' 23:59:59']);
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
     * Ouverture d'une session avec possibilité d'antidatage contrôlé
     */
    public function open()
    {
        $session = $this->Sessions->newEmptyEntity();
        $user = $this->getRequest()->getSession()->read('Auth');
        $agencyId = $user['current_agency_id'] ?? $user['agency_id'];

        // 1. SÉCURITÉ : Vérifier si une session n'est pas déjà ouverte
        $alreadyOpen = $this->Sessions->find()
            ->where([
                'user_id' => $user['id'],
                'agency_id' => $agencyId,
                'status' => 1,
                'deleted_at IS' => null
            ])->first();

        if ($alreadyOpen) {
            $this->Flash->warning(__('Vous avez déjà une session de caisse en cours.'));
            return $this->redirect(['controller' => 'FinanceDashboard', 'action' => 'index']);
        }

        // 2. RÉCUPÉRATION DE LA SESSION PRÉCÉDENTE (Pour le solde par défaut et la validation)
        $lastSession = $this->Sessions->find()
            ->where([
                'user_id' => $user['id'],
                'agency_id' => $agencyId,
                'status' => 2, // Clôturée
                'deleted_at IS' => null
            ])
            ->orderBy(['closing_date' => 'DESC'])
            ->first();

        // Le solde d'ouverture par défaut est le solde de fermeture précédent (ou 0 si première session)
        $defaultOpeningBalance = $lastSession ? $lastSession->closing_balance : 0.00;

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $session = $this->Sessions->patchEntity($session, $data);

            // Récupération et conversion de la date d'ouverture saisie
            $openingDate = new FrozenTime($data['opening_date']);
            $now = FrozenTime::now();

            // RÈGLE 1 : Les postdates (dates futures) sont strictement interdites
            if ($openingDate > $now) {
                $this->Flash->error(__('Erreur : Impossible d\'ouvrir une session avec une date future (postdatée).'));
                return $this->redirect(['action' => 'open']);
            }

            // RÈGLE 2 : En cas d'antidatage, la date doit être supérieure à la dernière clôture
            if ($lastSession && $lastSession->closing_date) {
                $lastClosingDate = new FrozenTime($lastSession->closing_date);
                if ($openingDate <= $lastClosingDate) {
                    $this->Flash->error(sprintf(
                        __('Erreur d\'antidatage : La date d\'ouverture doit être strictement supérieure à la date de votre dernière clôture (%s).'),
                        $lastClosingDate->format('d/m/Y H:i:s')
                    ));
                    return $this->redirect(['action' => 'open']);
                }
            }

            // Assignations des champs système
            $session->user_id = $user['id'];
            $session->open_by = $user['id'];
            $session->agency_id = $agencyId;
            $session->company_id = $user['company_id'];
            $session->opening_date = $openingDate;
            $session->status = 1; // 1: Ouverte

            if ($this->Sessions->save($session)) {
                $this->Flash->success(__('Session de caisse ouverte avec succès. Bon service !'));
                return $this->redirect(['controller' => 'FinanceDashboard', 'action' => 'index']);
            }
            $this->Flash->error(__('Erreur lors de l\'enregistrement de l\'ouverture.'));
        }

        $this->set(compact('session', 'defaultOpeningBalance', 'lastSession'));
    }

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
            return $this->redirect(['controller' => 'FinanceDashboard', 'action' => 'index']);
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
        if ((int)$session->status === 2) {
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
        $expectedBalance = (float)$session->opening_balance + (float)$totalPayments - (float)$totalExpenses;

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
     * Rapport de session - Compatible CakePHP 5.3+
     * Gère nativement le HTML ou le PDF via CakePdf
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
            ->orderBy(['Payments.created' => 'ASC'])
            ->toArray();

        $expensesTable = $this->fetchTable('Expenses');
        $expenses = $expensesTable->find()
            ->where(['session_id' => $session->id])
            ->orderBy(['Expenses.created' => 'ASC'])
            ->toArray();

        // 1. Regroupements des Encaissements
        $paymentsByMethod = (new Collection($payments))->groupBy(function($p) {
            return !empty($p->payment_method) ? $p->payment_method : 'Non spécifié';
        })->toArray();

        $paymentsByCustomer = (new Collection($payments))->groupBy(function($p) {
            if (isset($p->customer) && !is_null($p->customer)) {
                $fullName = trim(($p->customer->last_name ?? '') . ' ' . ($p->customer->first_name ?? ''));
                return !empty($fullName) ? $fullName : 'Client Anonyme';
            }
            return 'Client Comptant / Anonyme';
        })->toArray();

        // 2. Regroupement des Dépenses par Catégorie
        $expensesByCategory = (new Collection($expenses))->groupBy(function($e) {
            return !empty($e->category) ? $e->category : 'Exploitation / Autre';
        })->toArray();

        // Calculs globaux
        $totalPayments = (float)array_sum(array_column($payments, 'amount'));
        $totalExpenses = (float)array_sum(array_column($expenses, 'amount'));
        $expectedBalance = (float)$session->opening_balance + $totalPayments - $totalExpenses;

        $this->set(compact(
            'session', 'payments', 'expenses', 'totalPayments', 'totalExpenses', 'expectedBalance',
            'paymentsByMethod', 'paymentsByCustomer', 'expensesByCategory'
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

    /**
     * Vue détaillée d'une session de caisse (Audit complet) - Version CakePHP 5
     * 
     * @param string|null $uuid UUID de la session
     * @return \Cake\Http\Response|null
     */
    public function view(?string $uuid = null)
    {
        // 1. Récupération sécurisée de l'identité (Norme CakePHP 5)
        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            $this->Flash->error(__('Session utilisateur expirée.'));
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $companyId = $identity->get('company_id');
        $userAgencyId = $identity->get('agency_id');
        $currentAgencyId = $identity->get('current_agency_id') ?? $userAgencyId;
        $userRole = $identity->get('role');

        // 2. Récupération de la session avec ses relations principales
        $session = $this->Sessions->find()
            ->where([
                'Sessions.uuid' => $uuid,
                'Sessions.company_id' => $companyId,
                'Sessions.deleted_at IS' => null
            ])
            ->contain([
                'Users' => function ($q) {
                    return $q->select(['id', 'first_name', 'last_name', 'role']);
                }, 
                'Agencies' => function ($q) {
                    return $q->select(['id', 'name', 'code']);
                }
            ])
            ->firstOrFail();

        // 3. Sécurité géographique : Cloisonnement strict des agences
        if (!empty($userAgencyId) && !in_array($userRole, ['owner', 'admin']) && (int)$session->agency_id !== (int)$currentAgencyId) {
            $this->Flash->error(__('Accès refusé : Vous n\'avez pas la permission de consulter les flux financiers de cette agence.'));
            return $this->redirect(['action' => 'index']);
        }

        // 4. Récupération des Encaissements liés STRICTEMENT à cette session
        $paymentsTable = $this->fetchTable('Payments');
        $payments = $paymentsTable->find()
            ->where([
                'Payments.session_id' => $session->id, // Ciblage par ID de session pour éviter les chevauchements temporels
                'Payments.agency_id' => $session->agency_id,
                'Payments.status' => 'completed'
            ])
            ->orderBy(['Payments.created' => 'ASC'])
            ->all(); // Version 5 : Retourne une Collection Cake

        // 5. Récupération des Dépenses liées STRICTEMENT à cette session
        $expensesTable = $this->fetchTable('Expenses');
        $expenses = $expensesTable->find()
            ->where([
                'Expenses.session_id' => $session->id, // Clé de liaison absolue établie à l'exécution de la dépense
                'Expenses.agency_id' => $session->agency_id,
                'Expenses.status' => 'executed' // Statut final d'une dépense décaissée en caisse
            ])
            ->contain(['Categories'])
            ->orderBy(['Expenses.created' => 'DESC'])
            ->all();

        // 6. CALCULS EN MÉMOIRE (0 requêtes SQL supplémentaires - Gain de performance maximal)
        $totalPayments = $payments->reduce(function ($sum, $payment) {
            return $sum + (float)$payment->amount;
        }, 0.0);

        $totalExpenses = $expenses->reduce(function ($sum, $expense) {
            return $sum + (float)$expense->amount;
        }, 0.0);

        // Injection des données formatées à la vue
        $this->set([
            'session' => $session,
            'payments' => $payments->toArray(),
            'expenses' => $expenses->toArray(),
            'totalPayments' => $totalPayments,
            'totalExpenses' => $totalExpenses,
            'isManager' => in_array($userRole, ['owner', 'admin', 'manager'])
        ]);
    }

    public function dashboard()
    {
        $user = $this->request->getAttribute('identity');
        $isAgency = !empty($user->agency_id);

        // --- 1. GESTION DE LA SESSION ACTIVE ---
        $sessionsTable = $this->fetchTable('Sessions');
        $activeSession = $sessionsTable->find()
            ->where([
                'user_id' => $user->id,
                'status' => 1 // 1 = Ouverte
            ])
            ->first();

        $hasOpenSession = !empty($activeSession);

        // --- 2. CHARGEMENT DES TABLES ---
        $paymentsTable = $this->fetchTable('Payments');
        $customersTable = $this->fetchTable('Customers');
        $agenciesTable = $this->fetchTable('Agencies');
        $agenciesCustomersTable = $this->fetchTable('AgenciesCustomers');

        $pAlias = $paymentsTable->getAlias();
        $cAlias = $customersTable->getAlias();
        $acAlias = $agenciesCustomersTable->getAlias();

        // --- 3. COLLECTE DU JOUR ---
        $qToday = $paymentsTable->find();
        $qToday->where([$pAlias . '.company_id' => $user->company_id]);
        if ($isAgency) {
            $qToday->where([$pAlias . '.agency_id' => $user->agency_id]);
        }
        $qToday->where(["CAST($pAlias.created AS DATE) =" => date('Y-m-d')]);
        
        $todayResult = $qToday
            ->select(['total' => $qToday->func()->sum($pAlias . '.amount')])
            ->disableHydration()
            ->first();
        $todayPaymentsAmount = $todayResult['total'] ?? 0;

        // --- 4. DETTES ET TOP DÉBITEURS ---
        if ($isAgency) {
            // Vue Agence
            $qDebt = $agenciesCustomersTable->find()->where(['agency_id' => $user->agency_id]);
            $totalDebtAmount = $qDebt->select(['total' => $qDebt->func()->sum('amount_due')])->disableHydration()->first()['total'] ?? 0;
            
            $debtorCount = $agenciesCustomersTable->find()
                ->where(['agency_id' => $user->agency_id, 'amount_due >' => 0])
                ->count();

            $topDebtors = $customersTable->find()
                ->innerJoinWith('Agencies', function($q) use ($user) {
                    return $q->where(['Agencies.id' => $user->agency_id]);
                })
                ->where(['Customers.amount_due >' => 0])
                ->orderBy(['Customers.amount_due' => 'DESC'])
                ->limit(5)
                ->all();
        } else {
            // Vue Siège
            $qDebt = $customersTable->find()->where(['company_id' => $user->company_id]);
            $totalDebtAmount = $qDebt->select(['total' => $qDebt->func()->sum('amount_due')])->disableHydration()->first()['total'] ?? 0;
            
            $debtorCount = $customersTable->find()
                ->where(['company_id' => $user->company_id, 'amount_due >' => 0])
                ->count();

            $topDebtors = $customersTable->find()
                ->where(['company_id' => $user->company_id, 'amount_due >' => 0])
                ->orderBy(['amount_due' => 'DESC'])
                ->limit(5)
                ->all();
        }

        // --- 5. FLUX RÉCENTS (Correction de l'erreur modify) ---
        $recentPaymentsQuery = $paymentsTable->find()
            ->contain(['Customers', 'Agencies'])
            ->where([$pAlias . '.company_id' => $user->company_id]);

        // On applique le filtre d'agence uniquement si nécessaire
        if ($isAgency) {
            $recentPaymentsQuery->where([$pAlias . '.agency_id' => $user->agency_id]);
        }

        $recentPayments = $recentPaymentsQuery
            ->orderBy([$pAlias . '.created' => 'DESC'])
            ->limit(6)
            ->all();
        
            // --- 6. RÉPARTITION AGENCES (SIÈGE UNIQUEMENT) ---
        $agencyBreakdown = [];
        if (!$isAgency) {
            $agencyBreakdown = $agenciesTable->find()
                ->where(['company_id' => $user->company_id])
                ->all()
                ->map(function ($agency) use ($paymentsTable) {
                    $res = $paymentsTable->find()
                        ->where(['agency_id' => $agency->id])
                        ->select(['sum' => $paymentsTable->find()->func()->sum('amount')])
                        ->disableHydration()
                        ->first();
                    $agency->total_collected = $res['sum'] ?? 0;
                    return $agency;
                })->toArray();
        }

        $this->set(compact(
            'todayPaymentsAmount', 'totalDebtAmount', 'debtorCount', 
            'topDebtors', 'recentPayments', 'isAgency', 
            'agencyBreakdown', 'hasOpenSession', 'activeSession'
        ));
    }

    public function lastReport()
    {
        $user = $this->request->getAttribute('identity');

        // Récupérer la dernière session clôturée (Status 2)
        $lastSession = $this->Sessions->find()
            ->where([
                'user_id' => $user->id,
                'Sessions.status' => 2 
            ])
            ->contain(['Users', 'Agencies']) // Pour avoir les noms sur le rapport
            ->orderBy(['closing_date' => 'DESC'])
            ->first();

        if (!$lastSession) {
            $this->Flash->error("Aucune session clôturée trouvée.");
            return $this->redirect(['controller' => 'Sessions', 'action' => 'dashboard']);
        }

        // Récupérer les paiements effectués durant cette session
        // On se base sur l'intervalle entre opening_date et closing_date
        $paymentsTable = $this->fetchTable('Payments');
        $payments = $paymentsTable->find()
            ->where([
                'user_id' => $user->id,
                'Payments.created >=' => $lastSession->opening_date,
                'Payments.created <=' => $lastSession->closing_date
            ])
            ->contain(['Customers'])
            ->all();

        $this->set(compact('lastSession', 'payments'));
        
        // On utilise un layout spécial sans barre de navigation pour l'impression
        $this->viewBuilder()->setLayout('print'); 
    }

    /**
 * Suppression hybride (Hard ou Soft) réservée aux managers - Version CakePHP 5
 * 
 * @param int $uuid ID de la session à supprimer
 */
public function delete($uuid = null)
{
    $this->request->allowMethod(['post', 'delete']);
    
    $user = $this->getRequest()->getSession()->read('Auth');
    $currentAgencyId = $user['current_agency_id'] ?? $user['agency_id'];

    // SÉCURITÉ 1 : Seul le rôle manager peut exécuter la méthode
    if (empty($user['role']) || $user['role'] !== 'manager') {
        $this->Flash->error(__('Accès refusé : Seuls les managers de l\'agence disposent des droits de suppression.'));
        return $this->redirect(['action' => 'index']);
    }

    // Récupération de l'entité
    $session = $this->Sessions->find()
        ->where([
            'Sessions.uuid' => $uuid,
            'Sessions.agency_id' => $currentAgencyId, // Verrouillage géographique
            'Sessions.deleted_at IS' => null
        ])->firstOrFail();

    // 1. Récupération des tables selon les normes CakePHP 5
    $paymentsTable = $this->fetchTable('Payments');
    $expensesTable = $this->fetchTable('Expenses');

    // 2. ANALYSE DU RISQUE COMPTABLE (Syntaxe native CakePHP 5)
    // On vérifie s'il existe au moins une ligne créée depuis l'ouverture de la session
    $hasPayments = $paymentsTable->find()
        ->where([
            'Payments.agency_id' => $currentAgencyId, 
            'Payments.created >=' => $session->opening_date
        ])
        ->count() > 0; // Remplace avantageusement exists() sur la requête

    $hasExpenses = $expensesTable->find()
        ->where([
            'Expenses.agency_id' => $currentAgencyId, 
            'Expenses.created >=' => $session->opening_date
        ])
        ->count() > 0;

    // 3. APPLICATION DE LA STRATÉGIE DE SUPPRESSION
    if (!$hasPayments && !$hasExpenses) {
        // --- CAS 1 : HARD DELETE (Aucune opération comptable enregistrée) ---
        if ($this->Sessions->delete($session)) {
            $this->Flash->success(__('La session étant totalement vide de transactions, elle a été définitivement purgée de la base de données.'));
        } else {
            $this->Flash->error(__('Erreur lors de la suppression définitive.'));
        }
    } else {
        // --- CAS 2 : SOFT DELETE (Sécurisation des archives financières) ---
        $session->deleted_at = new \DateTime();
        $session->status = 2; // On passe le statut à "Clôturée/Archivée"

        if ($this->Sessions->save($session)) {
            $this->Flash->success(__('La session comporte des flux comptables. Elle a été désactivée (Soft Delete) pour préserver l\'intégrité des rapports financiers.'));
        } else {
            $this->Flash->error(__('Erreur lors de la mise en archive de sécurité.'));
        }
    }

    return $this->redirect(['action' => 'index']);
}
}
