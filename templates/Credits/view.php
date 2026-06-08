<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Credit $credit
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Credit'), ['action' => 'edit', $credit->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Credit'), ['action' => 'delete', $credit->id], ['confirm' => __('Are you sure you want to delete # {0}?', $credit->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Credits'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Credit'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="credits view content">
            <h3><?= h($credit->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($credit->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= $credit->hasValue('company') ? $this->Html->link($credit->company->name, ['controller' => 'Companies', 'action' => 'view', $credit->company->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Agency') ?></th>
                    <td><?= $credit->hasValue('agency') ? $this->Html->link($credit->agency->name, ['controller' => 'Agencies', 'action' => 'view', $credit->agency->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer') ?></th>
                    <td><?= $credit->hasValue('customer') ? $this->Html->link($credit->customer->last_name, ['controller' => 'Customers', 'action' => 'view', $credit->customer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Session') ?></th>
                    <td><?= $credit->hasValue('session') ? $this->Html->link($credit->session->id, ['controller' => 'Sessions', 'action' => 'view', $credit->session->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Payment') ?></th>
                    <td><?= $credit->hasValue('payment') ? $this->Html->link($credit->payment->id, ['controller' => 'Payments', 'action' => 'view', $credit->payment->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $credit->hasValue('user') ? $this->Html->link($credit->user->last_name, ['controller' => 'Users', 'action' => 'view', $credit->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($credit->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Type') ?></th>
                    <td><?= $this->Number->format($credit->type) ?></td>
                </tr>
                <tr>
                    <th><?= __('Amount') ?></th>
                    <td><?= $this->Number->format($credit->amount) ?></td>
                </tr>
                <tr>
                    <th><?= __('Balance Before') ?></th>
                    <td><?= $this->Number->format($credit->balance_before) ?></td>
                </tr>
                <tr>
                    <th><?= __('Balance After') ?></th>
                    <td><?= $this->Number->format($credit->balance_after) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created By') ?></th>
                    <td><?= $credit->created_by === null ? '' : $this->Number->format($credit->created_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified By') ?></th>
                    <td><?= $credit->modified_by === null ? '' : $this->Number->format($credit->modified_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted By') ?></th>
                    <td><?= $credit->deleted_by === null ? '' : $this->Number->format($credit->deleted_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($credit->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($credit->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted At') ?></th>
                    <td><?= h($credit->deleted_at) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Note') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($credit->note)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>