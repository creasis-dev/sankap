<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Credit $credit
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 * @var string[]|\Cake\Collection\CollectionInterface $agencies
 * @var string[]|\Cake\Collection\CollectionInterface $customers
 * @var string[]|\Cake\Collection\CollectionInterface $sessions
 * @var string[]|\Cake\Collection\CollectionInterface $payments
 * @var string[]|\Cake\Collection\CollectionInterface $users
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $credit->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $credit->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Credits'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="credits form content">
            <?= $this->Form->create($credit) ?>
            <fieldset>
                <legend><?= __('Edit Credit') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('company_id', ['options' => $companies]);
                    echo $this->Form->control('agency_id', ['options' => $agencies]);
                    echo $this->Form->control('customer_id', ['options' => $customers]);
                    echo $this->Form->control('session_id', ['options' => $sessions, 'empty' => true]);
                    echo $this->Form->control('payment_id', ['options' => $payments, 'empty' => true]);
                    echo $this->Form->control('user_id', ['options' => $users]);
                    echo $this->Form->control('type');
                    echo $this->Form->control('amount');
                    echo $this->Form->control('balance_before');
                    echo $this->Form->control('balance_after');
                    echo $this->Form->control('note');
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
