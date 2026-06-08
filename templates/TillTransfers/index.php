<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\TillTransfer> $tillTransfers
 */
?>
<div class="tillTransfers index content">
    <?= $this->Html->link(__('New Till Transfer'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Till Transfers') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('company_id') ?></th>
                    <th><?= $this->Paginator->sort('agency_id') ?></th>
                    <th><?= $this->Paginator->sort('source_till_id') ?></th>
                    <th><?= $this->Paginator->sort('destination_till_id') ?></th>
                    <th><?= $this->Paginator->sort('amount') ?></th>
                    <th><?= $this->Paginator->sort('reference') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('created_by') ?></th>
                    <th><?= $this->Paginator->sort('validated_by') ?></th>
                    <th><?= $this->Paginator->sort('validated_at') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tillTransfers as $tillTransfer): ?>
                <tr>
                    <td><?= $this->Number->format($tillTransfer->id) ?></td>
                    <td><?= h($tillTransfer->uuid) ?></td>
                    <td><?= $tillTransfer->hasValue('company') ? $this->Html->link($tillTransfer->company->name, ['controller' => 'Companies', 'action' => 'view', $tillTransfer->company->id]) : '' ?></td>
                    <td><?= $tillTransfer->hasValue('agency') ? $this->Html->link($tillTransfer->agency->name, ['controller' => 'Agencies', 'action' => 'view', $tillTransfer->agency->id]) : '' ?></td>
                    <td><?= $tillTransfer->hasValue('source_till') ? $this->Html->link($tillTransfer->source_till->name, ['controller' => 'Tills', 'action' => 'view', $tillTransfer->source_till->id]) : '' ?></td>
                    <td><?= $tillTransfer->hasValue('destination_till') ? $this->Html->link($tillTransfer->destination_till->name, ['controller' => 'Tills', 'action' => 'view', $tillTransfer->destination_till->id]) : '' ?></td>
                    <td><?= $this->Number->format($tillTransfer->amount) ?></td>
                    <td><?= h($tillTransfer->reference) ?></td>
                    <td><?= h($tillTransfer->status) ?></td>
                    <td><?= $this->Number->format($tillTransfer->created_by) ?></td>
                    <td><?= $tillTransfer->validated_by === null ? '' : $this->Number->format($tillTransfer->validated_by) ?></td>
                    <td><?= h($tillTransfer->validated_at) ?></td>
                    <td><?= h($tillTransfer->created) ?></td>
                    <td><?= h($tillTransfer->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $tillTransfer->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $tillTransfer->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $tillTransfer->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $tillTransfer->id),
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