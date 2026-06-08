<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AgenciesProduct Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property int $agency_id
 * @property int $product_id
 * @property string|null $price
 * @property string|null $mass_grams
 * @property string|null $status
 * @property string|null $discount_value
 * @property bool|null $to_be_produced
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\Product $product
 */
class AgenciesProduct extends Entity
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
        'product_id' => true,
        'price' => true,
        'mass_grams' => true,
        'status' => true,
        'discount_value' => true,
        'to_be_produced' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'company' => true,
        'agency' => true,
        'product' => true,
    ];
}
