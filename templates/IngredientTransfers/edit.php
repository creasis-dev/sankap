<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IngredientTransfer $ingredientTransfer
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 * @var string[]|\Cake\Collection\CollectionInterface $sourceAgencies
 * @var string[]|\Cake\Collection\CollectionInterface $destinationAgencies
 * @var string[]|\Cake\Collection\CollectionInterface $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $ingredientTransfer->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $ingredientTransfer->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Ingredient Transfers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="ingredientTransfers form content">
            <?= $this->Form->create($ingredientTransfer) ?>
            <fieldset>
                <legend><?= __('Edit Ingredient Transfer') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('company_id', ['options' => $companies]);
                    echo $this->Form->control('source_agency_id', ['options' => $sourceAgencies]);
                    echo $this->Form->control('destination_agency_id', ['options' => $destinationAgencies]);
                    echo $this->Form->control('status');
                    echo $this->Form->control('notes');
                    echo $this->Form->control('created_by');
                    echo $this->Form->control('modified_by');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
