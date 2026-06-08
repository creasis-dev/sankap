<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionSessionsProduct $productionSessionsProduct
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Production Sessions Product'), ['action' => 'edit', $productionSessionsProduct->production_session_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Production Sessions Product'), ['action' => 'delete', $productionSessionsProduct->production_session_id], ['confirm' => __('Are you sure you want to delete # {0}?', $productionSessionsProduct->production_session_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Production Sessions Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Production Sessions Product'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionSessionsProducts view content">
            <h3><?= h($productionSessionsProduct->Array) ?></h3>
            <table>
                <tr>
                    <th><?= __('Production Session') ?></th>
                    <td><?= $productionSessionsProduct->hasValue('production_session') ? $this->Html->link($productionSessionsProduct->production_session->id, ['controller' => 'ProductionSessions', 'action' => 'view', $productionSessionsProduct->production_session->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Product') ?></th>
                    <td><?= $productionSessionsProduct->hasValue('product') ? $this->Html->link($productionSessionsProduct->product->name, ['controller' => 'Products', 'action' => 'view', $productionSessionsProduct->product->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity') ?></th>
                    <td><?= $productionSessionsProduct->quantity === null ? '' : $this->Number->format($productionSessionsProduct->quantity) ?></td>
                </tr>
                <tr>
                    <th><?= __('Unit Price') ?></th>
                    <td><?= $productionSessionsProduct->unit_price === null ? '' : $this->Number->format($productionSessionsProduct->unit_price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Unit Weight') ?></th>
                    <td><?= $productionSessionsProduct->unit_weight === null ? '' : $this->Number->format($productionSessionsProduct->unit_weight) ?></td>
                </tr>
                <tr>
                    <th><?= __('Total Price') ?></th>
                    <td><?= $productionSessionsProduct->total_price === null ? '' : $this->Number->format($productionSessionsProduct->total_price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Total Weight') ?></th>
                    <td><?= $productionSessionsProduct->total_weight === null ? '' : $this->Number->format($productionSessionsProduct->total_weight) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>