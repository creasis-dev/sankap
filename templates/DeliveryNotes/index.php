<?php 
$session = $this->request->getSession();
$role = $session->read('Config.role');
$currentAgency = $session->read('Config.agency_id');
$currentCompany = $session->read('Config.company_id');
$active = $this->request->getParam('controller');

/**
 * Helper logique pour éviter de répéter les conditions complexes
 */
$isOwner = ($role === 'owner');
$isManager = ($role === 'manager');
$isCashier = ($role === 'cashier');
$isDeliver = ($role === 'deliver');
$isAdmin = ($role === 'super_admin');
?>
<div class="row">
    <?= $this->element('Deliveries/sidebar') ?>
    
    <div class="column column-80 main-content">
        <div class="bl-container">
            <!-- HEADER AVEC SCANNER -->
            <header class="bl-header">
                <div class="header-main">
                    <h2 class="header-title"><i class="fas fa-file-invoice"></i> GESTION DES BL</h2>
                    <div class="header-actions">
                        <div class="search-wrapper">
                            <i class="fas fa-barcode search-icon"></i>
                            <input type="text" id="bl-quick-search" placeholder="Scan rapide (N° BL ou Commande)..." autofocus>
                        </div>
                    </div>
                </div>
            </header>

            <!-- SECTION FILTRES AVANCÉS (Supporte ta méthode index) -->
            <div class="filter-card">
                <div class="card-header">
                    <span><i class="fas fa-filter"></i> Filtres de recherche</span>
                </div>
                <?= $this->Form->create(null, ['type' => 'get', 'class' => 'filter-grid']) ?>
                    <div class="filter-input">
                        <label>Date de livraison</label>
                        <?= $this->Form->control('delivery_date', ['label' => false, 'type' => 'date', 'value' => $this->request->getQuery('delivery_date')]) ?>
                    </div>
                    <div class="filter-input">
                        <label>Client</label>
                        <?= $this->Form->control('customer_id', ['label' => false, 'options' => $customers, 'empty' => 'Tous les clients', 'value' => $this->request->getQuery('customer_id')]) ?>
                    </div>
                    <div class="filter-input">
                        <label>Produit contenu</label>
                        <?= $this->Form->control('product_id', ['label' => false, 'options' => $products, 'empty' => 'Filtrer par produit', 'value' => $this->request->getQuery('product_id')]) ?>
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="btn-submit">Filtrer</button>
                        <?= $this->Html->link('Effacer', ['action' => 'index'], ['class' => 'btn-reset']) ?>
                    </div>
                <?= $this->Form->end() ?>
            </div>

            <!-- TABLEAU DES RÉSULTATS -->
            <div class="data-section">
                <div class="table-responsive">
                    <table class="mobile-to-cards">
                        <thead>
                            <tr>
                                <th><?= $this->Paginator->sort('delivery_date', 'Date') ?></th>
                                <th><?= $this->Paginator->sort('delivery_number', 'N° Bordereau') ?></th>
                                <th>Client</th>
                                <?php if ($isOwner): ?>
                                    <th>Agence</th>
                                <?php endif ?>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($deliveryNotes->items()->isEmpty()): ?>
                                <tr><td colspan="5" class="text-center">Aucun bordereau trouvé.</td></tr>
                            <?php endif; ?>

                            <?php foreach ($deliveryNotes as $dn): ?>
                                <?php if ($isOwner): ?>
                                    <tr class="bl-row">
                                        <td data-label="Date">
                                            <strong><?= $dn->delivery_date ? $dn->delivery_date->format('d/m/Y') : $dn->created->format('d/m/Y') ?></strong>
                                        </td>
                                        <td data-label="N° BL">
                                            <span class="bl-badge"><?= h($dn->delivery_number) ?></span>
                                            <br><small class="text-muted">Cmd: <?= h($dn->order->order_number) ?></small>
                                        </td>
                                        <td data-label="Client">
                                            <div class="user-info">
                                                <strong><?= h($dn->customer->last_name) ?></strong>
                                            </div>
                                        </td>
                                        <td data-label="Agence">
                                            <span class="agency-tag"><?= h($dn->agency->name) ?></span>
                                        </td>
                                        <td class="text-right actions-cell">
                                            <div class="btn-group">
                                                <?= $this->Html->link('<i class="fas fa-eye"></i>', ['action' => 'view', $dn->uuid], ['escape' => false, 'class' => 'btn-icon']) ?>
                                                <?php if ($isManager || $isCashier): ?>
                                                    <?= $this->Html->link('<i class="fas fa-edit"></i>', ['action' => 'editQuantities', $dn->uuid], ['escape' => false, 'class' => 'btn-icon']) ?>
                                                <?php endif ?>
                                                <?= $this->Html->link('<i class="fas fa-print"></i>', ['action' => 'print', $dn->uuid], ['escape' => false, 'class' => 'btn-icon print']) ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php if ($currentAgency == $dn->agency_id): ?>
                                        
                                    <tr class="bl-row">
                                        <td data-label="Date">
                                            <strong><?= $dn->delivery_date ? $dn->delivery_date->format('d/m/Y') : $dn->created->format('d/m/Y') ?></strong>
                                        </td>
                                        <td data-label="N° BL">
                                            <span class="bl-badge"><?= h($dn->delivery_number) ?></span>
                                            <br><small class="text-muted">Cmd: <?= h($dn->order->order_number) ?></small>
                                        </td>
                                        <td data-label="Client">
                                            <div class="user-info">
                                                <strong><?= h($dn->customer->last_name) ?></strong>
                                            </div>
                                        </td>
                                        <?php if ($isOwner): ?>
                                            <td data-label="Agence">
                                                <span class="agency-tag"><?= h($dn->agency->name) ?></span>
                                            </td>
                                        <?php endif ?>
                                        <td class="text-right actions-cell">
                                            <div class="btn-group">
                                                <?= $this->Html->link('<i class="fas fa-eye"></i>', ['action' => 'view', $dn->uuid], ['escape' => false, 'class' => 'btn-icon']) ?>
                                                <?php if ($isManager || $isCashier): ?>
                                                    <?= $this->Html->link('<i class="fas fa-edit"></i>', ['action' => 'editQuantities', $dn->uuid], ['escape' => false, 'class' => 'btn-icon']) ?>
                                                <?php endif ?>
                                                <?= $this->Html->link('<i class="fas fa-print"></i>', ['action' => 'print', $dn->uuid], ['escape' => false, 'class' => 'btn-icon print']) ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endif ?>
                                <?php endif ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- PAGINATION -->
                <div class="paginator">
                    <ul class="pagination">
                        <?= $this->Paginator->prev('<') ?>
                        <?= $this->Paginator->numbers() ?>
                        <?= $this->Paginator->next('>') ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style type="text/css">
    /* Card de filtrage */
.filter-card {
    background: #fff;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
}
.filter-card .card-header {
    background: #f8fafc;
    padding: 10px 20px;
    font-size: 0.85rem;
    font-weight: bold;
    color: #64748b;
    border-bottom: 1px solid #edf2f7;
}
.filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    padding: 20px;
    align-items: flex-end;
}
.filter-input label {
    display: block;
    margin-bottom: 8px;
    font-size: 0.8rem;
    color: #475569;
    font-weight: 600;
}
.filter-input select, .filter-input input {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    font-size: 0.9rem;
}

/* Boutons de filtres */
.btn-submit {
    background: #3b82f6;
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
}
.btn-reset {
    margin-left: 10px;
    font-size: 0.8rem;
    color: #94a3b8;
    text-decoration: none;
}

/* Éléments de table */
.bl-badge {
    background: #eff6ff;
    color: #1e40af;
    padding: 4px 8px;
    border-radius: 4px;
    font-family: monospace;
    font-weight: bold;
}
.agency-tag {
    font-size: 0.75rem;
    background: #f1f5f9;
    padding: 3px 8px;
    border-radius: 12px;
    color: #475569;
}
</style>