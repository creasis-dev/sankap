<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionSession $productionSession
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Production Session'), ['action' => 'edit', $productionSession->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Production Session'), ['action' => 'delete', $productionSession->id], ['confirm' => __('Are you sure you want to delete # {0}?', $productionSession->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Production Sessions'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Production Session'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionSessions view content">
            <h3><?= h($productionSession->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($productionSession->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= $productionSession->hasValue('company') ? $this->Html->link($productionSession->company->name, ['controller' => 'Companies', 'action' => 'view', $productionSession->company->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Agency') ?></th>
                    <td><?= $productionSession->hasValue('agency') ? $this->Html->link($productionSession->agency->name, ['controller' => 'Agencies', 'action' => 'view', $productionSession->agency->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $productionSession->hasValue('user') ? $this->Html->link($productionSession->user->last_name, ['controller' => 'Users', 'action' => 'view', $productionSession->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($productionSession->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($productionSession->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Open By') ?></th>
                    <td><?= $this->Number->format($productionSession->open_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Close By') ?></th>
                    <td><?= $productionSession->close_by === null ? '' : $this->Number->format($productionSession->close_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Dough Value') ?></th>
                    <td><?= $productionSession->dough_value === null ? '' : $this->Number->format($productionSession->dough_value) ?></td>
                </tr>
                <tr>
                    <th><?= __('Avg Unit Weight') ?></th>
                    <td><?= $productionSession->avg_unit_weight === null ? '' : $this->Number->format($productionSession->avg_unit_weight) ?></td>
                </tr>
                <tr>
                    <th><?= __('Avg Unit Price') ?></th>
                    <td><?= $productionSession->avg_unit_price === null ? '' : $this->Number->format($productionSession->avg_unit_price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Avg Weight Per Bag') ?></th>
                    <td><?= $productionSession->avg_weight_per_bag === null ? '' : $this->Number->format($productionSession->avg_weight_per_bag) ?></td>
                </tr>
                <tr>
                    <th><?= __('Avg Price Per Bag') ?></th>
                    <td><?= $productionSession->avg_price_per_bag === null ? '' : $this->Number->format($productionSession->avg_price_per_bag) ?></td>
                </tr>
                <tr>
                    <th><?= __('Avg Produced Qty') ?></th>
                    <td><?= $productionSession->avg_produced_qty === null ? '' : $this->Number->format($productionSession->avg_produced_qty) ?></td>
                </tr>
                <tr>
                    <th><?= __('Start Time') ?></th>
                    <td><?= h($productionSession->start_time) ?></td>
                </tr>
                <tr>
                    <th><?= __('End Time') ?></th>
                    <td><?= h($productionSession->end_time) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Ingredients') ?></h4>
                <?php if (!empty($productionSession->ingredients)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Company Id') ?></th>
                            <th><?= __('Name') ?></th>
                            <th><?= __('Unit') ?></th>
                            <th><?= __('Note') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Is Mandatory') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th><?= __('Deleted At') ?></th>
                            <th><?= __('Created By') ?></th>
                            <th><?= __('Modified By') ?></th>
                            <th><?= __('Deleted By') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($productionSession->ingredients as $ingredient) : ?>
                        <tr>
                            <td><?= h($ingredient->id) ?></td>
                            <td><?= h($ingredient->uuid) ?></td>
                            <td><?= h($ingredient->company_id) ?></td>
                            <td><?= h($ingredient->name) ?></td>
                            <td><?= h($ingredient->unit) ?></td>
                            <td><?= h($ingredient->note) ?></td>
                            <td><?= h($ingredient->status) ?></td>
                            <td><?= h($ingredient->is_mandatory) ?></td>
                            <td><?= h($ingredient->created) ?></td>
                            <td><?= h($ingredient->modified) ?></td>
                            <td><?= h($ingredient->deleted_at) ?></td>
                            <td><?= h($ingredient->created_by) ?></td>
                            <td><?= h($ingredient->modified_by) ?></td>
                            <td><?= h($ingredient->deleted_by) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Ingredients', 'action' => 'view', $ingredient->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Ingredients', 'action' => 'edit', $ingredient->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Ingredients', 'action' => 'delete', $ingredient->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $ingredient->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Products') ?></h4>
                <?php if (!empty($productionSession->products)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Company Id') ?></th>
                            <th><?= __('Name') ?></th>
                            <th><?= __('Code') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th><?= __('Deleted At') ?></th>
                            <th><?= __('Created By') ?></th>
                            <th><?= __('Modified By') ?></th>
                            <th><?= __('Deleted By') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($productionSession->products as $product) : ?>
                        <tr>
                            <td><?= h($product->id) ?></td>
                            <td><?= h($product->uuid) ?></td>
                            <td><?= h($product->company_id) ?></td>
                            <td><?= h($product->name) ?></td>
                            <td><?= h($product->code) ?></td>
                            <td><?= h($product->status) ?></td>
                            <td><?= h($product->created) ?></td>
                            <td><?= h($product->modified) ?></td>
                            <td><?= h($product->deleted_at) ?></td>
                            <td><?= h($product->created_by) ?></td>
                            <td><?= h($product->modified_by) ?></td>
                            <td><?= h($product->deleted_by) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Products', 'action' => 'view', $product->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Products', 'action' => 'edit', $product->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Products', 'action' => 'delete', $product->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $product->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Productions') ?></h4>
                <?php if (!empty($productionSession->productions)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Company Id') ?></th>
                            <th><?= __('Agency Id') ?></th>
                            <th><?= __('User Id') ?></th>
                            <th><?= __('Start Time') ?></th>
                            <th><?= __('End Time') ?></th>
                            <th><?= __('Is Standard') ?></th>
                            <th><?= __('Note') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Dough Value') ?></th>
                            <th><?= __('Avg Unit Weight') ?></th>
                            <th><?= __('Avg Unit Price') ?></th>
                            <th><?= __('Avg Weight Per Bag') ?></th>
                            <th><?= __('Avg Price Per Bag') ?></th>
                            <th><?= __('Avg Produced Qty') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th><?= __('Deleted At') ?></th>
                            <th><?= __('Created By') ?></th>
                            <th><?= __('Modified By') ?></th>
                            <th><?= __('Deleted By') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($productionSession->productions as $production) : ?>
                        <tr>
                            <td><?= h($production->id) ?></td>
                            <td><?= h($production->uuid) ?></td>
                            <td><?= h($production->company_id) ?></td>
                            <td><?= h($production->agency_id) ?></td>
                            <td><?= h($production->user_id) ?></td>
                            <td><?= h($production->start_time) ?></td>
                            <td><?= h($production->end_time) ?></td>
                            <td><?= h($production->is_standard) ?></td>
                            <td><?= h($production->note) ?></td>
                            <td><?= h($production->status) ?></td>
                            <td><?= h($production->dough_value) ?></td>
                            <td><?= h($production->avg_unit_weight) ?></td>
                            <td><?= h($production->avg_unit_price) ?></td>
                            <td><?= h($production->avg_weight_per_bag) ?></td>
                            <td><?= h($production->avg_price_per_bag) ?></td>
                            <td><?= h($production->avg_produced_qty) ?></td>
                            <td><?= h($production->created) ?></td>
                            <td><?= h($production->modified) ?></td>
                            <td><?= h($production->deleted_at) ?></td>
                            <td><?= h($production->created_by) ?></td>
                            <td><?= h($production->modified_by) ?></td>
                            <td><?= h($production->deleted_by) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Productions', 'action' => 'view', $production->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Productions', 'action' => 'edit', $production->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Productions', 'action' => 'delete', $production->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $production->id),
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