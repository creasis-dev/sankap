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
            <h4 class="heading"><?= __('Gestion des Commandes') ?></h4>
            <small class="role-badge"><?= h(ucfirst($role)) ?></small>
        </div>

        <div class="side-nav-content">
            <?= $this->Html->link('<i class="fas fa-chart-line"></i> ' . __('Menu principal'), ['controller' => 'Dashboard', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <div class="nav-section-title"><?= __('Commerce & Caisse') ?></div>
            <?php if ($isManager || $isCashier): ?>
                <?= $this->Html->link('<i class="fas fa-plus-circle"></i> ' . __('Nouvelle commande'), ['controller' => 'Orders', 'action' => 'addStaff'], ['escape' => false, 'class' => 'side-nav-item']) ?>

            <?php endif ?>
            <?php if ($isManager || $isCashier): ?>
                <?= $this->Html->link('<i class="fas fa-check-circle"></i> ' . __('A traiter'), ['controller' => 'Orders', 'action' => 'restricted'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-check-double"></i> ' . __('Confirmé '), ['controller' => 'Orders', 'action' => 'orderList', 'confirmed'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-times"></i> ' . __('Annulé '), ['controller' => 'Orders', 'action' => 'orderList', 'canceled'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-truck"></i> ' . __('Livrées'), ['controller' => 'Orders', 'action' => 'orderList', 'delivered'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-file"></i> ' . __('Toutes'), ['controller' => 'Orders', 'action' => 'orderList', 'all'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <div class="nav-section-title"><?= __('Rapports') ?></div>
                <?= $this->Html->link('<i class="fas fa-clipboard-list"></i> ' . __('Bon de commande'), ['controller' => 'Orders', 'action' => 'pickingList'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-newspaper"></i> ' . __('Rapport général'), ['controller' => 'Orders', 'action' => 'listing'], ['escape' => false, 'class' => 'side-nav-item']) ?>
            <?php endif ?>
            <?php if ($isCashier): ?>
                <?= $this->Html->link('<i class="fas fa-shopping-cart"></i> ' . __('Commandes livrées'), ['controller' => 'Orders', 'action' => 'delivered'], ['escape' => false, 'class' => 'side-nav-item']) ?>
            <?php endif ?>
            <?php if ($isDeliver): ?>
                <?= $this->Html->link('<i class="fas fa-shopping-cart"></i> ' . __('Commandes livrées'), ['controller' => 'Orders', 'action' => 'delivered'], ['escape' => false, 'class' => 'side-nav-item']) ?>
            <?php endif ?>

        </div>
        
        <div class="side-nav-footer">
            <?= $this->Html->link('<i class="fas fa-sign-out-alt"></i> ' . __('Déconnexion'), ['controller' => 'Users', 'action' => 'logout'], ['escape' => false, 'class' => 'side-nav-item logout']) ?>
        </div>
    </div>
</aside>