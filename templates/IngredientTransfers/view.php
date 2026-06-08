<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IngredientTransfer $ingredientTransfer
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Ingredient Transfer'), ['action' => 'edit', $ingredientTransfer->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Ingredient Transfer'), ['action' => 'delete', $ingredientTransfer->id], ['confirm' => __('Are you sure you want to delete # {0}?', $ingredientTransfer->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Ingredient Transfers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Ingredient Transfer'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="ingredientTransfers view content">
            <h3><?= h($ingredientTransfer->status) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($ingredientTransfer->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= $ingredientTransfer->hasValue('company') ? $this->Html->link($ingredientTransfer->company->name, ['controller' => 'Companies', 'action' => 'view', $ingredientTransfer->company->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Source Agency') ?></th>
                    <td><?= $ingredientTransfer->hasValue('source_agency') ? $this->Html->link($ingredientTransfer->source_agency->name, ['controller' => 'Agencies', 'action' => 'view', $ingredientTransfer->source_agency->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Destination Agency') ?></th>
                    <td><?= $ingredientTransfer->hasValue('destination_agency') ? $this->Html->link($ingredientTransfer->destination_agency->name, ['controller' => 'Agencies', 'action' => 'view', $ingredientTransfer->destination_agency->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($ingredientTransfer->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($ingredientTransfer->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created By') ?></th>
                    <td><?= $ingredientTransfer->created_by === null ? '' : $this->Number->format($ingredientTransfer->created_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified By') ?></th>
                    <td><?= $ingredientTransfer->modified_by === null ? '' : $this->Number->format($ingredientTransfer->modified_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($ingredientTransfer->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($ingredientTransfer->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Notes') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($ingredientTransfer->notes)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Ingredient Transfer Logs') ?></h4>
                <?php if (!empty($ingredientTransfer->ingredient_transfer_logs)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Created By') ?></th>
                            <th><?= __('Created') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($ingredientTransfer->ingredient_transfer_logs as $ingredientTransferLog) : ?>
                        <tr>
                            <td><?= h($ingredientTransferLog->id) ?></td>
                            <td><?= h($ingredientTransferLog->status) ?></td>
                            <td><?= h($ingredientTransferLog->created_by) ?></td>
                            <td><?= h($ingredientTransferLog->created) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'IngredientTransferLogs', 'action' => 'view', $ingredientTransferLog->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'IngredientTransferLogs', 'action' => 'edit', $ingredientTransferLog->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'IngredientTransferLogs', 'action' => 'delete', $ingredientTransferLog->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $ingredientTransferLog->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>