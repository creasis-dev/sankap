<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\IngredientTransfer> $ingredientTransfers
 */
?>
<div class="ingredientTransfers index content">
    <?= $this->Html->link(__('New Ingredient Transfer'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Ingredient Transfers') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('company_id') ?></th>
                    <th><?= $this->Paginator->sort('source_agency_id') ?></th>
                    <th><?= $this->Paginator->sort('destination_agency_id') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th><?= $this->Paginator->sort('created_by') ?></th>
                    <th><?= $this->Paginator->sort('modified_by') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ingredientTransfers as $ingredientTransfer): ?>
                <tr>
                    <td><?= $this->Number->format($ingredientTransfer->id) ?></td>
                    <td><?= h($ingredientTransfer->uuid) ?></td>
                    <td><?= $ingredientTransfer->hasValue('company') ? $this->Html->link($ingredientTransfer->company->name, ['controller' => 'Companies', 'action' => 'view', $ingredientTransfer->company->id]) : '' ?></td>
                    <td><?= $ingredientTransfer->hasValue('source_agency') ? $this->Html->link($ingredientTransfer->source_agency->name, ['controller' => 'Agencies', 'action' => 'view', $ingredientTransfer->source_agency->id]) : '' ?></td>
                    <td><?= $ingredientTransfer->hasValue('destination_agency') ? $this->Html->link($ingredientTransfer->destination_agency->name, ['controller' => 'Agencies', 'action' => 'view', $ingredientTransfer->destination_agency->id]) : '' ?></td>
                    <td><?= h($ingredientTransfer->status) ?></td>
                    <td><?= h($ingredientTransfer->created) ?></td>
                    <td><?= h($ingredientTransfer->modified) ?></td>
                    <td><?= $ingredientTransfer->created_by === null ? '' : $this->Number->format($ingredientTransfer->created_by) ?></td>
                    <td><?= $ingredientTransfer->modified_by === null ? '' : $this->Number->format($ingredientTransfer->modified_by) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $ingredientTransfer->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $ingredientTransfer->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $ingredientTransfer->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $ingredientTransfer->id),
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