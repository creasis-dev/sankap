<!-- Ce service centralise les trois actions majeures : la génération automatique lors d'un reliquat de monnaie, la consommation pour payer une commande, et le remboursement exceptionnel en espèces.
 -->
<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\Datasource\ConnectionManager;
use Cake\Database\Exception\DatabaseException;
use RuntimeException;

class CreditService
{
    use LocatorAwareTrait;

    /**
     * Action 1 : Générer un avoir suite à un reliquat de monnaie conservé
     */
    public function generateFromPayment(int $paymentId, int $userId): bool
    {
        $paymentsTable = $this->fetchTable('Payments');
        $customersTable = $this->fetchTable('Customers');
        $agenciesCustomersTable = $this->fetchTable('AgenciesCustomers');
        $creditLogsTable = $this->fetchTable('CreditLogs');
        $sessionsTable = $this->fetchTable('Sessions');

        $payment = $paymentsTable->get($paymentId);
        $amountRetained = (float)$payment->amount_retained;

        if ($amountRetained <= 0) {
            return false;
        }

        $connection = ConnectionManager::get('default');
        return $connection->transactional(function () use ($payment, $amountRetained, $userId, $customersTable, $agenciesCustomersTable, $creditLogsTable, $sessionsTable) {
            
            // 1. Verrouillage et récupération du solde local agence
            $localCustomer = $agenciesCustomersTable->find()
                ->where([
                    'agency_id' => $payment->agency_id,
                    'customer_id' => $payment->customer_id
                ])
                ->ephemeral()
                ->modifier('FOR UPDATE')
                ->first();

            if (!$localCustomer) {
                throw new RuntimeException("Liaison Agence-Client introuvable.");
            }

            $balanceBefore = (float)$localCustomer->credit_balance;
            $balanceAfter = $balanceBefore + $amountRetained;

            // 2. Mises à jour des soldes (Local et Global)
            $localCustomer->credit_balance = $balanceAfter;
            $agenciesCustomersTable->saveOrFail($localCustomer);

            $globalCustomer = $customersTable->get($payment->customer_id, ...['modifier' => 'FOR UPDATE']);
            $globalCustomer->credit_balance += $amountRetained;
            $customersTable->saveOrFail($globalCustomer);

            // 3. Création du Log d'Audit Historique
            $log = $creditLogsTable->newEntity([
                'company_id' => $payment->company_id,
                'agency_id' => $payment->agency_id,
                'customer_id' => $payment->customer_id,
                'payment_id' => $payment->id,
                'user_id' => $userId,
                'type' => 1, // 1: Alimentation (Reliquat)
                'amount' => $amountRetained,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'note' => "Reliquat conservé suite au paiement de la commande #{$payment->order_id}"
            ]);
            $creditLogsTable->saveOrFail($log);

            // 4. Incrémentation du compteur de la session de caisse
            $session = $sessionsTable->get($payment->session_id, ...['modifier' => 'FOR UPDATE']);
            $session->total_credit_generated += $amountRetained;
            $sessionsTable->saveOrFail($session);

            return true;
        });
    }

