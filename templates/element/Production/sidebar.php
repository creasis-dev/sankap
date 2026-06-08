<?php 
/**
 * Sidebar spécifique au module de Production
 */
$active = $this->request->getParam('action');
?>

<div class="mobile-nav-toggle">
    <button id="menuToggleProduction"><i class="fas fa-industry"></i> <?= __('Menu Production') ?></button>
</div>

<aside class="column sidebar-main sidebar-production" id="productionSidebar">
    <div class="side-nav shadow-sm">
        <div class="side-nav-header" style="background: #e67e22; color: white; padding: 15px; border-radius: 8px 8px 0 0;">
            <h4 class="heading" style="color: white; margin: 0; font-size: 1.1rem;">
                <i class="fas fa-fire"></i> <?= __('Atelier Prod.') ?>
            </h4>
        </div>

        <div class="side-nav-content">
            <div class="nav-section-title"><?= __('Pilotage') ?></div>
            
            <?= $this->Html->link('<i class="fas fa-tachometer-alt"></i> ' . __('Tableau de bord'), 
                ['controller' => 'ProductionSessions', 'action' => 'index'], 
                ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'index' ? 'active-prod' : '')]) ?>

            <?= $this->Html->link('<i class="fas fa-plus-circle"></i> ' . __('Nouvelle Session'), 
                ['controller' => 'ProductionSessions', 'action' => 'add'], 
                ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'add' ? 'active-prod' : '')]) ?>

            <div class="nav-section-title"><?= __('Analyses') ?></div>
            
            <?= $this->Html->link('<i class="fas fa-history"></i> ' . __('Historique'), 
                ['controller' => 'ProductionSessions', 'action' => 'history'], 
                ['escape' => false, 'class' => 'side-nav-item ' . ($active == 'history' ? 'active-prod' : '')]) ?>

            <?= $this->Html->link('<i class="fas fa-chart-line"></i> ' . __('Rendements'), 
                ['controller' => 'ProductionSessions', 'action' => 'reports'], 
                ['escape' => false, 'class' => 'side-nav-item']) ?>
        </div>
        
        <div class="side-nav-footer" style="border-top: 1px dashed #eee; margin-top: 20px;">
            <?= $this->Html->link('<i class="fas fa-arrow-left"></i> ' . __('Retour Accueil'), 
                ['controller' => 'Pages', 'action' => 'display', 'home'], 
                ['escape' => false, 'class' => 'side-nav-item exit-prod']) ?>
        </div>
    </div>
</aside>