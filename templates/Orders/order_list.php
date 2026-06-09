<?php 
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Order> $orders
 * @var string $status
 * @var array $stats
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
            
            <div class="header-section">
                <div class="header-titles">
                    <h1><?= __('Flux Commercial') ?></h1>
                    <p class="sub-text"><i class="fas fa-calendar-alt"></i> <?= date('F Y') ?> | Vue Groupe</p>
                </div>
                <div class="header-actions">
                    <?= $this->Html->link(__('<i class="fas fa-plus"></i> Commande'), ['action' => 'addStaff'], ['escape' => false, 'class' => 'btn-primary']) ?>
                    <?php if ($isOwner || $isManager): ?>
                        <?= $this->Form->postLink(
                            __('<i class="fas fa-undo-alt"></i> RAZ sans BL'), 
                            ['action' => 'resetOrdersWithoutDeliveryNotes'], 
                            [
                                'escape' => false, 
                                'class' => 'btn-outline btn-danger-outline',
                                'confirm' => __("Attention, cette action va réinitialiser toutes les commandes qui n'ont pas encore de Bon de Livraison. Elles retourneront à l'étape précédente (Statut 3) pour pouvoir être modifiées ou corrigées. Souhaitez-vous continuer ?")
                            ]
                        ) ?>
                        <?= $this->Form->postLink(
                            __('<i class="fas fa-sync"></i>'), 
                            ['action' => 'fixPartialDeliveries'], 
                            [
                                'escape' => false, 
                                'class' => 'btn-outline',
                                'title' => __('Actualiser'),
                                'confirm' => __("Attention, Souhaitez-vous continuer ?")
                            ]
                        ) ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon-box blue"><i class="fas fa-truck-loading"></i></div>
                    <div>
                        <span class="stat-label">Livré</span>
                        <span class="stat-value"><?= number_format($livre, 0, '.', ' ') ?> F</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="icon-box red"><i class="fas fa-exclamation-circle"></i></div>
                    <div>
                        <span class="stat-label">Dette</span>
                        <span class="stat-value"><?= number_format($dette, 0, '.', ' ') ?> F</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="icon-box green"><i class="fas fa-chart-line"></i></div>
                    <div>
                        <span class="stat-label">Recouvrement</span>
                        <span class="stat-value"><?= $recouvrement ?> %</span>
                    </div>
                </div>
            </div>

            <div class="data-card">
                <div class="card-header">
                    <div class="search-container">
                        <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => 'query', 'class' => 'search-form']) ?>
                            <div class="search-input-group">
                                <?= $this->Form->control('q', [
                                    'label' => false,
                                    'placeholder' => __('Rechercher réf. ou client...'),
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'value' => $this->request->getQuery('q'),
                                    'autocomplete' => 'off'
                                ]) ?>
                                <button type="submit" class="btn-search"><i class="fas fa-search"></i></button>
                                <?php if ($this->request->getQuery('q')): ?>
                                    <?= $this->Html->link('<i class="fas fa-times"></i>', ['action' => 'restricted'], ['escape' => false, 'class' => 'btn-clear']) ?>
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
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td data-label="Date">
                                <div class="date-wrapper">
                                    <strong><?= $order->created->format('d/m/Y') ?></strong>
                                    <span class="time-small"><?= $order->created->format('H:i') ?></span>
                                </div>
                            </td>
                            <td data-label="Ref"><span class="ref-tag"><?= $order->order_number ?></span></td>
                            <td data-label="Client">
                                <div class="client-info">
                                    <span class="client-name"><?= h($order->customer->name) ?></span>
                                    <?php if ($isOwner && !empty($order->agency)): ?>
                                        <span class="agency-tag"><?= h($order->agency->name) ?></span>
                                    <?php endif ?>
                                </div>
                            </td>
                            <td data-label="Montant" class="text-right">
                                <div class="amount-wrapper">
                                    <span class="amount text-danger" title="Reste à payer"><?= number_format($order->amount_due, 0, '.', ' ') ?> F</span>
                                    <span class="amount-separator">/</span>
                                    <span class="amount-total" title="Montant total"><?= number_format($order->total_amount, 0, '.', ' ') ?> F</span>
                                </div>
                            </td>
                            <td class="actions text-right">
                                <div class="actions-wrapper">
                                    <?= $this->Html->link('<i class="fas fa-eye"></i>', 
                                                        ['action' => 'view', $order->uuid], 
                                                        ['escape' => false, 'title' => __('Voir'), 'class' => 'act-btn view']) ?>
                                    
                                    <?php if ($status === 'canceled'): ?>
                                        <?= $this->Form->postLink('<i class="fas fa-undo"></i>', 
                                                        ['action' => 'changeStatus', $order->uuid, 'restore'], 
                                                        ['escape' => false, 'confirm' => __('Restaurer cette commande ?'), 'class' => 'act-btn ok']) ?>
                                    <?php endif ?>
                                    
                                    <?php if ($status === 'accepted'): ?>
                                        <?= $this->Form->postLink('<i class="fas fa-check-double"></i>', 
                                                        ['action' => 'changeStatus', $order->uuid, 'confirm'], 
                                                        ['escape' => false, 'title' => __('Confirmer'), 'confirm' => __('Confirmer la commande ?'), 'class' => 'act-btn ok']) ?>
                                        <?= $this->Form->postLink('<i class="fas fa-times-circle"></i>', 
                                                        ['action' => 'changeStatus', $order->uuid, 'cancel'], 
                                                        ['escape' => false, 'title' => __('Annuler'), 'confirm' => __('Annuler la commande ?'), 'class' => 'act-btn danger']) ?>
                                    <?php endif ?>
                                    
                                    <?php if ($status === 'confirmed'): ?>
                                        <?php if ($isManager && $order->amount_due == 0): ?>
                                            <?= $this->Form->postLink('<i class="fas fa-times-circle"></i>', 
                                                            ['action' => 'changeStatus', $order->uuid, 'cancel'], 
                                                            ['escape' => false, 'title' => __('Annuler'), 'confirm' => __('Annuler la commande ?'), 'class' => 'act-btn danger']) ?>
                                        <?php endif ?>
                                        <?php if ($order->status == 3 && $order->amount_due > 0): ?>
                                            <?= $this->Form->postLink('<i class="fas fa-clipboard-check"></i>', 
                                                            ['action' => 'changeStatus', $order->uuid, 'delivered'],
                                                            ['escape' => false, 'title' => __('Terminer la livraison'), 'confirm' => __('Marquer comme terminée ?'), 'class' => 'act-btn success']) ?>
                                        <?php endif ?>
                                        <?= $this->Html->link('<i class="fas fa-dolly"></i>', 
                                                        ['controller' => 'DeliveryNotes', 'action' => 'addStaff', $order->uuid], 
                                                        ['escape' => false, 'title' => __('Livrer'), 'class' => 'act-btn primary']) ?>
                                        <?= $this->Html->link('<i class="fas fa-sliders-h"></i>', 
                                                        ['action' => 'editDetails', $order->uuid], 
                                                        ['escape' => false, 'title' => __('Quantités'), 'class' => 'act-btn']) ?>
                                        <?php if ($isManager && $order->amount_due == 0): ?>
                                            <?= $this->Html->link('<i class="fas fa-edit"></i>', 
                                                            ['action' => 'editStaff', $order->uuid], 
                                                            ['escape' => false, 'title' => __('Modifier'), 'class' => 'act-btn']) ?>
                                        <?php endif ?>
                                    <?php endif ?>
                                    
                                    <?php if ($status === 'all' && $order->status == 2): ?>
                                        <?= $this->Form->postLink('<i class="fas fa-check-double"></i>', 
                                                        ['action' => 'changeStatus', $order->uuid, 'confirm'], 
                                                        ['escape' => false, 'title' => __('Confirmer'), 'confirm' => __('Confirmer la commande ?'), 'class' => 'act-btn ok']) ?>
                                        <?= $this->Form->postLink('<i class="fas fa-times-circle"></i>', 
                                                        ['action' => 'changeStatus', $order->uuid, 'cancel'], 
                                                        ['escape' => false, 'title' => __('Annuler'), 'confirm' => __('Annuler la commande ?'), 'class' => 'act-btn danger']) ?>
                                        <?= $this->Html->link('<i class="fas fa-edit"></i>', 
                                                            ['action' => 'editStaff', $order->uuid], 
                                                            ['escape' => false, 'title' => __('Modifier'), 'class' => 'act-btn']) ?>
                                    <?php endif ?>
                                    
                                    <?= $this->Html->link('<i class="fas fa-print"></i>', 
                                                        ['action' => 'print', $order->uuid], 
                                                        ['escape' => false, 'target' => '_blank', 'title' => __('Imprimer'), 'class' => 'act-btn print']) ?>
                                </div>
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
    /* --- VARIABLES STRUCTURELLES --- */
    :root {
        --bg-body: #f8f9fa;
        --card-bg: #ffffff;
        --primary: #2c3e50;
        --accent: #1976d2;
        --success: #27ae60;
        --danger: #e74c3c;
        --text-main: #1a2a3a;
        --text-muted: #7f8c8d;
        --border-color: #eaeaea;
        --radius: 12px;
    }

    /* --- BASE MOBILE FIRST (Par défaut) --- */
    .orders.index.content { background: var(--bg-body); padding: 12px; border-radius: var(--radius); }
    .main-content { width: 100% !important; padding: 0 !important; }

    /* HEADER & ACTIONS */
    .header-section { display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px; }
    .header-titles h1 { font-weight: 800; color: var(--text-main); margin: 0; font-size: 1.5rem; }
    .sub-text { color: var(--text-muted); font-size: 0.85rem; margin: 4px 0 0 0; }
    
    .header-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 8px; width: 100%; }
    .btn-primary, .btn-outline { 
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        padding: 12px; border-radius: 8px; font-weight: 600; font-size: 0.9rem; text-align: center;
        transition: background 0.2s; min-height: 44px; /* Zone cible tactile minimale */
    }
    .btn-primary { background: var(--primary); color: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
    .btn-outline { border: 1px solid var(--primary); color: var(--primary); background: transparent; }
    .btn-danger-outline { border-color: var(--danger); color: var(--danger); }

    /* DASHBOARD STATS MOBILE */
    .stats-grid { display: grid; grid-template-columns: 1fr; gap: 10px; margin-bottom: 20px; }
    .stat-card { background: var(--card-bg); padding: 15px; border-radius: var(--radius); display: flex; align-items: center; gap: 15px; border: 1px solid var(--border-color); }
    .icon-box { width: 44px; height: 44px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
    .icon-box.blue { background: #e3f2fd; color: #1976d2; }
    .icon-box.green { background: #e8f5e9; color: #2e7d32; }
    .icon-box.red { background: #fdf2f2; color: #d32f2f; }
    
    .stat-label { display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px; }
    .stat-value { display: block; font-size: 1.25rem; font-weight: 800; color: var(--primary); margin-top: 2px; }

    /* BARRE DE RECHERCHE MOBILE */
    .data-card { background: var(--card-bg); border-radius: var(--radius); box-shadow: 0 4px 12px rgba(0,0,0,0.02); overflow: hidden; border: 1px solid var(--border-color); }
    .card-header { padding: 15px; border-bottom: 1px solid var(--border-color); }
    .search-container { width: 100%; }
    .search-input-group { display: flex; align-items: center; background: #f1f3f5; border-radius: 30px; padding: 4px 6px 4px 15px; border: 1px solid transparent; }
    .search-input-group:focus-within { border-color: var(--accent); background: #fff; }
    .search-input-group input { border: none; background: transparent; padding: 8px 0; width: 100%; font-size: 0.95rem; color: var(--text-main); outline: none; }
    .btn-search, .btn-clear { background: transparent; border: none; color: var(--text-muted); padding: 8px 12px; font-size: 1rem; cursor: pointer; }
    .btn-clear { color: var(--danger); }

    /* CONFIGURATION CARDS MOBILE (Table masquée) */
    .responsive-table { width: 100%; border-collapse: collapse; }
    .responsive-table thead { display: none; } /* On cache les headers sur mobile */
    
    .responsive-table tbody tr { 
        display: block; margin: 12px; border: 1px solid var(--border-color); 
        border-radius: var(--radius); padding: 12px; background: #fff; 
        box-shadow: 0 2px 6px rgba(0,0,0,0.01);
    }
    .responsive-table td { 
        display: flex; justify-content: space-between; align-items: center; 
        border: none; padding: 8px 0; text-align: right; font-size: 0.9rem;
    }
    .responsive-table td::before { 
        content: attr(data-label); font-weight: 700; color: var(--text-muted); 
        font-size: 0.75rem; text-transform: uppercase; text-align: left;
    }
    
    /* Adaptations spécifiques des cellules en mode Card */
    .responsive-table td[data-label="Date"] { background: #f8f9fa; margin: -12px -12px 10px -12px; padding: 10px 12px; border-radius: 10px 10px 0 0; border-bottom: 1px solid var(--border-color); }
    .date-wrapper { display: flex; flex-direction: row; gap: 8px; align-items: center; width: 100%; justify-content: space-between; }
    .time-small { color: var(--text-muted); font-size: 0.8rem; }
    
    .ref-tag { background: #eef2f7; padding: 4px 8px; border-radius: 6px; font-family: monospace; font-weight: 700; color: var(--primary); font-size: 0.85rem; }
    .client-info { display: flex; flex-direction: column; align-items: flex-end; }
    .client-name { font-weight: 600; color: var(--text-main); }
    .agency-tag { font-size: 0.65rem; background: #ebf5fb; color: #2980b9; padding: 2px 6px; border-radius: 4px; font-weight: bold; margin-top: 3px; }
    
    .amount-wrapper { display: flex; align-items: center; gap: 4px; font-weight: 800; }
    .amount-separator { color: #ccc; }
    .amount-total { color: var(--text-main); }

    /* BLOC ACTIONS TACTILES MOBILE */
    .responsive-table td.actions { 
        display: block; text-align: center; border-top: 1px solid var(--border-color); 
        margin-top: 10px; padding-top: 12px; width: 100%; 
    }
    .responsive-table td.actions::before { display: none; }
    .actions-wrapper { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
    
    /* Boutons d'action ronds et larges pour le pouce */
    .act-btn { 
        display: inline-flex; align-items: center; justify-content: center;
        width: 42px; height: 42px; border-radius: 50%; background: #f1f3f5;
        color: var(--primary); font-size: 1.1rem; transition: background 0.2s, color 0.2s;
    }
    .act-btn.view { background: #e3f2fd; color: var(--accent); }
    .act-btn.ok { background: #e8f5e9; color: var(--success); }
    .act-btn.success { background: #e8f5e9; color: var(--success); }
    .act-btn.danger { background: #fdf2f2; color: var(--danger); }
    .act-btn.primary { background: #e2f0fd; color: var(--accent); }
    .act-btn.print { background: #f8f9fa; color: #7f8c8d; border: 1px solid #ddd; }

    /* --- RESPONSIVE DESKTOP (Agrandissement progressif) --- */
    @media (min-width: 768px) {
        .orders.index.content { padding: 24px; }
        .header-section { flex-direction: row; justify-content: space-between; align-items: center; }
        .header-titles h1 { font-size: 1.8rem; }
        .header-actions { width: auto; flex-direction: row; display: flex; }
        .btn-primary, .btn-outline { padding: 10px 20px; width: auto; min-height: auto; }

        .stats-grid { grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .card-header { padding: 20px; }
        .search-container { width: auto; }
        .search-input-group input { width: 250px; }

        /* Retour au comportement de tableau standard */
        .responsive-table thead { display: table-header-group; }
        .responsive-table tbody tr { display: table-row; background: transparent; box-shadow: none; border-radius: 0; }
        .responsive-table tbody tr:hover { background: #fafbfc; }
        .responsive-table td { display: table-cell; padding: 15px; border-bottom: 1px solid #f1f3f5; text-align: left; font-size: 0.95rem; }
        .responsive-table td::before { display: none; }
        
        .responsive-table td[data-label="Date"] { background: transparent; margin: 0; padding: 15px; border-radius: 0; border-bottom: 1px solid #f1f3f5; }
        .date-wrapper { flex-direction: column; gap: 2px; align-items: flex-start; }
        .client-info { align-items: flex-start; }
        
        .responsive-table td.actions { display: table-cell; text-align: right; width: auto; }
        .actions-wrapper { justify-content: flex-end; gap: 6px; }
        .act-btn { width: 32px; height: 32px; font-size: 0.95rem; background: transparent !important; color: #bdc3c7; border: none !important; }
        .act-btn:hover { background: #f1f3f5 !important; }
        .act-btn.view:hover { color: var(--accent); }
        .act-btn.ok:hover { color: var(--success); }
        .act-btn.danger:hover { color: var(--danger); }
        .act-btn.print:hover { color: var(--primary); }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="q"]');
    if (!searchInput) return;
    
    // Positionne le curseur à la fin du texte existant au focus initial
    if (searchInput.value.length > 0) {
        searchInput.focus();
        const val = searchInput.value;
        searchInput.value = '';
        searchInput.value = val;
    }

    let timeout = null;
    searchInput.addEventListener('input', function() {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            // Soumission auto si 2 caractères ou champ vidé (optimisé pour saisie mobile rapide)
            if (this.value.length >= 2 || this.value.length === 0) {
                this.closest('form').submit();
            }
        }, 500); // Réduit à 500ms pour une meilleure réactivité
    });
});
</script>