<?php
/**
 * @var \App\View\AppView $this
 * @var iterable $deliveries
 * @var string $filter
 */
$this->assign('title', 'Livraisons');
?>
 <div class="row">
    <?= $this->element('Deliveries/sidebar') ?>
    
    <div class="column column-80 main-content">
        <div class="delivery-dashboard">
            <!-- Header avec dégradé léger -->
            <header class="dashboard-header">
                <div class="header-content">
                    <h1><?= __('Gestion des Livraisons') ?></h1>
                    <p class="text-muted"><?= __('Suivez et gérez vos flux logistiques en temps réel.') ?></p>
                </div>
                <div class="header-actions">
                    <?= $this->Html->link('<span>+</span> ' . __('Nouveau BL'), ['action' => 'addStaff'], ['escape' => false, 'class' => 'button btn-modern']) ?>
                </div>
            </header>

            <!-- Barre de Recherche & Agence -->
            <div class="search-section shadow-sm">
                <?= $this->Form->create(null, ['type' => 'get', 'class' => 'search-form']) ?>
                    <div class="search-input">
                        <?= $this->Form->control('q', ['label' => false, 'placeholder' => 'Rechercher un n° de bon, client...', 'value' => $search]) ?>
                    </div>
                    <?php if ($agencies): ?>
                        <div class="agency-select">
                            <?= $this->Form->control('agency_id', ['label' => false, 'options' => $agencies, 'empty' => 'Toutes les agences', 'value' => $this->request->getQuery('agency_id')]) ?>
                        </div>
                    <?php endif; ?>
                    <button type="submit" class="button button-outline"><?= __('Filtrer') ?></button>
                <?= $this->Form->end() ?>
            </div>

            <!-- Table Responsive avec Style Professionnel -->
            <div class="card table-card shadow-sm">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th><?= $this->Paginator->sort('delivery_number', 'N° Bordereau') ?></th>
                                <th><?= __('Client') ?></th>
                                <?php if ($agencies): ?><th><?= __('Agence') ?></th><?php endif; ?>
                                <th><?= __('Commande') ?></th>
                                <th><?= $this->Paginator->sort('delivery_date', 'Date') ?></th>
                                <th class="actions text-center"><?= __('Actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($deliveries as $delivery): ?>
                            <tr>
                                <td class="td-number"><?= h($delivery->delivery_number) ?></td>
                                <td>
                                    <div class="user-info">
                                        <span class="user-name"><?= h($delivery->customer->last_name) ?></span>
                                        <span class="user-sub"><?= h($delivery->customer->first_name) ?></span>
                                    </div>
                                </td>
                                <?php if ($agencies): ?>
                                    <td><span class="status-badge badge-agency"><?= h($delivery->agency->name) ?></span></td>
                                <?php endif; ?>
                                <td><small class="text-muted">#<?= h($delivery->order->order_number) ?></small></td>
                                <td><?= $delivery->delivery_date->format('d M Y') ?></td>
                                <td class="actions">
                                    <div class="action-group">
                                        <?= $this->Html->link('👁', ['action' => 'view', $delivery->uuid], ['title' => 'Voir', 'class' => 'act-btn view']) ?>
                                        <?= $this->Html->link('⬇', ['action' => 'print', $delivery->uuid], ['title' => 'PDF', 'class' => 'act-btn print']) ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination Modernisée -->
            <div class="paginator-custom">
                <ul class="pagination">
                    <?= $this->Paginator->prev('<') ?>
                    <?= $this->Paginator->numbers() ?>
                    <?= $this->Paginator->next('>') ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<style type="text/css">
    /* --- AMÉLIORATIONS DU STYLE CAKEPHP --- */

:root {
    --primary-color: #606cbe;
    --bg-light: #f4f7f6;
    --text-main: #2d3436;
    --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.delivery-dashboard {
    padding: 2rem;
    background: var(--bg-light);
    min-height: 100vh;
}

/* Header */
.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.dashboard-header h1 {
    font-weight: 700;
    color: var(--text-main);
    margin-bottom: 0.2rem;
}

/* Bouton Moderne */
.btn-modern {
    background: var(--primary-color) !important;
    border: none !important;
    border-radius: 8px !important;
    padding: 0 2rem !important;
    transition: transform 0.2s;
}

.btn-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(96, 108, 190, 0.3);
}

/* Onglets de navigation */
.tabs-nav {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.tabs-nav a {
    color: #636e72;
    padding: 0.5rem 1.2rem;
    border-radius: 50px;
    background: #fff;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.tabs-nav a.active {
    background: var(--primary-color);
    color: #fff;
}

/* Section de recherche */
.search-form {
    display: flex;
    gap: 1rem;
    background: #fff;
    padding: 1.2rem;
    border-radius: 12px;
    margin-bottom: 2rem;
}

.search-form .input { margin: 0; flex-grow: 1; }

/* Table et Cartes */
.table-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    border: none;
}

table {
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
}

th {
    background: #fdfdfd;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 1px;
    padding: 1.2rem !important;
    border-bottom: 2px solid #f1f1f1 !important;
}

tr:hover { background: #fafafa; }

.td-number { font-weight: bold; color: var(--primary-color); }

.user-info { display: flex; flex-direction: column; }
.user-name { font-weight: 600; color: #2d3436; }
.user-sub { font-size: 0.8rem; color: #b2bec3; }

/* Badges */
.status-badge {
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 600;
}
.badge-agency { background: #e0e7ff; color: #4338ca; }

/* Boutons d'action */
.action-group {
    display: flex;
    justify-content: center;
    gap: 8px;
}

.act-btn {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    text-decoration: none;
    background: #f8f9fa;
    transition: all 0.2s;
}

.act-btn:hover { background: #e9ecef; transform: scale(1.1); }

/* Responsive Mobile */
@media (max-width: 768px) {
    .dashboard-header, .search-form {
        flex-direction: column;
        align-items: stretch;
    }
    .tabs-nav { overflow-x: auto; white-space: nowrap; }
}
</style>