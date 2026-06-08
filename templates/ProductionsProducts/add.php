<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionsProduct $productionsProduct
 * @var \Cake\Collection\CollectionInterface|string[] $productions
 * @var \Cake\Collection\CollectionInterface|string[] $products
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Productions Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionsProducts form content">
            <?= $this->Form->create($productionsProduct) ?>
            <fieldset>
                <legend><?= __('Add Productions Product') ?></legend>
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
