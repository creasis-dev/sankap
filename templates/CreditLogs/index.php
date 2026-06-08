<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\CreditLog> $creditLogs
 */
?>
<div class="creditLogs index content">
    <?= $this->Html->link(__('New Credit Log'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Credit Logs') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('company_id') ?></th>
                    <th><?= $this->Paginator->sort('agency_id') ?></th>
                    <th><?= $this->Paginator->sort('customer_id') ?></th>
                    <th><?= $this->Paginator->sort('payment_id') ?></th>
                    <th><?= $this->Paginator->sort('user_id') ?></th>
                    <th><?= $this->Paginator->sort('type') ?></th>
                    <th><?= $this->Paginator->sort('amount') ?></th>
                    <th><?= $this->Paginator->sort('balance_before') ?></th>
                    <th><?= $this->Paginator->sort('balance_after') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th><?= $this->Paginator->sort('deleted_at') ?></th>
                    <th><?= $this->Paginator->sort('created_by') ?></th>
                    <th><?= $this->Paginator->sort('modified_by') ?></th>
                    <th><?= $this->Paginator->sort('deleted_by') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($creditLogs as $creditLog): ?>
                <tr>
                    <td><?= $this->Number->format($creditLog->id) ?></td>
                    <td><?= h($creditLog->uuid) ?></td>
                    <td><?= $creditLog->hasValue('company') ? $this->Html->link($creditLog->company->name, ['controller' => 'Companies', 'action' => 'view', $creditLog->company->id]) : '' ?></td>
                    <td><?= $creditLog->hasValue('agency') ? $this->Html->link($creditLog->agency->name, ['controller' => 'Agencies', 'action' => 'view', $creditLog->agency->id]) : '' ?></td>
                    <td><?= $creditLog->hasValue('customer') ? $this->Html->link($creditLog->customer->last_name, ['controller' => 'Customers', 'action' => 'view', $creditLog->customer->id]) : '' ?></td>
                    <td><?= $creditLog->hasValue('payment') ? $this->Html->link($creditLog->payment->id, ['controller' => 'Payments', 'action' => 'view', $creditLog->payment->id]) : '' ?></td>
                    <td><?= $creditLog->hasValue('user') ? $this->Html->link($creditLog->user->last_name, ['controller' => 'Users', 'action' => 'view', $creditLog->user->id]) : '' ?></td>
                    <td><?= $this->Number->format($creditLog->type) ?></td>
                    <td><?= $this->Number->format($creditLog->amount) ?></td>
                    <td><?= $this->Number->format($creditLog->balance_before) ?></td>
                    <td><?= $this->Number->format($creditLog->balance_after) ?></td>
                    <td><?= h($creditLog->created) ?></td>
                    <td><?= h($creditLog->modified) ?></td>
                    <td><?= h($creditLog->deleted_at) ?></td>
                    <td><?= $creditLog->created_by === null ? '' : $this->Number->format($creditLog->created_by) ?></td>
                    <td><?= $creditLog->modified_by === null ? '' : $this->Number->format($creditLog->modified_by) ?></td>
                    <td><?= $creditLog->deleted_by === null ? '' : $this->Number->format($creditLog->deleted_by) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $creditLog->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $creditLog->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $creditLog->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $creditLog->id),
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