<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Till $till
 * @var \App\Model\Entity\Agency $agency
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    
    <div class="column column-80">
        <div class="tills form content">
            <div class="dashboard-header-banner" style="background: #34495e; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h2><i class="fas fa-cash-register"></i> <?= __('Ajouter une nouvelle caisse') ?></h2>
                <p><?= __('Configuration d\'un point d\'encaissement pour l\'agence : ') ?> <strong><?= h($agency->name) ?></strong></p>
            </div>

            <div class="content-section" style="background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #eee;">
                <?= $this->Form->create($till) ?>
                <fieldset>
                    <div class="row">
                        <div class="column">
                            <?= $this->Form->control('name', [
                                'label' => __('Nom de la caisse *'), 
                                'placeholder' => 'Ex: Guichet Principal, Caisse Mobile MTN...',
                                'required' => true
                            ]) ?>
                        </div>
                        <div class="column">
                            <?= $this->Form->control('code', [
                                'label' => __('Code Unique de caisse *'), 
                                'placeholder' => 'Ex: CAISSE_01, TILL_MOMO...',
                                'required' => true
                            ]) ?>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 15px;">
                        <div class="column">
                            <?= $this->Form->control('type', [
                                'label' => __('Type de caisse'),
                                'type' => 'select',
                                'options' => [
                                    'physical' => __('Caisse Physique (Espèces / CFA)'),
                                    'mixed' => __('Caisse complète (Espèces / Mobile)'),
                                    'mobile' => __('Compte Mobile Money (Flotte Téléphone)'),
                                    'virtual' => __('Caisse Virtuelle / Compte Bancaire / Virement')
                                ],
                                'default' => 'mixed'
                            ]) ?>
                        </div>
                        <div class="column" style="display: flex; align-items: center; padding-top: 25px;">
                            <label class="checkbox-container" style="font-weight: bold; color: #d35400;">
                                <?= $this->Form->checkbox('is_main', ['id' => 'is-main']) ?>
                                <i class="fas fa-star"></i> <?= __('Définir comme caisse principale de l\'agence') ?>
                            </label>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 15px;">
                        <div class="column">
                            <?= $this->Form->control('description', [
                                'label' => __('Notes / Description de l\'emplacement ou de l\'usage'),
                                'type' => 'textarea',
                                'rows' => 3,
                                'placeholder' => __('Informations additionnelles sur les opérateurs ou restrictions de cette caisse...')
                            ]) ?>
                        </div>
                    </div>
                </fieldset>

                <div class="form-actions" style="margin-top: 30px; display: flex; justify-content: space-between; border-top: 1px solid #eee; padding-top: 20px;">
                    <?= $this->Html->link(
                        __('<i class="fas fa-arrow-left"></i> Annuler et retourner'), 
                        ['controller' => 'Agencies', 'action' => 'view', $agency->uuid], 
                        ['escape' => false, 'class' => 'button button-clear']
                    ) ?>
                    
                    <?= $this->Form->button(__('<i class="fas fa-save"></i> Enregistrer la Caisse '), ['escapeTitle' => false, 'class' => 'button']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>

<style>
    .checkbox-container input { margin-right: 8px; transform: scale(1.2); cursor: pointer; }
    .form-actions .button-clear { color: #7f8c8d; }
    .form-actions .button-clear:hover { color: #c0392b; }
</style>