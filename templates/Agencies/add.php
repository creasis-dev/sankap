<?php /** @var \App\View\AppView $this @var \App\Model\Entity\Agency $agency */ ?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="agencies form content">
            <?= $this->Form->create($agency) ?>
            <div class="dashboard-header">
                <h2><?= __('Ajouter une Agence (Structure)') ?></h2>
                <p class="text-muted"><?= __('Enregistrez une nouvelle localisation. Vous pourrez assigner un manager plus tard.') ?></p>
            </div>

            <fieldset>
                <div class="row">
                    <div class="column">
                        <?php
                            echo $this->Form->control('name', ['label' => __('Nom de l\'agence')]);
                            echo $this->Form->control('code');
                            echo $this->Form->control('phone', ['label' => __('Numéro de téléphone')]);
                        ?>
                    </div>
                    <div class="column">
                        <?php
                            echo $this->Form->control('city', ['label' => __('Ville')]);
                            echo $this->Form->control('address', ['label' => __('Adresse')]);
                            echo $this->Form->control('status', [
                                'options' => ['active' => __('Actif'), 'inactive' =>  __('Désactivé')],
                                'default' => 'active'
                            ]);
                        ?>
                    </div>
                </div>
            </fieldset>

            <div class="form-actions">
                <?= $this->Form->button(__('Enregistrer l\'Agence'), ['class' => 'button']) ?>
                <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>