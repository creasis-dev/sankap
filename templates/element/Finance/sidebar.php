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
            <h4 class="heading"><?= __('Gestion des finances') ?></h4>
            <small class="role-badge"><?= h(ucfirst($role)) ?></small>
        </div>

        <div class="side-nav-content">
            
            <?= $this->Html->link('<i class="fas fa-chart-line"></i> ' . __('Menu principal'), ['controller' => 'Dashboard', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link('<i class="fas fa-tachometer-alt"></i> ' . __('Tableau financier'), ['controller' => 'Sessions', 'action' => 'dashboard'], ['escape' => false, 'class' => 'side-nav-item ' ]) ?>
            <?php if ($isOwner): ?>
            <?php endif ?>
            <div class="nav-section-title"><?= __('Sessions caisse') ?></div>
            <?php if ($isManager || $isCashier): ?>
                <?= $this->Html->link('<i class="fas fa-cash-register"></i> ' . __('Ma caisse'), ['controller' => 'Tills', 'action' => 'myTill'], ['escape' => false, 'class' => 'side-nav-item ' ]) ?>
                <?= $this->Html->link('<i class="fas fa-calculator"></i> ' . __('Ma session'), ['controller' => 'Sessions', 'action' => 'mySession'], ['escape' => false, 'class' => 'side-nav-item ' ]) ?>
            <?php endif ?>
                    <?= $this->Html->link('<i class="fas fa-user-edit"></i> ' . __('sessions'), ['controller' => 'Sessions', 'action' => 'index', 'mine'], ['escape' => false, 'class' => 'side-nav-item ']) ?>
                <div class="nav-section-title"><?= __('Dèttes') ?></div>
                    <?= $this->Html->link('<i class="fas fa-dollar"></i> ' . __('Débiteurs'), ['controller' => 'Customers', 'action' => 'debtors'], ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'Customers' ? 'active' : '')]) ?>
                    <?= $this->Html->link('<i class="fas fa-dollar"></i> ' . __('A regler'), ['controller' => 'Orders', 'action' => 'pendingOrders'], ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'Orders' ? 'active' : '')]) ?>

                <div class="nav-section-title"><?= __('Encaissement') ?></div>
                    <?= $this->Html->link('<i class="fas fa-cash-register"></i> ' . __('Sur facture '), ['controller' => 'Payments', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'Payments' ? 'active' : '')]) ?>
                    <?= $this->Html->link('<i class="fas fa-newspaper"></i> ' . __('Sur client '), ['controller' => 'Payments', 'action' => 'due'], ['escape' => false, 'class' => 'side-nav-item ']) ?>
                <div class="nav-section-title"><?= __('Avoirs et Ristournes') ?></div>
                    <?= $this->Html->link('<i class="fas fa-file-invoice-dollar"></i> ' . __('Ristournes '), ['controller' => 'Customers', 'action' => 'discount'], ['escape' => false, 'class' => 'side-nav-item ']) ?>
                    <?= $this->Html->link('<i class="fas fa-money-check-dollar"></i> ' . __('Avoirs '), ['controller' => 'Credits', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item ']) ?>

                <div class="nav-section-title"><?= __('Dépenses') ?></div>
                    <?= $this->Html->link('<i class="fas fa-money-bill-transfer"></i> ' . __('Depenses '), ['controller' => 'Expenses', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'Expenses' ? 'active' : '')]) ?>
                <div class="nav-section-title"><?= __('Rapports') ?></div>
                    <?= $this->Html->link('<i class="fas fa-print"></i> ' . __('Personalisé '), ['controller' => 'Sessions', 'action' => 'reportWizard'], ['escape' => false, 'class' => 'side-nav-item ']) ?>
        </div>
        
        <div class="side-nav-footer">
            <?= $this->Html->link('<i class="fas fa-sign-out-alt"></i> ' . __('Déconnexion'), ['controller' => 'Users', 'action' => 'logout'], ['escape' => false, 'class' => 'side-nav-item logout']) ?>
        </div>
    </div>
</aside>