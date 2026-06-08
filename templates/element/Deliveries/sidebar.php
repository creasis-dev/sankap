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
            <h4 class="heading"><?= __('Gestion des Livraisons') ?></h4>
            <small class="role-badge"><?= h(ucfirst($role)) ?></small>
        </div>

        <div class="side-nav-content">
            <?= $this->Html->link('<i class="fas fa-chart-line"></i> ' . __('Menu principal'), ['controller' => 'Dashboard', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>

                <div class="nav-section-title"><?= __('Livraisons') ?></div>
            <?php if ($isDeliver || $isCashier || $isManager): ?>
                <?= $this->Html->link('<i class="fas fa-truck"></i> ' . __('A livrer'), ['controller' => 'Orders', 'action' => 'pointer'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-plus-circle"></i> ' . __('Nouveau'), ['controller' => 'DeliveryNotes', 'action' => 'addStaff'], ['escape' => false, 'class' => 'side-nav-item']) ?>

                <?= $this->Html->link('<i class="fas fa-clock"></i> ' . __('Livrées '), ['controller' => 'DeliveryNotes', 'action' => 'deliveryList', 'to '], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-file-invoice"></i> ' . __('Mes livraisons '), ['controller' => 'DeliveryNotes', 'action' => 'deliveryList', 'mine'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-archive"></i> ' . __('Toutes'), ['controller' => 'DeliveryNotes', 'action' => 'deliveryList', 'all'], ['escape' => false, 'class' => 'side-nav-item']) ?>


                <div class="nav-section-title"><?= __('Rapports') ?></div>
                <?= $this->Html->link('<i class="fas fa-user"></i> ' . __('Pointeur'), ['controller' => 'DeliveryNotes', 'action' => 'reports'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <!-- <?= $this->Html->link('<i class="fas fa-file-invoice"></i> ' . __('Financier'), ['controller' => 'DeliveryNotes', 'action' => 'generateFinancialReport'], ['escape' => false, 'class' => 'side-nav-item']) ?> -->
                <?= $this->Html->link('<i class="fas fa-file-invoice"></i> ' . __('Général'), ['controller' => 'DeliveryNotes', 'action' => 'reportWizard'], ['escape' => false, 'class' => 'side-nav-item']) ?>
            <?php endif ?>

        </div>
        
        <div class="side-nav-footer">
            <?= $this->Html->link('<i class="fas fa-sign-out-alt"></i> ' . __('Déconnexion'), ['controller' => 'Users', 'action' => 'logout'], ['escape' => false, 'class' => 'side-nav-item logout']) ?>
        </div>
    </div>
</aside>