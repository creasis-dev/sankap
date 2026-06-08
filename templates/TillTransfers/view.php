<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TillTransfer $tillTransfer
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Till Transfer'), ['action' => 'edit', $tillTransfer->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Till Transfer'), ['action' => 'delete', $tillTransfer->id], ['confirm' => __('Are you sure you want to delete # {0}?', $tillTransfer->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Till Transfers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Till Transfer'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="tillTransfers view content">
            <h3><?= h($tillTransfer->status) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($tillTransfer->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= $tillTransfer->hasValue('company') ? $this->Html->link($tillTransfer->company->name, ['controller' => 'Companies', 'action' => 'view', $tillTransfer->company->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Agency') ?></th>
                    <td><?= $tillTransfer->hasValue('agency') ? $this->Html->link($tillTransfer->agency->name, ['controller' => 'Agencies', 'action' => 'view', $tillTransfer->agency->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Source Till') ?></th>
                    <td><?= $tillTransfer->hasValue('source_till') ? $this->Html->link($tillTransfer->source_till->name, ['controller' => 'Tills', 'action' => 'view', $tillTransfer->source_till->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Destination Till') ?></th>
                    <td><?= $tillTransfer->hasValue('destination_till') ? $this->Html->link($tillTransfer->destination_till->name, ['controller' => 'Tills', 'action' => 'view', $tillTransfer->destination_till->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Reference') ?></th>
                    <td><?= h($tillTransfer->reference) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($tillTransfer->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($tillTransfer->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Amount') ?></th>
                    <td><?= $this->Number->format($tillTransfer->amount) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created By') ?></th>
                    <td><?= $this->Number->format($tillTransfer->created_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Validated By') ?></th>
                    <td><?= $tillTransfer->validated_by === null ? '' : $this->Number->format($tillTransfer->validated_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Validated At') ?></th>
                    <td><?= h($tillTransfer->validated_at) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($tillTransfer->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($tillTransfer->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Note') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($tillTransfer->note)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>