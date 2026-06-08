<div class="column column-80">
    <div class="content" style="padding: 20px;">
        <div class="header-section" style="margin-bottom: 20px;">
            <h2 style="color: #2c3e50;"><i class="fas fa-mitten"></i> <?= __('Sortie de Four') ?></h2>
            <p style="color: #7f8c8d;">
                <?= __('Agence :') ?> <strong><?= h($production->production_session->agency->name ?? 'N/A') ?></strong> | 
                <?= __('Fournée de :') ?> <strong><?= $production->created->format('H:i') ?></strong>
            </p>
        </div>

        <div class="card shadow-sm" style="background: white; border-radius: 10px; border: 1px solid #eee;">
            <?= $this->Form->create($production) ?>
            
            <div style="padding: 20px; background: #f8f9fa; border-bottom: 1px solid #eee;">
                <span style="color: #2980b9; font-weight: bold;">
                    <i class="fas fa-info-circle"></i> <?= __('Seuls les produits autorisés pour votre agence sont listés ci-dessous.') ?>
                </span>
            </div>

            <table class="table-custom" style="width: 100%;">
                <thead>
                    <tr style="background: #fff;">
                        <th style="padding: 15px;"><?= __('Produit de l\'agence') ?></th>
                        <th style="text-align: center; width: 150px;"><?= __('Quantité Réelle') ?></th>
                        <th style="text-align: right; padding-right: 20px;"><?= __('Unité') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($production->productions_products as $key => $pProd): ?>
                        <?php if ($pProd->product->agency_id === $production->production_session->agency_id): ?>
                        <tr>
                            <td style="padding: 15px;">
                                <div style="font-weight: bold; color: #2c3e50;"><?= h($pProd->product->name) ?></div>
                                <small class="text-muted"><?= __('Poids unitaire :') ?> <?= number_format($pProd->product->weight, 3) ?> kg</small>
                            </td>
                            <td style="padding: 15px;">
                                <?= $this->Form->hidden("productions_products.{$key}.id") ?>
                                <?= $this->Form->control("productions_products.{$key}.quantity", [
                                    'type' => 'number',
                                    'label' => false,
                                    'min' => 0,
                                    'class' => 'input-finish',
                                    'style' => 'text-align: center; font-weight: bold; font-size: 1.1rem; border: 2px solid #bdc3c7; border-radius: 6px;'
                                ]) ?>
                            </td>
                            <td style="text-align: right; padding-right: 20px; color: #95a5a6;">
                                <?= __('pièces') ?>
                            </td>
                        </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="padding: 25px; background: #fcfcfc; text-align: right; border-radius: 0 0 10px 10px;">
                <?= $this->Html->link(__('Retour'), ['action' => 'manage', $production->production_session->uuid], ['class' => 'button button-outline', 'style' => 'margin-right: 10px;']) ?>
                
                <?= $this->Form->button(__('Valider la production'), [
                    'class' => 'button',
                    'style' => 'background: #27ae60; border: none; padding: 12px 30px;'
                ]) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
    .input-finish:focus {
        border-color: #27ae60 !important;
        background-color: #fafffa;
        outline: none;
    }
    .table-custom tr:hover { background: #fdfdfd; }
</style>