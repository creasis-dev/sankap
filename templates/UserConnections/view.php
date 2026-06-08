<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UserConnection $userConnection
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit User Connection'), ['action' => 'edit', $userConnection->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete User Connection'), ['action' => 'delete', $userConnection->id], ['confirm' => __('Are you sure you want to delete # {0}?', $userConnection->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List User Connections'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New User Connection'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="userConnections view content">
            <h3><?= h($userConnection->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($userConnection->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $userConnection->hasValue('user') ? $this->Html->link($userConnection->user->last_name, ['controller' => 'Users', 'action' => 'view', $userConnection->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Ip Address') ?></th>
                    <td><?= h($userConnection->ip_address) ?></td>
                </tr>
                <tr>
                    <th><?= __('Connection Type') ?></th>
                    <td><?= h($userConnection->connection_type) ?></td>
                </tr>
                <tr>
                    <th><?= __('Session Token') ?></th>
                    <td><?= h($userConnection->session_token) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= $userConnection->hasValue('company') ? $this->Html->link($userConnection->company->name, ['controller' => 'Companies', 'action' => 'view', $userConnection->company->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Agency') ?></th>
                    <td><?= $userConnection->hasValue('agency') ? $this->Html->link($userConnection->agency->name, ['controller' => 'Agencies', 'action' => 'view', $userConnection->agency->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Role Used') ?></th>
                    <td><?= h($userConnection->role_used) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($userConnection->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($userConnection->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Session Duration Seconds') ?></th>
                    <td><?= $userConnection->session_duration_seconds === null ? '' : $this->Number->format($userConnection->session_duration_seconds) ?></td>
                </tr>
                <tr>
                    <th><?= __('Actions Count') ?></th>
                    <td><?= $this->Number->format($userConnection->actions_count) ?></td>
                </tr>
                <tr>
                    <th><?= __('Connexion Time') ?></th>
                    <td><?= h($userConnection->connexion_time) ?></td>
                </tr>
                <tr>
                    <th><?= __('Logout Time') ?></th>
                    <td><?= h($userConnection->logout_time) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created At') ?></th>
                    <td><?= h($userConnection->created_at) ?></td>
                </tr>
                <tr>
                    <th><?= __('Updated At') ?></th>
                    <td><?= h($userConnection->updated_at) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('User Agent') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($userConnection->user_agent)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Device Id') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($userConnection->device_id)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Location') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($userConnection->location)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>