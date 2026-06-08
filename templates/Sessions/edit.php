<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Session $session
 * @var string[]|\Cake\Collection\CollectionInterface $users
 * @var string[]|\Cake\Collection\CollectionInterface $agencies
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $session->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $session->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Sessions'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="sessions form content">
            <?= $this->Form->create($session) ?>
            <fieldset>
                <legend><?= __('Edit Session') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('user_id', ['options' => $users]);
                    echo $this->Form->control('agency_id', ['options' => $agencies]);
                    echo $this->Form->control('company_id', ['options' => $companies]);
                    echo $this->Form->control('opening_date', ['empty' => true]);
                    echo $this->Form->control('open_by');
                    echo $this->Form->control('closing_date', ['empty' => true]);
                    echo $this->Form->control('close_by');
                    echo $this->Form->control('opening_balance');
                    echo $this->Form->control('expected_balance');
                    echo $this->Form->control('closing_balance');
                    echo $this->Form->control('status');
                    echo $this->Form->control('deleted_at', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
