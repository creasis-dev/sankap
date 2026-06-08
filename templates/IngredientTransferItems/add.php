<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IngredientTransferItem $ingredientTransferItem
 * @var \Cake\Collection\CollectionInterface|string[] $ingredientTransfers
 * @var \Cake\Collection\CollectionInterface|string[] $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Ingredient Transfer Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="ingredientTransferItems form content">
            <?= $this->Form->create($ingredientTransferItem) ?>
            <fieldset>
                <legend><?= __('Add Ingredient Transfer Item') ?></legend>
                <?php
                    echo $this->Form->control('ingredient_transfer_id', ['options' => $ingredientTransfers]);
                    echo $this->Form->control('ingredient_id', ['options' => $ingredients]);
                    echo $this->Form->control('quantity');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
