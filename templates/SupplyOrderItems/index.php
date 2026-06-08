<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\SupplyOrderItem> $supplyOrderItems
 */
?>
<div class="supplyOrderItems index content">
    <?= $this->Html->link(__('New Supply Order Item'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Supply Order Items') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('supply_order_id') ?></th>
                    <th><?= $this->Paginator->sort('ingredient_id') ?></th>
                    <th><?= $this->Paginator->sort('quantity_ordered') ?></th>
                    <th><?= $this->Paginator->sort('quantity_received') ?></th>
                    <th><?= $this->Paginator->sort('unit_price') ?></th>
                    <th><?= $this->Paginator->sort('subtotal') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($supplyOrderItems as $supplyOrderItem): ?>
                <tr>
                    <td><?= $this->Number->format($supplyOrderItem->id) ?></td>
                    <td><?= $supplyOrderItem->hasValue('supply_order') ? $this->Html->link($supplyOrderItem->supply_order->order_number, ['controller' => 'SupplyOrders', 'action' => 'view', $supplyOrderItem->supply_order->id]) : '' ?></td>
                    <td><?= $supplyOrderItem->hasValue('ingredient') ? $this->Html->link($supplyOrderItem->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $supplyOrderItem->ingredient->id]) : '' ?></td>
                    <td><?= $this->Number->format($supplyOrderItem->quantity_ordered) ?></td>
                    <td><?= $this->Number->format($supplyOrderItem->quantity_received) ?></td>
                    <td><?= $this->Number->format($supplyOrderItem->unit_price) ?></td>
                    <td><?= $this->Number->format($supplyOrderItem->subtotal) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $supplyOrderItem->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $supplyOrderItem->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $supplyOrderItem->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $supplyOrderItem->id),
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