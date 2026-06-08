<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionSessionsIngredient $productionSessionsIngredient
 * @var string[]|\Cake\Collection\CollectionInterface $productionSessions
 * @var string[]|\Cake\Collection\CollectionInterface $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $productionSessionsIngredient->production_session_id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $productionSessionsIngredient->production_session_id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Production Sessions Ingredients'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionSessionsIngredients form content">
            <?= $this->Form->create($productionSessionsIngredient) ?>
            <fieldset>
                <legend><?= __('Edit Production Sessions Ingredient') ?></legend>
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
