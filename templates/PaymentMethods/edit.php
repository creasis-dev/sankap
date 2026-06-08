<?php
/** @var \App\View\AppView $this @var \App\Model\Entity\PaymentMethod $paymentMethod */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="payment-methods form content">
            <div class="dashboard-header">
                <h2><i class="fas fa-plus-circle"></i> <?= __('Modification du mode {0}', $paymentMethod->name) ?></h2>
                <?= $this->Html->link(__('Retour'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
            </div>

            <div class="form-container" style="background: #fff; padding: 30px; border: 1px solid #ddd; border-radius: 8px; margin-top: 20px;">
                <?= $this->Form->create($paymentMethod) ?>
                <fieldset style="border: none; padding: 0;">
                    
                    <div class="row">
                        <div class="column">
                            <?php echo $this->Form->control('name', [
                                'label' => 'Nom de la méthode (ex: Orange Money, Cash Agence)',
                                'placeholder' => 'Saisissez le nom visible par les caissiers...',
                                'required' => true
                            ]); ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="column">
                            <?php echo $this->Form->control('note', [
                                'label' => 'Instructions / Note',
                                'placeholder' => 'Ex: Demander le reçu client avant validation...',
                                'type' => 'textarea',
                                'rows' => 3
                            ]); ?>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 20px;">
                        <div class="column">
                            <div class="toggle-group" style="background: #f9f9f9; padding: 15px; border-radius: 4px; border: 1px dashed #ccc;">
                                <label style="display: flex; align-items: center; cursor: pointer;">
                                    <?= $this->Form->checkbox('requires_reference', ['style' => 'margin-bottom:0; width: 20px; height: 20px;']) ?>
                                    <span style="margin-left: 10px; font-weight: bold;">
                                        <i class="fas fa-fingerprint text-warning"></i> <?= __('Exiger une référence de transaction') ?>
                                    </span>
                                </label>
                                <p style="font-size: 0.8rem; color: #666; margin: 10px 0 0 30px;">
                                    <?= __('Cochez cette case pour les paiements digitaux afin de forcer le caissier à saisir un ID de transaction.') ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 20px;">
                        <div class="column">
                            <label style="display: flex; align-items: center;">
                                <?= $this->Form->checkbox('status', ['checked' => true, 'style' => 'margin-bottom:0;']) ?>
                                <span style="margin-left: 10px;"><?= __('Activer immédiatement ce mode') ?></span>
                            </label>
                        </div>
                    </div>

                </fieldset>
                
                <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
                    <?= $this->Form->button(__('Enregistrer les modifications'), ['class' => 'button']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>