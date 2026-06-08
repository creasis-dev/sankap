<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ProductionsProduct> $productionsProducts
 */
?>
<div class="productionsProducts index content">
    <?= $this->Html->link(__('New Productions Product'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Productions Products') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('production_id') ?></th>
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
                <?php foreach ($productionsProducts as $productionsProduct): ?>
                <tr>
                    <td><?= $productionsProduct->hasValue('production') ? $this->Html->link($productionsProduct->production->id, ['controller' => 'Productions', 'action' => 'view', $productionsProduct->production->id]) : '' ?></td>
                    <td><?= $productionsProduct->hasValue('product') ? $this->Html->link($productionsProduct->product->name, ['controller' => 'Products', 'action' => 'view', $productionsProduct->product->id]) : '' ?></td>
                    <td><?= $productionsProduct->quantity === null ? '' : $this->Number->format($productionsProduct->quantity) ?></td>
                    <td><?= $productionsProduct->unit_price === null ? '' : $this->Number->format($productionsProduct->unit_price) ?></td>
                    <td><?= $productionsProduct->unit_weight === null ? '' : $this->Number->format($productionsProduct->unit_weight) ?></td>
                    <td><?= $productionsProduct->total_price === null ? '' : $this->Number->format($productionsProduct->total_price) ?></td>
                    <td><?= $productionsProduct->total_weight === null ? '' : $this->Number->format($productionsProduct->total_weight) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $productionsProduct->production_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $productionsProduct->production_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $productionsProduct->production_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $productionsProduct->production_id),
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