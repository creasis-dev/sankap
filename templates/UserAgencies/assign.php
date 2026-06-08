<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UserAgency $userAgency
 * @var \Cake\Collection\CollectionInterface|string[] $users
 * @var \Cake\Collection\CollectionInterface|string[] $agencies
 * @var \Cake\Collection\CollectionInterface|string[] $companies
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="userAgencies form content">
            <?= $this->Form->create($userAgency) ?>
            <fieldset>
                <legend><?= __('Veuillez choisir l\'agence dans laquelle assigner cet utilisateur') ?></legend>
                <?php
                    echo $this->Form->control('agency_id', ['options' => $agencies]);
                    echo $this->Form->control('role_in_agency', [
                                        'options' => [
                                            'manager' => __('Chef d\'agence')
                                        ]
                                    ]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
