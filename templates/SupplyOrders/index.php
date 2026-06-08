<?php /** @var \App\View\AppView $this */ ?>

<style>
    .index-container { max-width: 1150px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    
    /* Badges Livraison */
    .badge-delivery { display: inline-block; padding: 3px 6px; font-size: 0.72rem; font-weight: bold; border-radius: 4px; text-transform: uppercase; }
    .d-pending { background-color: #fef3c7; color: #d97706; } /* En attente */
    .d-partial { background-color: #ffedd5; color: #ea580c; } /* Partiel */
    .d-received { background-color: #dcfce7; color: #16a34a; } /* Réceptionné */
    .d-cancelled { background-color: #fee2e2; color: #dc2626; } /* Annulé */

    /* Badges Paiement */
    .badge-payment { display: inline-block; padding: 3px 6px; font-size: 0.72rem; font-weight: bold; border-radius: 4px; text-transform: uppercase; }
    .p-unpaid { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; } /* Non payé */
    .p-partial { background-color: #e0f2fe; color: #0284c7; } /* Avance / Partiel */
    .p-paid { background-color: #e0f5e7; color: #15803d; } /* Soldé */

    /* Style Tableau */
    .orders-table { width: 100%; border-collapse: collapse; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
    .orders-table th { background: #0f172a; color: #ffffff; padding: 12px 10px; font-size: 0.85rem; text-align: left; font-weight: 600; }
    .orders-table td { padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-size: 0.88rem; vertical-align: middle; }
    .orders-table tr:hover { background: #f8fafc; }
    
    .text-muted { color: #64748b; font-size: 0.78rem; }
    .action-links a { color: #3b82f6; text-decoration: none; font-weight: 500; }
    .action-links a:hover { text-decoration: underline; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="index-container">

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div>
                    <h2 style="margin:0; font-weight: 700; color: #0f172a;">📦 Registre des Approvisionnements</h2>
                    <span class="text-muted">Suivi et traçabilité des bons de commande émis aux fournisseurs</span>
                </div>
                <div>
                    <?= $this->Html->link('🛒 Émettre une Commande', ['action' => 'add'], ['class' => 'button', 'style' => 'margin:0; background-color: #0f172a; border-color: #0f172a;']) ?>
                </div>
            </div>

            <?php if ($supplyOrders->isEmpty()): ?>
                <div style="text-align: center; padding: 45px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; font-style: italic; color: #64748b;">
                    📋 Aucun bon de commande ou d'approvisionnement n'est enregistré pour le moment.
                </div>
            <?php else: ?>
                <div style="overflow-x: auto; box-shadow: 0 1px 3px rgba(0,0,0,0.01); border-radius: 8px;">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Code / Réf BC</th>
                                <th>Fournisseur Extérieur</th>
                                <th>Agence Réceptionnaire</th>
                                <th>État Livraison</th>
                                <th>État Financier</th>
                                <th style="text-align: right;">Montant Net</th>
                                <th style="text-align: right;">Reste à Payer</th>
                                <th style="text-align: center; width: 100px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($supplyOrders as $order): ?>
                                <tr>
                                    <td>
                                        <strong style="color: #0f172a;"><?= h($order->order_number) ?></strong>
                                        <div class="text-muted" style="margin-top: 2px;">
                                            📅 <?= h($order->created->format('d/m/Y')) ?>
                                        </div>
                                    </td>

                                    <td>
                                        <strong style="color:#334155;"><?= h($order->supplier->name) ?></strong>
                                        <?php if($order->invoice_number): ?>
                                            <div class="text-muted" style="font-size: 0.75rem;">Facture: <code><?= h($order->invoice_number) ?></code></div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <span style="font-weight: 500; color: #0f172a;">🏢 <?= h($order->agency->name) ?></span>
                                    </td>

                                    <td>
                                        <span class="badge-delivery d-<?= h($order->delivery_status) ?>">
                                            <?= h($order->delivery_status) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge-payment p-<?= h($order->payment_status) ?>">
                                            <?= h($order->payment_status) ?>
                                        </span>
                                    </td>

                                    <td style="text-align: right; font-weight: 600; color: #0f172a;">
                                        <?= $this->Number->format($order->net_amount) ?> F
                                    </td>

                                    <td style="text-align: right; font-weight: 700; color: <?= $order->amount_due > 0 ? '#dc2626' : '#16a34a' ?>;">
                                        <?= $this->Number->format($order->amount_due) ?> F
                                    </td>

                                    <td style="text-align: center; display: flex; gap: 8px; justify-content: center;" class="action-links">
                                        <?= $this->Html->link('👁️ Fiche', ['action' => 'view', $order->uuid], ['class' => 'button button-outline button-small', 'style' => 'margin:0; padding: 2px 8px; font-size: 0.75rem;']) ?>
                                        <?php if ($order->delivery_status == 'pending'): ?> 
                                            <?= $this->Html->link('📝 Editer', ['action' => 'edit', $order->uuid], ['class' => 'button button-outline button-small', 'style' => 'margin:0; padding: 2px 8px; font-size: 0.75rem;']) ?>
                                            <?= $this->Form->postLink('🗑️ ', ['action' => 'delete', $order->uuid], [
                                                'confirm' => __('Voulez-vous vraiment archiver/supprimer la commande {0} ?', $order->order_number),
                                                'class' => 'button button-small',
                                                'style' => 'margin:0; padding: 2px 8px; font-size: 0.75rem; background:#ef4444; border-color:#ef4444; color:#fff;'
                                            ]) ?>
                                        <?php endif ?>
                                    </td>


                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>