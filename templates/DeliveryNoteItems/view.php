<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DeliveryNoteItem $deliveryNoteItem
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Delivery Note Item'), ['action' => 'edit', $deliveryNoteItem->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Delivery Note Item'), ['action' => 'delete', $deliveryNoteItem->id], ['confirm' => __('Are you sure you want to delete # {0}?', $deliveryNoteItem->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Delivery Note Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Delivery Note Item'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="deliveryNoteItems view content">
            <h3><?= h($deliveryNoteItem->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Delivery Note') ?></th>
                    <td><?= $deliveryNoteItem->hasValue('delivery_note') ? $this->Html->link($deliveryNoteItem->delivery_note->delivery_number, ['controller' => 'DeliveryNotes', 'action' => 'view', $deliveryNoteItem->delivery_note->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Order') ?></th>
                    <td><?= $deliveryNoteItem->hasValue('order') ? $this->Html->link($deliveryNoteItem->order->order_number, ['controller' => 'Orders', 'action' => 'view', $deliveryNoteItem->order->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Order Item') ?></th>
                    <td><?= $deliveryNoteItem->hasValue('order_item') ? $this->Html->link($deliveryNoteItem->order_item->id, ['controller' => 'OrderItems', 'action' => 'view', $deliveryNoteItem->order_item->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer') ?></th>
                    <td><?= $deliveryNoteItem->hasValue('customer') ? $this->Html->link($deliveryNoteItem->customer->last_name, ['controller' => 'Customers', 'action' => 'view', $deliveryNoteItem->customer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($deliveryNoteItem->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity Delivered') ?></th>
                    <td><?= $this->Number->format($deliveryNoteItem->quantity_delivered) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>