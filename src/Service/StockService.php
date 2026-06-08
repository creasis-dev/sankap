<?php
namespace App\Service;

use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\Datasource\ConnectionManager;
use Cake\Core\Exception\Exception;

class StockService
{
    use LocatorAwareTrait;

    /**
     * Ajuste la quantité d'un article de commande.
     * Règle : On ne peut pas réduire en dessous de ce qui est déjà livré.
     * Règle : La commande ne doit pas être marquée comme "Livrée" (Status 4).
     */
    public function adjustOrderItemQuantity(int $orderItemId, float $newQuantity): bool
    {
        $orderItemsTable = $this->fetchTable('OrderItems');
        $item = $orderItemsTable->get($orderItemId, contain: ['Orders']);

        // 1. Vérification de l'état de la commande
        if ($item->order->status >= 4) { // 4 = Livré
            throw new Exception("Modification impossible : La commande est déjà marquée comme entièrement livrée.");
        }

        // 2. Vérification de la limite de réduction
        // On ne peut pas descendre en dessous de quantity_delivered
        if ($newQuantity < $item->quantity_delivered) {
            throw new Exception(sprintf(
                "Action refusée : Vous tentez de définir une quantité de %.2f alors que %.2f ont déjà été livrés.",
                $newQuantity,
                $item->quantity_delivered
            ));
        }

        // 3. Calcul du nouveau sous-total (Logique métier prix)
        $item->quantity = $newQuantity;
        $item->subtotal = $newQuantity * $item->unit_price;

        return (bool)$orderItemsTable->save($item);
    }

    /**
     * Valide une livraison sur un article précis.
     * REMPART UNIQUE : Bloque la sur-livraison et régule automatiquement les dettes & remises.
     */
    public function deliverItem(int $orderItemId, int $deliveredQty): bool
    {
        $orderItemsTable = $this->fetchTable('OrderItems');
        $ordersTable = $this->fetchTable('Orders');
        
        return ConnectionManager::get('default')->transactional(function () use ($ordersTable, $orderItemsTable, $orderItemId, $deliveredQty) {
            $item = $orderItemsTable->get($orderItemId);
            $order = $ordersTable->get($item->order_id, contain: ['Customers']);

            // REMPART 1 : Sécurité sur le statut de la commande
            if ($order->status >= 4) {
                throw new Exception("Livraison impossible : La commande est déjà clôturée ou livrée.");
            }

            $newTotalDelivered = $item->quantity_delivered + $deliveredQty;

            // REMPART 2 : Blocage strict de la sur-livraison
            if ($newTotalDelivered > $item->quantity) {
                $remaining = $item->quantity - $item->quantity_delivered;
                throw new Exception("Sur-livraison interdite. Reste à livrer pour cet article : " . $remaining);
            }

            // 1. Sauvegarde de la nouvelle quantité livrée sur l'item
            $item->quantity_delivered = $newTotalDelivered;
            if (!$orderItemsTable->save($item)) {
                throw new Exception("Erreur lors de la mise à jour de la ligne d'article.");
            }

            // 2. REGULATION AUTOMATIQUE EN CASCADE DES DETTES ET REMISES
            $this->_syncFinancialBalances((int)$order->id, (int)$order->customer_id, (int)$order->agency_id);

            // 3. Gestion automatique du statut de la commande
            // Recharge de la commande mise à jour pour le statut
            $order = $ordersTable->get($order->id);
            $order->total_amount = (float)$order->total_amount;
            if ($order->amount_due >= $order->total_amount) {
                $order->status = 4; 
                $ordersTable->save($order);
            }
            
            return true;
        });
    }

    /**
     * Correction d'une livraison (ajustement en plus ou en moins).
     */
    public function correctDelivery(int $orderItemId, int $adjustmentQty): bool
    {
        $orderItemsTable = $this->fetchTable('OrderItems');
        $ordersTable = $this->fetchTable('Orders');

        return ConnectionManager::get('default')->transactional(function () use ($ordersTable, $orderItemsTable, $orderItemId, $adjustmentQty) {
            $item = $orderItemsTable->get($orderItemId);
            $order = $ordersTable->get($item->order_id);

            if ($order->status >= 4) {
                throw new Exception("Correction impossible : La commande globale est déjà clôturée en livraison.");
            }

            $newTotalDelivered = $item->quantity_delivered + $adjustmentQty;

            if ($newTotalDelivered < 0) {
                throw new Exception("Erreur de calcul : La quantité livrée totale ne peut pas être négative.");
            }
            
            if ($newTotalDelivered > $item->quantity) {
                 throw new Exception("La correction dépasse la quantité commandée initialement.");
            }

            // 1. Sauvegarde de la ligne modifiée
            $item->quantity_delivered = $newTotalDelivered;
            if (!$orderItemsTable->save($item)) {
                throw new Exception("Erreur lors de la correction de la ligne d'article.");
            }

            // 2. REGULATION AUTOMATIQUE EN CASCADE DES DETTES ET REMISES
            $this->_syncFinancialBalances((int)$order->id, (int)$order->customer_id, (int)$order->agency_id);

            return true;
        });
    }

    /**
     * Centralise, calcule et synchronise l'intégralité des balances financières (Triple Update)
     * à partir des valeurs réelles de la base de données.
     */
    private function _syncFinancialBalances(int $orderId, int $customerId, int $agencyId): void
    {
        $orderItemsTable = $this->fetchTable('OrderItems');
        $ordersTable = $this->fetchTable('Orders');
        $customersTable = $this->fetchTable('Customers');
        $agenciesCustomersTable = $this->fetchTable('AgenciesCustomers');

        $customer = $customersTable->get($customerId);
        
        // Extraction de toutes les lignes réelles actives de la commande
        $items = $orderItemsTable->find()
            ->where(['order_id' => $orderId, 'deleted_at IS NULL'])
            ->toArray();

        $calculatedAmountDue = 0.00;
        $calculatedDiscountValue = 0.00;

        foreach ($items as $line) {
            $brutLigne = $line->quantity_delivered * $line->unit_price;
            $discountUnit = $line->quantity > 0 ? ($line->discount_value / $line->quantity) : 0;
            $remiseProrata = $discountUnit * $line->quantity_delivered;

            if (!$customer->discount_enabled) {
                // Règle validée : On déduit la ristourne au prorata
                $calculatedAmountDue += ($brutLigne - $remiseProrata);
            } else {
                // Règle validée : On conserve le prix fort brut, les remises s'accumulent à part
                $calculatedAmountDue += $brutLigne;
                $calculatedDiscountValue += $remiseProrata;
            }
        }

        // --- SYNCHRONISATION MULTI-NIVEAUX ---

        // 1. Mise à jour de la Commande
        $ordersTable->updateAll(
            [
                'amount_due' => $calculatedAmountDue,
                'total_discount_value' => $calculatedDiscountValue // ou 'total_discount_value' selon ton schéma
            ],
            ['id' => $orderId]
        );

        // 2. Ré-ajustement des comptes globaux du Client et de la relation Agence
        // Note : On met à jour les comptes avec les totaux recalculés de cette commande active
        $customersTable->updateAll(
            [
                'amount_due' => $calculatedAmountDue,
                'discount_value' => $calculatedDiscountValue
            ],
            ['id' => $customerId]
        );

        $agenciesCustomersTable->updateAll(
            [
                'amount_due' => $calculatedAmountDue,
                'discount_value' => $calculatedDiscountValue
            ],
            ['customer_id' => $customerId, 'agency_id' => $agencyId]
        );
    }
}