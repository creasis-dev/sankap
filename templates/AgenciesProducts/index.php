<?php
/** @var \App\View\AppView $this */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="price-manager-content">
            
            <div class="dashboard-header-banner" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: white; padding: 25px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h2 style="margin:0; color: white;"><i class="fas fa-hand-holding-usd"></i> <?= __('Gestionnaire de Prix') ?></h2>
                        <p style="margin:5px 0 0 0; opacity: 0.8;"><?= __('Ajustez les tarifs de vente par point de vente') ?></p>
                    </div>
                    <?= $this->Html->link(__('<i class="fas fa-plus"></i> Assigner Produit'), ['action' => 'add'], ['escape' => false, 'class' => 'button', 'style' => 'background:#2ecc71; border:none;']) ?>
                </div>
            </div>

            <div class="filter-section" style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 25px; border: 1px solid #e0e0e0;">
                <?= $this->Form->create(null, ['type' => 'get', 'class' => 'row', 'style' => 'align-items: flex-end;']) ?>
                <div class="column column-70">
                    <?= $this->Form->control('product_uuid', [
                        'options' => $productsList,
                        'empty' => '-- Tous mes produits --',
                        'label' => 'Filtrer par article spécifique',
                        'value' => $productUuid
                    ]) ?>
                </div>
                <div class="column column-30">
                    <?= $this->Form->button(__('<i class="fas fa-filter"></i> Actualiser'), ['escapeTitle' => false, 'class' => 'button button-outline', 'style' => 'width:100%']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>

            <div class="price-grid">
                <?php foreach ($agenciesProducts as $ap): ?>
                <div class="price-item-card" style="background: white; border-radius: 10px; border: 1px solid #eee; margin-bottom: 15px; transition: transform 0.2s; display: grid; grid-template-columns: 2fr 1.5fr 1fr 1fr 100px; align-items: center; padding: 15px;">
                    
                    <div class="agency-info">
                        <small style="color: #95a5a6; text-transform: uppercase; font-weight: bold;"><?= h($ap->agency->city) ?></small>
                        <h4 style="margin: 0; color: #2c3e50;"><?= h($ap->agency->name) ?></h4>
                    </div>

                    <div class="product-info">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <i class="fas fa-box" style="color: #bdc3c7;"></i>
                            <strong><?= h($ap->product->name) ?></strong>
                        </div>
                        <small class="text-muted">Réf: <?= h($ap->product->code) ?></small>
                    </div>

                    <div class="price-compare">
                        <small style="display:block; color: #95a5a6;">Prix Catalogue</small>
                        <span style="text-decoration: line-through; color: #bdc3c7;"><?= $this->Number->format($ap->product->price) ?></span>
                    </div>

                    <div class="current-price" style="text-align: center;">
                        <small style="display:block; color: #95a5a6;">Prix Agence</small>
                        <span style="font-size: 1.2rem; font-weight: bold; color: #2ecc71;">
                            <?= $this->Number->format($ap->price) ?> <small>FCFA</small>
                        </span>
                    </div>

                    <div class="actions" style="text-align: right;">
                        <?= $this->Html->link(
                            '<i class="fas fa-pen"></i>', 
                            ['action' => 'edit', $ap->uuid], 
                            ['escape' => false, 'class' => 'btn-edit', 'title' => 'Changer le prix']
                        ) ?>
                        <?= $this->Form->postLink(
                            '<i class="fas fa-unlink"></i>',
                            ['action' => 'delete', $ap->uuid],
                            ['confirm' => __('Retirer ce produit de cette agence ?'), 'escape' => false, 'class' => 'btn-delete']
                        ) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="paginator" style="margin-top: 20px; text-align: center;">
                <ul class="pagination" style="display: inline-flex; list-style: none; gap: 5px;">
                    <?= $this->Paginator->prev('«') ?>
                    <?= $this->Paginator->numbers() ?>
                    <?= $this->Paginator->next('»') ?>
                </ul>
            </div>

        </div>
    </div>
</div>

<style>
    .price-item-card:hover { transform: scale(1.01); box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-color: #3498db; }
    .btn-edit { background: #ebf5fb; color: #3498db; padding: 8px 12px; border-radius: 6px; margin-right: 5px; }
    .btn-delete { background: #fdf2f2; color: #e74c3c; padding: 8px 12px; border-radius: 6px; }
    .btn-edit:hover { background: #3498db; color: white; }
    .btn-delete:hover { background: #e74c3c; color: white; }
    .text-muted { color: #7f8c8d; font-size: 0.85rem; }
</style>