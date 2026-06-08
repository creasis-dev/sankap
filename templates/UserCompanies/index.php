<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\UserCompany> $userCompanies
 */
?>
<div class="userCompanies index content">
    <?= $this->Html->link(__('New User Company'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('User Companies') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('user_id') ?></th>
                    <th><?= $this->Paginator->sort('company_id') ?></th>
                    <th><?= $this->Paginator->sort('assigned_at') ?></th>
                    <th><?= $this->Paginator->sort('assigned_by') ?></th>
                    <th><?= $this->Paginator->sort('role_in_company') ?></th>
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
                <?php foreach ($userCompanies as $userCompany): ?>
                <tr>
                    <td><?= $this->Number->format($userCompany->id) ?></td>
                    <td><?= h($userCompany->uuid) ?></td>
                    <td><?= $userCompany->hasValue('user') ? $this->Html->link($userCompany->user->last_name, ['controller' => 'Users', 'action' => 'view', $userCompany->user->id]) : '' ?></td>
                    <td><?= $userCompany->hasValue('company') ? $this->Html->link($userCompany->company->name, ['controller' => 'Companies', 'action' => 'view', $userCompany->company->id]) : '' ?></td>
                    <td><?= h($userCompany->assigned_at) ?></td>
                    <td><?= $userCompany->assigned_by === null ? '' : $this->Number->format($userCompany->assigned_by) ?></td>
                    <td><?= h($userCompany->role_in_company) ?></td>
                    <td><?= h($userCompany->status) ?></td>
                    <td><?= h($userCompany->created) ?></td>
                    <td><?= h($userCompany->modified) ?></td>
                    <td><?= h($userCompany->deleted_at) ?></td>
                    <td><?= $userCompany->created_by === null ? '' : $this->Number->format($userCompany->created_by) ?></td>
                    <td><?= $userCompany->modified_by === null ? '' : $this->Number->format($userCompany->modified_by) ?></td>
                    <td><?= $userCompany->deleted_by === null ? '' : $this->Number->format($userCompany->deleted_by) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $userCompany->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $userCompany->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $userCompany->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $userCompany->id),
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