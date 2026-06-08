<?php /** @var \App\View\AppView $this */ ?>

<style>
    .logistics-container { max-width: 1200px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    
    /* Table Principale */
    .log-table { width: 100%; border-collapse: collapse; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
    .log-table th { background: #1e293b; color: #ffffff; padding: 12px 10px; font-size: 0.85rem; text-align: left; text-transform: uppercase; }
    .log-table td { padding: 14px 10px; border-bottom: 1px solid #e2e8f0; font-size: 0.88rem; vertical-align: middle; }
    .log-table tr:hover { background: #f8fafc; }

    /* Badges logistiques */
    .badge-log { display: inline-block; padding: 3px 6px; font-size: 0.7rem; font-weight: bold; border-radius: 4px; text-transform: uppercase; }
    .l-pending { background: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
    .l-partial { background: #ffedd5; color: #ea580c; border: 1px solid #fed7aa; }

    /* Section détail masquée */
    .detail-panel { background: #f8fafc; border: 1px dashed #cbd5e1; padding: 15px; border-radius: 6px; margin-top: 8px; display: none; }
    .qty-badge { background: #e2e8f0; color: #0f172a; font-weight: 700; padding: 2px 6px; border-radius: 4px; }
    
    /* Boutons de commande */
    .btn-log { font-size: 0.78rem; font-weight: 600; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; }
    .btn-log-dark { background: #0f172a; color: white; border: 1px solid #0f172a; }
    .btn-log-outline { background: transparent; color: #475569; border: 1px solid #cbd5e1; }
    .btn-log-success { background: #16a34a; color: white; border: 1px solid #16a34a; }
    .btn-log-success:hover { background: #15803d; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="logistics-container">

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px;">
                <div>
                    <h2 style="margin:0; font-weight: 800; color: #0f172a;">🚛 Réception des Matières Premières</h2>
                    <?php if (!empty($userAgencyId)): ?>
                        <span style="background: #dcfce7; color: #15803d; padding: 3px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: 600; margin-top: 5px; display: inline-block;">
                            🔒 Flux filtrés sur votre Boulangerie / Agence
                        </span>
                    <?php else: ?>
                        <span style="color: #64748b; font-size: 0.82rem;">Vue Centrale : Affichage trans-agences (Superviseur)</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($activeOrders->isEmpty()): ?>
                <div style="text-align: center; padding: 50px; background: #fff; border: 1px dashed #cbd5e1; border-radius: 8px; color: #64748b; font-style: italic;">
                    📭 Aucun camion ou bon de livraison fournisseur n'est attendu aujourd'hui.
                </div>
            <?php else: ?>
                <table class="log-table">
                    <thead>
                        <tr>
                            <th>N° Bon de Commande</th>
                            <th>Fournisseur Expéditeur</th>
                            <th>Boulangerie Cible</th>
                            <th>Statut Logistique</th>
                            <th>Date d'Attente</th>
                            <th style="text-align: center; width: 340px;">Actions Logistiques</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activeOrders as $order): ?>
                            <tr>
                                <td>
                                    <strong style="font-size: 1rem; color: #0f172a;"><?= h($order->order_number) ?></strong>
                                </td>

                                <td>
                                    <strong>🏢 <?= h($order->supplier->name) ?></strong>
                                </td>

                                <td>
                                    <span style="color:#475569; font-weight: 600;">📍 <?= h($order->agency->name) ?></span>
                                </td>

                                <td>
                                    <span class="badge-log l-<?= h($order->delivery_status) ?>">
                                        <?= $order->delivery_status === 'pending' ? '⏳ Non Commencée' : '📦 Partielle / En cours' ?>
                                    </span>
                                </td>

                                <td style="color:#64748b; font-size:0.8rem;">
                                    <?= h($order->created->format('d/m/Y')) ?>
                                </td>

                                <td style="text-align: center;">
                                    <div style="display: flex; gap: 6px; justify-content: center;">
                                        
                                        <button class="btn-log btn-log-outline" onclick="toggleDetailPanel('panel-<?= $order->id ?>')">
                                            👁️ Articles attendus
                                        </button>

                                        <?= $this->Html->link('📥 Enregistrer Vague / BL', 
                                            ['action' => 'processDelivery', $order->uuid], // Une vue dédiée ou pop-up pour taper le BL et la quantité de la vague
                                            ['class' => 'btn-log btn-log-success']
                                        ) ?>

                                    </div>
                                </td>
                            </tr>

                            <tr id="panel-<?= $order->id ?>" class="detail-panel-row" style="display: none; background: #f8fafc;">
                                <td colspan="6">
                                    <div class="detail-panel">
                                        <h4 style="margin: 0 0 10px 0; font-size: 0.8rem; text-transform: uppercase; color: #475569;">📋 Liste quantitative du bon de commande :</h4>
                                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px;">
                                            <?php foreach ($order->supply_order_items as $item): ?>
                                                <div style="background: white; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                                                    <span style="font-weight: 500; color:#0f172a;"><?= h($item->ingredient->name) ?></span>
                                                    <span class="qty-badge">
                                                        <?= number_format($item->quantity_ordered, 2) ?> <?= h($item->ingredient->unit ?? 'U') ?>
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
    function toggleDetailPanel(panelId) {
        const panelRow = document.getElementById(panelId);
        const panelInner = panelRow.querySelector('.detail-panel');
        
        if (panelRow.style.display === 'none') {
            panelRow.style.display = 'table-row';
            panelInner.style.display = 'block';
        } else {
            panelRow.style.display = 'none';
            panelInner.style.display = 'none';
        }
    }
</script>