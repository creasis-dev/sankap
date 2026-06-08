<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UserCompany $userCompany
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit User Company'), ['action' => 'edit', $userCompany->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete User Company'), ['action' => 'delete', $userCompany->id], ['confirm' => __('Are you sure you want to delete # {0}?', $userCompany->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List User Companies'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New User Company'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="userCompanies view content">
            <h3><?= h($userCompany->status) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($userCompany->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $userCompany->hasValue('user') ? $this->Html->link($userCompany->user->last_name, ['controller' => 'Users', 'action' => 'view', $userCompany->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= $userCompany->hasValue('company') ? $this->Html->link($userCompany->company->name, ['controller' => 'Companies', 'action' => 'view', $userCompany->company->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Role In Company') ?></th>
                    <td><?= h($userCompany->role_in_company) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($userCompany->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($userCompany->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Assigned By') ?></th>
                    <td><?= $userCompany->assigned_by === null ? '' : $this->Number->format($userCompany->assigned_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created By') ?></th>
                    <td><?= $userCompany->created_by === null ? '' : $this->Number->format($userCompany->created_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified By') ?></th>
                    <td><?= $userCompany->modified_by === null ? '' : $this->Number->format($userCompany->modified_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted By') ?></th>
                    <td><?= $userCompany->deleted_by === null ? '' : $this->Number->format($userCompany->deleted_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Assigned At') ?></th>
                    <td><?= h($userCompany->assigned_at) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($userCompany->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($userCompany->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted At') ?></th>
                    <td><?= h($userCompany->deleted_at) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>