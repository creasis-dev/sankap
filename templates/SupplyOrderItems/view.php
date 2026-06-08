<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SupplyOrderItem $supplyOrderItem
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Supply Order Item'), ['action' => 'edit', $supplyOrderItem->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Supply Order Item'), ['action' => 'delete', $supplyOrderItem->id], ['confirm' => __('Are you sure you want to delete # {0}?', $supplyOrderItem->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Supply Order Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Supply Order Item'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="supplyOrderItems view content">
            <h3><?= h($supplyOrderItem->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Supply Order') ?></th>
                    <td><?= $supplyOrderItem->hasValue('supply_order') ? $this->Html->link($supplyOrderItem->supply_order->order_number, ['controller' => 'SupplyOrders', 'action' => 'view', $supplyOrderItem->supply_order->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Ingredient') ?></th>
                    <td><?= $supplyOrderItem->hasValue('ingredient') ? $this->Html->link($supplyOrderItem->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $supplyOrderItem->ingredient->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($supplyOrderItem->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity Ordered') ?></th>
                    <td><?= $this->Number->format($supplyOrderItem->quantity_ordered) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity Received') ?></th>
                    <td><?= $this->Number->format($supplyOrderItem->quantity_received) ?></td>
                </tr>
                <tr>
                    <th><?= __('Unit Price') ?></th>
                    <td><?= $this->Number->format($supplyOrderItem->unit_price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Subtotal') ?></th>
                    <td><?= $this->Number->format($supplyOrderItem->subtotal) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>