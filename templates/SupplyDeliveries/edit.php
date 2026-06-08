<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SupplyDelivery $supplyDelivery
 * @var string[]|\Cake\Collection\CollectionInterface $supplyOrders
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $supplyDelivery->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $supplyDelivery->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Supply Deliveries'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="supplyDeliveries form content">
            <?= $this->Form->create($supplyDelivery) ?>
            <fieldset>
                <legend><?= __('Edit Supply Delivery') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('supply_order_id', ['options' => $supplyOrders]);
                    echo $this->Form->control('delivery_note_number');
                    echo $this->Form->control('received_date');
                    echo $this->Form->control('received_by');
                    echo $this->Form->control('notes');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
