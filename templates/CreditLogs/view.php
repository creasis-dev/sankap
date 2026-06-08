<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\CreditLog $creditLog
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Credit Log'), ['action' => 'edit', $creditLog->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Credit Log'), ['action' => 'delete', $creditLog->id], ['confirm' => __('Are you sure you want to delete # {0}?', $creditLog->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Credit Logs'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Credit Log'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="creditLogs view content">
            <h3><?= h($creditLog->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($creditLog->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= $creditLog->hasValue('company') ? $this->Html->link($creditLog->company->name, ['controller' => 'Companies', 'action' => 'view', $creditLog->company->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Agency') ?></th>
                    <td><?= $creditLog->hasValue('agency') ? $this->Html->link($creditLog->agency->name, ['controller' => 'Agencies', 'action' => 'view', $creditLog->agency->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer') ?></th>
                    <td><?= $creditLog->hasValue('customer') ? $this->Html->link($creditLog->customer->last_name, ['controller' => 'Customers', 'action' => 'view', $creditLog->customer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Payment') ?></th>
                    <td><?= $creditLog->hasValue('payment') ? $this->Html->link($creditLog->payment->id, ['controller' => 'Payments', 'action' => 'view', $creditLog->payment->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $creditLog->hasValue('user') ? $this->Html->link($creditLog->user->last_name, ['controller' => 'Users', 'action' => 'view', $creditLog->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($creditLog->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Type') ?></th>
                    <td><?= $this->Number->format($creditLog->type) ?></td>
                </tr>
                <tr>
                    <th><?= __('Amount') ?></th>
                    <td><?= $this->Number->format($creditLog->amount) ?></td>
                </tr>
                <tr>
                    <th><?= __('Balance Before') ?></th>
                    <td><?= $this->Number->format($creditLog->balance_before) ?></td>
                </tr>
                <tr>
                    <th><?= __('Balance After') ?></th>
                    <td><?= $this->Number->format($creditLog->balance_after) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created By') ?></th>
                    <td><?= $creditLog->created_by === null ? '' : $this->Number->format($creditLog->created_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified By') ?></th>
                    <td><?= $creditLog->modified_by === null ? '' : $this->Number->format($creditLog->modified_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted By') ?></th>
                    <td><?= $creditLog->deleted_by === null ? '' : $this->Number->format($creditLog->deleted_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($creditLog->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($creditLog->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted At') ?></th>
                    <td><?= h($creditLog->deleted_at) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Note') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($creditLog->note)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>