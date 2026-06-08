<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\AgencyFinance $agencyFinance
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Agency Finance'), ['action' => 'edit', $agencyFinance->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Agency Finance'), ['action' => 'delete', $agencyFinance->id], ['confirm' => __('Are you sure you want to delete # {0}?', $agencyFinance->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Agency Finances'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Agency Finance'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="agencyFinances view content">
            <h3><?= h($agencyFinance->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($agencyFinance->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= $agencyFinance->hasValue('company') ? $this->Html->link($agencyFinance->company->name, ['controller' => 'Companies', 'action' => 'view', $agencyFinance->company->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Agency') ?></th>
                    <td><?= $agencyFinance->hasValue('agency') ? $this->Html->link($agencyFinance->agency->name, ['controller' => 'Agencies', 'action' => 'view', $agencyFinance->agency->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($agencyFinance->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Gain') ?></th>
                    <td><?= $this->Number->format($agencyFinance->gain) ?></td>
                </tr>
                <tr>
                    <th><?= __('Expense') ?></th>
                    <td><?= $this->Number->format($agencyFinance->expense) ?></td>
                </tr>
                <tr>
                    <th><?= __('Losses') ?></th>
                    <td><?= $this->Number->format($agencyFinance->losses) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cash On Hand') ?></th>
                    <td><?= $this->Number->format($agencyFinance->cash_on_hand) ?></td>
                </tr>
                <tr>
                    <th><?= __('Bank Balance') ?></th>
                    <td><?= $agencyFinance->bank_balance === null ? '' : $this->Number->format($agencyFinance->bank_balance) ?></td>
                </tr>
                <tr>
                    <th><?= __('Balance') ?></th>
                    <td><?= $this->Number->format($agencyFinance->balance) ?></td>
                </tr>
                <tr>
                    <th><?= __('Working Capital') ?></th>
                    <td><?= $this->Number->format($agencyFinance->working_capital) ?></td>
                </tr>
                <tr>
                    <th><?= __('Working Capital Req') ?></th>
                    <td><?= $this->Number->format($agencyFinance->working_capital_req) ?></td>
                </tr>
                <tr>
                    <th><?= __('Net Cash') ?></th>
                    <td><?= $this->Number->format($agencyFinance->net_cash) ?></td>
                </tr>
                <tr>
                    <th><?= __('Total Receivables') ?></th>
                    <td><?= $this->Number->format($agencyFinance->total_receivables) ?></td>
                </tr>
                <tr>
                    <th><?= __('Total Payables') ?></th>
                    <td><?= $this->Number->format($agencyFinance->total_payables) ?></td>
                </tr>
                <tr>
                    <th><?= __('Debt') ?></th>
                    <td><?= $this->Number->format($agencyFinance->debt) ?></td>
                </tr>
                <tr>
                    <th><?= __('Entry Date') ?></th>
                    <td><?= h($agencyFinance->entry_date) ?></td>
                </tr>
                <tr>
                    <th><?= __('Start Date') ?></th>
                    <td><?= h($agencyFinance->start_date) ?></td>
                </tr>
                <tr>
                    <th><?= __('End Date') ?></th>
                    <td><?= h($agencyFinance->end_date) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>