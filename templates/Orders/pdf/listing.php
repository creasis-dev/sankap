<?php
/**
 * @var \App\View\AppView $this
 * @var iterable $groupedOrders
 * @var array $productStats
 * @var array $data
 */
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { 
            size: a4 portrait;
            margin: 0.8cm 0.8cm 1cm 0.8cm; 
            @bottom-right {
                content: "Page " counter(page) " sur " counter(pages);
                font-family: 'Helvetica', Arial, sans-serif;
                font-size: 7pt;
                color: #95a5a6;
            }
        }
        body { 
            font-family: 'Helvetica', Arial, sans-serif; 
            font-size: 8.5pt; 
            color: #2c3e50; 
            line-height: 1.15; 
        }
        
        /* En-tête Compact */
        .header-container { 
            border-bottom: 2px solid #605ca8; 
            padding-bottom: 5px; 
            margin-bottom: 12px; 
        }
        .header-container h1 { 
            margin: 0; 
            font-size: 14pt; 
            color: #1e293b; 
            text-transform: uppercase; 
            font-weight: bold;
        }
        .header-container p { 
            margin: 2px 0 0 0; 
            font-size: 8.5pt; 
            color: #64748b; 
        }

        /* Cartouche d'informations */
        .info-bar { 
            background: #f8fafc; 
            padding: 6px 10px; 
            border-left: 3px solid #605ca8; 
            margin-bottom: 15px; 
            border-top: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }
        .info-bar table { width: 100%; border: none; margin: 0; }
        .info-bar td { border: none; padding: 1px; font-size: 7.5pt; color: #475569; }

        /* Titre des Sections */
        .section-title {
            font-size: 9.5pt;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
            margin: 10px 0 6px 0;
            letter-spacing: 0.5px;
        }

        /* Structure Tableaux Universels */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 14px; 
        }
        th { 
            background-color: #334155; 
            color: #ffffff; 
            padding: 5px 6px; 
            text-align: left; 
            text-transform: uppercase; 
            font-size: 7.5pt; 
            font-weight: bold;
            border: 1px solid #334155;
        }
        td { 
            border: 0.5pt solid #cbd5e1; 
            padding: 4px 6px; 
            vertical-align: middle; 
            font-size: 8pt;
        }
        
        /* Bloc de KPIs Produits (Économie de Papier) */
        .kpi-table th { background-color: #475569; border: 1px solid #475569; }
        .kpi-table td { background-color: #fdfdfd; font-size: 7.5pt; }
        .kpi-table tr:nth-child(even) td { background-color: #f8fafc; }

        /* Styles de rupture et d'économie pour la liste principale */
        .customer-group-block { page-break-inside: avoid; } /* Empêche désormais correctement la coupure */
        .customer-header-row td { 
            background-color: #f1f5f9; 
            font-weight: bold; 
            color: #1e293b; 
            font-size: 8.5pt;
            border-left: 3px solid #334155;
        }
        .order-ref-text { font-weight: bold; color: #605ca8; }
        
        .product-inline-list { margin: 0; padding: 0; list-style: none; }
        .product-inline-list li { margin-bottom: 2px; }
        .product-inline-list li:last-child { margin-bottom: 0; }
        
        /* Utilitaires alignement */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        
        .subtotal-style td { background-color: #f8fafc; font-style: italic; font-size: 8pt; color: #475569; }
        .grand-total-style td { 
            background-color: #1e293b; 
            color: #ffffff; 
            font-size: 9.5pt; 
            font-weight: bold; 
            padding: 6px;
            border: 1px solid #1e293b;
        }
    </style>
</head>
<body>

    <div class="header-container">
        <h1>Rapport d'Activités par Agence</h1>
        <p>SAN'NKAP MS — Extraction et Consolidation Analytique des Ventes</p>
    </div>

    <div class="info-bar">
        <table>
            <tr>
                <td width="50%"><strong>Période du rapport :</strong> Du <?= h($data['start_date']) ?> au <?= h($data['end_date']) ?></td>
                <td width="50%" class="text-right"><strong>Généré le :</strong> <?= date('d/m/Y à H:i') ?></td>
            </tr>
            <tr>
                <td width="50%"><strong>Opérateur système :</strong> <?= h($this->request->getAttribute('identity')->get('username')) ?></td>
                <td width="50%" class="text-right"><strong>Portefeuille clients actifs :</strong> <?= count($groupedOrders) ?> inscrit(s)</td>
            </tr>
        </table>
    </div>

    <div class="section-title">Consolidation des Volumes par Article</div>
    <table class="kpi-table">
        <thead>
            <tr>
                <th width="20%">Code Article</th>
                <th width="50%">Désignation du Produit</th>
                <th width="12%" class="text-center">Quantité Totale</th>
                <th width="18%" class="text-right">Chiffre d'Affaires</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($productStats)): ?>
                <tr>
                    <td colspan="4" class="text-center" style="color:#64748b; font-style:italic;">Aucun article mouvementé sur cette période.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($productStats as $pStat): ?>
                    <tr>
                        <td class="text-bold"><?= h($pStat['code']) ?></td>
                        <td><?= h($pStat['name']) ?></td>
                        <td class="text-center text-bold" style="color:#605ca8;"><?= number_format($pStat['quantity'], 0, ',', ' ') ?></td>
                        <td class="text-right text-bold"><?= number_format($pStat['total_amount'], 0, ',', ' ') ?> F</td>
                    </tr>
                <?php endforeach; ?> <?php endif; ?>
        </tbody>
    </table>

    <div class="section-title">Registre Nominatif des Commandes</div>
    <table>
        <thead>
            <tr>
                <th width="18%">Réf. Commande</th>
                <th width="16%">Date & Heure</th>
                <th width="48%">Détails des Articles Facturés</th>
                <th width="18%" class="text-right">Net à Payer</th>
            </tr>
        </thead>
        
        <?php 
        $grandTotal = 0; 
        if ($groupedOrders->isEmpty()): 
        ?>
            <tbody>
                <tr>
                    <td colspan="4" class="text-center" style="padding: 20px; color:#64748b; font-style:italic;">
                        Aucune transaction enregistrée pour les filtres sélectionnés.
                    </td>
                </tr>
            </tbody>
        <?php else: ?>
            <?php foreach ($groupedOrders as $customerName => $customerOrders): ?>
                <tbody class="customer-group-block">
                    <tr class="customer-header-row">
                        <td colspan="4">
                            CLIENT : <?= h($customerName) ?>
                        </td>
                    </tr>

                    <?php 
                    $customerSubtotal = 0; 
                    foreach ($customerOrders as $order): 
                        $amount = $order->total_amount ?? 0;
                        $customerSubtotal += $amount;
                        $grandTotal += $amount;
                    ?>
                        <tr>
                            <td class="order-ref-text"><?= h($order->order_number) ?></td>
                            <td><?= $order->created->format('d/m/Y H:i') ?></td>
                            <td>
                                <ul class="product-inline-list">
                                    <?php foreach ($order->order_items as $item): ?>
                                        <li>
                                            &bull; <?= h($item->product->name) ?> 
                                            <span style="color:#475569;">(x<?= $item->quantity ?>)</span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                            <td class="text-right text-bold">
                                <?= number_format($amount, 0, ',', ' ') ?> F
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <tr class="subtotal-style">
                        <td colspan="3" class="text-right">Sous-total cumulé :</td>
                        <td class="text-right text-bold" style="color:#1e293b;">
                            <?= number_format($customerSubtotal, 0, ',', ' ') ?> F
                        </td>
                    </tr>
                </tbody>
            <?php endforeach; ?>

            <tbody>
                <tr class="grand-total-style">
                    <td colspan="3" class="text-right">CONSOLIDATION DU CHIFFRE D'AFFAIRES GLOBAL :</td>
                    <td class="text-right">
                        <?= number_format($grandTotal, 0, ',', ' ') ?> FCFA
                    </td>
                </tr>
            </tbody>
        <?php endif; ?>
    </table>

</body>
</html>