<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ProductionsIngredient> $productionsIngredients
 */
?>
<div class="productionsIngredients index content">
    <?= $this->Html->link(__('New Productions Ingredient'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Productions Ingredients') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('production_id') ?></th>
                    <th><?= $this->Paginator->sort('ingredient_id') ?></th>
                    <th><?= $this->Paginator->sort('used_quantity') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productionsIngredients as $productionsIngredient): ?>
                <tr>
                    <td><?= $productionsIngredient->hasValue('production') ? $this->Html->link($productionsIngredient->production->id, ['controller' => 'Productions', 'action' => 'view', $productionsIngredient->production->id]) : '' ?></td>
                    <td><?= $productionsIngredient->hasValue('ingredient') ? $this->Html->link($productionsIngredient->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $productionsIngredient->ingredient->id]) : '' ?></td>
                    <td><?= $productionsIngredient->used_quantity === null ? '' : $this->Number->format($productionsIngredient->used_quantity) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $productionsIngredient->production_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $productionsIngredient->production_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $productionsIngredient->production_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $productionsIngredient->production_id),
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