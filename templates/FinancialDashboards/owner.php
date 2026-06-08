<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\ORM\Entity $globalStats
 * @var \App\Model\Entity\Agency[] $agencies
 */
?>
<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="content-automation">
            <div class="dashboard-panel-header">
                <div>
                    <h2><i class="fas fa-chart-pie text-purple-icon"></i> Direction : Rapport Financier Global</h2>
                    <p class="header-subtitle-hint">Suivi de la trésorerie nette consolidée et de la performance des agences du groupe.</p>
                </div>
            </div>

            <div class="kpi-metrics-grid">
                <div class="metric-card bg-success-light border-green">
                    <span class="metric-label">Trésorerie Nette Consolidée</span>
                    <div class="metric-value text-green"><?= number_format((float)$globalStats->get('total_net_cash'), 0, ',', ' ') ?> <span class="currency-label">FCFA</span></div>
                </div>
                <div class="metric-card bg-info-light border-blue">
                    <span class="metric-label">Créances Clients (Argent dehors)</span>
                    <div class="metric-value text-blue"><?= number_format((float)$globalStats->get('total_receivables'), 0, ',', ' ') ?> <span class="currency-label">FCFA</span></div>
                </div>
                <div class="metric-card bg-warning-light border-orange">
                    <span class="metric-label">Dettes Fournisseurs</span>
                    <div class="metric-value text-orange"><?= number_format((float)$globalStats->get('total_payables'), 0, ',', ' ') ?> <span class="currency-label">FCFA</span></div>
                </div>
            </div>

            <h3 style="margin-top: 24px; color: #1e293b;">Performance Comparative des Agences</h3>
            <div style="overflow-x: auto; background: white; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <table class="financial-table">
                    <thead>
                        <tr>
                            <th>Agence</th>
                            <th>Chiffre d'Affaires</th>
                            <th>Dépenses d'Exploitation</th>
                            <th>Pertes / Casses</th>
                            <th>Cash en main</th>
                            <th>Trésorerie Nette</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($agencies as $agency): ?>
                            <tr>
                                <td><strong><?= h($agency->name) ?></strong> <small>(<?= h($agency->code) ?>)</small></td>
                                <td class="text-green"><?= number_format((float)$agency->gain, 0, ',', ' ') ?> F</td>
                                <td class="text-blue"><?= number_format((float)$agency->expense, 0, ',', ' ') ?> F</td>
                                <td style="color: #b91c1c;"><?= number_format((float)$agency->losses, 0, ',', ' ') ?> F</td>
                                <td><strong><?= number_format((float)$agency->cash_on_hand, 0, ',', ' ') ?> F</strong></td>
                                <td>
                                    <span class="badge-sku-code" style="<?= $agency->net_cash >= 0 ? 'color: #15803d; background: #f0fdf4;' : 'color: #b91c1c; background: #fef2f2;' ?>">
                                        <?= number_format((float)$agency->net_cash, 0, ',', ' ') ?> F
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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