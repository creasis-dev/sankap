<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\DeliveryNoteItem> $deliveryNoteItems
 */
?>
<div class="deliveryNoteItems index content">
    <?= $this->Html->link(__('New Delivery Note Item'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Delivery Note Items') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('delivery_note_id') ?></th>
                    <th><?= $this->Paginator->sort('order_id') ?></th>
                    <th><?= $this->Paginator->sort('order_item_id') ?></th>
                    <th><?= $this->Paginator->sort('customer_id') ?></th>
                    <th><?= $this->Paginator->sort('quantity_delivered') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deliveryNoteItems as $deliveryNoteItem): ?>
                <tr>
                    <td><?= $this->Number->format($deliveryNoteItem->id) ?></td>
                    <td><?= $deliveryNoteItem->hasValue('delivery_note') ? $this->Html->link($deliveryNoteItem->delivery_note->delivery_number, ['controller' => 'DeliveryNotes', 'action' => 'view', $deliveryNoteItem->delivery_note->id]) : '' ?></td>
                    <td><?= $deliveryNoteItem->hasValue('order') ? $this->Html->link($deliveryNoteItem->order->order_number, ['controller' => 'Orders', 'action' => 'view', $deliveryNoteItem->order->id]) : '' ?></td>
                    <td><?= $deliveryNoteItem->hasValue('order_item') ? $this->Html->link($deliveryNoteItem->order_item->id, ['controller' => 'OrderItems', 'action' => 'view', $deliveryNoteItem->order_item->id]) : '' ?></td>
                    <td><?= $deliveryNoteItem->hasValue('customer') ? $this->Html->link($deliveryNoteItem->customer->last_name, ['controller' => 'Customers', 'action' => 'view', $deliveryNoteItem->customer->id]) : '' ?></td>
                    <td><?= $this->Number->format($deliveryNoteItem->quantity_delivered) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $deliveryNoteItem->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $deliveryNoteItem->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $deliveryNoteItem->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $deliveryNoteItem->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>