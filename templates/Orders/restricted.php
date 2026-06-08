<?php 
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Order> $orders
 */

    $session = $this->request->getSession();
    $role = $session->read('Config.role');
    
    // Helpers de droits
    $isOwner = ($role === 'owner');
    $isManager = ($role === 'manager');
    $isCashier = ($role === 'cashier');
    $isDeliver = ($role === 'deliver');

    // Calculs de stats
    $dette = $stats['dette_totale'] ?? 0;
    $livre = $stats['ca_delivered'] ?? 0;
    $ecart = $livre - $dette;
    $recouvrement = ($livre > 0) ? round(($ecart / $livre) * 100, 1) : 0;
?>

<div class="row">
    <?= $this->element('Orders/sidebar') ?>
    
    <div class="column column-80 main-content">
        <div class="orders index content">
            
            <!-- Header Adaptatif -->
            <div class="header-section">
                <div class="header-titles">
                    <h1><?= __('Flux Commercial') ?></h1>
                    <p class="sub-text"><i class="fas fa-calendar-alt"></i> <?= \Cake\I18n\DateTime::now()->format('M Y') ?> | Vue Groupe</p>
                </div>
                <div class="header-actions">
                    <!-- <?= $this->Html->link(__('<i class="fas fa-file-export"></i> Export'), ['action' => 'export'], ['escape' => false, 'class' => 'btn-outline']) ?> -->
                    <?= $this->Html->link(__('<i class="fas fa-plus"></i> Commande'), ['action' => 'addStaff'], ['escape' => false, 'class' => 'btn-primary']) ?>
                </div>
            </div>

            <!-- Grille de Statistiques -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon-box blue"><i class="fas fa-chart-line"></i></div>
                    <div class="stat-data">
                        <span class="stat-label"><?= __('CA Mensuel') ?></span>
                        <span class="stat-value"><?= number_format($stats['ca_mensuel'], 0, '.', ' ') ?> <small>F</small></span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="icon-box green"><i class="fas fa-truck"></i></div>
                    <div class="stat-data">
                        <span class="stat-label"><?= __('Livré') ?></span>
                        <span class="stat-value text-success"><?= number_format($livre, 0, '.', ' ') ?> <small>F</small></span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="icon-box red"><i class="fas fa-hand-holding-usd"></i></div>
                    <div class="stat-data">
                        <span class="stat-label"><?= __('Arriérés') ?></span>
                        <span class="stat-value text-danger"><?= number_format($dette, 0, '.', ' ') ?> <small>F</small></span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="icon-box yellow"><i class="fas fa-percent"></i></div>
                    <div class="stat-data">
                        <span class="stat-label"><?= __('Recouvrement') ?></span>
                        <span class="stat-value"><?= $recouvrement ?>%</span>
                    </div>
                </div>
            </div>

            <!-- Table de Données -->
            <div class="data-card">
                <div class="card-header">
                    <h4><?= __('Dernières commandes') ?></h4>
