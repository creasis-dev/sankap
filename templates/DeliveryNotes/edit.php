<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DeliveryNote $deliveryNote
 * @var string[]|\Cake\Collection\CollectionInterface $orders
 * @var string[]|\Cake\Collection\CollectionInterface $customers
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $deliveryNote->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $deliveryNote->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Delivery Notes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="deliveryNotes form content">
            <?= $this->Form->create($deliveryNote) ?>
            <fieldset>
                <legend><?= __('Edit Delivery Note') ?></legend>
                <?php
                    echo $this->Form->control('order_id', ['options' => $orders]);
                    echo $this->Form->control('customer_id', ['options' => $customers]);
                    echo $this->Form->control('delivery_number');
                    echo $this->Form->control('delivery_date', ['empty' => true]);
                    echo $this->Form->control('received_by');
                    echo $this->Form->control('notes');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
