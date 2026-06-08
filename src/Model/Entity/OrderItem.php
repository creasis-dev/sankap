<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\ORM\TableRegistry;

/**
 * OrderItem Entity
 *
 * @property int $id
 * @property string $uuid
 * @property int $order_id
 * @property int $agency_product_id
 * @property int $product_id
 * @property string $quantity
 * @property string $unit_price
 * @property string $subtotal
 * @property string|null $discount_value
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $deleted_at
 *
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\AgenciesProduct $agency_product
 * @property \App\Model\Entity\Product $product
 */
class OrderItem extends Entity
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
        'order_id' => true,
        'agency_product_id' => true,
        'product_id' => true,
        'quantity' => true,
        'initial_quantity' => true,
        'ajusted_quantity' => true,
        'ajusted_by' => true,
        'unit_price' => true,
        'subtotal' => true,
        'discount_value' => true,
        'created' => true,
        'deleted_at' => true,
        'order' => true,
        'agency_product' => true,
        'product' => true,
    ];

    protected function _getProduct()
    {
        $productsTable = TableRegistry::getTableLocator()->get('Products');

        return $productsTable->get($this->product_id);

    }
}
