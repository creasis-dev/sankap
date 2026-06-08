<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\UserAgency> $userAgencies
 */
?>
<div class="userAgencies index content">
    <?= $this->Html->link(__('New User Agency'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('User Agencies') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('user_id') ?></th>
                    <th><?= $this->Paginator->sort('agency_id') ?></th>
                    <th><?= $this->Paginator->sort('company_id') ?></th>
                    <th><?= $this->Paginator->sort('assigned_at') ?></th>
                    <th><?= $this->Paginator->sort('assigned_by') ?></th>
                    <th><?= $this->Paginator->sort('role_in_agency') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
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
                <?php foreach ($userAgencies as $userAgency): ?>
                <tr>
                    <td><?= $this->Number->format($userAgency->id) ?></td>
                    <td><?= h($userAgency->uuid) ?></td>
                    <td><?= $userAgency->hasValue('user') ? $this->Html->link($userAgency->user->last_name, ['controller' => 'Users', 'action' => 'view', $userAgency->user->id]) : '' ?></td>
                    <td><?= $userAgency->hasValue('agency') ? $this->Html->link($userAgency->agency->name, ['controller' => 'Agencies', 'action' => 'view', $userAgency->agency->id]) : '' ?></td>
                    <td><?= $userAgency->hasValue('company') ? $this->Html->link($userAgency->company->name, ['controller' => 'Companies', 'action' => 'view', $userAgency->company->id]) : '' ?></td>
                    <td><?= h($userAgency->assigned_at) ?></td>
                    <td><?= $userAgency->assigned_by === null ? '' : $this->Number->format($userAgency->assigned_by) ?></td>
                    <td><?= h($userAgency->role_in_agency) ?></td>
                    <td><?= h($userAgency->status) ?></td>
                    <td><?= h($userAgency->created) ?></td>
                    <td><?= h($userAgency->modified) ?></td>
                    <td><?= h($userAgency->deleted_at) ?></td>
                    <td><?= $userAgency->created_by === null ? '' : $this->Number->format($userAgency->created_by) ?></td>
                    <td><?= $userAgency->modified_by === null ? '' : $this->Number->format($userAgency->modified_by) ?></td>
                    <td><?= $userAgency->deleted_by === null ? '' : $this->Number->format($userAgency->deleted_by) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $userAgency->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $userAgency->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $userAgency->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $userAgency->id),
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