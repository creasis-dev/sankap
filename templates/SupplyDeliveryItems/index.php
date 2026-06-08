<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\SupplyDeliveryItem> $supplyDeliveryItems
 */
?>
<div class="supplyDeliveryItems index content">
    <?= $this->Html->link(__('New Supply Delivery Item'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Supply Delivery Items') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('supply_delivery_id') ?></th>
                    <th><?= $this->Paginator->sort('ingredient_id') ?></th>
                    <th><?= $this->Paginator->sort('quantity_received') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($supplyDeliveryItems as $supplyDeliveryItem): ?>
                <tr>
                    <td><?= $this->Number->format($supplyDeliveryItem->id) ?></td>
                    <td><?= $supplyDeliveryItem->hasValue('supply_delivery') ? $this->Html->link($supplyDeliveryItem->supply_delivery->id, ['controller' => 'SupplyDeliveries', 'action' => 'view', $supplyDeliveryItem->supply_delivery->id]) : '' ?></td>
                    <td><?= $supplyDeliveryItem->hasValue('ingredient') ? $this->Html->link($supplyDeliveryItem->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $supplyDeliveryItem->ingredient->id]) : '' ?></td>
                    <td><?= $this->Number->format($supplyDeliveryItem->quantity_received) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $supplyDeliveryItem->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $supplyDeliveryItem->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $supplyDeliveryItem->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $supplyDeliveryItem->id),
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