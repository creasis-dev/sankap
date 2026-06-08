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

<div class="mobile-nav-toggle">
    <button id="menuToggle"><i class="fas fa-bars"></i> <?= __('Menu') ?></button>
</div>

<aside class="column sidebar-main" id="mainSidebar">
    <div class="side-nav">
        <div class="side-nav-header">
            <h4 class="heading"><?= __('Gestion des ingrédients') ?></h4>
            <small class="role-badge"><?= h(ucfirst($role)) ?></small>
        </div>

        <div class="side-nav-content">
            <?= $this->Html->link('<i class="fas fa-chart-line"></i> ' . __('Menu principal'), ['controller' => 'Dashboard', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
            <?php if ($isOwner): ?>
                <?= $this->Html->link('<i class="fas fa-clipboard-list"></i> ' . __('Ingrédients'), ['controller' => 'Ingredients', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
            <?php endif ?>
                <div class="nav-section-title"><?= __('Stocks') ?></div>
            <?php if ($isManager || $isOwner): ?>
                <?= $this->Html->link('<i class="fas fa-tachometer-alt"></i> ' . __('Tableau de bord'), ['controller' => 'Ingredients', 'action' => 'dashboard'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-file-import"></i> ' . __('Initialiser le stock'), ['controller' => 'IngredientInventories', 'action' => 'importExcel'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-file-import"></i> ' . __('Fiche de stock'), ['controller' => 'IngredientInventories', 'action' => 'myStock'], ['escape' => false, 'class' => 'side-nav-item']) ?>
            <?php endif ?>
                <div class="nav-section-title"><?= __('Transfers ') ?></div>
            <?php if ($isManager || $isOwner): ?>
                <?= $this->Html->link('<i class="fas fa-plus-circle"></i> ' . __('Demander un transfert'), ['controller' => 'IngredientTransfers', 'action' => 'add'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-list"></i> ' . __('A traiter'), ['controller' => 'IngredientTransfers', 'action' => 'pendingRequests'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?php if ($isManager): ?>
                    <?= $this->Html->link('<i class="fas fa-list"></i> ' . __('Mes demandes'), ['controller' => 'IngredientTransfers', 'action' => 'myPendingRequests'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                    <?= $this->Html->link('<i class="fas fa-list"></i> ' . __('Nos transferts'), ['controller' => 'IngredientTransfers', 'action' => 'activeTransfers'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?php endif ?>
                <?= $this->Html->link('<i class="fas fa-calendar"></i> ' . __('Historique'), ['controller' => 'IngredientTransfers', 'action' => 'history'], ['escape' => false, 'class' => 'side-nav-item']) ?>

            <?php endif ?>
                <div class="nav-section-title"><?= __('Approvisionnements ') ?></div>
            <?php if ($isManager || $isOwner): ?>
                <?php if ($isOwner): ?>
                    <?= $this->Html->link('<i class="fas fa-truck"></i> ' . __('Tableau global'), ['controller' => 'Suppliers', 'action' => 'dashboard'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                    <?= $this->Html->link('<i class="fas fa-list"></i> ' . __('Fournisseurs'), ['controller' => 'Suppliers', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                    <?= $this->Html->link('<i class="fas fa-plus-circle"></i> ' . __('Commander'), ['controller' => 'SupplyOrders', 'action' => 'add'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?php endif ?>
                <?= $this->Html->link('<i class="fas fa-clipboard-list"></i> ' . __('Encours'), ['controller' => 'SupplyOrders', 'action' => 'activeOrders'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-calendar"></i> ' . __('Historique'), ['controller' => 'SupplyOrders', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?php if ($isManager): ?>
                <?php endif ?>

            <?php endif ?>

        </div>
        
        <div class="side-nav-footer">
            <?= $this->Html->link('<i class="fas fa-sign-out-alt"></i> ' . __('Déconnexion'), ['controller' => 'Users', 'action' => 'logout'], ['escape' => false, 'class' => 'side-nav-item logout']) ?>
        </div>
    </div>
</aside>