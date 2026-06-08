<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\Collection\Collection;

/**
 * Product Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property string $name
 * @property string|null $code
 * @property string|null $status
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $deleted_by
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency[] $agencies
 * @property \App\Model\Entity\ProductionSession[] $production_sessions
 * @property \App\Model\Entity\Production[] $productions
 */
class Product extends Entity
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
        'code' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_by' => true,
        'company' => true,
        'agencies' => true,
        'production_sessions' => true,
        'productions' => true,
    ];

    // 1. Count of sales points (agencies)
    protected function _getSalesPointsCount(): int
    {
        if (!isset($this->agencies_products)) {
            return 0;
        }
        return count($this->agencies_products);
    }

    // 2. Average unit price
    protected function _getAveragePrice(): float
    {
        if (empty($this->agencies_products)) {
            return 0.0;
        }
        $collection = new Collection($this->agencies_products);
        return $collection->avg('price') ?? 0.0;
    }

    // 3. Average discount amount
    protected function _getAverageDiscount(): float
    {
        if (empty($this->agencies_products)) {
            return 0.0;
        }
        $collection = new Collection($this->agencies_products);
        return $collection->avg('discount_value') ?? 0.0;
    }

    // List of virtual fields to be exposed
    protected array $_virtual = [
        'sales_points_count', 
        'average_price', 
        'average_discount'
    ];
}
