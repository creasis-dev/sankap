<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SupplyOrder Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property int $agency_id
 * @property int $supplier_id
 * @property string $order_number
 * @property string|null $invoice_number
 * @property string $total_amount
 * @property string|null $discount_value
 * @property string $net_amount
 * @property string $amount_paid
 * @property string $amount_due
 * @property string $delivery_status
 * @property string $payment_status
 * @property \Cake\I18n\DateTime|null $delivery_date
 * @property string|null $notes
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property \Cake\I18n\DateTime|null $deleted_at
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\Supplier $supplier
 * @property \App\Model\Entity\Expense[] $expenses
 * @property \App\Model\Entity\SupplyOrderItem[] $supply_order_items
 */
class SupplyOrder extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'uuid' => true,
        'company_id' => true,
        'agency_id' => true,
        'supplier_id' => true,
        'order_number' => true,
        'invoice_number' => true,
        'total_amount' => true,
        'discount_value' => true,
        'net_amount' => true,
        'amount_paid' => true,
        'amount_due' => true,
        'delivery_status' => true,
        'payment_status' => true,
        'delivery_date' => true,
        'notes' => true,
        'created' => true,
        'modified' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_at' => true,
        'company' => true,
        'agency' => true,
        'supplier' => true,
        'expenses' => true,
        'supply_order_items' => true,
    ];
}
