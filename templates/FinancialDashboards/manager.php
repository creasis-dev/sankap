<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Agency $agency
 * @var \App\Model\Entity\Till[] $tills
 */
?>
<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="content-automation">
            <div class="dashboard-panel-header">
                <div>
                    <h2><i class="fas fa-building text-purple-icon"></i> Direction d'Agence : <?= h($agency->name) ?></h2>
                    <p class="header-subtitle-hint">Contrôle des encaisses physiques, suivi opérationnel et sécurité des coffres.</p>
                </div>
            </div>

            <div class="kpi-metrics-grid">
                <div class="metric-card bg-info-light border-blue">
                    <span class="metric-label">Liquidités en Coffre (Espèces)</span>
                    <div class="metric-value text-blue"><?= number_format((float)$agency->cash_on_hand, 0, ',', ' ') ?> <span class="currency-label">FCFA</span></div>
                </div>
                <div class="metric-card bg-success-light border-green">
                    <span class="metric-label">Solde Théorique Total</span>
                    <div class="metric-value text-green"><?= number_format((float)$agency->balance, 0, ',', ' ') ?> <span class="currency-label">FCFA</span></div>
                </div>
                <div class="metric-card bg-warning-light border-orange">
                    <span class="metric-label">Besoin en Fonds de Roulement</span>
                    <div class="metric-value text-orange"><?= number_format((float)$agency->working_capital_req, 0, ',', ' ') ?> <span class="currency-label">FCFA</span></div>
                </div>
            </div>

            <h3 style="margin-top: 24px; color: #1e293b;">État en temps réel des Caisses</h3>
            <div class="catalog-products-grid">
                <?php foreach ($tills as $till): ?>
                    <div class="catalog-item-card" style="<?= $till->is_main ? 'border-top: 4px solid #605ca8;' : '' ?>">
                        <div class="card-inner-body">
                            <div class="card-top-row">
                                <h4 style="margin:0; font-size:1.1rem;"><?= h($till->name) ?> <small>(<?= h($till->code) ?>)</small></h4>
                                <?php if ($till->is_open): ?>
                                    <span class="badge-sku-code" style="color: #15803d; background: #f0fdf4; border-color: #bbf7d0;">Ouverte</span>
                                <?php else: ?>
                                    <span class="badge-sku-code" style="color: #64748b; background: #f1f5f9; border-color: #cbd5e1;">Fermée</span>
                                <?php endif; ?>
                            </div>

                            <div class="card-pricing-data" style="margin-top: 12px;">
                                <div class="pricing-detail-line">
                                    <span class="price-type-label">Solde Théorique Actuel :</span>
                                    <span class="price-amount-value highlighted-price" style="color: #1e293b;"><?= number_format((float)$till->net_balance, 0, ',', ' ') ?> F</span>
                                </div>
                                <div class="pricing-detail-line">
                                    <span class="price-type-label">Entrées cumulées (Ventes) :</span>
                                    <span class="price-amount-value text-green">+<?= number_format((float)$till->total_incomes, 0, ',', ' ') ?> F</span>
                                </div>
                                <div class="pricing-detail-line">
                                    <span class="price-type-label">Dépenses/Sorties :</span>
                                    <span class="price-amount-value" style="color: #b91c1c;">-<?= number_format((float)$till->total_expenses, 0, ',', ' ') ?> F</span>
                                </div>
                                
                                <?php if ($till->is_main): ?>
                                    <div class="security-border-top" style="font-size:0.75rem; color:#605ca8; font-weight:700; text-transform:uppercase; letter-spacing:0.5px;">
                                        <i class="fas fa-shield-alt"></i> Caisse Principale (Coffre Central)
                                    </div>
                                <?php endif; ?>

                                <?php if ($till->total_discrepancies != 0): ?>
                                    <div class="pricing-detail-line" style="font-size:0.8rem; color: #b45309;">
                                        <span><i class="fas fa-exclamation-triangle"></i> Écarts historiques :</span>
                                        <strong><?= number_format((float)$till->total_discrepancies, 0, ',', ' ') ?> F</strong>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>


<style type="text/css">
    /* Styles génériques calqués sur votre interface originale */
    .content-automation { padding: 16px; }
    .dashboard-panel-header { display: flex; flex-direction: column; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #e2e8f0; padding-bottom: 16px; margin-bottom: 24px; gap: 16px; }
    .header-subtitle-hint { margin: 4px 0 0 0; font-size: 0.88rem; color: #64748b; }
    .text-purple-icon { color: #605ca8; margin-right: 6px; }
    .btn-custom-purple { background-color: #605ca8 !important; border-color: #605ca8 !important; color: #fff !important; }

    /* Grille Mobile-First */
    .kpi-metrics-grid { display: grid; grid-template-columns: 1fr; gap: 16px; margin-bottom: 24px; }
    .metric-card { padding: 16px; border-radius: 8px; border-left: 5px solid transparent; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border: 1px solid #e2e8f0; border-left-width: 5px; }
    .metric-label { font-size: 0.78rem; font-weight: 600; text-transform: uppercase; color: #64748b; }
    .metric-value { font-size: 1.6rem; font-weight: 700; margin-top: 4px; }
    .currency-label { font-size: 0.85rem; font-weight: 500; }

    .bg-info-light { background: #f0f7ff; } .border-blue { border-left-color: #3b82f6; } .text-blue { color: #1d4ed8; }
    .bg-success-light { background: #f0fdf4; } .border-green { border-left-color: #22c55e; } .text-green { color: #15803d; }
    .bg-warning-light { background: #fffbeb; } .border-orange { border-left-color: #f59e0b; } .text-orange { color: #b45309; }

    .catalog-products-grid { display: grid; grid-template-columns: 1fr; gap: 16px; }
    .catalog-item-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
    .card-inner-body { padding: 16px; }
    .card-top-row { display: flex; justify-content: space-between; align-items: center; }
    .badge-sku-code { padding: 3px 8px; border-radius: 4px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; border: 1px solid #e2e8f0; }
    .security-border-top { border-top: 1px dashed #cbd5e1; padding-top: 8px; margin-top: 12px; }

    /* Styles du Tableau de l'Owner */
    .financial-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem; }
    .financial-table th, .financial-table td { padding: 12px; border-bottom: 1px solid #e2e8f0; }
    .financial-table th { background: #f8fafc; color: #475569; font-weight: 600; }

    /* Responsive Media Queries */
    @media (min-width: 768px) {
        .dashboard-panel-header { flex-direction: row; align-items: center; }
        .kpi-metrics-grid { grid-template-columns: repeat(3, 1fr); }
        .catalog-products-grid { grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }
    }
</style>