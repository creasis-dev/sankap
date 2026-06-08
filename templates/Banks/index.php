<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Bank> $banks
 */
?>
<div class="banks index content">
    <?= $this->Html->link(__('New Bank'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Banks') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('short_name') ?></th>
                    <th><?= $this->Paginator->sort('country') ?></th>
                    <th><?= $this->Paginator->sort('bank_code') ?></th>
                    <th><?= $this->Paginator->sort('bic_swift') ?></th>
                    <th><?= $this->Paginator->sort('website') ?></th>
                    <th><?= $this->Paginator->sort('contact_email') ?></th>
                    <th><?= $this->Paginator->sort('contact_phone') ?></th>
                    <th><?= $this->Paginator->sort('created_at') ?></th>
                    <th><?= $this->Paginator->sort('updated_at') ?></th>
                    <th><?= $this->Paginator->sort('deleted_at') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($banks as $bank): ?>
                <tr>
                    <td><?= $this->Number->format($bank->id) ?></td>
                    <td><?= h($bank->uuid) ?></td>
                    <td><?= h($bank->name) ?></td>
                    <td><?= h($bank->short_name) ?></td>
                    <td><?= h($bank->country) ?></td>
                    <td><?= h($bank->bank_code) ?></td>
                    <td><?= h($bank->bic_swift) ?></td>
                    <td><?= h($bank->website) ?></td>
                    <td><?= h($bank->contact_email) ?></td>
                    <td><?= h($bank->contact_phone) ?></td>
                    <td><?= h($bank->created_at) ?></td>
                    <td><?= h($bank->updated_at) ?></td>
                    <td><?= h($bank->deleted_at) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $bank->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $bank->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $bank->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $bank->id),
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