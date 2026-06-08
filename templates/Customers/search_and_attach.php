<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="customers index content">
            
            <div class="dashboard-header" style="margin-bottom: 30px;">
                <h2><i class="fas fa-search-plus"></i> <?= __('Rattacher un client existant') ?></h2>
                <p class="text-muted"><?= __('Recherchez un client déjà enregistré dans le réseau pour l\'ajouter à votre agence.') ?></p>
            </div>

            <div class="card" style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 30px; border: 1px solid #dee2e6;">
                <?= $this->Form->create(null, ['type' => 'get', 'class' => 'row']) ?>
                <div class="column column-80">
                    <?= $this->Form->control('q', [
                        'label' => false, 
                        'placeholder' => __('Entrez le nom ou le téléphone du client...'), 
                        'value' => $q,
                        'style' => 'margin-bottom:0; height: 50px; font-size: 1.1rem;'
                    ]) ?>
                </div>
                <div class="column column-20">
                    <?= $this->Form->button(__('<i class="fas fa-search"></i> Chercher'), ['class' => 'button', 'style' => 'width:100%; height:50px;']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>

            <?php if (!empty($q)): ?>
                <div class="results">
                    <h4 style="color: #7f8c8d; margin-bottom: 20px;"><?= __('Résultats pour "{0}"', h($q)) ?></h4>
                    
                    <div class="row" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
                        <?php foreach ($customers as $customer): ?>
                            <div class="card shadow-sm" style="background: #fff; border-radius: 12px; border: 1px solid #eee; padding: 20px; position: relative; transition: transform 0.2s;">
                                <div style="font-weight: bold; font-size: 1.2rem; color: #2c3e50; margin-bottom: 10px;"><?= h($customer->name) ?></div>
                                <div style="font-size: 0.9rem; color: #7f8c8d; margin-bottom: 15px;">
                                    <div><i class="fas fa-phone"></i> <?= h($customer->phone) ?></div>
                                    <div><i class="fas fa-map-marker-alt"></i> <?= h($customer->address) ?: __('Pas d\'adresse') ?></div>
                                </div>
                                
                                <?= $this->Form->postLink(
                                    __('<i class="fas fa-link"></i> Rattacher à mon agence'),
                                    ['action' => 'attach', $customer->uuid],
                                    [
                                        'confirm' => __('Voulez-vous rattacher {0} à votre point de vente ?', $customer->name),
                                        'escape' => false,
                                        'class' => 'button button-small',
                                        'style' => 'width: 100%; text-align: center; background: #34495e;'
                                    ]
                                ) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (count($customers) === 0): ?>
                        <div style="text-align: center; padding: 50px; background: #fff; border-radius: 12px; border: 2px dashed #eee;">
                            <i class="fas fa-user-slash" style="font-size: 3rem; color: #ccc; margin-bottom: 15px;"></i>
                            <p style="color: #999;"><?= __('Aucun client trouvé avec ce nom ou ce client est déjà rattaché à votre agence.') ?></p>
                            <?= $this->Html->link(__('Créer un nouveau client'), ['action' => 'restrictedAdd'], ['class' => 'button button-outline']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<style>
    .card:hover { transform: translateY(-5px); border-color: #3498db; }
    .button-small { padding: 10px; font-size: 0.8rem; }
</style>