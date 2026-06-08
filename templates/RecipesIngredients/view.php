<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RecipesIngredient $recipesIngredient
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Recipes Ingredient'), ['action' => 'edit', $recipesIngredient->recipe_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Recipes Ingredient'), ['action' => 'delete', $recipesIngredient->recipe_id], ['confirm' => __('Are you sure you want to delete # {0}?', $recipesIngredient->recipe_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Recipes Ingredients'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Recipes Ingredient'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="recipesIngredients view content">
            <h3><?= h($recipesIngredient->Array) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($recipesIngredient->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('Recipe') ?></th>
                    <td><?= $recipesIngredient->hasValue('recipe') ? $this->Html->link($recipesIngredient->recipe->name, ['controller' => 'Recipes', 'action' => 'view', $recipesIngredient->recipe->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Ingredient') ?></th>
                    <td><?= $recipesIngredient->hasValue('ingredient') ? $this->Html->link($recipesIngredient->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $recipesIngredient->ingredient->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($recipesIngredient->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Standard Quantity') ?></th>
                    <td><?= $recipesIngredient->standard_quantity === null ? '' : $this->Number->format($recipesIngredient->standard_quantity) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>