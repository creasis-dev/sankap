<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Till $till
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    
    <div class="column column-80">
        <div class="tills form content">
            
            <div class="breadcrumb" style="margin-bottom: 15px;">
                <?= $this->Html->link(
                    sprintf('<i class="fas fa-arrow-left"></i> Annuler et revenir à la caisse : %s', h($till->name)), 
                    ['action' => 'view', $till->uuid], 
                    ['escape' => false, 'class' => 'back-link']
                ) ?>
            </div>

            <div class="dashboard-header-banner" style="background: #34495e; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h2><i class="fas fa-sliders-h"></i> <?= __('Configuration de la caisse') ?></h2>
                <p><?= __('Agence : ') ?> <strong><?= h($till->agency->name) ?></strong> | Solde actuel : <strong><?= $this->Number->format($till->current_balance) ?> FCFA</strong></p>
            </div>

            <div class="content-section" style="background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #eee;">
                <?= $this->Form->create($till) ?>
                <fieldset>
                    <div class="row">
                        <div class="column">
                            <?= $this->Form->control('name', [
                                'label' => __('Nom de la caisse *'),
                                'required' => true
                            ]) ?>
                        </div>
                        <div class="column">
                            <?= $this->Form->control('code', [
                                'label' => __('Code Unique (Non modifiable)'),
                                'disabled' => true,
                                'style' => 'background-color: #f8f9fa; cursor: not-allowed; font-family: monospace;'
                            ]) ?>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 15px;">
                        <div class="column">
                            <?= $this->Form->control('type', [
                                'label' => __('Type de flux / Support'),
                                'type' => 'select',
                                'options' => [
                                    'physical' => __('Caisse Physique (Espèces / CFA)'),
                                    'mixed' => __('Caisse complète (Espèces / Mobile)'),
                                    'mobile' => __('Compte Mobile Money (Flotte Téléphone)'),
                                    'virtual' => __('Caisse Virtuelle / Compte Bancaire / Virement')
                                ]
                            ]) ?>
                        </div>
                        <div class="column">
                            <?= $this->Form->control('status', [
                                'label' => __('Statut opérationnel'),
                                'type' => 'select',
                                'options' => [
                                    1 => __('Autoriser les mouvements (Active)'),
                                    0 => __('Bloquer temporairement la caisse (Inactive)')
                                ]
                            ]) ?>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 15px;">
                        <div class="column" style="display: flex; align-items: center; padding-top: 15px;">
                            <label class="checkbox-container" style="font-weight: bold; color: #d35400;">
                                <?= $this->Form->checkbox('is_main', ['id' => 'is-main', 'checked' => ($till->is_main == 1)]) ?>
                                <i class="fas fa-star"></i> <?= __('Définir comme caisse principale de l\'agence') ?>
                            </label>
                            <?php if ($till->is_main): ?>
                                <p style="font-size: 0.8rem; color: #7f8c8d; margin-left: 25px; margin-top:0;"><i class="fas fa-info-circle"></i> Cette caisse reçoit actuellement tous les transferts internes.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 20px;">
                        <div class="column">
                            <?= $this->Form->control('description', [
                                'label' => __('Instructions ou Notes à l\'attention des opérateurs'),
                                'type' => 'textarea',
                                'rows' => 3
                            ]) ?>
                        </div>
                    </div>
                </fieldset>

                <div class="form-actions" style="margin-top: 30px; display: flex; justify-content: space-between; border-top: 1px solid #eee; padding-top: 20px;">
                    <?= $this->Html->link(
                        __('Annuler'), 
                        ['action' => 'view', $till->uuid], 
                        ['class' => 'button button-clear', 'style' => 'color: #7f8c8d;']
                    ) ?>
                    
                    <?= $this->Form->button(__('Mettre à jour les configurations <i class="fas fa-check"></i>'), ['escapeTitle' => false, 'class' => 'button button-edit-save']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>

<style>
    .back-link { color: #555; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
    .back-link:hover { color: #34495e; }
    .checkbox-container input { margin-right: 8px; transform: scale(1.2); cursor: pointer; }
    .button-edit-save { background-color: #2c3e50; border-color: #2c3e50; }
    .button-edit-save:hover { background-color: #1a252f; border-color: #1a252f; }
</style>