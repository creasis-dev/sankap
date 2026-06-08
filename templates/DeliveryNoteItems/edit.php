<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DeliveryNoteItem $deliveryNoteItem
 * @var string[]|\Cake\Collection\CollectionInterface $deliveryNotes
 * @var string[]|\Cake\Collection\CollectionInterface $orders
 * @var string[]|\Cake\Collection\CollectionInterface $orderItems
 * @var string[]|\Cake\Collection\CollectionInterface $customers
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $deliveryNoteItem->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $deliveryNoteItem->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Delivery Note Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="deliveryNoteItems form content">
            <?= $this->Form->create($deliveryNoteItem) ?>
            <fieldset>
                <legend><?= __('Edit Delivery Note Item') ?></legend>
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
