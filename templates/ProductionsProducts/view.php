<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionsProduct $productionsProduct
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Productions Product'), ['action' => 'edit', $productionsProduct->production_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Productions Product'), ['action' => 'delete', $productionsProduct->production_id], ['confirm' => __('Are you sure you want to delete # {0}?', $productionsProduct->production_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Productions Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Productions Product'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionsProducts view content">
            <h3><?= h($productionsProduct->Array) ?></h3>
            <table>
                <tr>
                    <th><?= __('Production') ?></th>
                    <td><?= $productionsProduct->hasValue('production') ? $this->Html->link($productionsProduct->production->id, ['controller' => 'Productions', 'action' => 'view', $productionsProduct->production->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Product') ?></th>
                    <td><?= $productionsProduct->hasValue('product') ? $this->Html->link($productionsProduct->product->name, ['controller' => 'Products', 'action' => 'view', $productionsProduct->product->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity') ?></th>
                    <td><?= $productionsProduct->quantity === null ? '' : $this->Number->format($productionsProduct->quantity) ?></td>
                </tr>
                <tr>
                    <th><?= __('Unit Price') ?></th>
                    <td><?= $productionsProduct->unit_price === null ? '' : $this->Number->format($productionsProduct->unit_price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Unit Weight') ?></th>
                    <td><?= $productionsProduct->unit_weight === null ? '' : $this->Number->format($productionsProduct->unit_weight) ?></td>
                </tr>
                <tr>
                    <th><?= __('Total Price') ?></th>
                    <td><?= $productionsProduct->total_price === null ? '' : $this->Number->format($productionsProduct->total_price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Total Weight') ?></th>
                    <td><?= $productionsProduct->total_weight === null ? '' : $this->Number->format($productionsProduct->total_weight) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>