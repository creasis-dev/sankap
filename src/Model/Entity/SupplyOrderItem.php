<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SupplyOrderItem Entity
 *
 * @property int $id
 * @property int $supply_order_id
 * @property int $ingredient_id
 * @property string $quantity_ordered
 * @property string $quantity_received
 * @property string $unit_price
 * @property string $subtotal
 *
 * @property \App\Model\Entity\SupplyOrder $supply_order
 * @property \App\Model\Entity\Ingredient $ingredient
 */
class SupplyOrderItem extends Entity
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
        'supply_order_id' => true,
        'ingredient_id' => true,
        'quantity_ordered' => true,
        'quantity_received' => true,
        'unit_price' => true,
        'subtotal' => true,
        'supply_order' => true,
        'ingredient' => true,
    ];
}
