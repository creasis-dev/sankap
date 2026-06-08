<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DeliveryNote $deliveryNote
 */
?>
<div class="row">
    <?= $this->element('Deliveries/sidebar') ?>

    <div class="column column-80 main-content">
        <div class="view-bl-container">
            
            <!-- Barre d'actions supérieure -->
            <div class="action-bar">
                <?= $this->Html->link('<i class="fas fa-arrow-left"></i> Retour', ['action' => 'index'], ['escape' => false, 'class' => 'btn-back']) ?>
                <div class="main-actions">
                    <?= $this->Html->link('<i class="fas fa-print"></i>', ['action' => 'print', $deliveryNote->uuid], ['escape' => false, 'class' => 'btn-print', 'target' => '_blank', 'title' => __('Imprimer le BL')]) ?>
                    <?= $this->Html->link('<i class="fas fa-file-pdf"></i>', ['action' => 'download', $deliveryNote->uuid], ['escape' => false, 'class' => 'btn-print', 'target' => '_blank', 'title' => __('Imprimer le BL')]) ?>
                </div>
            </div>

            <!-- En-tête du Bordereau -->
            <div class="bl-card header-card shadow-sm">
                <div class="bl-badge">Bordereau de Livraison</div>
                <div class="bl-number"><?= h($deliveryNote->delivery_number) ?></div>
                <div class="bl-meta">
                    <span><i class="fas fa-calendar"></i> Sortie le : <strong><?= $deliveryNote->delivery_date->format('d/m/Y H:i') ?></strong></span>
                    <span><i class="fas fa-user"></i> Établi par : <strong><?= h($deliveryNote->user->username) ?></strong></span>
                </div>
            </div>

            <div class="details-grid">
                <!-- Infos Client & Commande -->
                <div class="bl-card shadow-sm">
                    <h3><i class="fas fa-info-circle"></i> Informations Générales</h3>
                    <table class="vertical-table">
                        <tr>
                            <th>Commande Ref</th>
                            <td><?= $this->Html->link($deliveryNote->order->order_number, ['controller' => 'Orders', 'action' => 'view', $deliveryNote->order->uuid], ['class' => 'ref-link']) ?></td>
                        </tr>
                        <tr>
                            <th>Client</th>
                            <td><strong><?= h($deliveryNote->order->customer->name) ?></strong></td>
                        </tr>
                        <tr>
                            <th>Agence de sortie</th>
                            <td><span class="agency-tag"><?= h($deliveryNote->order->agency->name) ?></span></td>
                        </tr>
                    </table>
                </div>

                <!-- Infos Réception -->
                <div class="bl-card shadow-sm">
                    <h3><i class="fas fa-truck"></i> Logistique & Réception</h3>
                    <table class="vertical-table">
                        <tr>
                            <th>Réceptionnaire / Chauffeur</th>
                            <td class="highlight-text"><?= h($deliveryNote->received_by) ?></td>
                        </tr>
                        <tr>
                            <th>Statut Stock</th>
                            <td><span class="status-badge success">Déduit du stock</span></td>
                        </tr>
                        <tr>
                            <th>Date d'enregistrement</th>
                            <td><?= $deliveryNote->delivery_date->format('d/m/Y à H:i') ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Liste des Articles -->
            <div class="bl-card shadow-sm table-card">
                <h3><i class="fas fa-box"></i> Produits Livrés</h3>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Désignation du produit</th>
                            <th class="text-center">Quantité Livrée</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deliveryNote->delivery_note_items as $item): ?>
                        <tr>
                            <td>
                                <div class="product-name"><?= h($item->product->name) ?></div>
                                <small class="text-muted"><?= h($item->product->sku) ?></small>
                            </td>
                            <td class="text-center">
                                <span class="qty-badge"><?= number_format($item->quantity_delivered, 0) ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<style>
:root {
    --primary: #2563eb;
    --dark: #1e293b;
    --success: #059669;
    --bg-light: #f8fafc;
}

.view-bl-container { max-width: 1000px; margin: 0 auto; padding: 20px; font-family: 'Inter', sans-serif; }

/* Actions */
.action-bar { display: flex; justify-content: space-between; margin-bottom: 20px; }
.btn-back { color: var(--dark); text-decoration: none; font-weight: 600; }
.btn-print { background: var(--primary); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: 0.3s; }
.btn-print:hover { background: #1d4ed8; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }

/* Cartes */
.bl-card { background: white; border-radius: 12px; padding: 25px; margin-bottom: 20px; border: 1px solid #e2e8f0; }
.header-card { text-align: center; border-top: 5px solid var(--primary); }
.bl-badge { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: var(--primary); font-weight: 800; margin-bottom: 5px; }
.bl-number { font-size: 2rem; font-weight: 900; color: var(--dark); margin-bottom: 10px; }
.bl-meta { display: flex; justify-content: center; gap: 30px; color: #64748b; font-size: 0.9rem; }

.details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

/* Tables */
h3 { font-size: 1.1rem; margin-bottom: 20px; color: var(--dark); border-bottom: 2px solid var(--bg-light); padding-bottom: 10px; }
.vertical-table { width: 100%; }
.vertical-table th { text-align: left; color: #64748b; font-size: 0.85rem; padding: 10px 0; width: 40%; }
.vertical-table td { padding: 10px 0; color: var(--dark); }

.items-table { width: 100%; border-collapse: collapse; }
.items-table th { background: var(--bg-light); padding: 12px; text-align: left; font-size: 0.8rem; text-transform: uppercase; color: #64748b; }
.items-table td { padding: 15px 12px; border-bottom: 1px solid #f1f5f9; }

/* Badges & Tags */
.ref-link { color: var(--primary); text-decoration: none; font-weight: 700; }
.agency-tag { background: #eff6ff; color: var(--primary); padding: 4px 10px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; }
.qty-badge { background: #f1f5f9; color: var(--dark); padding: 6px 15px; border-radius: 20px; font-weight: 800; font-size: 1.1rem; }
.status-badge.success { color: var(--success); font-weight: 700; font-size: 0.9rem; }
.highlight-text { font-size: 1.1rem; font-weight: 700; color: var(--primary); }

@media (max-width: 768px) {
    .details-grid { grid-template-columns: 1fr; }
    .bl-meta { flex-direction: column; gap: 10px; }
}
</style>