<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ExpenseProof $expenseProof
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Expense Proof'), ['action' => 'edit', $expenseProof->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Expense Proof'), ['action' => 'delete', $expenseProof->id], ['confirm' => __('Are you sure you want to delete # {0}?', $expenseProof->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Expense Proofs'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Expense Proof'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="expenseProofs view content">
            <h3><?= h($expenseProof->file_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Expense') ?></th>
                    <td><?= $expenseProof->hasValue('expense') ? $this->Html->link($expenseProof->expense->type, ['controller' => 'Expenses', 'action' => 'view', $expenseProof->expense->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('File Name') ?></th>
                    <td><?= h($expenseProof->file_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($expenseProof->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Uploaded By') ?></th>
                    <td><?= $this->Number->format($expenseProof->uploaded_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Uploaded At') ?></th>
                    <td><?= h($expenseProof->uploaded_at) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('File Url') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($expenseProof->file_url)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>