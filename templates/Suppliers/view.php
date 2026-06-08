<?php /** @var \App\View\AppView $this */ ?>

<style>
    .view-container { max-width: 1150px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    .profile-layout { display: grid; grid-template-columns: 1fr; gap: 20px; margin-top: 20px; }
    @media (min-width: 800px) { .profile-layout { grid-template-columns: 320px 1fr; } }
    
    /* Fiche latérale gauche */
    .side-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); height: fit-content; }
    .info-label { font-size: 0.72rem; color: #64748b; font-weight: 600; text-transform: uppercase; margin-top: 14px; margin-bottom: 2px;}
    .info-value { font-size: 0.9rem; color: #0f172a; font-weight: 500; word-break: break-all; }
    
    /* Badges logistiques */
    .badge-log { display: inline-block; padding: 2px 6px; font-size: 0.7rem; font-weight: bold; border-radius: 4px; text-transform: uppercase; }
    .l-pending { background: #fff3e0; color: #e65100; }
    .l-received { background: #e8f5e9; color: #1b5e20; }
    .l-cancelled { background: #ffebee; color: #c62828; }
    
    /* Historique droite */
    .main-history { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; }
    .history-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    .history-table th { background: #f8fafc; color: #475569; padding: 10px; text-align: left; font-weight: 600; border-bottom: 2px solid #e2e8f0; }
    .history-table td { padding: 12px 10px; border-bottom: 1px solid #f1f5f9; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="view-container">

            <!-- EN-TÊTE ACTION BAR -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px;">
                <div>
                    <h2 style="margin:0; font-weight: 700; color: #0f172a;"><?= h($supplier->name) ?></h2>
                    <span style="font-size:0.8rem; color:#64748b;">ID Unique : <code><?= h($supplier->uuid) ?></code></span>
                </div>
                <div style="display: flex; gap: 10px;">
                    <?= $this->Html->link('🏬 Liste', ['action' => 'index'], ['class' => 'button button-outline', 'style' => 'margin:0;']) ?>
                    <?= $this->Html->link('✏️ Modifier la Fiche', ['action' => 'edit', $supplier->uuid], ['class' => 'button', 'style' => 'margin:0; background: #0f172a; border-color: #0f172a;']) ?>
                </div>
            </div>

            <!-- LAYOUT GLOBAL -->
            <div class="profile-layout">
                
                <!-- GAUCHE : IDENTITÉ DU TIERS -->
                <div class="side-card">
                    <h3 style="margin: 0 0 15px 0; font-size: 0.95rem; font-weight: 700; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; padding-bottom: 5px;">📋 Fiche Identité</h3>
                    
                    <div class="info-label" style="margin-top:0;">Volume Historique Achats</div>
                    <div class="info-value" style="font-size: 1.1rem; color: #1e3a8a; font-weight: 700;"><?= $this->Number->format($supplier->total_purchases) ?> F CFA</div>

                    <div class="info-label">Encours Dette Actuelle</div>
                    <div class="info-value" style="font-size: 1.1rem; color: #b91c1c; font-weight: 700;"><?= $this->Number->format($supplier->amount_due) ?> F CFA</div>

                    <div class="info-label">Nom Commercial</div>
                    <div class="info-value"><?= h($supplier->trade_name ?? 'Aucun') ?></div>

                    <div class="info-label">Numéro Fiscal (NUI)</div>
                    <div class="info-value"><code><?= h($supplier->nui ?? 'Non renseigné') ?></code></div>

                    <div class="info-label">Registre du Commerce (RCCM)</div>
                    <div class="info-value"><code><?= h($supplier->rccm ?? 'Non renseigné') ?></code></div>

                    <div class="info-label">Contact Principal</div>
                    <div class="info-value" style="font-weight:600;"><?= h($supplier->contact_name ?? 'Non renseigné') ?></div>

                    <div class="info-label">Téléphone</div>
                    <div class="info-value"><?= h($supplier->phone ?? 'Non renseigné') ?></div>

                    <div class="info-label">Email</div>
                    <div class="info-value" style="font-size:0.82rem;"><?= h($supplier->email ?? 'Non renseigné') ?></div>

                    <div class="info-label">Localisation</div>
                    <div class="info-value"><?= h($supplier->city) ?> (<?= h($supplier->country) ?>)</div>
                    <div class="info-value" style="font-size: 0.8rem; color:#64748b; margin-top:3px;"><?= h($supplier->address) ?></div>
                </div>

                <!-- DROITE : HISTORIQUE DES ACHATS / APPROVISIONNEMENTS -->
                <div class="main-history">
                    <h3 style="margin: 0 0 15px 0; font-size: 0.95rem; font-weight: 700; text-transform: uppercase;">📦 Historique des Bons d'Approvisionnement</h3>
                    
                    <?php if ($orders->isEmpty()): ?>
                        <div style="text-align: center; color: #64748b; padding: 40px 10px; font-style: italic;">
                            Aucune commande d'ingrédients n'a encore été passée chez ce fournisseur.
                        </div>
                    <?php else: ?>
                        <div style="overflow-x: auto;">
                            <table class="history-table">
                                <thead>
                                    <tr>
                                        <th>N° Commande</th>
                                        <th>Agence Destination</th>
                                        <th>Statut Flux</th>
                                        <th style="text-align: right;">Net à Payer</th>
                                        <th style="text-align: right;">Reste à Payer</th>
                                        <th>Date d'Émission</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td>
                                                <strong><?= h($order->order_number) ?></strong>
                                                <?php if($order->invoice_number): ?><br><span style="font-size:0.75rem; color:#64748b;">Facture: <?= h($order->invoice_number) ?></span><?php endif; ?>
                                            </td>
                                            <td>🏢 <?= h($order->agency->name) ?></td>
                                            <td>
                                                <span class="badge-log l-<?= h($order->delivery_status) ?>">
                                                    <?= h($order->delivery_status) ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right; font-weight: 600;"><?= $this->Number->format($order->net_amount) ?> F</td>
                                            <td style="text-align: right; font-weight: 600; color: <?= $order->amount_due > 0 ? '#dc2626' : '#16a34a' ?>;">
                                                <?= $this->Number->format($order->amount_due) ?> F
                                            </td>
                                            <td style="color:#64748b; font-size:0.8rem;"><?= h($order->created->format('d/m/Y H:i')) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

        </div>
    </div>
</div>