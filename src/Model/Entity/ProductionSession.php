<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProductionSession Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property int $agency_id
 * @property int $user_id
 * @property int $open_by
 * @property int|null $close_by
 * @property \Cake\I18n\DateTime|null $start_time
 * @property \Cake\I18n\DateTime|null $end_time
 * @property string|null $dough_value
 * @property string|null $avg_unit_weight
 * @property string|null $avg_unit_price
 * @property string|null $avg_weight_per_bag
 * @property string|null $avg_price_per_bag
 * @property string|null $avg_produced_qty
 * @property string|null $status
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Production[] $productions
 * @property \App\Model\Entity\Ingredient[] $ingredients
 * @property \App\Model\Entity\Product[] $products
 */
class ProductionSession extends Entity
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
        'user_id' => true,
        'open_by' => true,
        'close_by' => true,
        'start_time' => true,
        'end_time' => true,
        'dough_value' => true,
        'avg_unit_weight' => true,
        'avg_unit_price' => true,
        'avg_weight_per_bag' => true,
        'avg_price_per_bag' => true,
        'avg_produced_qty' => true,
        'status' => true,
        'company' => true,
        'agency' => true,
        'user' => true,
        'productions' => true,
        'ingredients' => true,
        'products' => true,
    ];
}
