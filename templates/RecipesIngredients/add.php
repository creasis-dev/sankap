<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RecipesIngredient $recipesIngredient
 * @var \Cake\Collection\CollectionInterface|string[] $recipes
 * @var \Cake\Collection\CollectionInterface|string[] $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Recipes Ingredients'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="recipesIngredients form content">
            <?= $this->Form->create($recipesIngredient) ?>
            <fieldset>
                <legend><?= __('Add Recipes Ingredient') ?></legend>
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
