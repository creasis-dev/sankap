<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SupplyDeliveryItem Entity
 *
 * @property int $id
 * @property int $supply_delivery_id
 * @property int $ingredient_id
 * @property string $quantity_received
 *
 * @property \App\Model\Entity\SupplyDelivery $supply_delivery
 * @property \App\Model\Entity\Ingredient $ingredient
 */
class SupplyDeliveryItem extends Entity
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
        'supply_delivery_id' => true,
        'ingredient_id' => true,
        'quantity_received' => true,
        'supply_delivery' => true,
        'ingredient' => true,
    ];
}
