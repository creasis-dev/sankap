<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RecipesIngredient $recipesIngredient
 * @var string[]|\Cake\Collection\CollectionInterface $recipes
 * @var string[]|\Cake\Collection\CollectionInterface $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $recipesIngredient->recipe_id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $recipesIngredient->recipe_id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Recipes Ingredients'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="recipesIngredients form content">
            <?= $this->Form->create($recipesIngredient) ?>
            <fieldset>
                <legend><?= __('Edit Recipes Ingredient') ?></legend>
                <?php
                    echo $this->Form->control('id');
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('standard_quantity');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
