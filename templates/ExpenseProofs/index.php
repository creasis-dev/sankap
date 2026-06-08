<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ExpenseProof> $expenseProofs
 */
?>
<div class="expenseProofs index content">
    <?= $this->Html->link(__('New Expense Proof'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Expense Proofs') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('expense_id') ?></th>
                    <th><?= $this->Paginator->sort('file_name') ?></th>
                    <th><?= $this->Paginator->sort('uploaded_by') ?></th>
                    <th><?= $this->Paginator->sort('uploaded_at') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expenseProofs as $expenseProof): ?>
                <tr>
                    <td><?= $this->Number->format($expenseProof->id) ?></td>
                    <td><?= $expenseProof->hasValue('expense') ? $this->Html->link($expenseProof->expense->type, ['controller' => 'Expenses', 'action' => 'view', $expenseProof->expense->id]) : '' ?></td>
                    <td><?= h($expenseProof->file_name) ?></td>
                    <td><?= $this->Number->format($expenseProof->uploaded_by) ?></td>
                    <td><?= h($expenseProof->uploaded_at) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $expenseProof->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $expenseProof->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $expenseProof->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $expenseProof->id),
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