<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SupplyDeliveryItem $supplyDeliveryItem
 * @var string[]|\Cake\Collection\CollectionInterface $supplyDeliveries
 * @var string[]|\Cake\Collection\CollectionInterface $ingredients
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $supplyDeliveryItem->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $supplyDeliveryItem->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Supply Delivery Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="supplyDeliveryItems form content">
            <?= $this->Form->create($supplyDeliveryItem) ?>
            <fieldset>
                <legend><?= __('Edit Supply Delivery Item') ?></legend>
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
