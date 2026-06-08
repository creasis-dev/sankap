<?php
/** * @var \App\View\AppView $this 
 * @var \App\Model\Entity\Customer[] $customers 
 * @var array $stats
 * @var bool $isContextAgency
 */

    $session = $this->request->getSession();
    $role = $session->read('Config.role');
    
    // Correspondance avec ton test de variable
    $isOwner = ($role === 'owner');
    $isManager = ($role === 'manager');

    $syncText = '';
    if ($isManager) {
        $syncText = __('de votre agence');
    }
    if ($isOwner) {
        $syncText = __('de votre entreprise');
    }
?>
<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="customers index content-automation">
            
            <div class="dashboard-panel-header">
                <div class="header-title-container">
                    <h2><i class="fas fa-users text-muted-icon"></i> <?= __('Portefeuille & Ristournes Clients') ?></h2>
                    <p class="header-subtitle-hint">Visualisez le cumul des ristournes et contrôlez les encours de paiement des clients.</p>
                </div>
                <div class="header-action-container">
                    <?= $this->Html->link(__('<i class="fas fa-plus"></i>'), ['action' => ($isOwner) ? 'add' : 'restrictedAdd'], ['title' => __('Nouveau Client'), 'escape' => false, 'class' => 'button btn-custom-purple']) ?>

                    <!-- <?= $this->Form->postLink(
                                    __('<i class="fas fa-rotate"></i>'), 
                                    [
                                        'controller' => 'Customers', 
                                        'action' => 'syncAmountData'
                                    ], [
                                        'escape' => false, 
                                        'title' => __('Recalculer'), 
                                        'confirm' => __('Vous êtes sur le point de recalculer les ristournes et les dettes de les client {0}', $syncText),
                                        'class' => 'button btn-custom-purple'
                                    ]
                                ) ?> -->

                    <?= $this->Form->postLink(__('<i class="fas fa-cash-register"></i>'),
                                    ['action' => 'payDiscounts'],
                                    [
                                        'escape' => false,
                                        'title' => __('Payer ristournes'),
                                        'class' => 'button btn-custom-primary',
                                        'confirm' => __('Êtes-vous sûr de vouloir transformer toutes les ristournes {0} en avoirs clients ? Cette action est irréversible.', $syncText)
                                    ]
                                ) ?>
                </div>
            </div>

            <div class="kpi-metrics-grid">
                <div class="metric-card bg-info-light border-blue">
                    <span class="metric-label">Total Clients</span>
                    <div class="metric-value text-blue"><?= $this->Number->format($stats['total']) ?></div>
                </div>
                <div class="metric-card bg-success-light border-green">
                    <span class="metric-label">Clients Actifs</span>
                    <div class="metric-value text-green"><?= $this->Number->format($stats['active']) ?></div>
                </div>
                <div class="metric-card bg-warning-light border-orange">
                    <span class="metric-label">
                        <?= $isContextAgency ? __('Ristournes Octroyées Agence') : __('Total Ristournes Entreprise') ?>
                    </span>
                    <div class="metric-value text-orange">
                        <?= $this->Number->format($stats['total_discounts']) ?> <span class="currency-label">FCFA</span>
                    </div>
                </div>
            </div>

            <div class="catalog-products-grid">
                <?php foreach ($customers as $customer): ?>
                    <?php if ((bool)$customer->discount_enabled): ?>
                        <div class="catalog-item-card">
                            <div class="card-inner-body">
                                
                                <div class="card-top-row">
                                    <h3 class="product-item-title">
                                        <?= h($customer->first_name . ' ' . $customer->last_name) ?>
                                    </h3>
                                    <?php 
                                        $status = $isContextAgency ? $customer->_matchingData['AgenciesCustomers']->status : $customer->status;
                                        if ($status == 1):
                                    ?>
                                        <span class="badge-sku-code" style="color: #15803d; background: #f0fdf4; border-color: #bbf7d0;">Actif</span>
                                    <?php else: ?>
                                        <span class="badge-sku-code" style="color: #b91c1c; background: #fef2f2; border-color: #fca5a5;">Suspendu</span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="card-pricing-data">
                                    <div class="pricing-detail-line">
                                        <span class="price-type-label">Ristourne Cumulée :</span>
                                        <span class="price-amount-value highlighted-price">
                                            <?php if ($isContextAgency): ?>
                                                <?= $this->Number->format($customer->_matchingData['AgenciesCustomers']->discount_value ?? 0) ?> FCFA
                                            <?php else: ?>
                                                <?= $this->Number->format($customer->discount_value ?? 0) ?> FCFA
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    
                                    <div class="pricing-detail-line">
                                        <span class="price-type-label">Dette globale :</span>
                                        <span class="price-amount-value" style="color: #b91c1c;">
                                            <?= $this->Number->format($customer->amount_due ?? 0) ?> FCFA
                                        </span>
                                    </div>
                                    <?php if ($isContextAgency): ?>
                                        <div class="pricing-detail-line">
                                            <span class="price-type-label">Dette dans mon agence :</span>
                                            <span class="price-amount-value" style="color: #b91c1c;">
                                                <?= $this->Number->format($customer->_matchingData['AgenciesCustomers']->amount_due ?? 0) ?> FCFA
                                            </span>
                                        </div>
                                    <?php endif ?>

                                    <?php if ($isOwner && !$isContextAgency): ?>
                                        <div class="pricing-detail-line security-border-top">
                                            <span class="price-type-label">Rattaché à :</span>
                                            <span class="points-count-value">
                                                <?= count($customer->agencies ?? []) ?> agence(s)
                                            </span>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($customer->phone)): ?>
                                        <div class="pricing-detail-line" style="font-size: 0.8rem; color: #64748b; margin-top: 4px;">
                                            <span><i class="fas fa-phone-alt"></i> <?= h($customer->phone) ?></span>
                                            <span><?= h($customer->email) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="card-actions-footer">
                                <?= $this->Html->link(__('<i class="far fa-eye"></i>'), 
                                                ['action' => 'view', $customer->uuid], 
                                                [
                                                    'escape' => false, 
                                                    'title' => __('Détails du client'), 
                                                    'class' => 'action-link btn-details'
                                                ]) ?>
                                <?= $this->Html->link(__('<i class="far fa-folder"></i>'), 
                                                ['action' => 'discountOrders', $customer->uuid], 
                                                [
                                                    'escape' => false, 
                                                    'title' => __('Détails des ristournes'), 
                                                    'class' => 'action-link btn-details'
                                                ]) ?>
                                <?= $this->Form->postLink(__('<i class="fas fa-wallet"></i>'),
                                                ['action' => 'payDiscounts', $customer->uuid],
                                                [
                                                    'escape' => false,
                                                    'title' => __('Liquider et Convertir toutes les Ristournes'),
                                                    'class' => 'action-link btn-success',
                                                    'confirm' => __('Êtes-vous sûr de vouloir transformer toutes les ristournes de {0} en avoirs clients ? Cette action est irréversible.', $customer->last_name)
                                                ]
                                            ) ?>
                                <!-- <?= $this->Form->postLink(
                                    __('<i class="fas fa-undo-alt"></i> Recalculer'), 
                                    [
                                        'controller' => 'Customers', 
                                        'action' => 'syncAmountData',
                                        $customer->uuid
                                    ], [
                                        'escape' => false, 
                                        'confirm' => __('Vous êtes sur le point de recalculer les ristournes et les dettes de {0}', $customer->last_name),
                                        'class' => 'action-link btn-adjust-price'
                                    ]
                                ) ?> -->
                            </div>
                        </div>
                    <?php endif ?>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</div>

