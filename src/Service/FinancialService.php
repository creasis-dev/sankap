<?php
namespace App\Service;

use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\Datasource\ConnectionManager;
use Cake\Log\Log;

class FinancialService
{
    use LocatorAwareTrait;

    /**
     * Enregistre un paiement et met à jour TOUS les soldes (Commande, Client, Agence, Compagnie)
     */
    public function processPayment(int $paymentId): bool
    {
        $paymentsTable = $this->fetchTable('Payments');
        $payment = $paymentsTable->get($paymentId, contain: ['Orders']);
        
        $connection = ConnectionManager::get('default');

        return $connection->transactional(function () use ($payment) {
            // 1. Ajuster le montant dû sur la Commande
            $this->adjustOrderBalance($payment->order_id, -$payment->amount);

            // 2. Ajuster le solde du Client (Global et par Agence)
            $this->adjustCustomerBalance(
                $payment->customer_id, 
                $payment->agency_id, 
                -$payment->amount
            );

            // 3. Ajuster la Trésorerie de l'Agence et de la Compagnie
            $this->updateLiquidity(
                $payment->company_id,
                $payment->agency_id,
                $payment->amount,
                'cash' // ou selon le payment_method
            );

            return true;
        });
    }

    /**
     * Ajuste le montant dû d'une commande
     */
    public function adjustOrderBalance(int $orderId, float $offset): void
    {
        $ordersTable = $this->fetchTable('Orders');
        $ordersTable->updateAll(
            ['amount_due = amount_due + ' => $offset],
            ['id' => $orderId]
        );
    }

    /**
     * Ajuste le solde client (Multi-niveau)
     */
    public function adjustCustomerBalance(int $customerId, int $agencyId, float $offset): void
    {
        // Update Table Customers (Global)
        $this->fetchTable('Customers')->updateAll(
            ['amount_due = amount_due + ' => $offset],
            ['id' => $customerId]
        );

        // Update Table AgenciesCustomers (Local à l'agence)
        $this->fetchTable('AgenciesCustomers')->updateAll(
            ['amount_due = amount_due + ' => $offset],
            ['customer_id' => $customerId, 'agency_id' => $agencyId]
        );
    }

    /**
     * Met à jour le Cash réel (Agences et Companies)
     */
    private function updateLiquidity(int $companyId, int $agencyId, float $amount, string $type): void
    {
        $field = ($type === 'cash') ? 'cash_on_hand' : 'bank_balance';

        // Update Agence
        $this->fetchTable('Agencies')->updateAll(
            [
                $field . ' = ' . $field . ' + ' => $amount,
                'balance = balance + ' => $amount
            ],
            ['id' => $agencyId]
        );

        // Update Compagnie
        $this->fetchTable('Companies')->updateAll(
            [
                $field . ' = ' . $field . ' + ' => $amount,
                'balance = balance + ' => $amount
            ],
            ['id' => $companyId]
        );
    }
}