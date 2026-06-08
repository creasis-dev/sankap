<?php
declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\I18n\DateTime;

class FinancialMetricsComponent extends Component
{
    use LocatorAwareTrait;

    /**
     * Calcule l'ensemble des KPIs financiers selon les filtres appliqués
     *
     * @param array $filters Filtres (agency_id, start_date, end_date)
     * @return array
     */
    public function getDashboardMetrics(array $filters): array
    {
        $ordersTable = $this->fetchTable('Orders');
        $sessionsTable = $this->fetchTable('Sessions');
        $paymentsTable = $this->fetchTable('Payments');

        // Initialisation des conditions de base
        $conditions = [];
        $sessionConditions = [];
        $paymentConditions = [];

        if (!empty($filters['agency_id'])) {
            $conditions['Orders.agency_id'] = $filters['agency_id'];
            $sessionConditions['Sessions.agency_id'] = $filters['agency_id'];
            $paymentConditions['Payments.agency_id'] = $filters['agency_id'];
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $conditions['Orders.created >='] = $filters['start_date'];
            $conditions['Orders.created <='] = $filters['end_date'];
            $sessionConditions['Sessions.opening_date >='] = $filters['start_date'];
            $sessionConditions['Sessions.opening_date <='] = $filters['end_date'];
            $paymentConditions['Payments.payment_date >='] = $filters['start_date'];
            $paymentConditions['Payments.payment_date <='] = $filters['end_date'];
        }

        // 1. BLOC CA : Chiffre d'affaires et Restant à payer
        $salesMetrics = $ordersTable->find()
            ->select([
                'total_ca' => $ordersTable->find()->func()->sum('Orders.total_amount'),
                'total_due' => $ordersTable->find()->func()->sum('Orders.amount_due')
            ])
            ->where($conditions)
            ->first();

        // 2. BLOC TRÉSORERIE : Sessions et Écarts
        $sessionMetrics = $sessionsTable->find()
            ->select([
                'expected_cash' => $sessionsTable->find()->func()->sum('Sessions.expected_balance'),
                'total_error' => $sessionsTable->find()->func()->sum('Sessions.cash_error'),
                'open_sessions' => $sessionsTable->find()->func()->count('Sessions.id')
            ])
            ->where($sessionConditions);
            
        $openSessionsCount = (clone $sessionMetrics)->where(['Sessions.status' => 1])->first()->open_sessions ?? 0;
        $sessionData = $sessionMetrics->first();

        // 3. BLOC AVOIRS : Générés vs Consommés
        $creditMetrics = $paymentsTable->find()
            ->select([
                'generated' => $paymentsTable->find()->func()->sum('Payments.amount_retained'),
                'consumed' => $paymentsTable->find()->func()->sum('CASE WHEN Payments.payment_method_id = 2 THEN Payments.amount ELSE 0 END') // Hypothèse: ID 2 = Avoir
            ])
            ->where($paymentConditions)
            ->first();

        return [
            'total_ca' => (float)($salesMetrics->total_ca ?? 0.0),
            'total_due' => (float)($salesMetrics->total_due ?? 0.0),
            'expected_cash' => (float)($sessionData->expected_cash ?? 0.0),
            'cash_error' => (float)($sessionData->total_error ?? 0.0),
            'open_sessions' => (int)$openSessionsCount,
            'credit_generated' => (float)($creditMetrics->generated ?? 0.0),
            'credit_consumed' => (float)($creditMetrics->consumed ?? 0.0),
        ];
    }
}