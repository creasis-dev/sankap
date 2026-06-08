<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="content">
            <h3>Ajuster le prix de vente</h3>
            <div class="info-banner" style="background: #e8f4fd; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                Produit : <strong><?= h($agenciesProduct->product->name) ?></strong><br>
                Agence : <strong><?= h($agenciesProduct->agency->name) ?></strong>
            </div>

            <?= $this->Form->create($agenciesProduct) ?>
            <div class="row">
                <div class="column">
                    <?= $this->Form->control('price', ['label' => 'Nouveau prix de vente (FCFA)', 'type' => 'number']) ?>
                </div>
                <div class="column">
                    <?= $this->Form->control('discount_value', ['label' => 'Montant de la ristourne (FCFA)', 'type' => 'number']) ?>
                </div>
                <div class="column">
                    <?= $this->Form->control('mass_grams', ['label' => 'masse (g)', 'type' => 'number']) ?>
                </div>
            </div>

                    <?= $this->Form->control('to_be_produced', [
                        'label' => 'Ce produit est-il fabriqué dans cette agence ?',
                        'type' => 'checkbox'
                    ]) ?>
            
            <div style="margin-top: 20px;">
                <?= $this->Form->button(__('Mettre à jour le prix'), ['class' => 'button']) ?>
                <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>