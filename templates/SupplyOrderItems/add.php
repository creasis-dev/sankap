<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SupplyOrderItem $supplyOrderItem
 * @var \Cake\Collection\CollectionInterface|string[] $supplyOrders
 * @var \Cake\Collection\CollectionInterface|string[] $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Supply Order Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="supplyOrderItems form content">
            <?= $this->Form->create($supplyOrderItem) ?>
            <fieldset>
                <legend><?= __('Add Supply Order Item') ?></legend>
                <?php
                    echo $this->Form->control('supply_order_id', ['options' => $supplyOrders]);
                    echo $this->Form->control('ingredient_id', ['options' => $ingredients]);
                    echo $this->Form->control('quantity_ordered');
                    echo $this->Form->control('quantity_received');
                    echo $this->Form->control('unit_price');
                    echo $this->Form->control('subtotal');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
