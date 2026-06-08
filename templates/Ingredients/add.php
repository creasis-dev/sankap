<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Ingredient $ingredient
 * @var \Cake\Collection\CollectionInterface|string[] $agencies
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="ingredients form content" style="padding: 20px;">
            
            <div class="card" style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden;">
                <div style="background: #16a085; padding: 20px; color: white;">
                    <h3 style="margin:0; color: white;"><i class="fas fa-plus-circle"></i> <?= __('Nouvel Ingrédient') ?></h3>
                </div>

                <div style="padding: 30px;">
                    <?= $this->Form->create($ingredient) ?>
                    
                    <div class="row">
                        <div class="column column-50">
                            <?= $this->Form->control('name', [
                                'label' => __('Nom de l\'ingrédient'),
                                'placeholder' => __('Ex: Farine de blé T55'),
                                'class' => 'form-control'
                            ]) ?>
                        </div>
                        <div class="column column-25">
                            <?= $this->Form->control('packaging', [
                                'label' => __('Conditionnement'),
                                'type' => 'number',
                                'step' => '0.01',
                                'placeholder' => '25.00'
                            ]) ?>
                        </div>
                        <div class="column column-25">
                            <?= $this->Form->control('unit', [
                                'label' => __('Unité'),
                                'type' => 'select',
                                'options' => ['kg' => 'Kilogramme (kg)', 'L' => 'Litre (L)', 'U' => 'Unité (U)', 'g' => 'Gramme (g)'],
                                'empty' => __('Choisir...')
                            ]) ?>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 15px;">
                        <div class="column">
                            <?= $this->Form->control('note', [
                                'label' => __('Description / Note interne (facultatif)'),
                                'rows' => 2,
                                'placeholder' => __('Précisions sur la qualité ou l\'usage...')
                            ]); ?>
                        </div>
                    </div>

                    <div style="margin-top: 15px; background: #f9f9f9; padding: 15px; border-radius: 8px;">
                        <?= $this->Form->control('is_mandatory', [
                            'label' => __(' Ingrédient obligatoire (apparaît par défaut dans les nouvelles productions)'),
                            'type' => 'checkbox',
                            'checked' => true
                        ]); ?>
                    </div>

                    <div style="margin-top: 30px;">
                        <h4 style="color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 8px;">
                            <i class="fas fa-store-alt"></i> <?= __('Agences utilisatrices') ?>
                        </h4>
                        <p class="text-muted" style="font-size: 0.85rem;"><?= __('Cochez les agences qui utilisent cet ingrédient.') ?></p>
                        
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
                        <?= $this->Form->button(__('Enregistrer l\'ingrédient'), ['class' => 'button', 'style' => 'background: #16a085; border: none;']) ?>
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
    .agency-item:hover { border-color: #16a085; background: #f0f9f7; }
    .agency-item label { cursor: pointer; font-weight: normal; margin-left: 8px; }
</style>