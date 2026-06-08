<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DeliveryNote Entity
 *
 * @property int $id
 * @property int $order_id
 * @property int $customer_id
 * @property string $delivery_number
 * @property \Cake\I18n\DateTime|null $delivery_date
 * @property string|null $received_by
 * @property string|null $notes
 *
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\Customer $customer
 * @property \App\Model\Entity\DeliveryNoteItem[] $delivery_note_items
 */
class DeliveryNote extends Entity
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
        'order_id' => true,
        'company_id' => true,  // INDISPENSABLE
        'agency_id' => true,   // INDISPENSABLE
        'user_id' => true,
        'customer_id' => true,
        'delivery_number' => true,
        'delivery_date' => true,
        'received_by' => true,
        'notes' => true,
        'order' => true,
        'customer' => true,
        'delivery_note_items' => true,
    ];
}
