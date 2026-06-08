<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\AgenciesCustomer $agenciesCustomer
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Agencies Customer'), ['action' => 'edit', $agenciesCustomer->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Agencies Customer'), ['action' => 'delete', $agenciesCustomer->id], ['confirm' => __('Are you sure you want to delete # {0}?', $agenciesCustomer->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Agencies Customers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Agencies Customer'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="agenciesCustomers view content">
            <h3><?= h($agenciesCustomer->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($agenciesCustomer->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= $agenciesCustomer->hasValue('company') ? $this->Html->link($agenciesCustomer->company->name, ['controller' => 'Companies', 'action' => 'view', $agenciesCustomer->company->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Agency') ?></th>
                    <td><?= $agenciesCustomer->hasValue('agency') ? $this->Html->link($agenciesCustomer->agency->name, ['controller' => 'Agencies', 'action' => 'view', $agenciesCustomer->agency->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer') ?></th>
                    <td><?= $agenciesCustomer->hasValue('customer') ? $this->Html->link($agenciesCustomer->customer->first_name, ['controller' => 'Customers', 'action' => 'view', $agenciesCustomer->customer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($agenciesCustomer->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= $this->Number->format($agenciesCustomer->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Discount Value') ?></th>
                    <td><?= $agenciesCustomer->discount_value === null ? '' : $this->Number->format($agenciesCustomer->discount_value) ?></td>
                </tr>
                <tr>
                    <th><?= __('Amount Due') ?></th>
                    <td><?= $this->Number->format($agenciesCustomer->amount_due) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($agenciesCustomer->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($agenciesCustomer->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted At') ?></th>
                    <td><?= h($agenciesCustomer->deleted_at) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>