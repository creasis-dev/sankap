<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="ingredients form content" style="padding: 20px;">
            
            <div class="card" style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden;">
                <div style="background: #3498db; padding: 20px; color: white;">
                    <h3 style="margin:0; color: white;"><i class="fas fa-edit"></i> <?= __('Modifier l\'ingrédient') ?></h3>
                    <small style="color: rgba(255,255,255,0.8)"><?= h($ingredient->name) ?></small>
                </div>

                <div style="padding: 30px;">
                    <?= $this->Form->create($ingredient) ?>
                    
                    <div class="row">
                        <div class="column column-50">
                            <?= $this->Form->control('name', ['label' => __('Nom de l\'ingrédient')]) ?>
                        </div>
                        <div class="column column-25">
                            <?= $this->Form->control('packaging', [
                                'label' => __('Conditionnement'),
                                'type' => 'number',
                                'step' => '0.01'
                            ]) ?>
                        </div>
                        <div class="column column-25">
                            <?= $this->Form->control('unit', [
                                'label' => __('Unité'),
                                'type' => 'select',
                                'options' => ['kg' => 'Kilogramme (kg)', 'L' => 'Litre (L)', 'U' => 'Unité (U)', 'g' => 'Gramme (g)']
                            ]) ?>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 15px;">
                        <div class="column">
                            <?= $this->Form->control('note', [
                                'label' => __('Description / Note interne'),
                                'rows' => 2
                            ]); ?>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 15px;">
                        <div class="column column-50">
                            <div style="background: #f9f9f9; padding: 15px; border-radius: 8px; height: 100%;">
                                <?= $this->Form->control('is_mandatory', [
                                    'label' => __(' Ingrédient obligatoire'),
                                    'type' => 'checkbox'
                                ]); ?>
                            </div>
                        </div>
                        <div class="column column-50">
                            <div style="background: #f9f9f9; padding: 15px; border-radius: 8px;">
                                <?= $this->Form->control('status', [
                                    'label' => __('Statut'),
                                    'options' => ['active' => 'Actif', 'inactive' => 'Inactif']
                                ]); ?>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 30px;">
                        <h4 style="color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 8px;">
                            <i class="fas fa-store-alt"></i> <?= __('Agences utilisatrices') ?>
                        </h4>
                        <p class="text-muted" style="font-size: 0.85rem;"><?= __('Cochez ou décochez les agences pour mettre à jour les affectations.') ?></p>
                        
                        <div class="agencies-selection-grid">
                            <?= $this->Form->control('agencies._ids', [
                                'type' => 'select',
                                'multiple' => 'checkbox',
                                'options' => $agencies,
                                'label' => false,
                                'templates' => [
                                    'checkboxWrapper' => '<div class="agency-item">{{label}}</div>',
                                ]
                            ]); ?>
                        </div>
                    </div>

                    <div style="margin-top: 40px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #eee; padding-top: 20px;">
                        <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
                        <?= $this->Form->button(__('Enregistrer les modifications'), ['class' => 'button', 'style' => 'background: #3498db; border: none;']) ?>
                    </div>
                    
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .agencies-selection-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 10px;
        margin-top: 15px;
    }
    .agency-item {
        background: white;
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 6px;
        transition: 0.2s;
    }
    .agency-item:hover { border-color: #3498db; background: #ebf5fb; }
    .agency-item label { cursor: pointer; font-weight: normal; margin-left: 8px; color: #34495e; }
    input[type="checkbox"] { cursor: pointer; accent-color: #3498db; }
</style>