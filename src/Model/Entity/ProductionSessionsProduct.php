<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProductionSessionsProduct Entity
 *
 * @property int $production_session_id
 * @property int $product_id
 * @property int|null $quantity
 * @property string|null $unit_price
 * @property string|null $unit_weight
 * @property string|null $total_price
 * @property string|null $total_weight
 *
 * @property \App\Model\Entity\ProductionSession $production_session
 * @property \App\Model\Entity\Product $product
 */
class ProductionSessionsProduct extends Entity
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
        'quantity' => true,
        'unit_price' => true,
        'unit_weight' => true,
        'total_price' => true,
        'total_weight' => true,
        'production_session_id' => true,
        'product_id' => true,
        'production_session' => true,
        'product' => true,
    ];
}
