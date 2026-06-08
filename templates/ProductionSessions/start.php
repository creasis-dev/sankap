<div class="row">
    <?= $this->element('Production/sidebar') ?>
    
    <div class="column column-80">
        <div class="card" style="padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            <h3 style="color: #d35400;"><i class="fas fa-clock"></i> <?= __('Démarrer la Session') ?></h3>
            <hr>
            <?= $this->Form->create($session) ?>
                <?php 
                    echo $this->Form->control('production_shift_id', [
                        'options' => $shifts,
                        'label' => __('Sélectionner le Shift de travail'),
                        'class' => 'custom-select',
                        'empty' => __('Choisir un shift...')
                    ]); 
                    
                    echo $this->Form->control('start_time', [
                        'label' => __('Confirmer la Date/Heure de début'),
                        'default' => new \Cake\I18n\DateTime(),
                        'type' => 'datetime'
                    ]);
                    
                    echo $this->Form->control('bag_weight_standard', [
                        'label' => __('Poids standard du sac de farine en kg'),
                    ]);
                ?>
                <div style="margin-top: 20px;">
                    <?= $this->Form->button(__('Ouvrir l\'Atelier'), [
                        'class' => 'button', 
                        'style' => 'width:100%; background: linear-gradient(135deg, #e67e22, #d35400); border:none;'
                    ]) ?>
                </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>  