<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IngredientTransferItem $ingredientTransferItem
 * @var string[]|\Cake\Collection\CollectionInterface $ingredientTransfers
 * @var string[]|\Cake\Collection\CollectionInterface $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $ingredientTransferItem->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $ingredientTransferItem->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Ingredient Transfer Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="ingredientTransferItems form content">
            <?= $this->Form->create($ingredientTransferItem) ?>
            <fieldset>
                <legend><?= __('Edit Ingredient Transfer Item') ?></legend>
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
