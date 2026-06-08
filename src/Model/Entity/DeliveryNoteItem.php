<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DeliveryNoteItem Entity
 *
 * @property int $id
 * @property int $delivery_note_id
 * @property int $order_id
 * @property int $order_item_id
 * @property int $customer_id
 * @property int $quantity_delivered
 *
 * @property \App\Model\Entity\DeliveryNote $delivery_note
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\OrderItem $order_item
 * @property \App\Model\Entity\Customer $customer
 */
class DeliveryNoteItem extends Entity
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
        'delivery_note_id' => true,
        'order_id' => true,
        'order_item_id' => true,
        'product_id' => true,
        'customer_id' => true,
        'quantity_delivered' => true,
        'delivery_note' => true,
        'order' => true,
        'order_item' => true,
        'customer' => true,
    ];
}
