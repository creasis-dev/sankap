<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UserCompany $userCompany
 * @var \Cake\Collection\CollectionInterface|string[] $users
 * @var \Cake\Collection\CollectionInterface|string[] $companies
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List User Companies'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="userCompanies form content">
            <?= $this->Form->create($userCompany) ?>
            <fieldset>
                <legend><?= __('Add User Company') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('user_id', ['options' => $users]);
                    echo $this->Form->control('company_id', ['options' => $companies]);
                    echo $this->Form->control('assigned_at');
                    echo $this->Form->control('assigned_by');
                    echo $this->Form->control('role_in_company');
                    echo $this->Form->control('status');
                    echo $this->Form->control('deleted_at');
                    echo $this->Form->control('created_by');
                    echo $this->Form->control('modified_by');
                    echo $this->Form->control('deleted_by');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
