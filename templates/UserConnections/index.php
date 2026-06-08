<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\UserConnection> $userConnections
 */
?>
<div class="userConnections index content">
    <?= $this->Html->link(__('New User Connection'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('User Connections') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('user_id') ?></th>
                    <th><?= $this->Paginator->sort('connexion_time') ?></th>
                    <th><?= $this->Paginator->sort('logout_time') ?></th>
                    <th><?= $this->Paginator->sort('session_duration_seconds') ?></th>
                    <th><?= $this->Paginator->sort('ip_address') ?></th>
                    <th><?= $this->Paginator->sort('connection_type') ?></th>
                    <th><?= $this->Paginator->sort('session_token') ?></th>
                    <th><?= $this->Paginator->sort('company_id') ?></th>
                    <th><?= $this->Paginator->sort('agency_id') ?></th>
                    <th><?= $this->Paginator->sort('role_used') ?></th>
                    <th><?= $this->Paginator->sort('actions_count') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('created_at') ?></th>
                    <th><?= $this->Paginator->sort('updated_at') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($userConnections as $userConnection): ?>
                <tr>
                    <td><?= $this->Number->format($userConnection->id) ?></td>
                    <td><?= h($userConnection->uuid) ?></td>
                    <td><?= $userConnection->hasValue('user') ? $this->Html->link($userConnection->user->last_name, ['controller' => 'Users', 'action' => 'view', $userConnection->user->id]) : '' ?></td>
                    <td><?= h($userConnection->connexion_time) ?></td>
                    <td><?= h($userConnection->logout_time) ?></td>
                    <td><?= $userConnection->session_duration_seconds === null ? '' : $this->Number->format($userConnection->session_duration_seconds) ?></td>
                    <td><?= h($userConnection->ip_address) ?></td>
                    <td><?= h($userConnection->connection_type) ?></td>
                    <td><?= h($userConnection->session_token) ?></td>
                    <td><?= $userConnection->hasValue('company') ? $this->Html->link($userConnection->company->name, ['controller' => 'Companies', 'action' => 'view', $userConnection->company->id]) : '' ?></td>
                    <td><?= $userConnection->hasValue('agency') ? $this->Html->link($userConnection->agency->name, ['controller' => 'Agencies', 'action' => 'view', $userConnection->agency->id]) : '' ?></td>
                    <td><?= h($userConnection->role_used) ?></td>
                    <td><?= $this->Number->format($userConnection->actions_count) ?></td>
                    <td><?= h($userConnection->status) ?></td>
                    <td><?= h($userConnection->created_at) ?></td>
                    <td><?= h($userConnection->updated_at) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $userConnection->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $userConnection->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $userConnection->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $userConnection->id),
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