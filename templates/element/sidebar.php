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
            <h4 class="heading"><?= __('SAN\'NKAP') ?></h4>
            <small class="role-badge"><?= h(ucfirst($role)) ?></small>
        </div>

        <div class="side-nav-content">
            
            <?= $this->Html->link('<i class="fas fa-chart-line"></i> ' . __('Tableau de bord'), ['controller' => 'Dashboard', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>

            <?php if ($isOwner || $isManager || $isCashier): ?>
                <div class="nav-section-title"><?= __('Commerce & Caisse') ?></div>
                <?php if ($isManager || $isOwner): ?>
                    <?= $this->Html->link('<i class="fas fa-cash-register"></i> ' . __('Finances'), ['controller' => 'Sessions', 'action' => 'dashboard'], ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'Sessions' ? 'active' : '')]) ?>
                <?php endif; ?>
                <?php if ($isCashier): ?>
                    <?= $this->Html->link('<i class="fas fa-cash-register"></i> ' . __('Ma Caisse'), ['controller' => 'Sessions', 'action' => 'dashboard'], ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'Sessions' ? 'active' : '')]) ?>
                <?php endif ?>

                <?php if ($isOwner): ?>
                    <?= $this->Html->link('<i class="fas fa-shopping-cart"></i> ' . __('Commandes'), ['controller' => 'Orders', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'Orders' ? 'active' : '')]) ?>
                    <?= $this->Html->link('<i class="fas fa-users"></i> ' . __('Clients'), ['controller' => 'Customers', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?php else: ?>
                    <?= $this->Html->link('<i class="fas fa-shopping-cart"></i> ' . __('Commandes'), ['controller' => 'Orders', 'action' => 'restricted'], ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'Orders' ? 'active' : '')]) ?>
                    
                    <?= $this->Html->link('<i class="fas fa-users"></i> ' . __('Clients'), ['controller' => 'Customers', 'action' => 'restricted'], ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'Customers' ? 'active' : '')]) ?>
                <?php endif ?>

            <?php endif; ?>

            <?php if ($isOwner || $isManager || $isDeliver): ?>
                <div class="nav-section-title"><?= __('Logistique') ?></div>
                <?= $this->Html->link('<i class="fas fa-file-invoice"></i> ' . __('Livraisons'), ['controller' => 'DeliveryNotes', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
            <?php endif; ?>

            <?php if ($isOwner || $isManager): ?> <div class="nav-section-title"><?= __('Catalogue & Stock') ?></div>
                <?= $this->Html->link('<i class="fas fa-bread-slice"></i> ' . __('Produits'), ['controller' => 'Products', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>                
                <?= $this->Html->link('<i class="fas fa-apple-alt"></i> ' . __('Ingrédients'), ['controller' => 'Ingredients', 'action' => 'dashboard'], ['escape' => false, 'class' => 'side-nav-item']) ?>

                <?= $this->Html->link('<i class="fas fa-mortar-pestle"></i> ' . __('Recettes'), ['controller' => 'Recipes', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
            <?php endif; ?>

            <?php if ($isOwner || $isAdmin): ?>
                <div class="nav-section-title"><?= __('Paramètres') ?></div>
                <?php if ($isAdmin): ?>
                    <?= $this->Html->link('<i class="fas fa-building"></i> ' . __('Entreprises'), ['controller' => 'Companies', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                    <?= $this->Html->link('<i class="fas fa-building"></i> ' . __('Banques'), ['controller' => 'Banks', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?php endif; ?>
                <?= $this->Html->link('<i class="fas fa-building-columns"></i> ' . __('Comptes bancaires'), ['controller' => 'CompanyBankAccounts', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-map-marker-alt"></i> ' . __('Agences'), ['controller' => 'Agencies', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-user-shield"></i> ' . __('Utilisateurs'), ['controller' => 'Users', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-credit-card"></i> ' . __('Modes de Paiement'), ['controller' => 'PaymentMethods', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-clipboard-list"></i> ' . __('Categories de dépenses'), ['controller' => 'ExpenseCategories', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
                <?= $this->Html->link('<i class="fas fa-dollar"></i> ' . __('Limites de dépenses'), ['controller' => 'AgencySpendingLimits', 'action' => 'index'], ['escape' => false, 'class' => 'side-nav-item']) ?>
            <?php endif; ?>

        </div>
        
        <div class="side-nav-footer">
            <?= $this->Html->link('<i class="fas fa-user-circle"></i> ' . __('Mon profil'), ['controller' => 'Users', 'action' => 'profile'], ['escape' => false, 'class' => 'side-nav-item logout']) ?>
            <?= $this->Html->link('<i class="fas fa-sign-out-alt"></i> ' . __('Déconnexion'), ['controller' => 'Users', 'action' => 'logout'], ['escape' => false, 'class' => 'side-nav-item logout']) ?>
        </div>
    </div>
</aside>