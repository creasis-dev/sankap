<?php 
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\TableRegistry; // <-- AJOUTER CET IMPORT
use Cake\Chronos\Chronos;


class SessionsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('sessions');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        // Associations CakePHP 5
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Tills', [
            'foreignKey' => 'till_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Credits', [
            'foreignKey' => 'session_id',
        ]);
        $this->hasMany('Payments', [
            'foreignKey' => 'session_id',
        ]);
        $this->hasMany('Expenses', [
            'foreignKey' => 'session_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');

        $validator
            ->decimal('opening_balance')
            ->notEmptyString('opening_balance', __('Le fond de caisse initial est requis.'))
            ->greaterThanOrEqual('opening_balance', 0, __('Le montant ne peut pas être négatif.'));

        $validator
            ->integer('status')
            ->notEmptyString('status')
            ->add('status', 'inList', [
                'rule' => ['inList', [1, 2]],
                'message' => __('Statut invalide (1: Ouverte, 2: Clôturée).')
            ]);

        return $validator;
    }
    
    /**
     * Finder pour le scope financier (Siège vs Agence)
     *
     * @param \Cake\ORM\Query\SelectQuery $query La requête d'origine
     * @param array<string, mixed> $options Contient 'user' et potentiellement 'selected_agency_id'
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findFinancialScope(SelectQuery $query, array $options): SelectQuery
    {
        $user = $options['user'] ?? null;
        $selectedAgency = $options['selected_agency_id'] ?? null;

        if (!$user) {
            // Sécurité : si aucun utilisateur n'est fourni, on ne retourne rien
            return $query->where(['1 = 0']);
        }

        // Détermination du scope de l'utilisateur
        $userAgencyId = $user->agency_id ?? $user->current_agency_id;

        if ($userAgencyId !== null) {
            // L'employé est strict agence : restriction absolue
            $query->where(['Sessions.agency_id' => $userAgencyId]);
        } elseif ($selectedAgency !== null && $selectedAgency !== '') {
            // L'employé est siège et a sélectionné une agence spécifique
            $query->where(['Sessions.agency_id' => $selectedAgency]);
        }
        // Si l'employé est siège et n'a rien sélectionné, on laisse passer toutes les agences (vue consolidée)

        return $query;
    }
   
    /**
     * Extraction optimisée des flux financiers journaliers pour les graphiques (Version CakePHP 5.3)
     *
     * @param int $companyId
     * @param int|null $agencyId Null pour une vue consolidée siège
     * @param string $fromDate Format Y-m-d
     * @param string $toDate Format Y-m-d
     * @return array<string, array<string, float>>
     */
    public function getDailyFlows(int $companyId, ?int $agencyId, string $fromDate, string $toDate): array
    {
        $db = $this->getConnection();
        
        // 1. Agrégation des encaissements (Payments)
        $payConditions = [
            'company_id' => $companyId, 
            'payment_date >=' => $fromDate . ' 00:00:00', 
            'payment_date <=' => $toDate . ' 23:59:59'
        ];
        if ($agencyId !== null) {
            $payConditions['agency_id'] = $agencyId;
        }
        
        // CakePHP 5 utilise selectQuery() à la place de newQuery()
        $payments = $db->selectQuery()
            ->select([
                'date' => 'DATE(payment_date)',
                'total' => 'SUM(amount)'
            ])
            ->from('payments')
            ->where($payConditions)
            ->groupBy(['DATE(payment_date)'])
            ->execute()
            ->fetchAll('assoc');

        // 2. Agrégation des décaissements valides (Expenses)
        $expConditions = [
            'company_id' => $companyId, 
            'executed_at >=' => $fromDate . ' 00:00:00', 
            'executed_at <=' => $toDate . ' 23:59:59', 
            'status' => 'executed'
        ];
        if ($agencyId !== null) {
            $expConditions['agency_id'] = $agencyId;
        }

        $expenses = $db->selectQuery()
            ->select([
                'date' => 'DATE(executed_at)',
                'total' => 'SUM(amount)'
            ])
            ->from('expenses')
            ->where($expConditions)
            ->groupBy(['DATE(executed_at)'])
            ->execute()
            ->fetchAll('assoc');

        // 3. Fusion des chronologies de données
        $timeline = [];
        
        // Sécuriser le typage des résultats
        if (is_array($payments)) {
            foreach ($payments as $p) {
                $timeline[$p['date']]['entries'] = (float)$p['total'];
            }
        }
        
        if (is_array($expenses)) {
            foreach ($expenses as $e) {
                $timeline[$e['date']]['exits'] = (float)$e['total'];
            }
        }

        return $timeline;
    }

    /**
     * Calcule mathématiquement le solde théorique attendu (Cash Physique)
     * Formule : Fond de caisse + Entrées Cash - Sorties Cash - Avoirs Remboursés en Cash
     */
    public function calculateExpectedBalance(int $sessionId): float
    {
        $session = $this->get($sessionId);
        
        // CORRECTION COMPLÈTE : Utilisation de TableRegistry::getTableLocator()->get()
        $paymentsTable = TableRegistry::getTableLocator()->get('Payments');
        
        // 1. Somme des paiements CASH
        $paymentsQuery = $paymentsTable->find()
            ->innerJoinWith('PaymentMethods')
            ->where([
                'Payments.session_id' => $sessionId,
                'PaymentMethods.name' => 'CASH',
                'Payments.status' => 'completed'
            ]);
        $totalCashReceived = (float)$paymentsQuery
            ->select(['total' => $paymentsQuery->func()->sum('Payments.amount')])
            ->first()
            ->total ?? 0.00;

        // CORRECTION COMPLÈTE : Utilisation de TableRegistry pour les dépenses
        $expensesTable = TableRegistry::getTableLocator()->get('Expenses');
        
        // 2. Somme des dépenses agence décaissées en CASH
        $expensesQuery = $expensesTable->find()
            ->where([
                'Expenses.session_id' => $sessionId,
                'Expenses.payment_mode' => 'CASH',
                'Expenses.status IN' => ['executed', 'completed', 'validated']
            ]);
        $totalCashSpent = (float)$expensesQuery
            ->select(['total' => $expensesQuery->func()->sum('Expenses.amount')])
            ->first()
            ->total ?? 0.00;

        // 3. Application de la formule finale
        return (float)$session->opening_balance + $totalCashReceived - $totalCashSpent - (float)$session->total_credit_refunded;
    }

    /**
     * Calcule la performance des modes de paiement avec leurs noms lisibles (CakePHP 5.3)
     *
     * @param int $sessionId
     * @return array<string, float>
     */
    public function getPaymentMethodsPerformance(int $sessionId): array
    {
        $db = $this->getConnection();
        
        $results = $db->selectQuery()
            ->select([
                // On récupère le nom du mode de paiement depuis la table jointe
                'method_name' => 'payment_methods.name', 
                'total' => 'SUM(payments.amount)'
            ])
            ->from('payments')
            // Jointure sur la table de configuration des modes de paiement
            ->innerJoin('payment_methods', 'payment_methods.id = payments.payment_method_id')
            ->where(['payments.session_id' => $sessionId])
            // On groupe par le nom ou l'ID pour l'agrégation SQL
            ->groupBy(['payment_methods.name', 'payments.payment_method_id'])
            ->execute()
            ->fetchAll('assoc');

        $performance = [];
        if (is_array($results)) {
            foreach ($results as $row) {
                // Le tableau est désormais indexé par le nom du mode (ex: $performance['Espèces'] = 45000.0)
                $performance[$row['method_name']] = (float)$row['total'];
            }
        }

        return $performance;
    }

    /**
     * Analyse comparative N vs N-1 (Période en cours vs Période précédente équivalente)
     * Basé sur les dates de création des paiements et dépenses pour l'utilisateur
     *
     * @param int $userId
     * @param string $periodType 'day', 'week' ou 'month'
     * @return array<string, array<string, float>>
     */
    public function getComparisonData(int $userId, string $periodType = 'day'): array
    {
        $db = $this->getConnection();
        
        // Définition des intervalles temporels (Syntaxe Chronos CakePHP 5)
        $now = Chronos::now();
        switch ($periodType) {
            case 'month':
                $startN = $now->startOfMonth()->format('Y-m-d H:i:s');
                $endN = $now->endOfMonth()->format('Y-m-d H:i:s');
                $startN1 = $now->subMonths(1)->startOfMonth()->format('Y-m-d H:i:s');
                $endN1 = $now->subMonths(1)->endOfMonth()->format('Y-m-d H:i:s');
                break;
            case 'week':
                $startN = $now->startOfWeek()->format('Y-m-d H:i:s');
                $endN = $now->endOfWeek()->format('Y-m-d H:i:s');
                $startN1 = $now->subWeeks(1)->startOfWeek()->format('Y-m-d H:i:s');
                $endN1 = $now->subWeeks(1)->endOfWeek()->format('Y-m-d H:i:s');
                break;
            default: // 'day'
                $startN = $now->startOfDay()->format('Y-m-d H:i:s');
                $endN = $now->endOfDay()->format('Y-m-d H:i:s');
                $startN1 = $now->subDays(1)->startOfDay()->format('Y-m-d H:i:s');
                $endN1 = $now->subDays(1)->endOfDay()->format('Y-m-d H:i:s');
                break;
        }

        // 1. Calcul pour les paiements (qui possèdent bien la colonne user_id)
        $getPaymentsTotal = function($start, $end) use ($db, $userId) {
            $query = $db->selectQuery()
                ->select(['total' => 'COALESCE(SUM(amount), 0)'])
                ->from('payments')
                ->where([
                    'user_id' => $userId, 
                    'payment_date >=' => $start, 
                    'payment_date <=' => $end
                ])
                ->execute()
                ->fetch('assoc');
            return (float)($query['total'] ?? 0);
        };

        // 2. Calcul pour les dépenses (on passe par une jointure avec 'sessions' pour filtrer par user_id)
        $getExpensesTotal = function($start, $end) use ($db, $userId) {
            $query = $db->selectQuery()
                ->select(['total' => 'COALESCE(SUM(expenses.amount), 0)'])
                ->from('expenses')
                ->innerJoin('sessions', 'sessions.id = expenses.session_id') // Jointure sécurisée
                ->where([
                    'sessions.user_id' => $userId, 
                    'expenses.status' => 'executed',
                    'expenses.executed_at >=' => $start, 
                    'expenses.executed_at <=' => $end
                ])
                ->execute()
                ->fetch('assoc');
            return (float)($query['total'] ?? 0);
        };

        return [
            'payments' => [
                'n' => $getPaymentsTotal($startN, $endN),
                'n_1' => $getPaymentsTotal($startN1, $endN1)
            ],
            'expenses' => [
                'n' => $getExpensesTotal($startN, $endN),
                'n_1' => $getExpensesTotal($startN1, $endN1)
            ]
        ];
    }
}