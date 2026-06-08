<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Till> $tills
 */
?>
<div class="tills index content">
    <?= $this->Html->link(__('New Till'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Tills') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('company_id') ?></th>
                    <th><?= $this->Paginator->sort('agency_id') ?></th>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('code') ?></th>
                    <th><?= $this->Paginator->sort('type') ?></th>
                    <th><?= $this->Paginator->sort('current_balance') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('is_open') ?></th>
                    <th><?= $this->Paginator->sort('is_main') ?></th>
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
                <?php foreach ($tills as $till): ?>
                <tr>
                    <td><?= $this->Number->format($till->id) ?></td>
                    <td><?= h($till->uuid) ?></td>
                    <td><?= $till->hasValue('company') ? $this->Html->link($till->company->name, ['controller' => 'Companies', 'action' => 'view', $till->company->id]) : '' ?></td>
                    <td><?= $till->hasValue('agency') ? $this->Html->link($till->agency->name, ['controller' => 'Agencies', 'action' => 'view', $till->agency->id]) : '' ?></td>
                    <td><?= h($till->name) ?></td>
                    <td><?= h($till->code) ?></td>
                    <td><?= h($till->type) ?></td>
                    <td><?= $this->Number->format($till->current_balance) ?></td>
                    <td><?= $this->Number->format($till->status) ?></td>
                    <td><?= h($till->is_open) ?></td>
                    <td><?= $till->is_main === null ? '' : $this->Number->format($till->is_main) ?></td>
                    <td><?= h($till->created) ?></td>
                    <td><?= h($till->modified) ?></td>
                    <td><?= h($till->deleted_at) ?></td>
                    <td><?= $till->created_by === null ? '' : $this->Number->format($till->created_by) ?></td>
                    <td><?= $till->modified_by === null ? '' : $this->Number->format($till->modified_by) ?></td>
                    <td><?= $till->deleted_by === null ? '' : $this->Number->format($till->deleted_by) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $till->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $till->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $till->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $till->id),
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