<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionsIngredient $productionsIngredient
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Productions Ingredient'), ['action' => 'edit', $productionsIngredient->production_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Productions Ingredient'), ['action' => 'delete', $productionsIngredient->production_id], ['confirm' => __('Are you sure you want to delete # {0}?', $productionsIngredient->production_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Productions Ingredients'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Productions Ingredient'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionsIngredients view content">
            <h3><?= h($productionsIngredient->Array) ?></h3>
            <table>
                <tr>
                    <th><?= __('Production') ?></th>
                    <td><?= $productionsIngredient->hasValue('production') ? $this->Html->link($productionsIngredient->production->id, ['controller' => 'Productions', 'action' => 'view', $productionsIngredient->production->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Ingredient') ?></th>
                    <td><?= $productionsIngredient->hasValue('ingredient') ? $this->Html->link($productionsIngredient->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $productionsIngredient->ingredient->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Used Quantity') ?></th>
                    <td><?= $productionsIngredient->used_quantity === null ? '' : $this->Number->format($productionsIngredient->used_quantity) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>