<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Customer> $customers
 * @var object $globalStats
 * @var array $agencies (Liste des agences passée depuis le Controller, ex: ['all' => 'Toutes les agences', '1' => 'Agence Nord', ...])
 */
use Cake\I18n\FrozenTime;

// Fallback si la variable $agencies n'est pas définie dans le controller
$agencies = $agencies ?? ['all' => __('Toutes les agences')];
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="pos-mobile-wrapper">
            <!-- HEADER STRATÉGIQUE MULTI-AGENCE -->
            <div class="mobile-header">
                <div class="header-main">
                    <h2 class="page-title"><i class="fas fa-users text-primary"></i> <?= __('Clients') ?></h2>
                    <div class="header-actions">
                        <?= $this->Html->link('<i class="fas fa-plus"></i><span class="sr-only">' . __('Nouveau Client') . '</span>', ['action' => 'add'], [
                            'escape' => false, 
                            'class' => 'fab-add',
                            'title' => __('Nouveau Client')
                        ]) ?>
                    </div>
                </div>

                <!-- ZONE DE RECHERCHE & FILTRE AGENCE -->
                <div class="search-filter-bar">
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="customerSearch" class="form-control-search" placeholder="<?= __('Rechercher un client, téléphone...') ?>" autocomplete="off">
                        <button type="button" id="clearSearch" class="btn-clear-search" style="display: none;"><i class="fas fa-times-circle"></i></button>
                    </div>
                    <div class="filter-box">
                        <select id="agencyFilter" class="form-select-agency">
                            <?php foreach ($agencies as $id => $name): ?>
                                <option value="<?= h($id) ?>"><?= h($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <!-- KPI SCROLLABLE (Pattern App Mobile) -->
                <div class="kpi-scroll-container">
                    <div class="kpi-mini-card gradient-blue">
                        <span class="kpi-label"><?= __('CA Global') ?></span>
                        <span class="kpi-val"><span id="kpi-ca"><?= number_format($globalStats->total_ca ?? 0, 0, '.', ' ') ?></span> <small>F</small></span>
                    </div>
                    <div class="kpi-mini-card">
                        <span class="kpi-label"><?= __('Panier Moyen') ?></span>
                        <span class="kpi-val"><span id="kpi-basket"><?= number_format($globalStats->avg_basket ?? 0, 0, '.', ' ') ?></span> <small>F</small></span>
                    </div>
                    <div class="kpi-mini-card">
                        <span class="kpi-label"><?= __('Total Clients') ?></span>
                        <span class="kpi-val" id="kpi-count"><?= is_countable($customers) ? count($customers) : '0' ?></span>
                    </div>
                </div>
            </div>

            <!-- MESSAGE SI LISTE VIDE -->
            <div id="noCustomerMessage" class="empty-state-message" style="display: none;">
                <i class="fas fa-search shadow-icon"></i>
                <p><?= __('Aucun client ne correspond à votre recherche.') ?></p>
            </div>

            <!-- LISTE DES CARTES CLIENTS -->
            <div class="customer-grid" id="customerContainer">
                <?php foreach ($customers as $customer): ?>
                <?php 
                    // Calcul sécurisé de la santé du client (Récence)
                    $daysSince = 999;
                    $lastDateObj = null;
                    if ($customer->last_order_date) {
                        $lastDateObj = ($customer->last_order_date instanceof FrozenTime) 
                            ? $customer->last_order_date 
                            : new FrozenTime($customer->last_order_date);
                        $daysSince = $lastDateObj->diffInDays(FrozenTime::now());
                    }
                    
                    $statusClass = ($daysSince < 30) ? 'status-active' : (($daysSince < 60) ? 'status-warning' : 'status-danger');
                    $statusLabel = ($daysSince < 30) ? __('Actif') : (($daysSince < 60) ? __('Relance') : __('Perdu'));
                    
                    // Récupération propre de l'ID agence lié au client pour le filtrage JS
                    $customerAgencyId = $customer->agency_id ?? 'all';
                ?>
                
                <div class="customer-card" data-search-string="<?= strtolower($customer->name . ' ' . ($customer->phone ?? '')) ?>" data-agency="<?= h($customerAgencyId) ?>">
                    <div class="card-content">
                        <div class="card-top">
                            <div class="customer-meta">
                                <span class="customer-name"><?= h($customer->name) ?></span>
                                <div class="customer-subtext">
                                    <i class="far fa-clock"></i> 
                                    <?= $lastDateObj ? $lastDateObj->timeAgoInWords() : __('Aucun achat') ?>
                                </div>
                            </div>
                            <div class="health-tag <?= $statusClass ?>">
                                <?= $statusLabel ?>
                            </div>
                        </div>

                        <div class="card-stats">
                            <div class="stat-box">
                                <span class="stat-label"><?= __('Commandes') ?></span>
                                <span class="stat-val"><?= $customer->orders_count ?? 0 ?></span>
                            </div>
                            <div class="stat-box text-right">
                                <span class="stat-label"><?= __('CA Total') ?></span>
                                <span class="stat-val accent"><?= number_format($customer->total_revenue ?? 0, 0, '.', ' ') ?> F</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <?= $this->Html->link(__('<i class="fas fa-eye"></i> Dossier'), ['action' => 'view', $customer->uuid], ['escape' => false, 'class' => 'btn-view']) ?>
                        <?= $this->Html->link('<i class="fas fa-edit"></i><span class="sr-only">' . __('Modifier') . '</span>', ['action' => 'edit', $customer->uuid], ['escape' => false, 'class' => 'btn-edit']) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
/* CONFIGURATION DESIGN SYSTEM */
:root {
    --primary: #4361ee;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --bg-light: #f8fafc;
    --text-main: #1e293b;
    --text-muted: #64748b;
    --border-color: #e2e8f0;
}

.pos-mobile-wrapper {
    background-color: var(--bg-light);
    min-height: 100vh;
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}

/* HEADER COLLANT COMPACT */
.mobile-header {
    background: #ffffff;
    padding: 12px 15px 8px 15px;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
}

.header-main {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.page-title {
    font-size: 1.2rem;
    font-weight: 800;
    color: var(--text-main);
    margin: 0;
}

.fab-add {
    background: var(--primary);
    color: white !important;
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
}

/* COMPOSANTS RECHERCHE & AGENCE */
.search-filter-bar {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 8px;
    margin-bottom: 12px;
}

.search-box {
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 10px;
    color: var(--text-muted);
    font-size: 0.85rem;
    pointer-events: none;
}

.form-control-search {
    width: 100%;
    padding: 8px 28px 8px 30px;
    font-size: 0.85rem;
    background-color: #f1f5f9;
    border: 1px solid transparent;
    border-radius: 10px;
    color: var(--text-main);
    transition: all 0.2s;
}

.form-control-search:focus {
    outline: none;
    background-color: #fff;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
}

.btn-clear-search {
    position: absolute;
    right: 8px;
    background: none;
    border: none;
    color: var(--text-muted);
    padding: 2px;
    cursor: pointer;
    font-size: 0.95rem;
}

.form-select-agency {
    width: 100%;
    padding: 8px 24px 8px 10px;
    font-size: 0.85rem;
    font-weight: 600;
    background-color: #f1f5f9;
    border: 1px solid transparent;
    border-radius: 10px;
    color: var(--text-main);
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 8px center;
    background-size: 12px;
}

.form-select-agency:focus {
    outline: none;
    background-color: #fff;
    border-color: var(--primary);
}

/* CARROUSEL KPI */
.kpi-scroll-container {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding-bottom: 4px;
    scrollbar-width: none;
}
.kpi-scroll-container::-webkit-scrollbar { display: none; }

.kpi-mini-card {
    background: #f1f5f9;
    padding: 8px 12px;
    border-radius: 10px;
    min-width: 120px;
    flex-shrink: 0;
}
.kpi-mini-card.gradient-blue {
    background: linear-gradient(135deg, #4361ee, #3f37c9);
    color: white;
}
.kpi-mini-card.gradient-blue .kpi-label { color: rgba(255,255,255,0.8); }

.kpi-label { font-size: 0.6rem; font-weight: 700; text-transform: uppercase; color: var(--text-muted); display: block; }
.kpi-val { font-size: 1rem; font-weight: 800; }

/* LISTE DE CARTES & ÉTATS */
.customer-grid { padding: 12px 15px; }

.customer-card {
    background: white;
    border-radius: 14px;
    margin-bottom: 12px;
    border: 1px solid var(--border-color);
    overflow: hidden;
}

.card-content { padding: 12px 14px; }

.card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
}

.customer-name {
    display: block;
    font-size: 1rem;
    font-weight: 700;
    color: var(--text-main);
    line-height: 1.2;
}

.customer-subtext {
    font-size: 0.75rem;
    color: var(--text-muted);
    margin-top: 2px;
}

.health-tag {
    font-size: 0.6rem;
    font-weight: 800;
    padding: 3px 6px;
    border-radius: 6px;
    text-transform: uppercase;
}
.status-active { background: #dcfce7; color: #166534; }
.status-warning { background: #fef3c7; color: #92400e; }
.status-danger { background: #fee2e2; color: #991b1b; }

.card-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    padding-top: 10px;
    border-top: 1px dashed var(--border-color);
}
.stat-label { font-size: 0.6rem; color: var(--text-muted); display: block; }
.stat-val { font-size: 0.9rem; font-weight: 700; color: var(--text-main); }
.stat-val.accent { color: var(--primary); }

.card-footer {
    display: flex;
    background: #f8fafc;
    border-top: 1px solid var(--border-color);
}
.btn-view, .btn-edit {
    padding: 10px;
    text-align: center;
    font-size: 0.8rem;
    font-weight: 700;
    text-decoration: none;
}
.btn-view { flex: 1; color: var(--primary); border-right: 1px solid var(--border-color); }
.btn-edit { width: 50px; color: var(--text-muted); }

/* SCREEN-READER ACCESSIBILITÉ */
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    border: 0;
}

/* EMPTY STATE */
.empty-state-message {
    text-align: center;
    padding: 40px 20px;
    color: var(--text-muted);
}
.empty-state-message .shadow-icon {
    font-size: 2.5rem;
    color: #cbd5e1;
    margin-bottom: 12px;
}

/* RESPONSIVE DESKTOP */
@media (min-width: 768px) {
    .customer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 15px;
    }
    .customer-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 12px -3px rgba(0,0,0,0.08);
    }
}
</style>

<!-- SCRIPT DE FILTRAGE ULTRA-RAPIDE EN CÔTÉ CLIENT (VANILLA JS) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('customerSearch');
    const agencyFilter = document.getElementById('agencyFilter');
    const clearSearchBtn = document.getElementById('clearSearch');
    const cards = document.querySelectorAll('.customer-card');
    const noResults = document.getElementById('noCustomerMessage');
    const countKpi = document.getElementById('kpi-count');

    function filterCustomers() {
        const query = searchInput.value.trim().toLowerCase();
        const selectedAgency = agencyFilter.value;
        let visibleCount = 0;

        // Affichage/Masquage du bouton de suppression de recherche
        clearSearchBtn.style.display = query.length > 0 ? 'block' : 'none';

        cards.forEach(card => {
            const searchString = card.getAttribute('data-search-string');
            const agencyId = card.getAttribute('data-agency');

            const matchesSearch = searchString.includes(query);
            const matchesAgency = (selectedAgency === 'all' || agencyId === selectedAgency);

            if (matchesSearch && matchesAgency) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Gestion du message "Vide"
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        
        // Mise à jour en direct du compteur de clients filtrés
        countKpi.textContent = visibleCount;
    }

    // Écouteurs d'événements
    searchInput.addEventListener('input', filterCustomers);
    agencyFilter.addEventListener('change', filterCustomers);
    
    clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        filterCustomers();
        searchInput.focus();
    });
});
</script>