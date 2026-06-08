<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * IngredientInventoryItem Entity
 *
 * @property int $id
 * @property int $ingredient_inventory_id
 * @property int $agency_id
 * @property int $ingredient_id
 * @property string $theoretical_quantity
 * @property string $actual_quantity
 * @property string $discrepancy
 *
 * @property \App\Model\Entity\IngredientInventory $ingredient_inventory
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\Ingredient $ingredient
 */
class IngredientInventoryItem extends Entity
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
        'ingredient_inventory_id' => true,
        'agency_id' => true,
        'ingredient_id' => true,
        'theoretical_quantity' => true,
        'actual_quantity' => true,
        'discrepancy' => true,
        'ingredient_inventory' => true,
        'agency' => true,
        'ingredient' => true,
    ];
}
