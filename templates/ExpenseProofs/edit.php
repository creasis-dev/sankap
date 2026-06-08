<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ExpenseProof $expenseProof
 * @var string[]|\Cake\Collection\CollectionInterface $expenses
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $expenseProof->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $expenseProof->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Expense Proofs'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="expenseProofs form content">
            <?= $this->Form->create($expenseProof) ?>
            <fieldset>
                <legend><?= __('Edit Expense Proof') ?></legend>
                <?php
                    echo $this->Form->control('expense_id', ['options' => $expenses]);
                    echo $this->Form->control('file_name');
                    echo $this->Form->control('file_url');
                    echo $this->Form->control('uploaded_by');
                    echo $this->Form->control('uploaded_at');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
