<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * IngredientTransferItem Entity
 *
 * @property int $id
 * @property int $ingredient_transfer_id
 * @property int $ingredient_id
 * @property string $quantity
 *
 * @property \App\Model\Entity\IngredientTransfer $ingredient_transfer
 * @property \App\Model\Entity\Ingredient $ingredient
 */
class IngredientTransferItem extends Entity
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
        'ingredient_transfer_id' => true,
        'ingredient_id' => true,
        'quantity' => true,
        'ingredient_transfer' => true,
        'ingredient' => true,
    ];
}
