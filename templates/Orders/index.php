<?php 
    $dette = $stats['dette_totale'];
    $livre = $stats['ca_delivered'];
    $ecart = $livre - $dette;
    $rand = ($livre > 0) ? round(($ecart / $livre) * 100, 2) : 0;
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="dashboard-container">
            <div class="orders-index-content">
                
                <!-- HEADER -->
                <div class="app-header">
                    <div class="header-text">
                        <h1><?= __('Flux Commercial') ?></h1>
                        <p><i class="fas fa-calendar-alt"></i> <?= date('F Y') ?> | Groupe</p>
                    </div>
                    <div class="header-actions">
                        <?= $this->Html->link(__('<i class="fas fa-file-export"></i>'), ['action' => 'export'], ['escape' => false, 'class' => 'btn-icon', 'title' => 'Export Excel']) ?>
                        <?= $this->Html->link(__('<i class="fas fa-plus"></i> Nouveau'), ['action' => 'add'], ['escape' => false, 'class' => 'btn-primary']) ?>
                    </div>
                </div>

                <!-- STATS GRID -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="icon blue"><i class="fas fa-chart-line"></i></div>
                        <div class="data">
                            <span class="label">CA Mensuel</span>
                            <span class="value"><?= number_format($stats['ca_mensuel'], 0, '.', ' ') ?> <small>F</small></span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="icon red"><i class="fas fa-hand-holding-usd"></i></div>
                        <div class="data">
                            <span class="label">Arriérés</span>
                            <span class="value text-danger"><?= number_format($stats['dette_totale'], 0, '.', ' ') ?> <small>F</small></span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="icon green"><i class="fas fa-trophy"></i></div>
                        <div class="data">
                            <span class="label">Top : <?= $stats['top_agence']->name ?? 'N/A' ?></span>
                            <span class="value"><?= number_format($stats['top_agence']->total ?? 0, 0, '.', ' ') ?> <small>F</small></span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="icon yellow"><i class="fas fa-percent"></i></div>
                        <div class="data">
                            <span class="label">Recouvrement</span>
                            <span class="value"><?= $rand ?>%</span>
                        </div>
                    </div>
                </div>

                <!-- TRANSACTIONS -->
                <div class="main-card shadow-lg">
                    <div class="card-header-flex">
                        <h4>Dernières Transactions</h4>
                        <div class="search-box">
                            <input type="text" placeholder="Rechercher...">
                        </div>
                    </div>

                    <!-- Table visible sur Desktop uniquement -->
                    <div class="desktop-only">
                        <table class="table-clean">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Référence</th>
                                    <th>Client / Agence</th>
                                    <th class="text-right">Montant</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><?= $order->created->format('d/m/Y H:i') ?></td>
                                    <td><span class="order-id"><?= $order->order_number ?></span></td>
                                    <td>
                                        <strong><?= h($order->customer->name) ?></strong><br>
                                        <span class="agency-tag"><?= h($order->agency->name) ?></span>
                                    </td>
                                    <td class="text-right amount-cell"><?= number_format($order->total_amount, 0, '.', ' ') ?> F</td>
                                    <td class="text-center">
                                        <span class="status-pill <?= ($order->status >= 4)? 'delivered' : '' ?>"><?= $order->status_label ?></span>
                                    </td>
                                    <td class="text-right">
                                        <?= $this->Html->link('<i class="fas fa-file-invoice"></i>', ['action' => 'view', $order->uuid], ['escape' => false, 'class' => 'action-link']) ?>
                                        <?= $this->Html->link('<i class="fas fa-print"></i>', ['action' => 'print', $order->uuid], ['escape' => false, 'class' => 'action-link', 'target' => '_blank']) ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Liste en mode Cartes (Mobile only) -->
                    <div class="mobile-only">
                        <?php foreach ($orders as $order): ?>
                        <div class="transaction-mobile-card">
                            <div class="tmc-header">
                                <span class="order-id"><?= $order->order_number ?></span>
                                <span class="status-pill <?= ($order->status >= 4)? 'delivered' : '' ?>"><?= $order->status_label ?></span>
                            </div>
                            <div class="tmc-body">
                                <strong><?= h($order->customer->name) ?></strong>
                                <span class="agency-tag"><?= h($order->agency->name) ?></span>
                                <div class="tmc-amount"><?= number_format($order->total_amount, 0, '.', ' ') ?> F</div>
                                <?php if($order->amount_due > 0): ?>
                                    <small class="text-danger">Dû: <?= number_format($order->amount_due, 0, '.', ' ') ?> F</small>
                                <?php endif; ?>
                            </div>
                            <div class="tmc-footer">
                                <small><?= $order->created->format('d/m/Y H:i') ?></small>
                                <div class="actions">
                                    <?= $this->Html->link('<i class="fas fa-file-invoice"></i> Voir', ['action' => 'view', $order->uuid], ['escape' => false, 'class' => 'btn-sm']) ?>
                                    <?= $this->Html->link('<i class="fas fa-print"></i> Imprimer', ['action' => 'print', $order->uuid], ['escape' => false, 'class' => 'btn-sm', 'target' => '_blank']) ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    /* BASE LAYOUT */
    .dashboard-container { background: #f4f7f6; padding: 15px; min-height: 100vh; }
    .app-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .header-text h1 { font-size: 1.5rem; font-weight: 800; margin: 0; color: #1a2a3a; }
    .header-actions { display: flex; gap: 8px; }

    /* BUTTONS */
    .btn-primary { background: #2c3e50; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
    .btn-icon { border: 1px solid #34495e; color: #34495e; padding: 8px 12px; border-radius: 8px; }
    .btn-sm { font-size: 0.8rem; text-decoration: none; color: #34495e; border: 1px solid #ddd; padding: 4px 8px; border-radius: 4px; }

    /* STATS GRID */
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 15px; margin-bottom: 25px; }
    .stat-card { background: #fff; padding: 15px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .stat-card .icon { width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    .icon.blue { background: #e3f2fd; color: #1976d2; }
    .icon.red { background: #fdf2f2; color: #d32f2f; }
    .icon.green { background: #f1f8e9; color: #388e3c; }
    .icon.yellow { background: #fff8e1; color: #fbc02d; }
    .stat-card .value { font-size: 1.3rem; font-weight: 800; }

    /* MAIN CARD & SEARCH */
    .main-card { background: #fff; border-radius: 15px; overflow: hidden; }
    .card-header-flex { padding: 15px; border-bottom: 1px solid #f0f0f0; }
    .search-box input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 8px; margin-top: 10px; }

    /* TABLE DESKTOP */
    .table-clean { width: 100%; border-collapse: collapse; }
    .table-clean td, .table-clean th { padding: 12px 15px; text-align: left; border-bottom: 1px solid #f8f9fa; }
    .agency-tag { font-size: 0.7rem; background: #ebf5fb; color: #2980b9; padding: 2px 6px; border-radius: 4px; }
    .status-pill { padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; background: #eee; }
    .status-pill.delivered { background: #e8f5e9; color: #2e7d32; }

    /* MOBILE LIST DESIGN */
    .mobile-only { display: none; }
    .transaction-mobile-card { padding: 15px; border-bottom: 1px solid #eee; }
    .tmc-header { display: flex; justify-content: space-between; margin-bottom: 10px; }
    .tmc-body { margin-bottom: 10px; }
    .tmc-amount { font-size: 1.2rem; font-weight: 800; margin-top: 5px; }
    .tmc-footer { display: flex; justify-content: space-between; align-items: center; }
    .tmc-footer .actions { display: flex; gap: 5px; }

    /* RESPONSIVE QUERIES */
    @media (max-width: 768px) {
        .app-header { flex-direction: column; align-items: flex-start; gap: 15px; }
        .header-actions { width: 100%; }
        .header-actions a { flex: 1; text-align: center; }
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .desktop-only { display: none; }
        .mobile-only { display: block; }
        .dashboard-container { padding: 10px; }
    }

    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
        .stat-card { padding: 20px; }
    }
</style>