<style type="text/css">
    .content-automation { padding: 10px; }
    
    /* Layout En-tête */
    .dashboard-panel-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 16px; margin-bottom: 24px; gap: 16px; }
    .dashboard-panel-header h2 { margin: 0; font-size: 1.6rem; font-weight: 700; color: #1e293b; }
    .text-muted-icon { color: #94a3b8; margin-right: 6px; }
    .header-subtitle-hint { margin: 4px 0 0 0; font-size: 0.88rem; color: #64748b; }
    .btn-custom-purple { background-color: #605ca8 !important; border-color: #605ca8 !important; color: #fff !important; }
    .btn-custom-purple:hover { background-color: #494580 !important; }

    /* Grille des KPIs */
    .kpi-metrics-grid { display: grid; grid-template-columns: 1fr; gap: 16px; margin-bottom: 30px; }
    .metric-card { padding: 16px; border-radius: 8px; border-left: 5px solid transparent; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
    .metric-label { font-size: 0.78rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; }
    .metric-value { font-size: 1.75rem; font-weight: 700; margin-top: 4px; line-height: 1; }
    .currency-label { font-size: 0.85rem; font-weight: 500; }
    
    /* Couleurs KPIs */
    .bg-info-light { background: #f0f7ff; } .border-blue { border-left-color: #3b82f6; } .text-blue { color: #1d4ed8; }
    .bg-success-light { background: #f0fdf4; } .border-green { border-left-color: #22c55e; } .text-green { color: #15803d; }
    .bg-warning-light { background: #fffbeb; } .border-orange { border-left-color: #f59e0b; } .text-orange { color: #b45309; }

    /* Grille des Cartes Clients */
    .catalog-products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
    .catalog-item-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .catalog-item-card:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(15, 23, 42, 0.05); border-color: #cbd5e1; }
    
    .card-inner-body { padding: 20px; flex-grow: 1; }
    .card-top-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 16px; }
    .product-item-title { margin: 0; font-size: 1.1rem; font-weight: 600; color: #0f172a; line-height: 1.3; }
    .badge-sku-code { background: #f1f5f9; padding: 3px 8px; border-radius: 4px; font-size: 0.72rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; border: 1px solid #e2e8f0; }

    /* Alignements Données Financières */
    .card-pricing-data { display: flex; flex-direction: column; gap: 8px; }
    .pricing-detail-line { display: flex; justify-content: space-between; align-items: center; font-size: 0.88rem; }
    .price-type-label { color: #64748b; }
    .price-amount-value { font-weight: 700; color: #334155; }
    .highlighted-price { color: #605ca8; font-size: 1.1rem; } /* Couleur pour focus sur la ristourne */
    .points-count-value { font-weight: 600; color: #1e293b; }
    .security-border-top { border-top: 1px dashed #e2e8f0; padding-top: 8px; margin-top: 4px; }

    /* Pied de Carte et Actions */
    .card-actions-footer { background: #f8fafc; padding: 12px 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; gap: 10px; }
    .action-link { font-size: 0.8rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; border-radius: 4px; transition: background 0.15s; }
    .btn-details { color: #64748b; } .btn-details:hover { background: #edf2f7; color: #1e293b; }
    .btn-adjust-price { color: #3b82f6; } .btn-adjust-price:hover { background: #eff6ff; color: #1d4ed8; }

    /* Adaptabilité Écrans Larges (Desktop) */
    @media (min-width: 768px) {
        .content-automation { padding: 24px; }
        .kpi-metrics-grid { grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .dashboard-panel-header { flex-direction: row; }
    }
</style>