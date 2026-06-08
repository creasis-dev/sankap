<?php
/** * @var \App\View\AppView $this 
 * @var \App\Model\Entity\Product[] $products 
 * @var array $stats
 * @var bool $isContextAgency
 */

    $session = $this->request->getSession();
    $role = $session->read('Config.role');
    
    $isOwner = ($role === 'owner');
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="products index content-automation">
            
            <div class="dashboard-panel-header">
                <div class="header-title-container">
                    <h2><i class="fas fa-boxes text-muted-icon"></i> <?= __('Catalogue & Gestion des Produits') ?></h2>
                    <p class="header-subtitle-hint">Visualisez et ajustez l'état de votre catalogue d'articles et leurs tarifications.</p>
                </div>
                <div class="header-action-container">
                    <?php if ($isOwner): ?>
                        <?= $this->Html->link(__('<i class="fas fa-plus"></i> Nouveau Produit'), ['action' => 'add'], ['escape' => false, 'class' => 'button btn-custom-purple']) ?>
                    <?php endif ?>
                </div>
            </div>

            <div class="kpi-metrics-grid">
                <div class="metric-card bg-info-light border-blue">
                    <span class="metric-label">Total Références</span>
                    <div class="metric-value text-blue"><?= $stats['total'] ?></div>
                </div>
                <div class="metric-card bg-success-light border-green">
                    <span class="metric-label">Produits Actifs</span>
                    <div class="metric-value text-green"><?= $stats['active'] ?></div>
                </div>
                <div class="metric-card bg-warning-light border-orange">
                    <span class="metric-label">
                        <?= $isContextAgency ? __('Prix Moyen Agence') : __('Prix Moyen Catalogue') ?>
                    </span>
                    <div class="metric-value text-orange">
                        <?= $this->Number->format($stats['avg_price']) ?> <span class="currency-label">FCFA</span>
                    </div>
                </div>
            </div>

            <div class="catalog-products-grid">
                <?php foreach ($products as $product): ?>
                <div class="catalog-item-card">
                    <div class="card-inner-body">
                        
                        <div class="card-top-row">
                            <h3 class="product-item-title"><?= h($product->name) ?></h3>
                            <span class="badge-sku-code"><?= h($product->code) ?></span>
                        </div>
                        
                        <div class="card-pricing-data">
                            <div class="pricing-detail-line">
                                <?php if ($isContextAgency): ?>
                                    <span class="price-type-label">Prix de votre agence :</span>
                                    <span class="price-amount-value highlighted-price">
                                        <?= $this->Number->format($product->_matchingData['AgenciesProducts']->price ?? 0) ?> FCFA
                                    </span>
                                <?php else: ?>
                                    <span class="price-type-label">Prix moyen calculé :</span>
                                    <span class="price-amount-value">
                                        <?= $this->Number->format($product->average_price ?? 0) ?> FCFA
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if ($isOwner && !$isContextAgency): ?>
                                <div class="pricing-detail-line security-border-top">
                                    <span class="price-type-label">Distribution :</span>
                                    <span class="points-count-value">
                                        <?= count($product->agencies_products ?? []) ?> point(s) de vente
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="card-actions-footer">
                        <?= $this->Html->link(__('<i class="far fa-eye"></i> Fiche & Recette'), ['action' => 'view', $product->uuid], ['escape' => false, 'class' => 'action-link btn-details']) ?>
                        <?php if ($isOwner): ?>
                            <?= $this->Html->link(__('<i class="fas fa-sliders-h"></i> Tarification'), ['controller' => 'AgenciesProducts', 'action' => 'index', '?' => ['product_id' => $product->uuid]], ['escape' => false, 'class' => 'action-link btn-adjust-price']) ?>
                        <?php endif ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</div>

<style type="text/css">
    .content-automation { padding: 10px; }
    
    /* Layout En-tête */
    .dashboard-panel-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 16px; margin-bottom: 24px; gap: 16px; }
    .dashboard-panel-header h2 { margin: 0; font-size: 1.6rem; font-weight: 700; color: #1e293b; }
    .text-muted-icon { color: #94a3b8; margin-right: 6px; }
    .header-subtitle-hint { margin: 4px 0 0 0; font-size: 0.88rem; color: #64748b; }
    .btn-custom-purple { background-color: #605ca8 !important; border-color: #605ca8 !important; color: #fff !important; }
    .btn-custom-purple:hover { background-color: #494580 !important; }

    /* Grille des KPIs */
    .kpi-metrics-grid { display: grid; grid-template-columns: 1fr; gap: 16px; margin-bottom: 30px; }
    .metric-card { padding: 16px; border-radius: 8px; border-left: 5px solid transparent; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
    .metric-label { font-size: 0.78rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; }
    .metric-value { font-size: 1.75rem; font-weight: 700; margin-top: 4px; line-height: 1; }
    .currency-label { font-size: 0.85rem; font-weight: 500; }
    
    /* Couleurs KPIs */
    .bg-info-light { background: #f0f7ff; } .border-blue { border-left-color: #3b82f6; } .text-blue { color: #1d4ed8; }
    .bg-success-light { background: #f0fdf4; } .border-green { border-left-color: #22c55e; } .text-green { color: #15803d; }
    .bg-warning-light { background: #fffbeb; } .border-orange { border-left-color: #f59e0b; } .text-orange { color: #b45309; }

    /* Grille des Cartes Produits */
    .catalog-products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
    .catalog-item-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .catalog-item-card:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(15, 23, 42, 0.05); border-color: #cbd5e1; }
    
    .card-inner-body { padding: 20px; flex-grow: 1; }
    .card-top-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 16px; }
    .product-item-title { margin: 0; font-size: 1.1rem; font-weight: 600; color: #0f172a; line-height: 1.3; }
    .badge-sku-code { background: #f1f5f9; padding: 3px 8px; border-radius: 4px; font-size: 0.72rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; border: 1px solid #e2e8f0; }

    /* Alignements Prix */
    .card-pricing-data { display: flex; flex-direction: column; gap: 8px; }
    .pricing-detail-line { display: flex; justify-content: space-between; align-items: center; font-size: 0.88rem; }
    .price-type-label { color: #64748b; }
    .price-amount-value { font-weight: 700; color: #334155; }
    .highlighted-price { color: #10b981; font-size: 1rem; }
    .points-count-value { font-weight: 600; color: #605ca8; }
    .security-border-top { border-top: 1px dashed #e2e8f0; padding-top: 8px; margin-top: 4px; }

    /* Pied de Carte et Actions */
    .card-actions-footer { background: #f8fafc; padding: 12px 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; gap: 10px; }
    .action-link { font-size: 0.8rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; border-radius: 4px; transition: background 0.15s; }
    .btn-details { color: #64748b; } .btn-details:hover { background: #edf2f7; color: #1e293b; }
    .btn-adjust-price { color: #3b82f6; } .btn-adjust-price:hover { background: #eff6ff; color: #1d4ed8; }

    /* Adaptabilité Écrans Larges (Desktop) */
    @media (min-width: 768px) {
        .content-automation { padding: 24px; }
        .kpi-metrics-grid { grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .dashboard-panel-header { flex-direction: row; }
    }
</style>