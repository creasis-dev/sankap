<?php
/** * @var \App\View\AppView $this 
 * @var \App\Model\Entity\Customer[] $customers 
 * @var array $stats
 * @var bool $isContextAgency
 */
?>
<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="customers index content-automation">
            
            <div class="dashboard-panel-header">
                <div class="header-title-container">
                    <h2><i class="fas fa-piggy-bank text-purple-icon"></i> <?= __('Gestion des Avoirs & Crédits Clients') ?></h2>
                    <p class="header-subtitle-hint">Consultez les fonds disponibles sur les portefeuilles clients et gérez les remboursements ou imputations.</p>
                </div>
                <div class="header-action-container">
                    <?= $this->Html->link(
                        __('<i class="fas fa-file-invoice-dollar"></i>'), 
                        ['action' => 'useCredit'], 
                        ['title' => __('Imputer les avoirs sur les commandes'), 'escape' => false, 'class' => 'button btn-custom-purple']
                    ) ?>
                    <?= $this->Html->link(
                        __('<i class="fas fa-upload"></i>'), 
                        ['action' => 'importCredits'], 
                        ['title' => __('importer la liste des avoirs'), 'escape' => false, 'class' => 'button btn-custom-purple', 'style' => 'padding-left: 10px;']
                    ) ?>
                </div>
            </div>

            <div class="kpi-metrics-grid">
                <div class="metric-card bg-purple-light border-purple">
                    <span class="metric-label">Clients Créditeurs</span>
                    <div class="metric-value text-purple"><?= $this->Number->format($stats['total_clients_with_credit']) ?></div>
                </div>
                <div class="metric-card bg-success-light border-green">
                    <span class="metric-label">Masse Globale des Avoirs</span>
                    <div class="metric-value text-green">
                        <?= $this->Number->format($stats['global_credit_amount']) ?> <span class="currency-label">FCFA</span>
                    </div>
                </div>
                <div class="metric-card bg-info-light border-blue">
                    <span class="metric-label">Plus gros Avoir individuel</span>
                    <div class="metric-value text-blue">
                        <?= $this->Number->format($stats['max_credit_allocated']) ?> <span class="currency-label">FCFA</span>
                    </div>
                </div>
            </div>

            <div class="catalog-products-grid">
                <?php foreach ($customers as $customer): ?>
                    <div class="catalog-item-card status-credit-active">
                        <div class="card-inner-body">
                            
                            <div class="card-top-row">
                                <h3 class="product-item-title">
                                    <?= h($customer->first_name . ' ' . $customer->last_name) ?>
                                </h3>
                                <span class="badge-credit-status">Compte Créditeur</span>
                            </div>
                            
                            <div class="card-pricing-data">
                                <div class="main-credit-display-box">
                                    <span class="credit-box-label">Avoir disponible</span>
                                    <div class="credit-box-value">
                                        <?= $this->Number->format($customer->credit_balance ?? 0) ?> <span class="currency-label-large">FCFA</span>
                                    </div>
                                </div>

                                <?php if (!$isContextAgency): ?>
                                    <div class="pricing-detail-line agency-stack-info">
                                        <span class="price-type-label">Visibilité :</span>
                                        <span class="points-count-value">
                                            Présent dans <?= count($customer->agencies ?? []) ?> agence(s)
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="card-actions-footer">
                            <?= $this->Html->link(
                                __('<i class="fas fa-history"></i> Historique'), 
                                ['action' => 'list', $customer->uuid], 
                                ['escape' => false, 'title' => __('Historique des mouvements d\'avoir'), 'class' => 'action-link btn-details']
                            ) ?>
                            
                            <?= $this->Form->postLink(
                                __('<i class="fas fa-hand-holding-usd"></i> Rembourser'),
                                ['action' => 'refund', $customer->uuid],
                                [
                                    'escape' => false,
                                    'class' => 'action-link btn-adjust-price',
                                    'confirm' => __('Voulez-vous Rembourser les avoirs de ce client {0} ? Cette action est irréversible.', $customer->last_name)
                                ]
                            ) ?>
                            
                            <?= $this->Form->postLink(
                                __('<i class="fas fa-hand-holding-usd"></i> Déduire'),
                                ['controller' => 'Payments', 'action' => 'imputer', $customer->uuid],
                                [
                                    'escape' => false,
                                    'class' => 'action-link btn-consume-credit',
                                    'confirm' => __('Voulez-vous imputer les avoirs de ce client {0} sur ses dettes ? Cette action est irréversible.', $customer->last_name)
                                ]
                            ) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <?php if ($customers->isEmpty()): ?>
                    <div class="empty-state-box">
                        <i class="fas fa-folder-open empty-icon"></i>
                        <p>Aucun client ne possède d'avoir (crédit) disponible pour le moment.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<style type="text/css">
    /* ==========================================================================
       STYLE DESIGN CENTRÉ SUR LES AVOIRS (Mobile-First)
       ========================================================================== */
    .content-automation { padding: 12px 6px; }
    
    .dashboard-panel-header { display: flex; flex-direction: column; gap: 14px; border-bottom: 1px solid #e2e8f0; padding-bottom: 16px; margin-bottom: 20px; }
    .dashboard-panel-header h2 { margin: 0; font-size: 1.35rem; font-weight: 700; color: #1e293b; }
    .text-purple-icon { color: #605ca8; margin-right: 6px; }
    .header-subtitle-hint { margin: 4px 0 0 0; font-size: 0.85rem; color: #64748b; line-height: 1.4; }
    
    .header-action-container { display: flex; width: 100%; }
    .header-action-container .button { display: flex; justify-content: center; align-items: center; padding: 10px; font-size: 0.95rem; height: 44px; border-radius: 6px; margin: 0; width: 100%; }
    .btn-custom-purple { background-color: #605ca8 !important; border-color: #605ca8 !important; color: #fff !important; }
    .btn-custom-purple:hover { background-color: #494580 !important; }

    /* KPIs */
    .kpi-metrics-grid { display: flex; flex-direction: column; gap: 12px; margin-bottom: 24px; }
    .metric-card { padding: 14px; border-radius: 8px; border-left: 5px solid transparent; background: #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; border-left-width: 5px; }
    .metric-label { font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: #64748b; }
    .metric-value { font-size: 1.5rem; font-weight: 700; margin-top: 4px; line-height: 1; }
    .currency-label { font-size: 0.8rem; font-weight: 500; }
    
    .bg-purple-light { background: #f5f3ff; } .border-purple { border-left-color: #7c3aed; } .text-purple { color: #6d28d9; }
    .bg-info-light { background: #f0f7ff; } .border-blue { border-left-color: #3b82f6; } .text-blue { color: #1d4ed8; }
    .bg-success-light { background: #f0fdf4; } .border-green { border-left-color: #22c55e; } .text-green { color: #15803d; }

    /* Grille de cartes */
    .catalog-products-grid { display: flex; flex-direction: column; gap: 16px; }
    .catalog-item-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; }
    .status-credit-active { border-top: 3px solid #22c55e; } /* Rappel visuel vert pour l'argent dispo */
    
    .card-inner-body { padding: 16px; }
    .card-top-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
    .product-item-title { margin: 0; font-size: 1.1rem; font-weight: 700; color: #0f172a; }
    .badge-credit-status { background: #f0fdf4; padding: 3px 8px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; color: #16a34a; border: 1px solid #bbf7d0; text-transform: uppercase; }

    /* Grand boîtier d'affichage de l'avoir */
    .main-credit-display-box { background: #fafafa; border: 1px solid #f1f5f9; padding: 12px; border-radius: 6px; text-align: center; margin-bottom: 8px; }
    .credit-box-label { font-size: 0.75rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 2px; }
    .credit-box-value { font-size: 1.5rem; font-weight: 800; color: #16a34a; }
    .currency-label-large { font-size: 0.9rem; font-weight: 600; color: #15803d; }
    
    .agency-stack-info { font-size: 0.8rem; color: #64748b; display: flex; justify-content: space-between; padding-top: 4px; }

    /* Footer tactile */
    .card-actions-footer { background: #f8fafc; padding: 10px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; gap: 8px; }
    .action-link { font-size: 0.82rem; font-weight: 600; text-decoration: none; display: inline-flex; height: 40px; align-items: center; justify-content: center; padding: 0 12px; border-radius: 6px; flex: 1; border: 1px solid #cbd5e1; background: #fff; }
    .btn-details { color: #475569; }
    .btn-consume-credit { background: #16a34a; color: #fff; border-color: #16a34a; }

    .empty-state-box { text-align: center; padding: 40px 20px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; color: #64748b; }
    .empty-icon { font-size: 2.5rem; color: #94a3b8; margin-bottom: 12px; }

    /* ==========================================================================
       MEDIA QUERIES : ORDINATEURS & TABLETTES
       ========================================================================== */
    @media (min-width: 768px) {
        .content-automation { padding: 24px; }
        .dashboard-panel-header { flex-direction: row; justify-content: space-between; align-items: center; }
        .dashboard-panel-header h2 { font-size: 1.6rem; }
        .header-action-container { width: auto; }
        .header-action-container .button { width: auto; padding: 0 20px; }
        
        .kpi-metrics-grid { grid-template-columns: repeat(3, 1fr); display: grid; gap: 20px; }
        .catalog-products-grid { grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); display: grid; gap: 20px; }
        
        .catalog-item-card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(22, 163, 74, 0.06); border-color: #bbf7d0; transition: transform 0.2s ease, box-shadow 0.2s ease; }
        
        .action-link { flex: none; height: auto; padding: 6px 12px; border-radius: 4px; }
        .btn-details { border: none; background: transparent; }
        .btn-details:hover { background: #edf2f7; color: #1e293b; }
        .btn-consume-credit:hover { background: #15803d; }
    }
</style>