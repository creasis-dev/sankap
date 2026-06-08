<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\AgenciesCustomer $agenciesCustomer
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 * @var string[]|\Cake\Collection\CollectionInterface $agencies
 * @var string[]|\Cake\Collection\CollectionInterface $customers
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $agenciesCustomer->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $agenciesCustomer->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Agencies Customers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="agenciesCustomers form content">
            <?= $this->Form->create($agenciesCustomer) ?>
            <fieldset>
                <legend><?= __('Edit Agencies Customer') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('company_id', ['options' => $companies]);
                    echo $this->Form->control('agency_id', ['options' => $agencies]);
                    echo $this->Form->control('customer_id', ['options' => $customers]);
                    echo $this->Form->control('status');
                    echo $this->Form->control('discount_value');
                    echo $this->Form->control('amount_due');
                    echo $this->Form->control('deleted_at', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
