<div class="delivery-container">
    <div class="delivery-header">
        <h2><i class="fas fa-truck"></i> Liste des Livraisons</h2>
        <div class="refresh-zone">
            <?= $this->Html->link('<i class="fas fa-sync"></i> Actualiser', ['action' => 'deliveryList'], ['escape' => false, 'class' => 'button button-outline']) ?>
            <?= $this->Html->link('<i class="fas fa-print"></i> Rapport', ['action' => 'deliveryReport'], ['escape' => false, 'class' => 'button']) ?>
        </div>
    </div>

    <?php if ($orders->isEmpty()): ?>
        <div class="empty-state">
            <i class="fas fa-check-circle"></i>
            <p><?= __('Toutes les commandes ont été livrées !') ?></p>
        </div>
    <?php else: ?>
        <div class="delivery-grid">
            <?php foreach ($orders as $order): ?>
                <div class="delivery-card">
                    <div class="card-info">
                        <div class="order-ref">#<?= h($order->order_number) ?></div>
                        <div class="customer-name">
                            <i class="fas fa-user"></i> <?= $order->hasValue('customer') ? h($order->customer->name) : 'Client Comptant' ?>
                        </div>
                        <div class="order-meta">
                            <span><i class="fas fa-layer-group"></i> <?= h($order->production_shift->name) ?></span>
                            <span><i class="fas fa-clock"></i> <?= $order->created->format('H:i') ?></span>
                        </div>
                    </div>

                    <div class="card-actions">
                        <?= $this->Html->link('<i class="fas fa-eye"></i> Détails', 
                            ['action' => 'view', $order->uuid], 
                            ['escape' => false, 'class' => 'btn-view']) 
                        ?>
                        
                        <?= $this->Form->postLink(
                            '<i class="fas fa-shipping-fast"></i> Valider la livraison',
                            ['action' => 'deliver', $order->uuid],
                            [
                                'confirm' => __('Confirmer la livraison de la commande # {0} ?', $order->order_number),
                                'escape' => false,
                                'class' => 'btn-deliver'
                            ]
                        ) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .delivery-container { padding: 10px; max-width: 900px; margin: auto; }
    .delivery-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    
    .empty-state { text-align: center; padding: 50px; color: #7f8c8d; background: white; border-radius: 8px; }
    .empty-state i { font-size: 4rem; color: #27ae60; margin-bottom: 15px; }

    .delivery-card { 
        background: white; border-radius: 12px; padding: 20px; 
        margin-bottom: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        display: flex; justify-content: space-between; align-items: center;
        border-left: 6px solid #f39c12; /* Orange pour "En attente" */
    }

    .order-ref { font-weight: 800; font-size: 1.2rem; color: #2c3e50; }
    .customer-name { font-size: 1.1rem; font-weight: 600; margin: 5px 0; }
    .order-meta { font-size: 0.85rem; color: #95a5a6; display: flex; gap: 15px; }

    .card-actions { display: flex; gap: 10px; }
    .btn-view { background: #ecf0f1; color: #2c3e50; padding: 12px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; }
    .btn-deliver { background: #27ae60; color: white; padding: 12px 25px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; }

    /* Responsive */
    @media (max-width: 600px) {
        .delivery-card { flex-direction: column; align-items: flex-start; }
        .card-actions { width: 100%; margin-top: 15px; }
        .btn-deliver { flex: 1; text-align: center; }
    }
</style>