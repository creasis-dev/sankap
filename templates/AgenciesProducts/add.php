<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="ingredients form content">
            <?= $this->Form->create($agenciesProduct) ?>
            <fieldset>
                <legend><?= __('Assigner {0} à plusieurs agences', h($product->name)) ?></legend>
                <div class="row">
                    <div class="column">
                        <?= $this->Form->control('display_name', [
                            'label' => __('Produit sélectionné'),
                            'value' => h($product->name . ' [' . $product->code . ']'),
                            'readonly' => true,
                            'style' => 'background-color: #e9ecef; cursor: not-allowed;'
                        ]) ?>
                        <?= $this->Form->control('price', [
                            'label' => __('Prix unitaire de vente'),
                            'required' => true,
                            'placeholder' => __('Ex: 100')
                        ]) ?>
                        <?= $this->Form->control('mass_grams', [
                            'label' => __('Poids unitaire (g)'),
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="column">
                        <div class="input select required">
                            <label><?= __('Sélectionner les agences') ?></label>
                            <?= $this->Form->select('agency_ids', $agencies, [
                                'multiple' => 'checkbox', // Affiche une liste de cases à cocher
                                'required' => true
                            ]) ?>
                        </div>

                        <?= $this->Form->control('discount_value', [
                            'label' => __('Ristourne par unité'),
                            'default' => 0
                        ]) ?>
                        <?= $this->Form->control('to_be_produced', [
                            'label' => __('Activer la production pour ces agences ?'),
                            'type' => 'checkbox',
                            'default' => true
                        ]) ?>
                    </div>
                </div>
            </fieldset>
            <?= $this->Form->button(__('Enregistrer les assignations'), ['class' => 'button']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>