<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DeliveryNoteItem $deliveryNoteItem
 * @var \Cake\Collection\CollectionInterface|string[] $deliveryNotes
 * @var \Cake\Collection\CollectionInterface|string[] $orders
 * @var \Cake\Collection\CollectionInterface|string[] $orderItems
 * @var \Cake\Collection\CollectionInterface|string[] $customers
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Delivery Note Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="deliveryNoteItems form content">
            <?= $this->Form->create($deliveryNoteItem) ?>
            <fieldset>
                <legend><?= __('Add Delivery Note Item') ?></legend>
                <?php
                    echo $this->Form->control('delivery_note_id', ['options' => $deliveryNotes]);
                    echo $this->Form->control('order_id', ['options' => $orders]);
                    echo $this->Form->control('order_item_id', ['options' => $orderItems]);
                    echo $this->Form->control('customer_id', ['options' => $customers]);
                    echo $this->Form->control('quantity_delivered');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
