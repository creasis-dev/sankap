<div class="row">
    <?= $this->element('Production/sidebar') ?>
    
    <div class="column column-80">
        <div class="content">
            <div class="production-card">
                <div class="card-header-orange">
                    <i class="fas fa-play-circle"></i>
                    <div>
                        <h3><?= __('Lancer une fournée') ?></h3>
                        <small><?= __('Session débutée à : ') ?> <strong><?= $session->start_time->format('H:i') ?></strong></small>
                    </div>
                </div>

                <?= $this->Form->create($production, ['class' => 'minimal-form']) ?>
                
                <div class="input-group">
                    <label><?= __('Heure de mise au four') ?></label>
                    <?= $this->Form->control('start_time', [
                        'label' => false,
                        'type' => 'datetime-local',
                        'default' => date('Y-m-d\TH:i'),
                        'min' => $session->start_time->format('Y-m-d\TH:i'), // Limite HTML5
                        'required' => true
                    ]) ?>
                    <small class="hint"><?= __('Par défaut : maintenant') ?></small>
                </div>

                <div class="input-group">
                    <label><?= __('Modèle de recette') ?></label>
                    <?= $this->Form->control('recipe_id', [
                        'options' => $recipes,
                        'empty' => __('--- Production libre (Sans recette) ---'),
                        'label' => false
                    ]) ?>
                </div>

                <div class="form-footer">
                    <?= $this->Html->link(__('Annuler'), ['action' => 'manage', $session->uuid], ['class' => 'btn-back']) ?>
                    <?= $this->Form->button(__('Confirmer le démarrage'), ['class' => 'btn-start']) ?>
                </div>
                
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>

<style>
    .production-card {
        max-width: 500px;
        margin: 40px auto;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .card-header-orange {
        background: linear-gradient(135deg, #e67e22, #d35400);
        color: white;
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .card-header-orange h3 { margin: 0; color: white; font-size: 1.4rem; }
    
    .minimal-form { padding: 30px; }
    .input-group { margin-bottom: 25px; }
    .input-group label { display: block; font-weight: 600; color: #34495e; margin-bottom: 8px; }
    .input-group input, .input-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
    }
    .hint { color: #95a5a6; font-size: 0.8rem; display: block; margin-top: 5px; }
    
    .form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
    }
    .btn-start {
        background: #27ae60;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
    }
    .btn-back { color: #7f8c8d; text-decoration: none; font-weight: 600; }
</style>