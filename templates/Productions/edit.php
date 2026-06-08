<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Production $production
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 * @var string[]|\Cake\Collection\CollectionInterface $agencies
 * @var string[]|\Cake\Collection\CollectionInterface $users
 * @var string[]|\Cake\Collection\CollectionInterface $productionSessions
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
                ['action' => 'delete', $production->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $production->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Productions'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productions form content">
            <?= $this->Form->create($production) ?>
            <fieldset>
                <legend><?= __('Edit Production') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('company_id', ['options' => $companies]);
                    echo $this->Form->control('agency_id', ['options' => $agencies]);
                    echo $this->Form->control('user_id', ['options' => $users]);
                    echo $this->Form->control('production_session_id', ['options' => $productionSessions]);
                    echo $this->Form->control('recipe_id');
                    echo $this->Form->control('start_time');
                    echo $this->Form->control('end_time');
                    echo $this->Form->control('is_standard');
                    echo $this->Form->control('note');
                    echo $this->Form->control('status');
                    echo $this->Form->control('dough_value');
                    echo $this->Form->control('avg_unit_weight');
                    echo $this->Form->control('avg_unit_price');
                    echo $this->Form->control('avg_weight_per_bag');
                    echo $this->Form->control('avg_price_per_bag');
                    echo $this->Form->control('avg_produced_qty');
                    echo $this->Form->control('deleted_at');
                    echo $this->Form->control('created_by');
                    echo $this->Form->control('modified_by');
                    echo $this->Form->control('deleted_by');
                    echo $this->Form->control('ingredients._ids', ['options' => $ingredients]);
                    echo $this->Form->control('products._ids', ['options' => $products]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
