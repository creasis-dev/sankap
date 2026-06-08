<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionSession $productionSession
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 * @var string[]|\Cake\Collection\CollectionInterface $agencies
 * @var string[]|\Cake\Collection\CollectionInterface $users
 * @var string[]|\Cake\Collection\CollectionInterface $ingredients
 * @var string[]|\Cake\Collection\CollectionInterface $products
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $productionSession->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $productionSession->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Production Sessions'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productionSessions form content">
            <?= $this->Form->create($productionSession) ?>
            <fieldset>
                <legend><?= __('Edit Production Session') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('company_id', ['options' => $companies]);
                    echo $this->Form->control('agency_id', ['options' => $agencies]);
                    echo $this->Form->control('user_id', ['options' => $users]);
                    echo $this->Form->control('open_by');
                    echo $this->Form->control('close_by');
                    echo $this->Form->control('start_time');
                    echo $this->Form->control('end_time');
                    echo $this->Form->control('dough_value');
                    echo $this->Form->control('avg_unit_weight');
                    echo $this->Form->control('avg_unit_price');
                    echo $this->Form->control('avg_weight_per_bag');
                    echo $this->Form->control('avg_price_per_bag');
                    echo $this->Form->control('avg_produced_qty');
                    echo $this->Form->control('status');
                    echo $this->Form->control('ingredients._ids', ['options' => $ingredients]);
                    echo $this->Form->control('products._ids', ['options' => $products]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
