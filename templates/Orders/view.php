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

// Autorisations globales pour les actions d'administration / gestion
$canManage = ($isOwner || $isAdmin || $isManager);

// Logique de couleur pour les statuts
$statusClass = match($order->status) {
    1, 2, 3, 4 => 'status-new',      // Bleu
    5       => 'status-paid',     // Vert
    9, 0    => 'status-cancelled',// Rouge
    default => 'status-default' 
};

// Calcul des totaux globaux pour le résumé financier
$totalBrut = 0;
$totalRistourne = 0;
foreach ($order->order_items as $item) {
    $totalBrut += ($item->unit_price * $item->quantity);
    $totalRistourne += $item->discount_value;
}
?>
<div class="row">
    <?= $this->element('Orders/sidebar') ?>
    <div class="column column-80">
        <div class="order-view-container">
            <!-- HEADER : Informations de traçabilité -->
            <div class="view-header shadow">
                <div class="header-main">
                    <h3>Commande <span class="text-primary">#<?= h($order->order_number) ?></span></h3>
                    <div class="badge-status <?= $statusClass ?>">
                        <?= $this->Html->tag('i', '', ['class' => 'fas fa-check-circle']) ?> 
                        <?= h($order->status_label) ?>
                    </div>
                </div>
                
                <div class="header-meta">
                    <div class="meta-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Date : <strong><?= $order->created->format('d/m/Y H:i') ?></strong></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-layer-group"></i>
                        <span>Shift : <strong><?= $order->hasValue('production_shift') ? h($order->production_shift->name) : 'N/A' ?></strong></span>
                    </div>
                </div>
            </div>

            <div class="row"> 
                <!-- COLONNE INFOS CLIENT -->
                <div class="column column-30">
                    <div class="card info-card shadow-sm mb-20">
                        <div class="card-header"><i class="fas fa-user"></i> Client</div>
                        <div class="card-body">
                            <h4><?= $order->hasValue('customer') ? h($order->customer->name) : 'Client Comptant' ?></h4>
                            <p><i class="fas fa-phone"></i> <?= h($order->customer->phone ?? 'Aucun téléphone') ?></p>
                            <p><i class="fas fa-store"></i> Agence : <strong><?= h($order->agency->name) ?></strong></p>
                        </div>
                    </div>
                </div>

                <!-- COLONNE RÉSUMÉ FINANCIER -->
                <div class="column column-30">
                    <div class="card summary-card shadow">
                        <div class="card-header bg-dark text-white">Résumé de la Vente</div>
                        <div class="card-body">
                            <div class="summary-line">
                                <span>Total Brut :</span>
                                <span><?= $this->Number->format($totalBrut) ?> F</span>
                            </div>
                            <div class="summary-line text-danger">
                                <span>Total Ristournes :</span>
                                <span>- <?= $this->Number->format($totalRistourne) ?> F</span>
                            </div>
                            <hr>
                            <div class="summary-line total-final">
                                <span>NET À PAYER :</span>
                                <span><?= $this->Number->format($order->total_amount) ?> F</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLONNE BOUTONS D'ACTIONS OPTIMISÉE -->
                <div class="column column-30">
                    <div class="card shadow-sm">
                        <div class="card-header"><i class="fas fa-cogs"></i> Actions</div>
                        <div class="card-body">
                            <div class="action-zone">
                                
                                <?php // --- ÉTAPE : COMMANDE EN COURS / EN ATTENTE (Status < 3) --- ?>
                                <?php if ($order->status < 3): ?>
                                    
                                    <?php if ($canManage): ?>
                                        <?php if ($order->status === 2): ?>
                                            <?= $this->Form->postLink(
                                                '<i class="fas fa-check"></i> Confirmer la commande', 
                                                ['action' => 'confirm', $order->uuid], 
                                                ['class' => 'button btn-block', 'escape' => false, 'confirm' => __('Voulez-vous vraiment confirmer cette commande ?')]
                                            ) ?>
                                        <?php endif ?>

                                        <?php if ($order->status === 1): ?>
                                            <?= $this->Form->postLink(
                                                '<i class="fas fa-ban"></i> Annuler la commande', 
                                                ['action' => 'cancel', $order->uuid], 
                                                ['class' => 'button button-clear text-danger btn-block', 'escape' => false, 'confirm' => __('Êtes-vous sûr de vouloir annuler cette commande ?')]
                                            ) ?>
                                        <?php endif ?>
                                    <?php endif ?>

                                <?php // --- ÉTAPE : COMMANDE VALIDÉE ET PRÊTE (Status >= 3) --- ?>
                                <?php else: ?>
                                    
                                    <?php // Bouton Livrer : Accessible aux gestionnaires et livreurs ?>
                                    <?php if ($canManage || $isDeliver): ?>
                                        <?= $this->Html->link(
                                            '<i class="fas fa-truck"></i> Livrer les articles', 
                                            ['action' => 'deliver', $order->uuid], 
                                            ['class' => 'button btn-block', 'escape' => false]
                                        ) ?>
                                    <?php endif ?>

                                    <?php // Bouton Encaisser : Accessible aux gestionnaires et caissiers ?>
                                    <?php if ($canManage || $isCashier): ?>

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
                                        
                                    <?php endif ?>

                                    <?php // Bouton Impression Ticket : Accessible à tout le monde si la commande est validée ?>
                                    <?= $this->Html->link(
                                        '<i class="fas fa-print"></i> Imprimer Ticket',
                                        ['action' => 'print', $order->uuid],
                                        [
                                            'class' => 'button btn-print btn-block',
                                            'escape' => false,
                                            'target' => '_blank'
                                        ]
                                    ) ?>

                                <?php endif ?>

                                <?php // --- BOUTON RETOUR UNIVERSEL --- ?>
                                <hr>
                                <?= $this->Html->link(
                                    '<i class="fas fa-arrow-left"></i> ' . __('Retour'), 
                                    $this->request->referer() ?: ['action' => 'index'], 
                                    ['class' => 'btn-back btn-block', 'escape' => false]
                                ) ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DETAIL DU PANIER -->
            <div class="row"> 
                <div class="column">
                    <div class="card shadow-sm">
                        <div class="card-header">Détails du Panier</div>
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th class="text-right">Prix Unit.</th>
                                    <th class="text-center">Qté</th>
                                    <th class="text-right">Ristourne</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order->order_items as $item): ?>
                                <tr>
                                    <td>
                                        <span class="product-name"><?= h($item->product->name) ?></span><br>
                                        <small class="text-muted">Poids: <?= h($item->product->weight) ?>g</small>
                                    </td>
                                    <td class="text-right"><?= $this->Number->format($item->unit_price) ?> F</td>
                                    <td class="text-center"><strong><?= h($item->quantity) ?></strong></td>
                                    <td class="text-right text-danger">
                                        - <?= $this->Number->format($item->discount_value) ?> F
                                    </td>
                                    <td class="text-right font-bold"><?= $this->Number->format($item->subtotal) ?> F</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- HISTORIQUE DES LIVRAISONS -->
            <div class="row">
                <div class="column">
                    <div class="card shadow-sm mt-20">
                        <div class="card-header bg-delivery">
                            <i class="fas fa-truck"></i> Historique des Livraisons (Bons de Sortie)
                        </div>
                        <div class="card-body">
                            <?php if (!empty($order->delivery_notes)): ?>
                                <div class="delivery-timeline">
                                    <?php foreach ($order->delivery_notes as $dn): ?>
                                        <div class="delivery-block shadow-sm">
                                            <div class="delivery-info">
                                                <span class="dn-number">#<?= h($dn->delivery_number) ?></span>
                                                <span class="dn-date"><i class="fas fa-calendar-day"></i> <?= ($dn->delivery_date) ? $dn->delivery_date->format('d/m/Y H:i') : '' ?></span>
                                                <span class="dn-user"><i class="fas fa-user-tag"></i> Recu par : <strong><?= h($dn->received_by) ?></strong></span>
                                            </div>
                                            <table class="table-mini">
                                                <thead>
                                                    <tr>
                                                        <th>Produit</th>
                                                        <th class="text-center">Quantité Livrée</th>
                                                        <th><?= __('Actions') ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($dn->delivery_note_items as $dnItem): ?>
                                                        <?php 
                                                            $productName = "Produit inconnu";
                                                            foreach($order->order_items as $oi) {
                                                                if($oi->id == $dnItem->order_item_id) $productName = $oi->product->name;
                                                            }
                                                        ?>
                                                        <tr>
                                                            <td><?= h($productName) ?></td>
                                                            <td class="text-center"><strong><?= h($dnItem->quantity_delivered) ?></strong></td>
                                                            <td>
                                                                <?= $this->Html->link(
                                                                    '<i class="fas fa-file-export"></i> ',
                                                                    ['controller' => 'DeliveryNotes', 'action' => 'view', $dn->uuid],
                                                                    ['escape' => false, 'class' => 'button-outline']
                                                                ) ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center text-muted p-20">
                                    <i class="fas fa-box-open fa-2x"></i><br>
                                    Aucune livraison n'a encore été effectuée pour cette commande.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Design Moderne & Optimisé */
    .order-view-container { padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .shadow { box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .shadow-sm { box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    
    .view-header { background: #fff; padding: 25px; border-radius: 10px; margin-bottom: 25px; border-left: 5px solid #2c3e50; }
    .header-main { display: flex; justify-content: space-between; align-items: center; }
    
    .badge-status { padding: 8px 15px; border-radius: 50px; font-weight: bold; color: #fff; }
    .status-new { background: #3498db; }
    .status-paid { background: #2ecc71; }
    .status-cancelled { background: #e74c3c; }
    
    .card { background: #fff; border-radius: 8px; overflow: hidden; margin-bottom: 20px; }
    .card-header { padding: 12px 20px; font-weight: bold; border-bottom: 1px solid #eee; background: #f8f9fa; }
    .card-body { padding: 20px; }
    
    .table-modern { width: 100%; border-collapse: collapse; }
    .table-modern th { background: #f8f9fa; padding: 15px; text-transform: uppercase; font-size: 0.75rem; color: #666; }
    .table-modern td { padding: 15px; border-bottom: 1px solid #eee; }
    
    .summary-line { display: flex; justify-content: space-between; padding: 10px 0; font-size: 1.1rem; }
    .total-final { font-size: 1.5rem; font-weight: 900; color: #2c3e50; border-top: 2px solid #eee; padding-top: 15px; }
    
    /* Zone d'action de taille uniforme */
    .action-zone { display: flex; flex-direction: column; gap: 10px; }
    .btn-block { display: block; width: 100%; text-align: center; box-sizing: border-box; margin-bottom: 5px; }
    .btn-print { background: #2c3e50; color: #fff; border: none; padding: 10px; border-radius: 5px; cursor: pointer; font-weight: bold; }
    .btn-print:hover { background: #34495e; color: #fff; }
    .btn-back { background: #eee; color: #333; padding: 10px; border-radius: 5px; text-decoration: none; }
    .btn-back:hover { background: #ddd; }
    .text-danger { color: #e74c3c !important; }
    
    @media print {
        .btn-print, .btn-back, .sidebar, .header-meta, .card-header, hr { display: none !important; }
        .column-70, .column-30 { width: 100% !important; }
        .shadow, .shadow-sm { box-shadow: none !important; border: 1px solid #eee; }
    }
</style>