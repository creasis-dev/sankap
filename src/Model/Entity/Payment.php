<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Payment Entity
 *
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property int|null $agency_id
 * @property int $user_id
 * @property int $order_id
 * @property int $session_id
 * @property int $payment_method_id
 * @property string $amount
 * @property string|null $reference
 * @property \Cake\I18n\DateTime|null $payment_date
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $deleted_by
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\Session $session
 * @property \App\Model\Entity\PaymentMethod $payment_method
 */
class Payment extends Entity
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
        'user_id' => true,
        'order_id' => true,
        'session_id' => true,
        'customer_id' => true,
        'payment_method_id' => true,
        'amount_tendered' => true,
        'amount_refunded' => true,
        'amount_retained' => true,
        'amount' => true,
        'reference' => true,
        'payment_date' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_by' => true,
        'company' => true,
        'agency' => true,
        'customer' => true,
        'user' => true,
        'order' => true,
        'session' => true,
        'payment_method' => true,
    ];
}
