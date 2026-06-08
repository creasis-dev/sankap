<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UserAgency $userAgency
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit User Agency'), ['action' => 'edit', $userAgency->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete User Agency'), ['action' => 'delete', $userAgency->id], ['confirm' => __('Are you sure you want to delete # {0}?', $userAgency->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List User Agencies'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New User Agency'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="userAgencies view content">
            <h3><?= h($userAgency->status) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($userAgency->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $userAgency->hasValue('user') ? $this->Html->link($userAgency->user->last_name, ['controller' => 'Users', 'action' => 'view', $userAgency->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Agency') ?></th>
                    <td><?= $userAgency->hasValue('agency') ? $this->Html->link($userAgency->agency->name, ['controller' => 'Agencies', 'action' => 'view', $userAgency->agency->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= $userAgency->hasValue('company') ? $this->Html->link($userAgency->company->name, ['controller' => 'Companies', 'action' => 'view', $userAgency->company->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Role In Agency') ?></th>
                    <td><?= h($userAgency->role_in_agency) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($userAgency->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($userAgency->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Assigned By') ?></th>
                    <td><?= $userAgency->assigned_by === null ? '' : $this->Number->format($userAgency->assigned_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created By') ?></th>
                    <td><?= $userAgency->created_by === null ? '' : $this->Number->format($userAgency->created_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified By') ?></th>
                    <td><?= $userAgency->modified_by === null ? '' : $this->Number->format($userAgency->modified_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted By') ?></th>
                    <td><?= $userAgency->deleted_by === null ? '' : $this->Number->format($userAgency->deleted_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Assigned At') ?></th>
                    <td><?= h($userAgency->assigned_at) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($userAgency->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($userAgency->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted At') ?></th>
                    <td><?= h($userAgency->deleted_at) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>