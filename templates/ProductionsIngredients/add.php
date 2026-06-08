<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionsIngredient $productionsIngredient
 * @var \Cake\Collection\CollectionInterface|string[] $productions
 * @var \Cake\Collection\CollectionInterface|string[] $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Productions Ingredients'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionsIngredients form content">
            <?= $this->Form->create($productionsIngredient) ?>
            <fieldset>
                <legend><?= __('Add Productions Ingredient') ?></legend>
                <?php
                    echo $this->Form->control('used_quantity');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
