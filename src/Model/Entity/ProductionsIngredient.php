<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProductionsIngredient Entity
 *
 * @property int $production_id
 * @property int $ingredient_id
 * @property string|null $used_quantity
 *
 * @property \App\Model\Entity\Production $production
 * @property \App\Model\Entity\Ingredient $ingredient
 */
class ProductionsIngredient extends Entity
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
        'production_id' => true,
        'ingredient_id' => true,
        'used_quantity' => true,
        'production' => true,
        'ingredient' => true,
    ];
}