<!-- Dans la section .card-header, on modifie le search-container -->
                    <div class="search-container">
                        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'filter-form']) ?>
                        <div class="filter-group">
                            <?php if ($showAgencySelect): ?>
                                <?= $this->Form->control('agency_id', [
                                    'label' => false,
                                    'options' => $agencies,
                                    'empty' => __('Toutes les agences'),
                                    'class' => 'select-filter',
                                    'value' => $this->request->getQuery('agency_id'),
                                    'onchange' => 'this.form.submit()'
                                ]) ?>
                            <?php endif; ?>

                            <div class="search-box">
                                <?= $this->Form->control('q', [
                                    'label' => false,
                                    'placeholder' => __('Réf ou Nom client...'),
                                    'value' => $this->request->getQuery('q'),
                                    'templates' => ['inputContainer' => '{{content}}']
                                ]) ?>
                                <button type="submit" class="btn-search"><i class="fas fa-search"></i></button>
                            </div>

                            <?php if ($this->request->getQuery('q') || $this->request->getQuery('agency_id')): ?>
                                <?= $this->Html->link('<i class="fas fa-times"></i>', ['action' => 'restricted'], ['escape' => false, 'class' => 'btn-reset']) ?>
                            <?php endif; ?>
                        </div>
                        <?= $this->Form->end() ?>
                    </div>
                </div>
                
                <table class="responsive-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Référence</th>
                            <th>Client / Agence</th>
                            <th class="text-right">Montant</th>
                            <th class="text-right">Dû</th>
                            <th class="text-center">Statut</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td data-label="Date">
                                <strong><?= $order->created->format('d/m/Y') ?></strong>
                                <span class="time-small"><?= $order->created->format('H:i') ?></span>
                            </td>
                            <td data-label="Ref"><span class="ref-tag"><?= $order->order_number ?></span></td>
                            <td data-label="Client">
                                <div class="client-info">
                                    <span class="client-name"><?= h($order->customer->name) ?></span>
                                    <span class="agency-tag"><?= h($order->agency->name) ?></span>
                                </div>
                            </td>
                            <td data-label="Montant" class="text-right">
                                <span class="amount"><?= number_format($order->total_amount, 0, '.', ' ') ?> F</span>
                            </td>
                            <td data-label="Reste" class="text-right">
                                <span class="amount text-danger"><?= number_format($order->amount_due, 0, '.', ' ') ?> F</span>
                            </td>
                            <td data-label="Statut" class="text-center">
                                <span class="badge <?= ($order->status >= 4)? 'delivered' : 'pending' ?>">
                                    <?= h($order->status_label) ?>
                                </span>
                            </td>
                            <td class="actions text-right">
                                <?php if ($order->status === 1): ?>
                                    <?= $this->Form->postLink('<i class="fas fa-check"></i>', ['action' => 'changeStatus', $order->uuid, 'accept'], ['escape' => false, 'confirm' => __('Accepter ?'), 'class' => 'act-btn ok']) ?>

                                    <?= $this->Form->postLink(
                                                '<i class="fas fa-trash"></i>',
                                                ['action' => 'delete', $order->uuid],
                                                ['escape' => false, 'class' => 'action-link', 'confirm' => __('Voulez-vous vraiment supprimer cette commande ?')]
                                            ) ?>
                                <?php endif ?>
                                
                                <?= $this->Html->link('<i class="fas fa-eye"></i>', ['action' => 'view', $order->uuid], ['escape' => false, 'class' => 'act-btn view']) ?>
                                
                                <?php if ($isManager || $isCashier || $isOwner): ?>
                                    <?php if ($order->status === 2): ?>
                                        <?= $this->Form->postLink(
                                                '<i class="fas fa-check-double"></i>',
                                                ['action' => 'changeStatus', $order->uuid, 'confirm'],
                                                ['escape' => false, 'class' => 'action-link', 'confirm' => __('Confirmer ?')]
                                            ) ?>
                                        <?= $this->Form->postLink(
                                                '<i class="fas fa-times"></i>',
                                                ['action' => 'changeStatus', $order->uuid, 'cancel'],
                                                ['escape' => false, 'class' => 'action-link', 'confirm' => __('Annuler ?')]
                                            ) ?>
                                    <?php endif ?>
                                    <?php if ($order->status === 3): ?>

                                        <?= $this->Html->link('<i class="fas fa-check-circle"></i>', ['action' => 'editDetails', $order->uuid], ['escape' => false, 'class' => 'action-link']) ?>
                                    <?php endif ?>
                                        <?= $this->Html->link('<i class="fas fa-edit"></i>', ['action' => 'editStaff', $order->uuid], ['escape' => false, 'class' => 'action-link']) ?>
                                    <?= $this->Html->link('<i class="fas fa-print"></i>', ['action' => 'print', $order->uuid], ['escape' => false, 'target' => '_blank', 'class' => 'act-btn print']) ?>
                                <?php endif ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* --- VARIABLES & RESET --- */
    :root {
        --bg-body: #f4f7f6;
        --card-bg: #ffffff;
        --primary: #2c3e50;
        --accent: #1976d2;
        --success: #27ae60;
        --danger: #e74c3c;
        --text-main: #1a2a3a;
        --text-muted: #7f8c8d;
    }

    .orders.index.content { background: var(--bg-body); padding: 20px; border-radius: 15px; }

    /* --- HEADER --- */
    .header-section { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
    .header-titles h1 { font-weight: 800; color: var(--text-main); margin: 0; font-size: 1.8rem; }
    .sub-text { color: var(--text-muted); font-size: 0.9rem; margin-top: 5px; }
    .header-actions { display: flex; gap: 10px; }
    
    .btn-primary { background: var(--primary); color: #fff; padding: 10px 20px; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .btn-outline { border: 1px solid var(--primary); color: var(--primary); padding: 10px 20px; border-radius: 8px; font-weight: 600; }

    /* --- STATS GRID --- */
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 30px; }
    .stat-card { background: var(--card-bg); padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; border: 1px solid rgba(0,0,0,0.05); }
    .icon-box { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
    .icon-box.blue { background: #e3f2fd; color: #1976d2; }
    .icon-box.green { background: #e8f5e9; color: #2e7d32; }
    .icon-box.red { background: #fdf2f2; color: #d32f2f; }
    .icon-box.yellow { background: #fff8e1; color: #fbc02d; }
    
    .stat-label { display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; }
    .stat-value { display: block; font-size: 1.4rem; font-weight: 800; color: var(--primary); }

    /* --- DATA CARD & TABLE --- */
    .data-card { background: var(--card-bg); border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); overflow: hidden; }
    .card-header { padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f0f0f0; flex-wrap: wrap; gap: 10px; }
    .search-container input { padding: 8px 15px; border-radius: 20px; border: 1px solid #eee; width: 250px; }

    .responsive-table { width: 100%; border-collapse: collapse; }
    .responsive-table th { background: #fcfcfc; padding: 15px; text-align: left; color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase; border-bottom: 2px solid #f8f9fa; }
    .responsive-table td { padding: 15px; border-bottom: 1px solid #f8f9fa; vertical-align: middle; }

    .ref-tag { background: #f1f3f5; padding: 4px 8px; border-radius: 6px; font-family: monospace; font-weight: 700; color: var(--primary); }
    .agency-tag { font-size: 0.65rem; background: #ebf5fb; color: #2980b9; padding: 2px 6px; border-radius: 4px; font-weight: bold; display: inline-block; margin-top: 3px; }
    .time-small { display: block; font-size: 0.75rem; color: var(--text-muted); }
    .amount { font-weight: 800; font-size: 1rem; color: var(--primary); }

    .badge { padding: 5px 12px; border-radius: 15px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
    .badge.delivered { background: #e8f5e9; color: #2e7d32; }
    .badge.pending { background: #fff3e0; color: #ef6c00; }

    /* ACTIONS */
    .act-btn { margin-left: 8px; font-size: 1.1rem; color: #bdc3c7; transition: 0.3s; }
    .act-btn.ok:hover { color: var(--success); }
    .act-btn.view:hover { color: var(--accent); }
    .act-btn.print:hover { color: var(--primary); }

    /* --- RESPONSIVE MOBILE --- */
    @media (max-width: 768px) {
        .main-content { width: 100% !important; padding: 10px !important; }
        .header-actions { width: 100%; }
        .header-actions a { flex: 1; text-align: center; font-size: 0.8rem; }
        .search-container { width: 100%; }
        .search-container input { width: 100%; }

        /* Conversion Table vers Cards */
        .responsive-table thead { display: none; }
        .responsive-table tbody tr { 
            display: block; margin: 15px; border: 1px solid #eee; 
            border-radius: 12px; padding: 10px; position: relative; 
            background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }
        .responsive-table td { 
            display: flex; justify-content: space-between; align-items: center; 
            border: none; padding: 8px 5px; text-align: right; 
        }
        .responsive-table td::before { 
            content: attr(data-label); font-weight: 700; color: var(--text-muted); 
            font-size: 0.7rem; text-transform: uppercase; 
        }
        .responsive-table td:first-child { background: #f8f9fa; border-radius: 8px; margin-bottom: 10px; }
        .responsive-table td.actions { justify-content: center; border-top: 1px solid #f0f0f0; margin-top: 10px; padding-top: 15px; }
        .act-btn { font-size: 1.5rem; margin: 0 15px; }
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="q"]');
    
    // Remettre le curseur à la fin du texte lors du chargement
    if (searchInput.value.length > 0) {
        searchInput.focus();
        const val = searchInput.value;
        searchInput.value = '';
        searchInput.value = val;
    }

    let timeout = null;
    searchInput.addEventListener('input', function() { // 'input' est plus fiable que 'keyup'
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            if (this.value.length >= 2 || this.value.length === 0) {
                this.closest('form').submit();
            }
        }, 600); // 600ms pour laisser le temps de taper naturellement
    });
});
</script>