<?php /** @var \App\View\AppView $this */ ?>

<style>
    .view-order-container { max-width: 950px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    .invoice-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 30px; box-shadow: 0 1px 3px rgba(0,0,0,0.01); }
    
    /* En-tête type facture */
    .invoice-header { display: flex; justify-content: space-between; border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 20px; }
    .invoice-title { font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0; }
    
    .invoice-block-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 30px; }
    .block-address h4 { margin: 0 0 8px 0; font-size: 0.85rem; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px; }
    .block-address p { margin: 0; font-size: 0.9rem; color: #334155; line-height: 1.5; }

    /* Badges */
    .badge { display: inline-block; padding: 3px 8px; font-size: 0.72rem; font-weight: 700; border-radius: 4px; text-transform: uppercase; }
    .d-pending { background-color: #fef3c7; color: #d97706; }
    .d-received { background-color: #dcfce7; color: #16a34a; }
    .p-unpaid { background-color: #fee2e2; color: #dc2626; }
    .p-partial { background-color: #e0f2fe; color: #0284c7; }
    .p-paid { background-color: #dcfce7; color: #16a34a; }

    /* Table des articles */
    .table-items { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .table-items th { background: #f8fafc; color: #475569; padding: 10px; font-size: 0.82rem; text-transform: uppercase; border-bottom: 2px solid #e2e8f0; font-weight: 700; }
    .table-items td { padding: 12px 10px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; color: #334155; }
    
    /* Bloc de sommation financière */
    .invoice-totals { width: 320px; margin-left: auto; margin-top: 25px; border-top: 2px solid #f1f5f9; padding-top: 10px; }
    .total-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 0.9rem; }
    .total-final { font-size: 1.15rem; font-weight: 800; color: #0f172a; border-top: 1px dashed #e2e8f0; padding-top: 10px; margin-top: 5px; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="view-order-container">

            <!-- BARRE DE RETOUR / ACTION BAR -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div>
                    <?= $this->Html->link('⬅️ Revenir au registre', ['action' => 'index'], ['class' => 'button button-outline', 'style' => 'margin:0; padding: 6px 12px; font-size:0.85rem;']) ?>
                </div>
                <div>
                    <button onclick="window.print();" class="button" style="margin:0; background: #0f172a; border-color: #0f172a; font-size:0.85rem;">🖨️ Imprimer le Bon</button>
                </div>
            </div>

            <!-- STRUCTURE DU BON DE COMMANDE -->
            <div class="invoice-card">
                
                <!-- EN-TÊTE FACTURE -->
                <div class="invoice-header">
                    <div>
                        <div class="invoice-title">BON DE COMMANDE</div>
                        <span style="font-size:1.1rem; font-weight: 700; color:#475569;">N° <?= h($supplyOrder->order_number) ?></span>
                        <div style="font-size:0.8rem; color:#64748b; margin-top:4px;">Date d'émission : <?= h($supplyOrder->created->format('d/m/Y à H:i')) ?></div>
                    </div>
                    <div style="text-align: right; display: flex; flex-direction: column; gap: 6px;">
                        <div>Logistique : <span class="badge d-<?= h($supplyOrder->delivery_status) ?>"><?= h($supplyOrder->delivery_status) ?></span></div>
                        <div>Financier : <span class="badge p-<?= h($supplyOrder->payment_status) ?>"><?= h($supplyOrder->payment_status) ?></span></div>
                    </div>
                </div>

                <!-- GRILLE ADRESSES & PARTENAIRES -->
                <div class="invoice-block-grid">
                    <div class="block-address" style="border-right: 1px solid #f1f5f9; padding-right: 20px;">
                        <h4>🏢 Émetteur / Livraison à :</h4>
                        <p>
                            <strong>SOCIÉTÉ DU GROUPE</strong><br>
                            Point de Réception : Agence <?= h($supplyOrder->agency->name) ?><br>
                            Localisation : <?= h($supplyOrder->agency->city ?? 'Cameroun') ?><br>
                            <?php if(!empty($supplyOrder->invoice_number)): ?>
                                Ref Facture Tiers : <code><?= h($supplyOrder->invoice_number) ?></code>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="block-address">
                        <h4>🏬 Fournisseur Extérieur :</h4>
                        <p>
                            <strong><?= h($supplyOrder->supplier->name) ?></strong><br>
                            <?= h($supplyOrder->supplier->trade_name ? '('.$supplyOrder->supplier->trade_name.')' : '') ?><br>
                            NUI : <?= h($supplyOrder->supplier->nui ?? 'Non communiqué') ?><br>
                            Téléphone : <?= h($supplyOrder->supplier->phone) ?><br>
                            Email : <?= h($supplyOrder->supplier->email) ?>
                        </p>
                    </div>
                </div>

                <!-- TABLE DES ARTICLES / MATIÈRES PREMIÈRES -->
                <h4 style="font-size: 0.85rem; text-transform: uppercase; color: #64748b; margin-bottom: 10px;">📦 Nomenclature des ingrédients commandés</h4>
                <table class="table-items">
                    <thead>
                        <tr>
                            <th>Désignation de la Matière</th>
                            <th style="text-align: right; width: 150px;">Prix Unitaire Achat</th>
                            <th style="text-align: center; width: 120px;">Quantité</th>
                            <th style="text-align: right; width: 150px;">Total Hors Taxe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($supplyOrder->supply_order_items as $item): ?>
                            <tr>
                                <td>
                                    <strong style="color:#0f172a;"><?= h($item->ingredient->name) ?></strong>
                                    <div style="font-size:0.75rem; color:#64748b;">Code Interne : <code><?= h($item->ingredient->uuid ?? 'N/A') ?></code></div>
                                </td>
                                <td style="text-align: right; font-weight: 500;"><?= $this->Number->format($item->unit_price) ?> F</td>
                                <td style="text-align: center; font-weight: 600; background: #f8fafc; border-radius: 4px;"><?= number_format($item->quantity_ordered, 2) ?></td>
                                <td style="text-align: right; font-weight: 600; color:#0f172a;"><?= $this->Number->format($item->subtotal) ?> F</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- SECTION DES TOTAUX COMPTABLES -->
                <div class="invoice-totals">
                    <div class="total-row">
                        <span style="color:#64748b;">Total Brut (HT) :</span>
                        <span style="font-weight: 600;"><?= $this->Number->format($supplyOrder->total_amount) ?> F CFA</span>
                    </div>
                    <div class="total-row" style="color: #b91c1c;">
                        <span>Remise déduite :</span>
                        <span>- <?= $this->Number->format($supplyOrder->discount_value) ?> F CFA</span>
                    </div>
                    <div class="total-row total-final">
                        <span>Net à Payer :</span>
                        <span><?= $this->Number->format($supplyOrder->net_amount) ?> F CFA</span>
                    </div>
                    <div class="total-row" style="margin-top:8px; font-size:0.85rem; color:#16a34a;">
                        <span>Acompte Versé (Payé) :</span>
                        <span style="font-weight:600;"><?= $this->Number->format($supplyOrder->amount_paid) ?> F CFA</span>
                    </div>
                    <div class="total-row" style="font-size:0.85rem; color:#dc2626; font-weight: 700; border-top: 1px dashed #cbd5e1; padding-top: 4px;">
                        <span>Reste à régler :</span>
                        <span><?= $this->Number->format($supplyOrder->amount_due) ?> F CFA</span>
                    </div>
                </div>

                <!-- NOTES DU GESTIONNAIRE -->
                <?php if(!empty($supplyOrder->notes)): ?>
                    <div style="margin-top: 40px; padding: 15px; background: #f8fafc; border-left: 3px solid #cbd5e1; border-radius: 4px; font-size: 0.85rem; color: #475569;">
                        <strong>📝 Notes logistiques de commande :</strong><br>
                        <?= nl2br(h($supplyOrder->notes)) ?>
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </div>
</div>