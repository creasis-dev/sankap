<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionSessionsProduct $productionSessionsProduct
 * @var \Cake\Collection\CollectionInterface|string[] $productionSessions
 * @var \Cake\Collection\CollectionInterface|string[] $products
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Production Sessions Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionSessionsProducts form content">
            <?= $this->Form->create($productionSessionsProduct) ?>
            <fieldset>
                <legend><?= __('Add Production Sessions Product') ?></legend>
                <?php
                    echo $this->Form->control('quantity');
                    echo $this->Form->control('unit_price');
                    echo $this->Form->control('unit_weight');
                    echo $this->Form->control('total_price');
                    echo $this->Form->control('total_weight');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
