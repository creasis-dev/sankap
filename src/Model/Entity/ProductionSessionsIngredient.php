<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProductionSessionsIngredient Entity
 *
 * @property int $production_session_id
 * @property int $ingredient_id
 * @property string|null $initial_stock_quantity
 * @property string|null $end_stock_quantity
 * @property string|null $used_quantity
 *
 * @property \App\Model\Entity\ProductionSession $production_session
 * @property \App\Model\Entity\Ingredient $ingredient
 */
class ProductionSessionsIngredient extends Entity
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
        'production_session_id' => true,
        'ingredient_id' => true,
        'initial_stock_quantity' => true,
        'end_stock_quantity' => true,
        'used_quantity' => true,
        'production_session' => true,
        'ingredient' => true,
    ];

    // Création du champ virtuel 'current_stock'
    protected function _getCurrentStock()
    {
        $totalUsed = $this->initial_stock_quantity - $this->used_quantity;
        // 2. Calcul : Initial - Consommé
        return $totalUsed;
    }
}
