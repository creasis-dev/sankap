<div class="row">
    <?= $this->element('Production/sidebar') ?>
    <div class="column column-80">
        <div class="production-sessions form content">
            <?= $this->Form->create($session) ?>
            <fieldset style="border: 1px solid #eee; padding: 20px; border-radius: 8px; background: white;">
                <legend style="font-weight: bold; color: #e67e22; padding: 0 10px;"><i class="fas fa-plus"></i> <?= __('Nouvelle Session de Production') ?></legend>
                
                <div class="row">
                    <div class="column">
                        <?= $this->Form->control('agency_id', [
                            'options' => $agencies, 
                            'label' => __('Agence de Production'),
                            'class' => 'form-control',
                            'empty' => '-- Sélectionner l\'agence --'
                        ]) ?>
                    </div>
                    <div class="column">
                        <?= $this->Form->control('user_id', [
                            'options' => $users, 
                            'label' => __('Responsable de Production (Boulanger)'),
                            'class' => 'form-control'
                        ]) ?>
                    </div>
                </div>

                <div class="row" style="margin-top:20px; padding: 15px; background: #fff9f4; border-radius: 8px;">
                    <div class="column">
                        <?= $this->Form->control('dough_value', [
                            'label' => __('Valeur de la Pâte / Pétrissage (kg)'),
                            'type' => 'number',
                            'step' => '0.01',
                            'placeholder' => '0.00'
                        ]) ?>
                    </div>
                    <div class="column">
                        <?= $this->Form->control('avg_unit_weight', [
                            'label' => __('Poids Unitaire Moyen (g)'),
                            'type' => 'number',
                            'step' => '0.1',
                            'placeholder' => 'ex: 200'
                        ]) ?>
                    </div>
                </div>
            </fieldset>

            <div style="margin-top: 20px; text-align: right;">
                <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
                <?= $this->Form->button(__('Démarrer la production'), ['class' => 'button', 'style' => 'background:#e67e22; border:none;']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>