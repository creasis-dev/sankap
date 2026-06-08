<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Supplier Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property string $name
 * @property string|null $trade_name
 * @property string|null $contact_name
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $address
 * @property string|null $city
 * @property string|null $country
 * @property string|null $nui
 * @property string|null $rccm
 * @property string $total_purchases
 * @property string $amount_due
 * @property string $status
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property \Cake\I18n\DateTime|null $deleted_at
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\SupplyOrder[] $supply_orders
 */
class Supplier extends Entity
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
        'name' => true,
        'trade_name' => true,
        'contact_name' => true,
        'phone' => true,
        'email' => true,
        'address' => true,
        'city' => true,
        'country' => true,
        'nui' => true,
        'rccm' => true,
        'total_purchases' => true,
        'amount_due' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_at' => true,
        'company' => true,
        'supply_orders' => true,
    ];
}
