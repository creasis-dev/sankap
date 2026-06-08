<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ProductionSessionsProduct> $productionSessionsProducts
 */
?>
<div class="productionSessionsProducts index content">
    <?= $this->Html->link(__('New Production Sessions Product'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Production Sessions Products') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('production_session_id') ?></th>
                    <th><?= $this->Paginator->sort('product_id') ?></th>
                    <th><?= $this->Paginator->sort('quantity') ?></th>
                    <th><?= $this->Paginator->sort('unit_price') ?></th>
                    <th><?= $this->Paginator->sort('unit_weight') ?></th>
                    <th><?= $this->Paginator->sort('total_price') ?></th>
                    <th><?= $this->Paginator->sort('total_weight') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productionSessionsProducts as $productionSessionsProduct): ?>
                <tr>
                    <td><?= $productionSessionsProduct->hasValue('production_session') ? $this->Html->link($productionSessionsProduct->production_session->id, ['controller' => 'ProductionSessions', 'action' => 'view', $productionSessionsProduct->production_session->id]) : '' ?></td>
                    <td><?= $productionSessionsProduct->hasValue('product') ? $this->Html->link($productionSessionsProduct->product->name, ['controller' => 'Products', 'action' => 'view', $productionSessionsProduct->product->id]) : '' ?></td>
                    <td><?= $productionSessionsProduct->quantity === null ? '' : $this->Number->format($productionSessionsProduct->quantity) ?></td>
                    <td><?= $productionSessionsProduct->unit_price === null ? '' : $this->Number->format($productionSessionsProduct->unit_price) ?></td>
                    <td><?= $productionSessionsProduct->unit_weight === null ? '' : $this->Number->format($productionSessionsProduct->unit_weight) ?></td>
                    <td><?= $productionSessionsProduct->total_price === null ? '' : $this->Number->format($productionSessionsProduct->total_price) ?></td>
                    <td><?= $productionSessionsProduct->total_weight === null ? '' : $this->Number->format($productionSessionsProduct->total_weight) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $productionSessionsProduct->production_session_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $productionSessionsProduct->production_session_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $productionSessionsProduct->production_session_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $productionSessionsProduct->production_session_id),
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