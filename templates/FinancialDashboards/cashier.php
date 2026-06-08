<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Till $till
 */
?>
<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="content-automation">
            <?php if (!$till): ?>
                <div class="empty-state-box">
                    <i class="fas fa-cash-register empty-icon"></i>
                    <p>Aucune caisse n'est initialisée ou disponible pour votre compte dans cette agence.</p>
                </div>
            <?php else: ?>
                <div class="dashboard-panel-header">
                    <div>
                        <h2><i class="fas fa-cash-register text-purple-icon"></i> Guichet : <?= h($till->name) ?> [<?= h($till->code) ?>]</h2>
                        <p class="header-subtitle-hint">Saisie des flux d'exploitation journaliers et validation de l'encaisse.</p>
                    </div>
                    <div class="header-action-container">
                        <?php if ($till->is_open): ?>
                            <button class="button" style="background:#b91c1c; border-color:#b91c1c; color:#fff;"><i class="fas fa-lock"></i> Fermer / Clôturer la Caisse</button>
                        <?php else: ?>
                            <?= $this->Html->link('<i class="fa-solid fa-plus-circle"></i> Ouvrir une caisse', 
                                                [
                                                    'controller' => 'sessions',
                                                    'action' => 'open',
                                                ], 
                                                [
                                                    'class' => 'button', 
                                                    'style' => 'background:#2e7d32; border-color:#2e7d32; font-weight:bold;', 
                                                    'escape' => false
                                                ]) ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="background: #1e293b; color: white; padding: 30px; border-radius: 12px; text-align: center; margin-bottom: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                    <span style="text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; color: #94a3b8; display: block; margin-bottom: 6px;">Solde Théorique Attendu dans le tiroir-caisse</span>
                    <span style="font-size: 2.8rem; font-weight: 800; color: #34d399; line-height: 1;"><?= number_format((float)$till->net_balance, 0, ',', ' ') ?> <small style="font-size: 1.2rem;">FCFA</small></span>
                </div>

                <div class="kpi-metrics-grid">
                    <div class="metric-card bg-info-light border-blue">
                        <span class="metric-label">Fond de Caisse de Départ</span>
                        <div class="metric-value text-blue"><?= number_format((float)$till->initial_balance, 0, ',', ' ') ?> F</div>
                    </div>
                    <div class="metric-card bg-success-light border-green">
                        <span class="metric-label">Ventes Encaissées (+)</span>
                        <div class="metric-value text-green"><?= number_format((float)$till->total_incomes, 0, ',', ' ') ?> F</div>
                    </div>
                    <div class="metric-card bg-warning-light border-orange">
                        <span class="metric-label">Dépenses Effectuées (-)</span>
                        <div class="metric-value text-orange"><?= number_format((float)$till->total_expenses, 0, ',', ' ') ?> F</div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr; gap: 16px; margin-top: 24px;">
                    <button class="button btn-custom-purple" style="height: 55px; font-size: 1.1rem; margin:0;" <?= !$till->is_open ? 'disabled' : '' ?>>
                        <i class="fas fa-plus-circle"></i> Encaisser un Paiement Client
                    </button>
                    <button class="button" style="height: 55px; font-size: 1.1rem; margin:0; background:#fff; border-color:#cbd5e1; color:#334155;" <?= !$till->is_open ? 'disabled' : '' ?>>
                        <i class="fas fa-minus-circle"></i> Enregistrer un Décaissement / Frais
                    </button>
                </div>
            <?php endif; ?>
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