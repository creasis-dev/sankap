<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SupplyDelivery $supplyDelivery
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Supply Delivery'), ['action' => 'edit', $supplyDelivery->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Supply Delivery'), ['action' => 'delete', $supplyDelivery->id], ['confirm' => __('Are you sure you want to delete # {0}?', $supplyDelivery->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Supply Deliveries'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Supply Delivery'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="supplyDeliveries view content">
            <h3><?= h($supplyDelivery->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($supplyDelivery->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('Supply Order') ?></th>
                    <td><?= $supplyDelivery->hasValue('supply_order') ? $this->Html->link($supplyDelivery->supply_order->order_number, ['controller' => 'SupplyOrders', 'action' => 'view', $supplyDelivery->supply_order->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Delivery Note Number') ?></th>
                    <td><?= h($supplyDelivery->delivery_note_number) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($supplyDelivery->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Received By') ?></th>
                    <td><?= $this->Number->format($supplyDelivery->received_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Received Date') ?></th>
                    <td><?= h($supplyDelivery->received_date) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Notes') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($supplyDelivery->notes)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Supply Delivery Items') ?></h4>
                <?php if (!empty($supplyDelivery->supply_delivery_items)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Ingredient Id') ?></th>
                            <th><?= __('Quantity Received') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($supplyDelivery->supply_delivery_items as $supplyDeliveryItem) : ?>
                        <tr>
                            <td><?= h($supplyDeliveryItem->id) ?></td>
                            <td><?= h($supplyDeliveryItem->ingredient_id) ?></td>
                            <td><?= h($supplyDeliveryItem->quantity_received) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'SupplyDeliveryItems', 'action' => 'view', $supplyDeliveryItem->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'SupplyDeliveryItems', 'action' => 'edit', $supplyDeliveryItem->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'SupplyDeliveryItems', 'action' => 'delete', $supplyDeliveryItem->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $supplyDeliveryItem->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>