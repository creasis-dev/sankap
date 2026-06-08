<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IngredientTransferItem $ingredientTransferItem
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Ingredient Transfer Item'), ['action' => 'edit', $ingredientTransferItem->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Ingredient Transfer Item'), ['action' => 'delete', $ingredientTransferItem->id], ['confirm' => __('Are you sure you want to delete # {0}?', $ingredientTransferItem->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Ingredient Transfer Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Ingredient Transfer Item'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="ingredientTransferItems view content">
            <h3><?= h($ingredientTransferItem->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Ingredient Transfer') ?></th>
                    <td><?= $ingredientTransferItem->hasValue('ingredient_transfer') ? $this->Html->link($ingredientTransferItem->ingredient_transfer->status, ['controller' => 'IngredientTransfers', 'action' => 'view', $ingredientTransferItem->ingredient_transfer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Ingredient') ?></th>
                    <td><?= $ingredientTransferItem->hasValue('ingredient') ? $this->Html->link($ingredientTransferItem->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $ingredientTransferItem->ingredient->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($ingredientTransferItem->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity') ?></th>
                    <td><?= $this->Number->format($ingredientTransferItem->quantity) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>