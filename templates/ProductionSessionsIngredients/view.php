<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionSessionsIngredient $productionSessionsIngredient
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Production Sessions Ingredient'), ['action' => 'edit', $productionSessionsIngredient->production_session_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Production Sessions Ingredient'), ['action' => 'delete', $productionSessionsIngredient->production_session_id], ['confirm' => __('Are you sure you want to delete # {0}?', $productionSessionsIngredient->production_session_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Production Sessions Ingredients'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Production Sessions Ingredient'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionSessionsIngredients view content">
            <h3><?= h($productionSessionsIngredient->Array) ?></h3>
            <table>
                <tr>
                    <th><?= __('Production Session') ?></th>
                    <td><?= $productionSessionsIngredient->hasValue('production_session') ? $this->Html->link($productionSessionsIngredient->production_session->id, ['controller' => 'ProductionSessions', 'action' => 'view', $productionSessionsIngredient->production_session->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Ingredient') ?></th>
                    <td><?= $productionSessionsIngredient->hasValue('ingredient') ? $this->Html->link($productionSessionsIngredient->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $productionSessionsIngredient->ingredient->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Initial Stock Quantity') ?></th>
                    <td><?= $productionSessionsIngredient->initial_stock_quantity === null ? '' : $this->Number->format($productionSessionsIngredient->initial_stock_quantity) ?></td>
                </tr>
                <tr>
                    <th><?= __('End Stock Quantity') ?></th>
                    <td><?= $productionSessionsIngredient->end_stock_quantity === null ? '' : $this->Number->format($productionSessionsIngredient->end_stock_quantity) ?></td>
                </tr>
                <tr>
                    <th><?= __('Used Quantity') ?></th>
                    <td><?= $productionSessionsIngredient->used_quantity === null ? '' : $this->Number->format($productionSessionsIngredient->used_quantity) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>