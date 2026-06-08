<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Credit Entity
 *
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property int $agency_id
 * @property int $customer_id
 * @property int|null $session_id
 * @property int|null $payment_id
 * @property int $user_id
 * @property int $type
 * @property string $amount
 * @property string $balance_before
 * @property string $balance_after
 * @property string|null $note
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $deleted_by
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\Customer $customer
 * @property \App\Model\Entity\Session $session
 * @property \App\Model\Entity\Payment $payment
 * @property \App\Model\Entity\User $user
 */
class Credit extends Entity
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
        'customer_id' => true,
        'session_id' => true,
        'payment_id' => true,
        'user_id' => true,
        'type' => true,
        'amount' => true,
        'balance_before' => true,
        'balance_after' => true,
        'note' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_by' => true,
        'company' => true,
        'agency' => true,
        'customer' => true,
        'session' => true,
        'payment' => true,
        'user' => true,
    ];
}
