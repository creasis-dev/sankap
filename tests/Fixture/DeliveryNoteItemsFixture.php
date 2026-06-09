<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DeliveryNoteItemsFixture
 */
class DeliveryNoteItemsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'delivery_note_id' => 1,
                'order_id' => 1,
                'order_item_id' => 1,
                'customer_id' => 1,
                'quantity_delivered' => 1,
            ],
        ];
        parent::init();
    }
}
