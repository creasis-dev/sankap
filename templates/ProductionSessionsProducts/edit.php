<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionSessionsProduct $productionSessionsProduct
 * @var string[]|\Cake\Collection\CollectionInterface $productionSessions
 * @var string[]|\Cake\Collection\CollectionInterface $products
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $productionSessionsProduct->production_session_id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $productionSessionsProduct->production_session_id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Production Sessions Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionSessionsProducts form content">
            <?= $this->Form->create($productionSessionsProduct) ?>
            <fieldset>
                <legend><?= __('Edit Production Sessions Product') ?></legend>
                <?php
                    echo $this->Form->control('quantity');
                    echo $this->Form->control('unit_price');
                    echo $this->Form->control('unit_weight');
                    echo $this->Form->control('total_price');
                    echo $this->Form->control('total_weight');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
