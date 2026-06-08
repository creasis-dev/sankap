<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SupplyDeliveryItem $supplyDeliveryItem
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Supply Delivery Item'), ['action' => 'edit', $supplyDeliveryItem->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Supply Delivery Item'), ['action' => 'delete', $supplyDeliveryItem->id], ['confirm' => __('Are you sure you want to delete # {0}?', $supplyDeliveryItem->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Supply Delivery Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Supply Delivery Item'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="supplyDeliveryItems view content">
            <h3><?= h($supplyDeliveryItem->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Supply Delivery') ?></th>
                    <td><?= $supplyDeliveryItem->hasValue('supply_delivery') ? $this->Html->link($supplyDeliveryItem->supply_delivery->id, ['controller' => 'SupplyDeliveries', 'action' => 'view', $supplyDeliveryItem->supply_delivery->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Ingredient') ?></th>
                    <td><?= $supplyDeliveryItem->hasValue('ingredient') ? $this->Html->link($supplyDeliveryItem->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $supplyDeliveryItem->ingredient->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($supplyDeliveryItem->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity Received') ?></th>
                    <td><?= $this->Number->format($supplyDeliveryItem->quantity_received) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>