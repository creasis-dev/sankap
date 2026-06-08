<?php /** @var \App\View\AppView $this @var \App\Model\Entity\Agency $agency */ ?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="agencies form content">
            <?= $this->Form->create($agency) ?>
            <div class="dashboard-header">
                <h2><?= __('Initialisation Complète : Agence & Manager') ?></h2>
                <p class="text-muted"><?= __('Créez l\'agence et le compte utilisateur du responsable en une seule étape.') ?></p>
            </div>

            <fieldset>
                <div class="row">
                    <div class="column">
                        <h4 class="heading-border"><?= __('1. Détails de l\'Agence') ?></h4>
                        <?php
                            echo $this->Form->control('name', ['placeholder' => 'ex: SNK Ultra - Yaoundé', 'label' => 'Nom de l\'agence']);
                            echo $this->Form->control('code', ['placeholder' => 'ex: AG-YAO-01']);
                            echo $this->Form->control('city', ['value' => 'Yaoundé']);
                            echo $this->Form->control('address', ['type' => 'textarea', 'rows' => 2]);
                        ?>
                    </div>

                    <div class="column" style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
                        <h4 class="heading-border"><?= __('2. Compte du Manager') ?></h4>
                        <?php
                            echo $this->Form->control('first_name', ['label' => 'Prénom', 'required' => true]);
                            echo $this->Form->control('last_name', ['label' => 'Nom', 'required' => true]);
                            echo $this->Form->control('username', ['label' => 'Nom d\'utilisateur (Login)', 'required' => true]);
                            echo $this->Form->control('email', ['label' => 'Email professionnel', 'required' => true]);
                            echo $this->Form->control('password', ['label' => 'Mot de passe', 'type' => 'password', 'required' => true]);
                            echo $this->Form->control('confirm_password', ['label' => 'Confirmer le mot de passe', 'type' => 'password', 'required' => true]);
                        ?>
                    </div>
                </div>
            </fieldset>

            <div class="form-actions" style="margin-top: 2rem;">
                <?= $this->Form->button(__('Lancer l\'Initialisation'), ['class' => 'button']) ?>
                <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>