<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionSessionsIngredient $productionSessionsIngredient
 * @var \Cake\Collection\CollectionInterface|string[] $productionSessions
 * @var \Cake\Collection\CollectionInterface|string[] $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Production Sessions Ingredients'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionSessionsIngredients form content">
            <?= $this->Form->create($productionSessionsIngredient) ?>
            <fieldset>
                <legend><?= __('Add Production Sessions Ingredient') ?></legend>
                <?php
                    echo $this->Form->control('initial_stock_quantity');
                    echo $this->Form->control('end_stock_quantity');
                    echo $this->Form->control('used_quantity');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
