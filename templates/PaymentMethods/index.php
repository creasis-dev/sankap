<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\PaymentMethod> $paymentMethods
 */
?>
<div class="paymentMethods index content">
    <?= $this->Html->link(__('New Payment Method'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Payment Methods') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= h('id') ?></th>
                    <th><?= h('uuid') ?></th>
                    <th><?= h('company_id') ?></th>
                    <th><?= h('name') ?></th>
                    <th><?= h('requires_reference') ?></th>
                    <th><?= h('status') ?></th>
                    <th><?= h('created') ?></th>
                    <th><?= h('modified') ?></th>
                    <th><?= h('deleted_at') ?></th>
                    <th><?= h('created_by') ?></th>
                    <th><?= h('modified_by') ?></th>
                    <th><?= h('deleted_by') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($paymentMethods as $paymentMethod): ?>
                <tr>
                    <td><?= $this->Number->format($paymentMethod->id) ?></td>
                    <td><?= h($paymentMethod->uuid) ?></td>
                    <td><?= $paymentMethod->company->id ?></td>
                    <td><?= h($paymentMethod->name) ?></td>
                    <td><?= h($paymentMethod->requires_reference) ?></td>
                    <td><?= $this->Number->format($paymentMethod->status) ?></td>
                    <td><?= h($paymentMethod->created) ?></td>
                    <td><?= h($paymentMethod->modified) ?></td>
                    <td><?= h($paymentMethod->deleted_at) ?></td>
                    <td><?= $paymentMethod->created_by === null ? '' : $this->Number->format($paymentMethod->created_by) ?></td>
                    <td><?= $paymentMethod->modified_by === null ? '' : $this->Number->format($paymentMethod->modified_by) ?></td>
                    <td><?= $paymentMethod->deleted_by === null ? '' : $this->Number->format($paymentMethod->deleted_by) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $paymentMethod->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $paymentMethod->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $paymentMethod->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $paymentMethod->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>