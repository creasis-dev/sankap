<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Order Entity
 *
 * @property int $id
 * @property string $uuid
 * @property int $customer_id
 * @property int $agency_id
 * @property int $company_id
 * @property int $production_shift_id
 * @property string $order_number
 * @property string|null $total_discount_value
 * @property string $total_amount
 * @property string $amount_due
 * @property int $status
 * @property \Cake\I18n\DateTime|null $delivered_at
 * @property int|null $delivered_by
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $deleted_by
 *
 * @property \App\Model\Entity\Customer $customer
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\ProductionShift $production_shift
 * @property \App\Model\Entity\OrderItem[] $order_items
 * @property \App\Model\Entity\Payment[] $payments
 */
class Order extends Entity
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
        'order_number' => true,
        'customer_id' => true,
        'agency_id' => true,
        'company_id' => true,
        'production_shift_id' => true,
        'total_discount_value' => true,
        'total_amount' => true,
        'amount_due' => true,
        'status' => true,
        'delivered_at' => true,
        'delivered_by' => true,
        'paid_at' => true,
        'paid_by' => true,
        'is_new' => true,
        'is_accepted' => true,
        'is_confirmed' => true,
        'is_delivered' => true,
        'is_paid_before' => true,
        'is_paid' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_by' => true,
        'customer' => true,
        'agency' => true,
        'company' => true,
        'production_shift' => true,
        'order_items' => true,
        'order_items' => true,
        'payments' => true,
        'user' => true,
    ];

    protected function _getStatusLabel(): string
    {
        $list = [
            1 => __('Nouveau'),
            2 => __('Accepté'),
            3 => __('Confirmé'),
            4 => __('Livré'),
            5 => __('Payé'),
            0 => __('Annulé'),
            9 => __('Supprimé')
        ];

        if ($this->status === 3 && $this->amount_due > 0) {
            return __('Livré partiellement');
        } else {
            return $list[$this->status] ?? 'Inconnu';
        }
        

        return $list[$this->status] ?? 'Inconnu';
    }
}
