<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 * @var string[]|\Cake\Collection\CollectionInterface $customers
 * @var string[]|\Cake\Collection\CollectionInterface $agencies
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 * @var string[]|\Cake\Collection\CollectionInterface $productionShifts
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $order->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $order->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Orders'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="orders form content">
            <?= $this->Form->create($order) ?>
            <fieldset>
                <legend><?= __('Edit Order') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('customer_id', ['options' => $customers]);
                    echo $this->Form->control('agency_id', ['options' => $agencies]);
                    echo $this->Form->control('company_id', ['options' => $companies]);
                    echo $this->Form->control('production_shift_id', ['options' => $productionShifts]);
                    echo $this->Form->control('order_number');
                    echo $this->Form->control('total_discount_value');
                    echo $this->Form->control('total_amount');
                    echo $this->Form->control('amount_due');
                    echo $this->Form->control('status');
                    echo $this->Form->control('delivered_at', ['empty' => true]);
                    echo $this->Form->control('delivered_by');
                    echo $this->Form->control('deleted_at', ['empty' => true]);
                    echo $this->Form->control('created_by');
                    echo $this->Form->control('modified_by');
                    echo $this->Form->control('deleted_by');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
