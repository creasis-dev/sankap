<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SupplyDelivery Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $supply_order_id
 * @property string|null $delivery_note_number
 * @property \Cake\I18n\DateTime $received_date
 * @property int $received_by
 * @property string|null $notes
 *
 * @property \App\Model\Entity\SupplyOrder $supply_order
 * @property \App\Model\Entity\SupplyDeliveryItem[] $supply_delivery_items
 */
class SupplyDelivery extends Entity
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
        'supply_order_id' => true,
        'delivery_note_number' => true,
        'received_date' => true,
        'received_by' => true,
        'notes' => true,
        'supply_order' => true,
        'supply_delivery_items' => true,
    ];
}
