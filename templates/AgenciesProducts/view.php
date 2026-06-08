<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\AgenciesProduct $agenciesProduct
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Agencies Product'), ['action' => 'edit', $agenciesProduct->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Agencies Product'), ['action' => 'delete', $agenciesProduct->id], ['confirm' => __('Are you sure you want to delete # {0}?', $agenciesProduct->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Agencies Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Agencies Product'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="agenciesProducts view content">
            <h3><?= h($agenciesProduct->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($agenciesProduct->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= $agenciesProduct->hasValue('company') ? $this->Html->link($agenciesProduct->company->name, ['controller' => 'Companies', 'action' => 'view', $agenciesProduct->company->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Agency') ?></th>
                    <td><?= $agenciesProduct->hasValue('agency') ? $this->Html->link($agenciesProduct->agency->name, ['controller' => 'Agencies', 'action' => 'view', $agenciesProduct->agency->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Product') ?></th>
                    <td><?= $agenciesProduct->hasValue('product') ? $this->Html->link($agenciesProduct->product->name, ['controller' => 'Products', 'action' => 'view', $agenciesProduct->product->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($agenciesProduct->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($agenciesProduct->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Price') ?></th>
                    <td><?= $agenciesProduct->price === null ? '' : $this->Number->format($agenciesProduct->price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Mass Grams') ?></th>
                    <td><?= $agenciesProduct->mass_grams === null ? '' : $this->Number->format($agenciesProduct->mass_grams) ?></td>
                </tr>
                <tr>
                    <th><?= __('Discount Value') ?></th>
                    <td><?= $agenciesProduct->discount_value === null ? '' : $this->Number->format($agenciesProduct->discount_value) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($agenciesProduct->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($agenciesProduct->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted At') ?></th>
                    <td><?= h($agenciesProduct->deleted_at) ?></td>
                </tr>
                <tr>
                    <th><?= __('To Be Produced') ?></th>
                    <td><?= $agenciesProduct->to_be_produced ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>