<?php
/**
 * @var \App\View\AppView $this
 * @var iterable $groupedOrders
 * @var array $totalsByProduct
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
            margin: 0.8cm; 
            @bottom-right {
                content: "Page " counter(page) " sur " counter(pages);
                font-family: 'Helvetica', Arial, sans-serif;
                font-size: 7.5pt;
                color: #94a3b8;
            }
        }
        body { 
            font-family: 'Helvetica', Arial, sans-serif; 
            font-size: 9pt; 
            color: #1e293b; 
            line-height: 1.2; 
        }
        
        /* En-tête Compact */
        .header-container { 
            border-bottom: 2px solid #0f172a; 
            padding-bottom: 4px; 
            margin-bottom: 10px; 
        }
        .header-container h1 { 
            margin: 0; 
            font-size: 13pt; 
            color: #0f172a; 
            text-transform: uppercase; 
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .header-container p { 
            margin: 2px 0 0 0; 
            font-size: 8.5pt; 
            color: #475569; 
        }

        /* Section titres */
        .section-title {
            font-size: 9pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            margin: 12px 0 5px 0;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 2px;
        }

        /* Tableaux de Structure */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 10px; 
        }
        th { 
            background-color: #475569; 
            color: #ffffff; 
            padding: 4px 6px; 
            text-align: left; 
            text-transform: uppercase; 
            font-size: 7.5pt; 
            font-weight: bold;
        }
        td { 
            border: 0.5pt solid #cbd5e1; 
            padding: 4px 6px; 
            vertical-align: middle; 
            font-size: 8.5pt;
        }
        
        /* Grille KPI Produits (Compacte pour économiser le papier) */
        .kpi-table th { background-color: #334155; }
        .kpi-table td { background-color: #f8fafc; font-size: 8pt; }
        .kpi-table tr:nth-child(even) td { background-color: #ffffff; }

        /* Listing de répartition par Client */
        .customer-block { page-break-inside: avoid; } /* Empêche les ruptures au milieu d'un client */
        .client-header-row td { 
            background-color: #e2e8f0; 
            font-weight: bold; 
            color: #0f172a; 
            font-size: 9pt;
            padding: 5px;
            border-left: 4px solid #0f172a;
        }
        .product-name-cell { padding-left: 20px !important; color: #334155; }
        
        /* Utilitaires */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        
        .client-total-row td { 
            background-color: #f8fafc; 
            font-weight: bold; 
            font-style: italic; 
            font-size: 8pt; 
            color: #475569; 
        }
        .grand-total-row td { 
            background-color: #0f172a; 
            color: #ffffff; 
            font-size: 10pt; 
            font-weight: bold; 
            padding: 6px;
        }
    </style>
</head>
<body>

    <div class="header-container">
        <h1>Bordereau Consolide de Préparation (Picking List)</h1>
        <p>Période d'extraction : Du <strong><?= h($data['start_date']) ?></strong> au <strong><?= h($data['end_date']) ?></strong> | Émis le <?= date('d/m/Y H:i') ?></p>
    </div>

    <div class="section-title">Volume Global à Sortir du Stock (KPIs)</div>
    <table class="kpi-table">
        <thead>
            <tr>
                <th width="75%">Désignation de l'article</th>
                <th width="25%" class="text-right">Quantité Totale à Préparer</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($totalsByProduct)): ?>
                <tr>
                    <td colspan="2" class="text-center" style="font-style: italic; color: #64748b;">Aucun produit à préparer.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($totalsByProduct as $prodName => $totalQty): ?>
                    <tr>
                        <td class="text-bold"><?= h($prodName) ?></td>
                        <td class="text-right text-bold" style="color: #0f172a; font-size: 9pt;">
                            <?= number_format($totalQty, 0, '.', ' ') ?> u.
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="section-title">Répartition nominative pour colisage</div>
    <table>
        <thead>
            <tr>
                <th>Désignation de l'article (Ventilation)</th>
                <th width="150" class="text-right">Quantité Unitaire</th>
            </tr>
        </thead>
        
        <?php 
        $grandTotal = 0; 
        if (empty($groupedOrders)): 
        ?>
            <tbody>
                <tr>
                    <td colspan="2" class="text-center" style="padding: 15px; font-style: italic; color: #64748b;">
                        Aucun ordre de préparation trouvé.
                    </td>
                </tr>
            </tbody>
        <?php else: ?>
            <?php foreach ($groupedOrders as $customerName => $customerOrders): 
                $totalQtyClient = 0;
            ?>
                <tbody class="customer-block">
                    <tr class="client-header-row">
                        <td colspan="2">
                            PANIÈRE CLIENT : <?= h($customerName) ?>
                        </td>
                    </tr>

                    <?php 
                    // Consolidation locale par client
                    $consolidated = [];
                    foreach ($customerOrders as $order) {
                        foreach ($order->order_items as $item) {
                            $name = $item->product->name;
                            $consolidated[$name] = ($consolidated[$name] ?? 0) + $item->quantity;
                        }
                    }

                    foreach ($consolidated as $prodName => $prodQty): 
                        $totalQtyClient += $prodQty;
                    ?>
                        <tr>
                            <td class="product-name-cell">&bull; <?= h($prodName) ?></td>
                            <td class="text-right text-bold"><?= number_format($prodQty, 0, '.', ' ') ?></td>
                        </tr>
                    <?php endforeach; ?>

                    <tr class="client-total-row">
                        <td class="text-right">Total articles requis pour <?= h($customerName) ?> :</td>
                        <td class="text-right text-bold" style="color: #0f172a; font-size: 8.5pt;">
                            <?= number_format($totalQtyClient, 0, '.', ' ') ?> u.
                        </td>
                    </tr>
                </tbody>
                <?php $grandTotal += $totalQtyClient; ?>
            <?php endforeach; ?>

            <tbody>
                <tr class="grand-total-row">
                    <td class="text-right">VOLUME TOTAL TOUT CLIENT CONFONDU :</td>
                    <td class="text-right">
                        <?= number_format($grandTotal, 0, '.', ' ') ?> UNITÉS
                    </td>
                </tr>
            </tbody>
        <?php endif; ?>
    </table>

</body>
</html>