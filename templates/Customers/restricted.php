<?php
/** 
 * @var \App\View\AppView $this 
 * @var iterable<\App\Model\Entity\AgenciesCustomer> $customers 
 * @var object $stats
 */
$session = $this->request->getSession();
$role = $session->read('Config.role');
$currentAgency = $session->read('Config.agency_id');
?>

<div class="row">
    <?= $this->element('sidebar') ?>
    
    <div class="column column-80 dashboard-root">
        
        <!-- HEADER SECTION -->
        <div class="mobile-nav-header">
            <div class="brand-text">
                <span class="badge-agency"><?= __('AGENCE') ?></span>
                <h2><?= __('Portefeuille Clients') ?></h2>
            </div>
            <div class="header-actions">
                <?= $this->Html->link(
                    '<i class="fas fa-plus"></i>', 
                    ['action' => 'restrictedAdd'], 
                    ['escape' => false, 'class' => 'fab-button', 'title' => __('Ajouter un client')]
                ) ?>

                <?= $this->Html->link(
                    '<i class="fas fa-user-plus"></i>', 
                    ['action' => 'importExcel'], 
                    ['escape' => false, 'class' => 'fab-button', 'title' => __('Importer la liste des clients')]
                ) ?>

                <?= $this->Html->link(
                    '<i class="fas fa-file-excel"></i>', 
                    ['controller' => 'Customers', 'action' => 'exportExcel', $currentAgency],
                    ['escape' => false, 'class' => 'fab-button', 'title' => __('Exporter les Clients')]
                ) ?>

                <?= $this->Form->postLink(__('<i class="fas fa-calculator"></i>'),
                                    ['action' => 'refreshDebtLimit'],
                                    [
                                        'escape' => false,
                                        'title' => __('Rafraichir le plafond des dettes clients'),
                                        'class' => 'fab-button',
                                        'confirm' => __('Cette action va faire correspondre le montant maximum de dette accordée de tous vos clients au quart de leurs chiffres d\'affaire des 30 derniers jours. Procéder ?  Cette action est irréversible.')
                                    ]
                                ) ?>
            </div>
        </div>

        <!-- KPI DYNAMIQUES -->
        <div class="kpi-vibrant-grid">
            <div class="kpi-card-vibrant grad-danger">
                <div class="kpi-content">
                    <label><?= __('Arriérés Agence') ?></label>
                    <span class="value"><?= number_format($stats->total_due ?? 0, 0, '.', ' ') ?></span>
                    <small>FCFA</small>
                </div>
                <div class="kpi-icon"><i class="fas fa-hand-holding-usd"></i></div>
            </div>

            <div class="kpi-card-vibrant grad-primary">
                <div class="kpi-content">
                    <label><?= __('Total Clients') ?></label>
                    <span class="value"><?= $stats->total_customers ?? 0 ?></span>
                    <small><?= __('Rattachés') ?></small>
                </div>
                <div class="kpi-icon"><i class="fas fa-users"></i></div>
            </div>
        </div>

        <!-- BARRE DE RECHERCHE AUTO-SUBMIT -->
        <div class="search-glass-container">
            <?= $this->Form->create(null, ['type' => 'get', 'class' => 'search-form', 'id' => 'searchForm']) ?>
            <div class="glass-group">
                <i class="fas fa-search" id="searchIcon"></i>
                <i class="fas fa-spinner fa-spin" id="searchLoader" style="display: none; color: #4f46e5;"></i>
                <?= $this->Form->control('q', [
                    'label' => false, 
                    'placeholder' => __('Rechercher un nom ou un téléphone...'), 
                    'value' => $this->request->getQuery('q'),
                    'class' => 'glass-input',
                    'id' => 'searchInput',
                    'autocomplete' => 'off'
                ]) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>

        <!-- CONTENEUR GLOBAL RECHARGEABLE PAR AJAX -->
        <div id="ajaxResponseContainer">
            <!-- LISTE DES CLIENTS -->
            <div class="customer-cards-stack">
                <?php if ($customers->items()->isEmpty()): ?>
                    <div class="empty-glass-state">
                        <i class="fas fa-search"></i>
                        <p><?= __('Aucun client trouvé dans votre agence.') ?></p>
                    </div>
                <?php else: ?>
                    <?php foreach ($customers as $ac): ?>
                        <?php 
                            $percent = $ac->debt_limit > 0 ? round(($ac->amount_due / $ac->debt_limit) * 100) : 0;
                            $statusClass = $percent > 85 ? 'danger' : ($percent > 50 ? 'warning' : 'success');
                        ?>
                        
                        <div class="modern-card border-indicator-<?= $statusClass ?>">
                            <div class="card-top">
                                <div class="client-avatar grad-<?= $statusClass ?>">
                                    <?= strtoupper(substr($ac->customer->name, 0, 1)) ?>
                                </div>
                                <div class="client-meta">
                                    <h4><?= h($ac->customer->name) ?></h4>
                                    <a href="tel:<?= h($ac->customer->phone) ?>" class="phone-link">
                                        <i class="fas fa-phone-alt"></i> <?= h($ac->customer->phone) ?>
                                    </a>
                                </div>
                                <div class="debt-pulse">
                                    <span class="pulse-dot dot-<?= $statusClass ?>"></span>
                                </div>
                            </div>

                            <div class="card-mid">
                                <div class="data-row">
                                    <span class="data-label"><?= __('Encours') ?></span>
                                    <span class="data-value <?= $ac->amount_due > 0 ? 'text-danger' : '' ?>">
                                        <?= number_format($ac->amount_due, 0, '.', ' ') ?> FCFA
                                    </span>
                                </div>
                                <div class="progress-wrapper">
                                    <div class="progress-labels">
                                        <small><?= __('Limite crédit') ?></small>
                                        <small><?= $percent ?>%</small>
                                    </div>
                                    <div class="progress-track">
                                        <div class="progress-fill fill-<?= $statusClass ?>" style="width: <?= min($percent, 100) ?>%"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-actions">
                                <?= $this->Html->link('<i class="fas fa-eye"></i>', ['action' => 'restrictedView', $ac->customer->uuid], ['escape' => false, 'class' => 'btn-tab']) ?>
                                <?= $this->Html->link('<i class="fas fa-edit"></i>', ['action' => 'restrictedEdit', $ac->customer->uuid], ['escape' => false, 'class' => 'btn-tab']) ?>
                                <?= $this->Html->link('<i class="fas fa-shopping-cart"></i> ' . __('Commander'), ['controller' => 'Orders', 'action' => 'addStaff', $ac->customer->uuid], ['escape' => false, 'class' => 'btn-tab primary']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- PAGINATION -->
            <div class="modern-pagination">
                <?= $this->Paginator->prev('←') ?>
                <?= $this->Paginator->numbers(['modulus' => 2]) ?>
                <?= $this->Paginator->next('→') ?>
            </div>
        </div>
    </div>
</div>

<style>
/* Vos styles d'origine conservés */
:root {
    --grad-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --grad-danger: linear-gradient(135deg, #ff0844 0%, #ffb199 100%);
    --grad-warning: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
    --grad-success: linear-gradient(135deg, #0ba360 0%, #3cba92 100%);
    --shadow-soft: 0 10px 25px rgba(0,0,0,0.05);
}
.dashboard-root { background: #f8fafc; min-height: 100vh; padding: 20px !important; }
.mobile-nav-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
.header-actions { display: flex; gap: 10px; }
.badge-agency { background: #e2e8f0; color: #64748b; padding: 2px 8px; border-radius: 4px; font-size: 0.65rem; font-weight: 800; }
.mobile-nav-header h2 { margin: 0; font-size: 1.4rem; color: #1e293b; font-weight: 800; }
.fab-button { background: var(--grad-primary); color: white; width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 15px rgba(102, 126, 234, 0.4); }
.kpi-vibrant-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px; }
.kpi-card-vibrant { border-radius: 16px; padding: 18px; color: white; position: relative; overflow: hidden; box-shadow: var(--shadow-soft); }
.grad-danger { background: var(--grad-danger); }
.grad-primary { background: var(--grad-primary); }
.kpi-content label { display: block; font-size: 0.7rem; opacity: 0.8; font-weight: 600; text-transform: uppercase; }
.kpi-content .value { font-size: 1.3rem; font-weight: 800; display: block; margin: 4px 0; }
.kpi-icon { position: absolute; right: -5px; bottom: -5px; font-size: 2.5rem; opacity: 0.2; }
.search-glass-container { background: white; border-radius: 12px; padding: 5px 15px; box-shadow: var(--shadow-soft); margin-bottom: 25px; }
.glass-group { display: flex; align-items: center; }
.glass-group i { color: #94a3b8; width: 16px; text-align: center; }
.glass-input { border: none !important; box-shadow: none !important; background: transparent; padding: 12px !important; font-size: 0.95rem; width: 100%; }
.modern-card { background: white; border-radius: 16px; margin-bottom: 20px; box-shadow: var(--shadow-soft); border-left: 6px solid transparent; transition: 0.3s; }
.border-indicator-danger { border-left-color: #ef4444; }
.border-indicator-warning { border-left-color: #f59e0b; }
.border-indicator-success { border-left-color: #10b981; }
.card-top { display: flex; align-items: center; padding: 15px; position: relative; }
.client-avatar { width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; margin-right: 15px; }
.grad-success { background: var(--grad-success); }
.grad-warning { background: var(--grad-warning); }
.client-meta h4 { margin: 0; font-size: 1rem; color: #1e293b; }
.phone-link { font-size: 0.8rem; color: #64748b; text-decoration: none; }
.debt-pulse { position: absolute; right: 15px; top: 15px; }
.pulse-dot { width: 8px; height: 8px; border-radius: 50%; display: block; }
.dot-danger { background: #ef4444; box-shadow: 0 0 0 rgba(239, 68, 68, 0.4); animation: pulse 2s infinite; }
.dot-success { background: #10b981; }
@keyframes pulse {
  0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
  70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
  100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
}
.card-mid { padding: 0 15px 15px 15px; }
.data-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem; }
.data-label { color: #64748b; }
.data-value { font-weight: 700; }
.progress-wrapper { background: #f1f5f9; border-radius: 8px; padding: 8px; }
.progress-labels { display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 0.7rem; font-weight: 700; color: #475569; }
.progress-track { height: 6px; background: #e2e8f0; border-radius: 3px; overflow: hidden; }
.progress-fill { height: 100%; border-radius: 3px; }
.fill-danger { background: #ef4444; }
.fill-warning { background: #f59e0b; }
.fill-success { background: #10b981; }
.card-actions { display: flex; border-top: 1px solid #f1f5f9; }
.btn-tab { flex: 1; text-align: center; padding: 12px; color: #64748b; text-decoration: none; font-size: 0.85rem; font-weight: 700; border-right: 1px solid #f1f5f9; }
.btn-tab.primary { color: #4f46e5; background: #f5f3ff; }
.modern-pagination { display: flex; justify-content: center; gap: 8px; margin-top: 30px; }
.modern-pagination a, .modern-pagination span { padding: 8px 14px; background: white; border-radius: 8px; text-decoration: none; color: #1e293b; font-weight: 700; box-shadow: var(--shadow-soft); }
.modern-pagination .active a { background: #4f46e5; color: white; }
.empty-glass-state { text-align: center; padding: 40px; color: #94a3b8; }
.empty-glass-state i { font-size: 2.5rem; margin-bottom: 10px; }

/* AJOUT : Effet de transparence pendant le rechargement */
.ajax-loading { opacity: 0.5; pointer-events: none; transition: opacity 0.2s ease; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const searchForm = document.getElementById('searchForm');
    const responseContainer = document.getElementById('ajaxResponseContainer');
    const searchIcon = document.getElementById('searchIcon');
    const searchLoader = document.getElementById('searchLoader');
    
    let typingTimer;
    const doneTypingInterval = 2000; // 2 secondes de délai

    // Événement déclenché à chaque saisie de caractère
    searchInput.addEventListener('input', function () {
        clearTimeout(typingTimer);
        
        // Affiche l'icône de chargement immédiatement pour indiquer que le système attend
        searchIcon.style.display = 'none';
        searchLoader.style.display = 'inline-block';

        // Lance le compte à rebours
        typingTimer = setTimeout(triggerSearch, doneTypingInterval);
    });

    // Si l'utilisateur appuie sur "Entrée", on force la recherche sans attendre
    searchForm.addEventListener('submit', function (e) {
        e.preventDefault();
        clearTimeout(typingTimer);
        triggerSearch();
    });

    // Fonction principale qui exécute l'appel AJAX
    function triggerSearch() {
        const query = searchInput.value;
        const actionUrl = searchForm.getAttribute('action') || window.location.pathname;
        
        // Construction de l'URL finale avec le paramètre de recherche
        const fetchUrl = `${actionUrl}?q=${encodeURIComponent(query)}`;

        // Effet visuel sur la liste pendant le traitement
        responseContainer.classList.add('ajax-loading');

        fetch(fetchUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest' // Indique à CakePHP qu'il s'agit d'une requête AJAX
            }
        })
        .then(response => response.text())
        .then(html => {
            // Créer un DOM temporaire pour parser le HTML reçu
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // On extrait uniquement le conteneur rafraîchi de la réponse
            const newContent = doc.getElementById('ajaxResponseContainer');
            
            if (newContent) {
                responseContainer.innerHTML = newContent.innerHTML;
            }
        })
        .catch(error => console.error('Erreur lors de la recherche:', error))
        .finally(() => {
            // Rétablir l'état d'affichage d'origine des icônes
            searchLoader.style.display = 'none';
            searchIcon.style.display = 'inline-block';
            responseContainer.classList.remove('ajax-loading');
        });
    }
});
</script>