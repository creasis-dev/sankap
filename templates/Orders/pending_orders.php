<?php
/**
 * @var \Cake\ORM\ResultSet $pendingOrders
 * @var array $agencies
 * @var bool $isMultiAgencyUser
 * @var string $search
 * @var string $selectedAgencyId
 */
?>

<!-- STYLE HYBRIDE MOBILE-FIRST & DESKTOP OPTIMISÉ -->
<style>
    .responsive-orders-container { 
        width: 100%; 
        margin: 0 auto; 
        background: #f7fafc; 
        min-height: 100vh; 
        padding-bottom: 5rem; 
        font-family: system-ui, -apple-system, sans-serif; 
    }
    
    .sticky-header { 
        position: sticky; 
        top: 0; 
        background: #ffffff; 
        z-index: 100; 
        padding: 1rem; 
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
        border-bottom: 1px solid #e2e8f0; 
    }
    
    .search-flex-container {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-top: 0.75rem;
    }
    .search-box { display: flex; gap: 0.5rem; flex: 1; }
    .search-input { flex: 1; height: 2.8rem; border-radius: 0.5rem; border: 1px solid #cbd5e0; padding: 0 0.8rem; font-size: 0.95rem; }
    .filter-select { width: 100%; height: 2.8rem; border-radius: 0.5rem; border: 1px solid #cbd5e0; background-color: #fff; font-size: 0.9rem; padding: 0 0.5rem; }
    
    /* Grille adaptative : 1 col mobile, 2 col tablette, 3 col desktop */
    .orders-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
        padding: 1rem;
    }
    
    .order-card { 
        background: #ffffff; 
        border-radius: 0.75rem; 
        padding: 1.25rem; 
        border: 1px solid #e2e8f0; 
        box-shadow: 0 1px 3px rgba(0,0,0,0.02); 
        display: flex; 
        flex-direction: column; 
        justify-content: space-between;
        gap: 0.75rem; 
    }
    
    .badge-agency { background: #edf2f7; color: #4a5568; font-size: 0.75rem; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-weight: 600; width: fit-content; }
    .badge-status { background: #feebc8; color: #c05621; font-size: 0.75rem; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-weight: 700; width: fit-content; }
    .order-amount { color: #e53e3e; font-size: 1.4rem; font-weight: 800; text-align: right; }
    .total-reference { font-size: 0.8rem; color: #718096; text-align: right; margin-top: 0.1rem; }
    
    .btn-action-touch { background: #dd6b20; color: white; border: none; border-radius: 0.5rem; height: 3rem; width: 100%; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 0.5rem; text-decoration: none; font-size: 0.95rem; }
    .btn-action-touch:active { background: #c05621; transform: scale(0.98); }

    @media (min-width: 768px) {
        .orders-grid { grid-template-columns: repeat(2, 1fr); }
        .search-flex-container { flex-direction: row; align-items: center; }
        .filter-select { width: 250px; }
    }
    @media (min-width: 1200px) {
        .orders-grid { grid-template-columns: repeat(3, 1fr); }
    }
</style>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    
    <div class="column column-80">
        <div class="responsive-orders-container">
            
            <!-- EN-TÊTE ET FILTRES -->
            <div class="sticky-header">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="margin: 0; font-size: 1.25rem; font-weight: 800; color: #1a202c;">
                        <i class="fa-solid fa-file-invoice-dollar" style="color: #dd6b20;"></i> Commandes à Régler
                    </h1>
                    <span style="background: #fffaf0; color: #dd6b20; font-size: 0.85rem; font-weight: 700; padding: 0.2rem 0.6rem; border-radius: 1rem;">
                        <?= $pendingOrders->count() ?> factures
                    </span>
                </div>

                <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => 'query']) ?>
                    <div class="search-flex-container">
                        <div class="search-box">
                            <input type="text" name="search" value="<?= h($search) ?>" placeholder="🔍 N° commande, nom client, tel..." class="search-input">
                            <button type="submit" style="background: #4a5568; color: white; border: none; padding: 0 1rem; border-radius: 0.5rem; font-weight: bold; cursor: pointer;">OK</button>
                        </div>

                        <?php if ($isMultiAgencyUser): ?>
                            <div class="filter-box">
                                <?= $this->Form->control('agency_id', [
                                    'options' => $agencies,
                                    'empty' => '🏢 Toutes les agences',
                                    'label' => false,
                                    'class' => 'filter-select',
                                    'value' => $selectedAgencyId,
                                    'onchange' => 'this.form.submit()'
                                ]) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?= $this->Form->end() ?>
            </div>

            <!-- LISTE DES COMMANDES / GRILLE -->
            <div>
                <?php if ($pendingOrders->isEmpty()): ?>
                    <div style="text-align: center; padding: 4rem 1rem; color: #a0aec0;">
                        <i class="fa-solid fa-square-check" style="font-size: 3.5rem; color: #48bb78; margin-bottom: 1rem;"></i>
                        <p style="font-weight: 600; margin: 0; font-size: 1.1rem;">Aucune commande en attente de règlement</p>
                        <small>Tous les flux financiers de cette sélection sont à jour.</small>
                    </div>
                <?php else: ?>
                    <div class="orders-grid">
                        <?php foreach ($pendingOrders as $order): ?>
                            <div class="order-card">
                                
                                <!-- Haut de carte : Infos Commande & Client -->
                                <div>
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.5rem;">
                                        <span class="badge-agency">
                                            <i class="fa-solid fa-building"></i> <?= h($order->agency->name) ?>
                                        </span>
                                        <span class="badge-status">
                                            Statut <?= h($order->status_label) ?>
                                        </span>
                                    </div>

                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem;">
                                        <div>
                                            <small style="color: #a0aec0; font-weight: 700; font-size: 0.8rem;"><?= h($order->order_number) ?></small>
                                            <h2 style="margin: 0.2rem 0; font-size: 1.05rem; font-weight: 700; color: #2d3748; line-height: 1.3;">
                                                <?= h($order->customer->name) ?>
                                            </h2>
                                            <div style="font-size: 0.85rem; color: #718096; margin-bottom: 0.2rem;">
                                                <i class="fa-regular fa-calendar" style="margin-right: 2px;"></i> <?= $order->created->format('d/m/Y H:i') ?>
                                            </div>
                                            <a href="tel:<?= h($order->customer->phone) ?>" style="color: #4a5568; text-decoration: none; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.3rem;">
                                                <i class="fa-solid fa-phone" style="color: #48bb78;"></i> <?= h($order->customer->phone) ?>
                                            </a>
                                        </div>
                                        
                                        <!-- Bloc Financier ciblé sur la commande -->
                                        <div style="flex-shrink: 0;">
                                            <small style="font-size: 0.7rem; color: #a0aec0; text-transform: uppercase; display: block; text-align: right; font-weight: 600;">Reste à payer</small>
                                            <div class="order-amount"><?= number_format((float)$order->amount_due, 0, ',', ' ') ?> F</div>
                                            <div class="total-reference">Sur <?= number_format((float)$order->total_amount, 0, ',', ' ') ?> F</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bas de carte : Action -->
                                <div>
                                    <div style="border-top: 1px dashed #e2e8f0; margin-bottom: 0.75rem;"></div>
                                    <!-- Redirection vers l'encaissement de la commande spécifique -->
                                    <button class="btn-action-touch" onclick="openPaymentModal({
                                        customerId: '<?= $order->customer_id ?>',
                                        orderId: '<?= $order->id ?>',
                                        orderCode: '<?= h($order->code) ?>',
                                        amountDue: '<?= $order->amount_due ?>',
                                        creditBalance: '<?= $order->customer->credit_balance ?? 0 ?>'
                                    })">
                                        <i class="fa-solid fa-receipt"></i>
                                        <?php if ($order->net_amount == 0): ?>
                                            <?= __('Solder la dette') ?>
                                        <?php else: ?>
                                            <?= __('Solder la commande') ?>
                                        <?php endif ?>
                                    </button>
                                </div>
                                
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>