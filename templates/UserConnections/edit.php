<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UserConnection $userConnection
 * @var string[]|\Cake\Collection\CollectionInterface $users
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 * @var string[]|\Cake\Collection\CollectionInterface $agencies
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $userConnection->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $userConnection->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List User Connections'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="userConnections form content">
            <?= $this->Form->create($userConnection) ?>
            <fieldset>
                <legend><?= __('Edit User Connection') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('user_id', ['options' => $users]);
                    echo $this->Form->control('connexion_time');
                    echo $this->Form->control('logout_time');
                    echo $this->Form->control('session_duration_seconds');
                    echo $this->Form->control('ip_address');
                    echo $this->Form->control('user_agent');
                    echo $this->Form->control('device_id');
                    echo $this->Form->control('connection_type');
                    echo $this->Form->control('session_token');
                    echo $this->Form->control('company_id', ['options' => $companies, 'empty' => true]);
                    echo $this->Form->control('agency_id', ['options' => $agencies, 'empty' => true]);
                    echo $this->Form->control('role_used');
                    echo $this->Form->control('actions_count');
                    echo $this->Form->control('status');
                    echo $this->Form->control('location');
                    echo $this->Form->control('created_at');
                    echo $this->Form->control('updated_at');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
