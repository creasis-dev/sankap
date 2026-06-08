<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionsIngredient $productionsIngredient
 * @var string[]|\Cake\Collection\CollectionInterface $productions
 * @var string[]|\Cake\Collection\CollectionInterface $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $productionsIngredient->production_id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $productionsIngredient->production_id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Productions Ingredients'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionsIngredients form content">
            <?= $this->Form->create($productionsIngredient) ?>
            <fieldset>
                <legend><?= __('Edit Productions Ingredient') ?></legend>
                <?php
                    echo $this->Form->control('used_quantity');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
