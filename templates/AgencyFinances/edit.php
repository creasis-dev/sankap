<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\AgencyFinance $agencyFinance
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 * @var string[]|\Cake\Collection\CollectionInterface $agencies
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $agencyFinance->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $agencyFinance->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Agency Finances'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="agencyFinances form content">
            <?= $this->Form->create($agencyFinance) ?>
            <fieldset>
                <legend><?= __('Edit Agency Finance') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('company_id', ['options' => $companies]);
                    echo $this->Form->control('agency_id', ['options' => $agencies]);
                    echo $this->Form->control('entry_date');
                    echo $this->Form->control('start_date');
                    echo $this->Form->control('end_date');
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
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
