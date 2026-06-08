<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\SupplyDelivery> $supplyDeliveries
 */
?>
<div class="supplyDeliveries index content">
    <?= $this->Html->link(__('New Supply Delivery'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Supply Deliveries') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('supply_order_id') ?></th>
                    <th><?= $this->Paginator->sort('delivery_note_number') ?></th>
                    <th><?= $this->Paginator->sort('received_date') ?></th>
                    <th><?= $this->Paginator->sort('received_by') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($supplyDeliveries as $supplyDelivery): ?>
                <tr>
                    <td><?= $this->Number->format($supplyDelivery->id) ?></td>
                    <td><?= h($supplyDelivery->uuid) ?></td>
                    <td><?= $supplyDelivery->hasValue('supply_order') ? $this->Html->link($supplyDelivery->supply_order->order_number, ['controller' => 'SupplyOrders', 'action' => 'view', $supplyDelivery->supply_order->id]) : '' ?></td>
                    <td><?= h($supplyDelivery->delivery_note_number) ?></td>
                    <td><?= h($supplyDelivery->received_date) ?></td>
                    <td><?= $this->Number->format($supplyDelivery->received_by) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $supplyDelivery->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $supplyDelivery->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $supplyDelivery->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $supplyDelivery->id),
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