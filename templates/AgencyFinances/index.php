<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\AgencyFinance> $agencyFinances
 */
?>
<div class="agencyFinances index content">
    <?= $this->Html->link(__('New Agency Finance'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Agency Finances') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('company_id') ?></th>
                    <th><?= $this->Paginator->sort('agency_id') ?></th>
                    <th><?= $this->Paginator->sort('entry_date') ?></th>
                    <th><?= $this->Paginator->sort('start_date') ?></th>
                    <th><?= $this->Paginator->sort('end_date') ?></th>
                    <th><?= $this->Paginator->sort('gain') ?></th>
                    <th><?= $this->Paginator->sort('expense') ?></th>
                    <th><?= $this->Paginator->sort('losses') ?></th>
                    <th><?= $this->Paginator->sort('cash_on_hand') ?></th>
                    <th><?= $this->Paginator->sort('bank_balance') ?></th>
                    <th><?= $this->Paginator->sort('balance') ?></th>
                    <th><?= $this->Paginator->sort('working_capital') ?></th>
                    <th><?= $this->Paginator->sort('working_capital_req') ?></th>
                    <th><?= $this->Paginator->sort('net_cash') ?></th>
                    <th><?= $this->Paginator->sort('total_receivables') ?></th>
                    <th><?= $this->Paginator->sort('total_payables') ?></th>
                    <th><?= $this->Paginator->sort('debt') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($agencyFinances as $agencyFinance): ?>
                <tr>
                    <td><?= $this->Number->format($agencyFinance->id) ?></td>
                    <td><?= h($agencyFinance->uuid) ?></td>
                    <td><?= $agencyFinance->hasValue('company') ? $this->Html->link($agencyFinance->company->name, ['controller' => 'Companies', 'action' => 'view', $agencyFinance->company->id]) : '' ?></td>
                    <td><?= $agencyFinance->hasValue('agency') ? $this->Html->link($agencyFinance->agency->name, ['controller' => 'Agencies', 'action' => 'view', $agencyFinance->agency->id]) : '' ?></td>
                    <td><?= h($agencyFinance->entry_date) ?></td>
                    <td><?= h($agencyFinance->start_date) ?></td>
                    <td><?= h($agencyFinance->end_date) ?></td>
                    <td><?= $this->Number->format($agencyFinance->gain) ?></td>
                    <td><?= $this->Number->format($agencyFinance->expense) ?></td>
                    <td><?= $this->Number->format($agencyFinance->losses) ?></td>
                    <td><?= $this->Number->format($agencyFinance->cash_on_hand) ?></td>
                    <td><?= $agencyFinance->bank_balance === null ? '' : $this->Number->format($agencyFinance->bank_balance) ?></td>
                    <td><?= $this->Number->format($agencyFinance->balance) ?></td>
                    <td><?= $this->Number->format($agencyFinance->working_capital) ?></td>
                    <td><?= $this->Number->format($agencyFinance->working_capital_req) ?></td>
                    <td><?= $this->Number->format($agencyFinance->net_cash) ?></td>
                    <td><?= $this->Number->format($agencyFinance->total_receivables) ?></td>
                    <td><?= $this->Number->format($agencyFinance->total_payables) ?></td>
                    <td><?= $this->Number->format($agencyFinance->debt) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $agencyFinance->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $agencyFinance->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $agencyFinance->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $agencyFinance->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>