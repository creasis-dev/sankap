<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ProductionSessionsIngredient> $productionSessionsIngredients
 */
?>
<div class="productionSessionsIngredients index content">
    <?= $this->Html->link(__('New Production Sessions Ingredient'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Production Sessions Ingredients') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('production_session_id') ?></th>
                    <th><?= $this->Paginator->sort('ingredient_id') ?></th>
                    <th><?= $this->Paginator->sort('initial_stock_quantity') ?></th>
                    <th><?= $this->Paginator->sort('end_stock_quantity') ?></th>
                    <th><?= $this->Paginator->sort('used_quantity') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productionSessionsIngredients as $productionSessionsIngredient): ?>
                <tr>
                    <td><?= $productionSessionsIngredient->hasValue('production_session') ? $this->Html->link($productionSessionsIngredient->production_session->id, ['controller' => 'ProductionSessions', 'action' => 'view', $productionSessionsIngredient->production_session->id]) : '' ?></td>
                    <td><?= $productionSessionsIngredient->hasValue('ingredient') ? $this->Html->link($productionSessionsIngredient->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $productionSessionsIngredient->ingredient->id]) : '' ?></td>
                    <td><?= $productionSessionsIngredient->initial_stock_quantity === null ? '' : $this->Number->format($productionSessionsIngredient->initial_stock_quantity) ?></td>
                    <td><?= $productionSessionsIngredient->end_stock_quantity === null ? '' : $this->Number->format($productionSessionsIngredient->end_stock_quantity) ?></td>
                    <td><?= $productionSessionsIngredient->used_quantity === null ? '' : $this->Number->format($productionSessionsIngredient->used_quantity) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $productionSessionsIngredient->production_session_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $productionSessionsIngredient->production_session_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $productionSessionsIngredient->production_session_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $productionSessionsIngredient->production_session_id),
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