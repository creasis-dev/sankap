<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="production-shifts form content">
            <div class="dashboard-header" style="margin-bottom: 20px;">
                <h2><i class="fas fa-layer-group"></i> <?= __('Déployer des Shifts sur les Agences') ?></h2>
            </div>

            <div class="form-container" style="background: #fff; padding: 30px; border: 1px solid #ddd; border-radius: 8px;">
                <?= $this->Form->create($productionShift) ?>
                
                <div class="row">
                    <div class="column column-40">
                        <fieldset style="border: none; padding: 0;">
                            <legend style="font-weight: bold; color: #34495e; margin-bottom: 15px;"><?= __('Détails du Shift') ?></legend>
                            <?= $this->Form->control('name', ['label' => 'Nom de l\'équipe', 'placeholder' => 'Ex: Shift du Matin']) ?>
                            <div class="row">
                                <div class="column"><?= $this->Form->control('start_hour', ['type' => 'time', 'label' => 'Début']) ?></div>
                                <div class="column"><?= $this->Form->control('end_hour', ['type' => 'time', 'label' => 'Fin']) ?></div>
                            </div>
                        </fieldset>
                    </div>

                    <div class="column column-60">
                        <fieldset style="border: none; padding: 0;">
                            <legend style="font-weight: bold; color: #34495e; margin-bottom: 15px;"><?= __('Sélectionner les Agences cibles') ?></legend>
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; border: 1px solid #eee; max-height: 250px; overflow-y: auto;">
                                <?= $this->Form->control('agency_ids', [
                                    'type' => 'select',
                                    'multiple' => 'checkbox',
                                    'options' => $agencies,
                                    'label' => false,
                                    'required' => false
                                ]) ?>
                            </div>
                            <small class="text-muted" style="display: block; margin-top: 10px;">
                                <i class="fas fa-info-circle"></i> <?= __('Ce shift sera créé individuellement pour chaque agence cochée.') ?>
                            </small>
                        </fieldset>
                    </div>
                </div>

                <div style="margin-top: 30px; text-align: right; border-top: 1px solid #eee; padding-top: 20px;">
                    <?= $this->Form->button(__('Déployer le Shift'), ['class' => 'button']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>