<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Company $company
 * @var string[]|\Cake\Collection\CollectionInterface $owners
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $company->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $company->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Companies'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="companies form content">
            <?= $this->Form->create($company) ?>
            <fieldset>
                <legend><?= __('Edit Company') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('owner_id', ['options' => $owners, 'empty' => true]);
                    echo $this->Form->control('owner_name');
                    echo $this->Form->control('owner_phone');
                    echo $this->Form->control('owner_email');
                    echo $this->Form->control('name');
                    echo $this->Form->control('trade_name');
                    echo $this->Form->control('rccm');
                    echo $this->Form->control('nui');
                    echo $this->Form->control('sector');
                    echo $this->Form->control('legal_form');
                    echo $this->Form->control('headquarters');
                    echo $this->Form->control('city');
                    echo $this->Form->control('region');
                    echo $this->Form->control('country');
                    echo $this->Form->control('currency');
                    echo $this->Form->control('currency_long');
                    echo $this->Form->control('last_finance_snapshot_date', ['empty' => true]);
                    echo $this->Form->control('gain');
                    echo $this->Form->control('expense');
                    echo $this->Form->control('losses');
                    echo $this->Form->control('cash_on_hand');
                    echo $this->Form->control('bank_balance');
                    echo $this->Form->control('balance');
                    echo $this->Form->control('working_capital');
                    echo $this->Form->control('working_capital_req');
                    echo $this->Form->control('net_cash');
                    echo $this->Form->control('total_receivables');
                    echo $this->Form->control('total_payables');
                    echo $this->Form->control('debt');
                    echo $this->Form->control('phone');
                    echo $this->Form->control('email');
                    echo $this->Form->control('website');
                    echo $this->Form->control('logo_url');
                    echo $this->Form->control('created_by');
                    echo $this->Form->control('modified_by');
                    echo $this->Form->control('deleted_at');
                    echo $this->Form->control('deleted_by');
                    echo $this->Form->control('status');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
