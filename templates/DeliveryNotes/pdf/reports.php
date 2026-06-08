<?php
/**
 * Template de rendu dédié au PDF
 * @var \App\View\AppView $this
 * @var iterable $deliveries
 * @var string $start
 * @var string $end
 */
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport Logistique</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .pdf-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 15px;
        }
        .pdf-header h2 {
            color: #2c3e50;
            font-size: 22px;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .pdf-header p {
            margin: 0;
            color: #7f8c8d;
            font-size: 14px;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .report-table th {
            background-color: #f8f9fa;
            color: #2c3e50;
            border-bottom: 2px solid #bdc3c7;
            padding: 10px;
            font-weight: bold;
            text-align: left;
            font-size: 11px;
        }
        .report-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 10px;
            vertical-align: top;
            font-size: 11px;
        }
        .text-right {
            text-align: right;
        }
        .item-row {
            font-size: 10.5px;
            color: #555;
            margin-bottom: 3px;
        }
        .total-box {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .total-price {
            font-size: 14px;
            color: #27ae60;
        }
        .pdf-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #95a5a6;
            border-top: 1px solid #ecf0f1;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <!-- ENTÊTE DU DOCUMENT -->
    <div class="pdf-header">
        <h2>Rapport d'Activité Logistique</h2>
        <p>Période du <strong><?= date('d/m/Y', strtotime($start)) ?></strong> au <strong><?= date('d/m/Y', strtotime($end)) ?></strong></p>
    </div>

    <!-- TABLEAU DES DONNÉES -->
    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 15%;">Date & Heure</th>
                <th style="width: 15%;">N° Bon</th>
                <th style="width: 25%;">Client</th>
                <th style="width: 30%;">Articles Livrés</th>
                <th style="width: 15%; text-align: right;">Total Unités</th>
            </tr>
        </thead>
        <tbody>
            <?php $grandTotal = 0; ?>
            <?php foreach ($deliveries as $dn): ?>
                <?php $dnTotal = 0; ?>
                <tr>
                    <td><?= $dn->delivery_date->format('d/m/Y H:i') ?></td>
                    <td><strong><?= h($dn->delivery_number) ?></strong></td>
                    <td><?= $dn->customer ? h($dn->customer->name) : 'N/A' ?></td>
                    <td>
                        <?php foreach ($dn->delivery_note_items as $item): ?>
                            <?php if (isset($item->order_item->product)): ?>
                                <div class="item-row">
                                    - <?= h($item->order_item->product->name) ?> : <strong><?= $item->quantity_delivered ?></strong>
                                </div>
                                <?php $dnTotal += $item->quantity_delivered; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </td>
                    <td class="text-right"><strong><?= $dnTotal ?></strong></td>
                </tr>
                <?php $grandTotal += $dnTotal; ?>
            <?php endforeach; ?>

            <?php if (count($deliveries) === 0): ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #7f8c8d; padding: 30px;">
                        Aucune donnée enregistrée sur cette période.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="total-box">
                <td colspan="4" class="text-right" style="padding: 12px;">VOLUME TOTAL SORTI :</td>
                <td class="text-right total-price" style="padding: 12px;"><strong><?= number_format($grandTotal) ?></strong></td>
            </tr>
        </tfoot>
    </table>
    
    <!-- PIED DE PAGE DU PDF -->
    <div class="pdf-footer">
        <p>Document officiel généré automatiquement le <?= date('d/m/Y à H:i') ?> - Page 1/1</p>
    </div>

</body>
</html>