<?php
/** @var \App\View\AppView $this @var \App\Model\Entity\User $user */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="users form content">
            <?= $this->Form->create($user) ?>
            <div class="dashboard-header-banner" style="background: #2c3e50; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h2 style="margin: 0; color: white;"><?= __('Modifier le profil : {0}', $user->first_name) ?></h2>
            </div>

            <fieldset>
                <div class="row">
                    <div class="column">
                        <h4 class="heading-border">Identité</h4>
                        <?php
                            echo $this->Form->control('first_name', ['label' => 'Prénom']);
                            echo $this->Form->control('last_name', ['label' => 'Nom']);
                            echo $this->Form->control('email', ['label' => 'Email Professionnel']);
                        ?>
                    </div>
                    <div class="column">
                        <h4 class="heading-border">Accès & Rôle</h4>
                        <?php
                            echo $this->Form->control('role', [
                                'options' => ['admin' => 'Administrateur', 'manager' => 'Manager', 'vendeur' => 'Vendeur', 'comptable' => 'Comptable'],
                                'label' => 'Rôle Système'
                            ]);
                            echo $this->Form->control('status', [
                                'options' => ['active' => 'Actif', 'inactive' => 'Inactif'],
                                'label' => 'Statut du compte'
                            ]);
                        ?>
                    </div>
                </div>

                <div class="row" style="margin-top: 20px;">
                    <div class="column column-50">
                        <div style="background: #fdfaf4; border: 1px solid #f39c12; padding: 20px; border-radius: 8px;">
                            <h4 style="color: #e67e22; margin-top: 0;"><i class="fas fa-exchange-alt"></i> Affectation du lieu de travail</h4>
                            <?php
                                echo $this->Form->control('agency_id', [
                                    'options' => $agencies,
                                    'empty' => '-- TRAVAILLE AU SIÈGE --',
                                    'label' => 'Sélectionner l\'agence (laisser vide pour le siège)'
                                ]);
                            ?>
                            <p style="font-size: 0.8rem; color: #666;">
                                <i class="fas fa-info-circle"></i> Un utilisateur sans agence est considéré comme faisant partie du personnel administratif du siège.
                            </p>
                        </div>
                    </div>
                    
                    <div class="column column-50">
                        <h4 class="heading-border">Sécurité</h4>
                        <?php
                            echo $this->Form->control('password', [
                                'label' => 'Nouveau mot de passe (laisser vide pour ne pas changer)',
                                'value' => '',
                                'required' => false
                            ]);
                        ?>
                    </div>
                </div>
            </fieldset>

            <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
                <?= $this->Form->button(__('Enregistrer les modifications'), ['class' => 'button']) ?>
                <?= $this->Html->link(__('Annuler'), ['action' => 'view', $user->uuid], ['class' => 'button button-outline']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
    .heading-border { border-bottom: 2px solid #3498db; padding-bottom: 5px; margin-bottom: 15px; }
    .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; }
    .badge-success { background: #d4edda; color: #155724; }
    .badge-danger { background: #f8d7da; color: #721c24; }
</style>