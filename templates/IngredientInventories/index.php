<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\IngredientInventory> $ingredientInventories
 */
?>
<div class="ingredientInventories index content">
    <?= $this->Html->link(__('New Ingredient Inventory'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Ingredient Inventories') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('company_id') ?></th>
                    <th><?= $this->Paginator->sort('agency_id') ?></th>
                    <th><?= $this->Paginator->sort('inventory_date') ?></th>
                    <th><?= $this->Paginator->sort('type') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th><?= $this->Paginator->sort('created_by') ?></th>
                    <th><?= $this->Paginator->sort('modified_by') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ingredientInventories as $ingredientInventory): ?>
                <tr>
                    <td><?= $this->Number->format($ingredientInventory->id) ?></td>
                    <td><?= h($ingredientInventory->uuid) ?></td>
                    <td><?= $ingredientInventory->hasValue('company') ? $this->Html->link($ingredientInventory->company->name, ['controller' => 'Companies', 'action' => 'view', $ingredientInventory->company->id]) : '' ?></td>
                    <td><?= $ingredientInventory->hasValue('agency') ? $this->Html->link($ingredientInventory->agency->name, ['controller' => 'Agencies', 'action' => 'view', $ingredientInventory->agency->id]) : '' ?></td>
                    <td><?= h($ingredientInventory->inventory_date) ?></td>
                    <td><?= h($ingredientInventory->type) ?></td>
                    <td><?= h($ingredientInventory->status) ?></td>
                    <td><?= h($ingredientInventory->created) ?></td>
                    <td><?= h($ingredientInventory->modified) ?></td>
                    <td><?= $ingredientInventory->created_by === null ? '' : $this->Number->format($ingredientInventory->created_by) ?></td>
                    <td><?= $ingredientInventory->modified_by === null ? '' : $this->Number->format($ingredientInventory->modified_by) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $ingredientInventory->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $ingredientInventory->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $ingredientInventory->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $ingredientInventory->id),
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