<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SupplyDeliveryItem $supplyDeliveryItem
 * @var \Cake\Collection\CollectionInterface|string[] $supplyDeliveries
 * @var \Cake\Collection\CollectionInterface|string[] $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Supply Delivery Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="supplyDeliveryItems form content">
            <?= $this->Form->create($supplyDeliveryItem) ?>
            <fieldset>
                <legend><?= __('Add Supply Delivery Item') ?></legend>
                <?php
                    echo $this->Form->control('supply_delivery_id', ['options' => $supplyDeliveries]);
                    echo $this->Form->control('ingredient_id', ['options' => $ingredients]);
                    echo $this->Form->control('quantity_received');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
