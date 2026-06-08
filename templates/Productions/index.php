<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Production> $productions
 */
?>
<div class="productions index content">
    <?= $this->Html->link(__('New Production'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Productions') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('company_id') ?></th>
                    <th><?= $this->Paginator->sort('agency_id') ?></th>
                    <th><?= $this->Paginator->sort('user_id') ?></th>
                    <th><?= $this->Paginator->sort('production_session_id') ?></th>
                    <th><?= $this->Paginator->sort('recipe_id') ?></th>
                    <th><?= $this->Paginator->sort('start_time') ?></th>
                    <th><?= $this->Paginator->sort('end_time') ?></th>
                    <th><?= $this->Paginator->sort('is_standard') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('dough_value') ?></th>
                    <th><?= $this->Paginator->sort('avg_unit_weight') ?></th>
                    <th><?= $this->Paginator->sort('avg_unit_price') ?></th>
                    <th><?= $this->Paginator->sort('avg_weight_per_bag') ?></th>
                    <th><?= $this->Paginator->sort('avg_price_per_bag') ?></th>
                    <th><?= $this->Paginator->sort('avg_produced_qty') ?></th>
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
                <?php foreach ($productions as $production): ?>
                <tr>
                    <td><?= $this->Number->format($production->id) ?></td>
                    <td><?= h($production->uuid) ?></td>
                    <td><?= $production->hasValue('company') ? $this->Html->link($production->company->name, ['controller' => 'Companies', 'action' => 'view', $production->company->id]) : '' ?></td>
                    <td><?= $production->hasValue('agency') ? $this->Html->link($production->agency->name, ['controller' => 'Agencies', 'action' => 'view', $production->agency->id]) : '' ?></td>
                    <td><?= $production->hasValue('user') ? $this->Html->link($production->user->last_name, ['controller' => 'Users', 'action' => 'view', $production->user->id]) : '' ?></td>
                    <td><?= $production->hasValue('production_session') ? $this->Html->link($production->production_session->id, ['controller' => 'ProductionSessions', 'action' => 'view', $production->production_session->id]) : '' ?></td>
                    <td><?= $production->recipe_id === null ? '' : $this->Number->format($production->recipe_id) ?></td>
                    <td><?= h($production->start_time) ?></td>
                    <td><?= h($production->end_time) ?></td>
                    <td><?= h($production->is_standard) ?></td>
                    <td><?= h($production->status) ?></td>
                    <td><?= $production->dough_value === null ? '' : $this->Number->format($production->dough_value) ?></td>
                    <td><?= $production->avg_unit_weight === null ? '' : $this->Number->format($production->avg_unit_weight) ?></td>
                    <td><?= $production->avg_unit_price === null ? '' : $this->Number->format($production->avg_unit_price) ?></td>
                    <td><?= $production->avg_weight_per_bag === null ? '' : $this->Number->format($production->avg_weight_per_bag) ?></td>
                    <td><?= $production->avg_price_per_bag === null ? '' : $this->Number->format($production->avg_price_per_bag) ?></td>
                    <td><?= $production->avg_produced_qty === null ? '' : $this->Number->format($production->avg_produced_qty) ?></td>
                    <td><?= h($production->created) ?></td>
                    <td><?= h($production->modified) ?></td>
                    <td><?= h($production->deleted_at) ?></td>
                    <td><?= $production->created_by === null ? '' : $this->Number->format($production->created_by) ?></td>
                    <td><?= $production->modified_by === null ? '' : $this->Number->format($production->modified_by) ?></td>
                    <td><?= $production->deleted_by === null ? '' : $this->Number->format($production->deleted_by) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $production->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $production->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $production->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $production->id),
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