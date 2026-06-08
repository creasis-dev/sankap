<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\IngredientTransferItem> $ingredientTransferItems
 */
?>
<div class="ingredientTransferItems index content">
    <?= $this->Html->link(__('New Ingredient Transfer Item'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Ingredient Transfer Items') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('ingredient_transfer_id') ?></th>
                    <th><?= $this->Paginator->sort('ingredient_id') ?></th>
                    <th><?= $this->Paginator->sort('quantity') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ingredientTransferItems as $ingredientTransferItem): ?>
                <tr>
                    <td><?= $this->Number->format($ingredientTransferItem->id) ?></td>
                    <td><?= $ingredientTransferItem->hasValue('ingredient_transfer') ? $this->Html->link($ingredientTransferItem->ingredient_transfer->status, ['controller' => 'IngredientTransfers', 'action' => 'view', $ingredientTransferItem->ingredient_transfer->id]) : '' ?></td>
                    <td><?= $ingredientTransferItem->hasValue('ingredient') ? $this->Html->link($ingredientTransferItem->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $ingredientTransferItem->ingredient->id]) : '' ?></td>
                    <td><?= $this->Number->format($ingredientTransferItem->quantity) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $ingredientTransferItem->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $ingredientTransferItem->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $ingredientTransferItem->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $ingredientTransferItem->id),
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