    /**
     * Action 2 : Consommer un avoir existant pour régler un achat
     */
    public function consumeCredit(int $customerId, int $agencyId, int $companyId, int $sessionId, int $orderId, float $amountToConsume, int $userId): bool
    {
        if ($amountToConsume <= 0) {
            throw new RuntimeException("Le montant à consommer doit être supérieur à zéro.");
        }

        $paymentsTable = $this->fetchTable('Payments');
        $customersTable = $this->fetchTable('Customers');
        $agenciesCustomersTable = $this->fetchTable('AgenciesCustomers');
        $creditLogsTable = $this->fetchTable('CreditLogs');
        $sessionsTable = $this->fetchTable('Sessions');

        $connection = ConnectionManager::get('default');
        return $connection->transactional(function () use ($customerId, $agencyId, $companyId, $sessionId, $orderId, $amountToConsume, $userId, $paymentsTable, $customersTable, $agenciesCustomersTable, $creditLogsTable, $sessionsTable) {
            
            // 1. Vérification stricte de la solvabilité de l'avoir en local
            $localCustomer = $agenciesCustomersTable->find()
                ->where(['agency_id' => $agencyId, 'customer_id' => $customerId])
                ->ephemeral()
                ->modifier('FOR UPDATE')
                ->first();

            if (!$localCustomer || (float)$localCustomer->credit_balance < $amountToConsume) {
                throw new RuntimeException("Solde d'avoir insuffisant dans cette agence pour valider l'opération.");
            }

            $balanceBefore = (float)$localCustomer->credit_balance;
            $balanceAfter = $balanceBefore - $amountToConsume;

            // 2. Déduction des comptes soldes
            $localCustomer->credit_balance = $balanceAfter;
            $agenciesCustomersTable->saveOrFail($localCustomer);

            $globalCustomer = $customersTable->get($customerId, ...['modifier' => 'FOR UPDATE']);
            $globalCustomer->credit_balance -= $amountToConsume;
            $customersTable->saveOrFail($globalCustomer);

            // 3. Écriture du flux de paiement virtuel
            $payment = $paymentsTable->newEntity([
                'company_id' => $companyId,
                'customer_id' => $customerId,
                'agency_id' => $agencyId,
                'user_id' => $userId,
                'order_id' => $orderId,
                'session_id' => $sessionId,
                'payment_method_id' => 2, // ID correspondant au mode "AVOIR" dans vos tables
                'amount' => $amountToConsume,
                'amount_tendered' => 0.00,
                'amount_refunded' => 0.00,
                'amount_retained' => 0.00,
                'reference' => "Déduction Avoir Commande #{$orderId}",
                'status' => 'completed'
            ]);
            $paymentsTable->saveOrFail($payment);

            // 4. Écriture du Log d'Audit
            $log = $creditLogsTable->newEntity([
                'company_id' => $companyId,
                'agency_id' => $agencyId,
                'customer_id' => $customerId,
                'payment_id' => $payment->id,
                'user_id' => $userId,
                'type' => 2, // 2: Consommation (Achat)
                'amount' => $amountToConsume,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'note' => "Achat payé par avoir sur la commande #{$orderId}"
            ]);
            $creditLogsTable->saveOrFail($log);

            // 5. Mise à jour de la session de caisse
            $session = $sessionsTable->get($sessionId, ...['modifier' => 'FOR UPDATE']);
            $session->total_credit_consumed += $amountToConsume;
            $sessionsTable->saveOrFail($session);

            return true;
        });
    }

    /**
     * Action 3 : Restitution d'avoir en espèces physiques (Remboursement direct de la ligne d'avoir)
     */
    public function refundToCash(int $customerId, int $agencyId, int $companyId, int $sessionId, float $amountToRefund, int $userId, string $reason): bool
    {
        $agenciesCustomersTable = $this->fetchTable('AgenciesCustomers');
        $customersTable = $this->fetchTable('Customers');
        $creditLogsTable = $this->fetchTable('CreditLogs');
        $sessionsTable = $this->fetchTable('Sessions');

        $connection = ConnectionManager::get('default');
        return $connection->transactional(function () use ($customerId, $agencyId, $companyId, $sessionId, $amountToRefund, $userId, $reason, $agenciesCustomersTable, $customersTable, $creditLogsTable, $sessionsTable) {
            
            $localCustomer = $agenciesCustomersTable->find()
                ->where(['agency_id' => $agencyId, 'customer_id' => $customerId])
                ->ephemeral()
                ->modifier('FOR UPDATE')
                ->first();

            if (!$localCustomer || (float)$localCustomer->credit_balance < $amountToRefund) {
                throw new RuntimeException("Le solde disponible est inférieur au montant demandé pour restitution.");
            }

            $balanceBefore = (float)$localCustomer->credit_balance;
            $balanceAfter = $balanceBefore - $amountToRefund;

            $localCustomer->credit_balance = $balanceAfter;
            $agenciesCustomersTable->saveOrFail($localCustomer);

            $globalCustomer = $customersTable->get($customerId, ...['modifier' => 'FOR UPDATE']);
            $globalCustomer->credit_balance -= $amountToRefund;
            $customersTable->saveOrFail($globalCustomer);

            $log = $creditLogsTable->newEntity([
                'company_id' => $companyId,
                'agency_id' => $agencyId,
                'customer_id' => $customerId,
                'user_id' => $userId,
                'type' => 4, // 4: Restitution Espèces
                'amount' => $amountToRefund,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'note' => "Sortie de caisse espèces pour remboursement d'avoir. Motif : " . $reason
            ]);
            $creditLogsTable->saveOrFail($log);

            $session = $sessionsTable->get($sessionId, ...['modifier' => 'FOR UPDATE']);
            $session->total_credit_refunded += $amountToRefund;
            $sessionsTable->saveOrFail($session);

            return true;
        });
    }
}