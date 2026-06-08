<?php
/** @var \App\View\AppView $this @var \App\Model\Entity\ProductionShift $productionShift */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="production-shifts form content">
            
            <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2><i class="fas fa-edit text-primary"></i> <?= __('Modifier le Shift') ?></h2>
                <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
            </div>

            <div style="background: #e3f2fd; color: #0d47a1; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #bbdefb; font-size: 0.9rem;">
                <i class="fas fa-info-circle"></i> 
                <?= __('Vous modifiez le shift de l\'agence : ') ?> <strong><?= h($productionShift->agency->name) ?></strong>.
            </div>

            <div class="form-container" style="background: #fff; padding: 30px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <?= $this->Form->create($productionShift) ?>
                
                <div class="row">
                    <div class="column column-50">
                        <fieldset style="border: none; padding: 0;">
                            <legend style="font-weight: bold; margin-bottom: 15px; color: #555;"><?= __('Identification') ?></legend>
                            <?= $this->Form->control('name', [
                                'label' => 'Nom du Shift',
                                'style' => 'font-weight: bold;'
                            ]) ?>
                            
                            <?= $this->Form->control('agency_id', [
                                'options' => $agencies,
                                'label' => 'Déplacer vers une autre agence ?',
                                'class' => 'form-select'
                            ]) ?>
                        </fieldset>
                    </div>

                    <div class="column column-50">
                        <fieldset style="border: none; padding: 0;">
                            <legend style="font-weight: bold; margin-bottom: 15px; color: #555;"><?= __('Horaires de rotation') ?></legend>
                            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #eee;">
                                <div class="row">
                                    <div class="column">
                                        <?= $this->Form->control('start_hour', [
                                            'type' => 'time',
                                            'label' => '<i class="far fa-clock text-success"></i> Heure de début',
                                            'escape' => false
                                        ]) ?>
                                    </div>
                                    <div class="column">
                                        <?= $this->Form->control('end_hour', [
                                            'type' => 'time',
                                            'label' => '<i class="far fa-clock text-danger"></i> Heure de fin',
                                            'escape' => false
                                        ]) ?>
                                    </div>
                                </div>
                                <small style="color: #666; display: block; margin-top: 10px;">
                                    <i class="fas fa-history"></i> <?= __('Note: Si l\'heure de fin est inférieure à l\'heure de début, le shift est considéré "à cheval" sur deux jours.') ?>
                                </small>
                            </div>
                        </fieldset>
                    </div>
                </div>

                <div class="form-footer" style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                    <div class="text-muted small">
                         <i class="fas fa-fingerprint"></i> 
                    </div>
                    <?= $this->Form->button(__('Mettre à jour le shift'), ['class' => 'button']) ?>
                </div>
                
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>