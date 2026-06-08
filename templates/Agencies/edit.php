<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Agency $agency
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 * @var string[]|\Cake\Collection\CollectionInterface $managers
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="agencies form content">
            <?= $this->Form->create($agency) ?>
            
            <div class="dashboard-header-banner" style="background: #2c3e50; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h2 style="margin: 0; color: white;"><?= __('Modifier l\'Agence') ?></h2>
                        <p style="margin: 0; opacity: 0.8;"><?= h($agency->name) ?> (<?= h($agency->code) ?>)</p>
                    </div>
                    <div>
                        <?= $this->Html->link(__('Retour au Dashboard'), ['action' => 'view', $agency->uuid], ['class' => 'button button-outline', 'style' => 'color: white; border-color: white;']) ?>
                    </div>
                </div>
            </div>

            <fieldset>
                <div class="row">
                    <div class="column">
                        <h4 class="heading-border"><i class="fas fa-info-circle"></i> <?= __('Informations Générales') ?></h4>
                        <?php
                            echo $this->Form->control('name', ['label' => 'Nom de l\'agence']);
                            echo $this->Form->control('code', ['label' => 'Code Interne']);
                            echo $this->Form->control('status', [
                                'options' => ['active' => 'Active', 'inactive' => 'Inactive'],
                                'label' => 'Statut de l\'agence'
                            ]);
                        ?>
                    </div>

                    <div class="column">
                        <h4 class="heading-border"><i class="fas fa-map-marker-alt"></i> <?= __('Contact & Localisation') ?></h4>
                        <?php
                            echo $this->Form->control('phone', ['label' => 'Téléphone']);
                            echo $this->Form->control('email', ['label' => 'Email de contact']);
                            echo $this->Form->control('city', ['label' => 'Ville']);
                            echo $this->Form->control('address', ['label' => 'Adresse physique', 'rows' => 3]);
                        ?>
                    </div>
                </div>

                <div class="row" style="margin-top: 20px;">
                    <div class="column column-50">
                        <h4 class="heading-border"><i class="fas fa-user-tie"></i> <?= __('Responsable (Manager)') ?></h4>
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #eee;">
                            <?php
                                echo $this->Form->control('manager_id', [
                                    'options' => $managers,
                                    'empty' => '-- Aucun manager assigné --',
                                    'label' => 'Sélectionner le manager'
                                ]);
                            ?>
                            <p style="font-size: 0.85rem; color: #666; margin-top: 10px; line-height: 1.4;">
                                <i class="fas fa-lightbulb"></i> Note : Changer le manager ici mettra à jour les informations de contact du responsable sur les rapports.
                            </p>
                        </div>
                    </div>
                    
                    <div class="column column-50">
                        <h4 class="heading-border"><i class="fas fa-coins"></i> <?= __('Paramètres Financiers') ?></h4>
                        <?php
                            echo $this->Form->control('currency', ['label' => 'Symbole Monétaire (ex: FCFA)']);
                            echo $this->Form->control('working_capital', ['label' => 'Fonds de roulement initial', 'type' => 'number']);
                        ?>
                    </div>
                </div>
            </fieldset>

            <div class="form-actions" style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; display: flex; gap: 10px;">
                <?= $this->Form->button(__('Enregistrer les modifications'), ['class' => 'button']) ?>
                <?= $this->Html->link(__('Annuler'), ['action' => 'view', $agency->uuid], ['class' => 'button button-outline']) ?>
                
                <div style="margin-left: auto;">
                    <?= $this->Form->postLink(
                        __('Supprimer l\'agence'),
                        ['action' => 'delete', $agency->id],
                        ['confirm' => __('Êtes-vous sûr de vouloir supprimer l\'agence {0} ?', $agency->name), 'class' => 'button button-danger', 'style' => 'background-color: #e74c3c; border-color: #e74c3c;']
                    ) ?>
                </div>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
    .heading-border { 
        border-bottom: 2px solid #3498db; 
        padding-bottom: 8px; 
        margin-bottom: 15px; 
        color: #2c3e50; 
        font-size: 1rem; 
        text-transform: uppercase; 
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .form-actions .button { margin-bottom: 0; }
    .agencies.form.content { 
        background: #fff; 
        padding: 30px; 
        border-radius: 8px; 
        box-shadow: 0 2px 10px rgba(0,0,0,0.05); 
    }
</style>