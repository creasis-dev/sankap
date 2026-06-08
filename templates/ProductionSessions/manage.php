<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionSession $session
 * @var bool $isStockInitialized
 * @var float $totalFlourUsed
 * @var float $totalWeightProduced
 * @var float $yield
 * @var float $totalValue
 */

// On détermine si une fournée est actuellement au four
$hasOngoing = false;
foreach ($session->productions as $p) {
    if (empty($p->end_time)) {
        $hasOngoing = true;
        break;
    }
}

// Définition de la "santé" du rendement (Ratio kg de pain / kg de farine)
$yieldStatus = 'neutral';
if ($yield >= 1.40) $yieldStatus = 'excellent';
elseif ($yield >= 1.30) $yieldStatus = 'good';
elseif ($yield > 0) $yieldStatus = 'low';
?>

<div class="row">
    <?= $this->element('Production/sidebar') ?>
    
    <div class="column column-80">
        <div class="manage-wrapper">
            
            <div class="dashboard-header">
                <div class="title-section">
                    <div class="shift-indicator">
                        <i class="fas <?= str_contains(strtolower($session->production_shift->name), 'nuit') ? 'fa-moon' : 'fa-sun' ?>"></i>
                        <?= h($session->production_shift->name) ?>
                    </div>
                    <h2><?= __('Session de Production') ?></h2>
                    <p class="text-muted"><?= __('Responsable :') ?> <strong><?= h($session->user->first_name) ?></strong> | ID: <?= h(substr($session->uuid, 0, 8)) ?></p>
                </div>

                <div class="action-section">
                    <?php if ($isStockInitialized): ?>
                        <?php if ($hasOngoing): ?>
                            <div class="status-alert baking">
                                <span class="pulse"></span> <?= __('Cuisson en cours...') ?>
                            </div>
                            <?= $this->Html->link(
                                __('<i class="fas fa-plus"></i> Nouvelle production'), 
                                ['action' => 'addProduction', $session->uuid], 
                                ['escape' => false, 'class' => 'btn-main btn-orange']
                            ) ?>
                        <?php else: ?>
                            <?= $this->Html->link(
                                __('<i class="fas fa-plus"></i> Nouvelle production'), 
                                ['action' => 'addProduction', $session->uuid], 
                                ['escape' => false, 'class' => 'btn-main btn-orange']
                            ) ?>
                        <?php endif; ?>
                        
                        <?php if ($session->status === 'open'): ?>
                            <?= $this->Form->postLink(
                                __('<i class="fas fa-check-double"></i> Clôturer'), 
                                ['action' => 'finish', $session->uuid], 
                                ['escape' => false, 'class' => 'btn-main btn-dark', 'confirm' => __('Fermer définitivement cette session ?')]
                            ) ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <?= $this->Html->link(__('Initialiser le stock'), ['action' => 'initializeStock', $session->uuid], ['class' => 'btn-main btn-green']) ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="kpi-grid">
                <div class="kpi-box">
                    <div class="kpi-icon icon-flour"><i class="fas fa-pills"></i></div>
                    <div class="kpi-content">
                        <small><?= __('FARINE ENGAGÉE') ?></small>
                        <span class="kpi-value"><?= number_format($totalFlourUsed, 1) ?> <small>kg</small></span>
                    </div>
                </div>
                <div class="kpi-box">
                    <div class="kpi-icon icon-bread"><i class="fas fa-bread-slice"></i></div>
                    <div class="kpi-content">
                        <small><?= __('PAIN SORTI') ?></small>
                        <span class="kpi-value"><?= number_format($totalWeightProduced, 1) ?> <small>kg</small></span>
                    </div>
                </div>
                <div class="kpi-box yield-<?= $yieldStatus ?>">
                    <div class="kpi-icon"><i class="fas fa-chart-line"></i></div>
                    <div class="kpi-content">
                        <small><?= __('RENDEMENT') ?></small>
                        <span class="kpi-value"><?= number_format($yield, 2) ?></span>
                        <div class="yield-bar"><div class="fill" style="width: <?= min(($yield/1.5)*100, 100) ?>%"></div></div>
                    </div>
                </div>
                <div class="kpi-box">
                    <div class="kpi-icon icon-money"><i class="fas fa-cash-register"></i></div>
                    <div class="kpi-content">
                        <small><?= __('VALEUR EST.') ?></small>
                        <span class="kpi-value"><?= number_format($totalValue, 0, '.', ' ') ?> <small>F</small></span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="column column-60">
                    <div class="content-card">
                        <div class="card-header">
                            <i class="fas fa-history"></i> <?= __('Chronologie des productions') ?>
                        </div>
                        <div class="timeline">
                            <?php if (empty($session->productions)): ?>
                                <div class="empty-state"><?= __('Aucune fournée pour le moment') ?></div>
                            <?php else: ?>
                                <?php foreach ($session->productions as $production): ?>
                                    <div class="timeline-item <?= empty($production->end_time) ? 'is-ongoing' : '' ?>">
                                        <div class="tm-time">
                                            <strong><?= $production->created->format('H:i') ?></strong>
                                            <?php if($production->end_time): ?>
                                                <span><i class="fas fa-arrow-right"></i> <?= $production->end_time->format('H:i') ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="tm-content">
                                            <div class="tm-info">
                                                <strong> <?= __('Fournée de {0} kg', number_format($production->flour_used, 1)) ?></strong>
                                                <div class="tags">
                                                    <?php foreach ($production->productions_products as $pProd): ?>
                                                        <span class="tag"><?= h($pProd->product->name) ?> <strong>[<?= $pProd->quantity ?>]</strong></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                            <div class="tm-actions">
                                                <?php if (empty($production->end_time)): ?>
                                                    <?= $this->Html->link(__('Détails'), ['action' => 'editProduction', $production->uuid], ['class' => 'btn-sm']) ?>
                                                <?php else: ?>
                                                    <span class="weight-badge"><?= number_format($production->total_production_weight, 1) ?> g</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="column column-40">
                    <div class="content-card">
                        <div class="card-header">
                            <i class="fas fa-boxes"></i> <?= __('Consommables Session') ?>
                        </div>
                        <div class="stock-list">
                            <?php foreach ($session->production_sessions_ingredients as $ing): ?>
                                <div class="stock-row <?= $ing->current_stock < 5 ? 'critical' : '' ?>">
                                    <div class="stock-info">
                                        <span class="name"><?= h($ing->ingredient->name) ?></span>
                                        <small>Init: <?= number_format($ing->start_stock, 1) ?></small>
                                    </div>
                                    <div class="stock-qty">
                                        <strong><?= number_format($ing->current_stock, 2) ?></strong>
                                        <small><?= h($ing->ingredient->unit) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Global & Layout */
    .manage-wrapper { background: #f4f7f6; padding: 20px; border-radius: 12px; }
    .dashboard-header { display: flex; justify-content: space-between; align-items: center; background: white; padding: 25px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    
    .shift-indicator { background: #fff3e0; color: #e67e22; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 0.8rem; display: inline-block; margin-bottom: 8px; }
    
    /* Buttons */
    .btn-main { padding: 12px 24px; border-radius: 8px; font-weight: 700; text-decoration: none; color: white; transition: all 0.2s; border: none; cursor: pointer; display: inline-block; }
    .btn-orange { background: #e67e22; }
    .btn-green { background: #27ae60; }
    .btn-dark { background: #2c3e50; }
    .btn-main:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.15); color: white; }

    /* Alert Baking */
    .status-alert.baking { background: #fff9db; border: 1px solid #fab005; padding: 10px 20px; border-radius: 8px; color: #856404; font-weight: bold; display: flex; align-items: center; gap: 10px; }
    .pulse { width: 10px; height: 10px; background: #fab005; border-radius: 50%; animation: pulse-animation 1.5s infinite; }
    @keyframes pulse-animation { 0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(250, 176, 5, 0.7); } 70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(250, 176, 5, 0); } 100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(250, 176, 5, 0); } }

    /* KPI Grid */
    .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
    .kpi-box { background: white; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.03); border-bottom: 4px solid #ddd; }
    .kpi-icon { width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    .kpi-value { display: block; font-size: 1.6rem; font-weight: 800; color: #2c3e50; }
    
    .icon-flour { background: #fff3e0; color: #e67e22; }
    .icon-bread { background: #e3f2fd; color: #1976d2; }
    .icon-money { background: #e8f5e9; color: #2e7d32; }
    
    /* Yield Colors */
    .yield-excellent { border-color: #27ae60; }
    .yield-good { border-color: #f1c40f; }
    .yield-low { border-color: #e74c3c; }
    .yield-bar { height: 4px; background: #eee; border-radius: 2px; margin-top: 5px; overflow: hidden; }
    .yield-bar .fill { height: 100%; background: #27ae60; }

    /* Timeline & Cards */
    .content-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.03); min-height: 400px; }
    .card-header { padding: 15px 20px; background: #f8f9fa; border-bottom: 1px solid #eee; font-weight: bold; color: #555; }
    
    .timeline { padding: 20px; }
    .timeline-item { display: flex; gap: 20px; padding-bottom: 25px; border-left: 2px solid #eee; position: relative; padding-left: 20px; margin-left: 10px; }
    .timeline-item::before { content: ''; position: absolute; left: -7px; top: 0; width: 12px; height: 12px; border-radius: 50%; background: #ddd; border: 2px solid white; }
    .timeline-item.is-ongoing::before { background: #e67e22; box-shadow: 0 0 0 4px rgba(230, 126, 34, 0.2); }
    
    .tm-time { min-width: 80px; font-size: 0.85rem; color: #7f8c8d; }
    .tm-content { flex: 1; background: #fcfcfc; padding: 12px; border-radius: 8px; border: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; }
    .tag { background: #eee; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; margin-right: 4px; color: #555; }
    
    .btn-sm-finish { background: #27ae60; color: white; padding: 5px 12px; border-radius: 4px; font-size: 0.8rem; text-decoration: none; font-weight: bold; }
    .weight-badge { background: #eef2f7; color: #34495e; padding: 4px 10px; border-radius: 20px; font-weight: bold; font-size: 0.8rem; }

    /* Stock List */
    .stock-list { padding: 10px 20px; }
    .stock-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f9f9f9; }
    .stock-row.critical { color: #e74c3c; background: #fff5f5; margin: 0 -20px; padding: 12px 20px; }
    .stock-info small { display: block; color: #95a5a6; }
    .stock-qty { text-align: right; }
    .stock-qty strong { font-size: 1.1rem; }
</style>