<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var \Cake\Collection\CollectionInterface|string[] $companies
 * @var \Cake\Collection\CollectionInterface|string[] $agencies
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Users'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="users form content">
            <?= $this->Form->create($user) ?>
            <fieldset>
                <legend><?= __('Add User') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('first_name');
                    echo $this->Form->control('last_name');
                    echo $this->Form->control('username');
                    echo $this->Form->control('email');
                    echo $this->Form->control('email_verified');
                    echo $this->Form->control('password');
                    echo $this->Form->control('role');
                    echo $this->Form->control('company_id', ['options' => $companies, 'empty' => true]);
                    echo $this->Form->control('agency_id', ['options' => $agencies, 'empty' => true]);
                    echo $this->Form->control('till_id');
                    echo $this->Form->control('current_agency_id');
                    echo $this->Form->control('current_company_id');
                    echo $this->Form->control('agencies_assigned');
                    echo $this->Form->control('companies_assigned');
                    echo $this->Form->control('roles_assigned');
                    echo $this->Form->control('last_login');
                    echo $this->Form->control('last_logout');
                    echo $this->Form->control('active_connections');
                    echo $this->Form->control('connection_status');
                    echo $this->Form->control('last_url_before_logout');
                    echo $this->Form->control('last_action');
                    echo $this->Form->control('session_token');
                    echo $this->Form->control('session_expiration');
                    echo $this->Form->control('created_by');
                    echo $this->Form->control('modified_by');
                    echo $this->Form->control('deleted_at');
                    echo $this->Form->control('deleted_by');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
