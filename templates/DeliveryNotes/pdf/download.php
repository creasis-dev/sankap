<!DOCTYPE html>
<html>
<head>
    <style>
        @page { margin: 0.5cm; }
        body { font-family: sans-serif; font-size: 10pt; line-height: 1.4; color: #333; }
        
        /* Layout avec Table (Plus stable pour Dompdf) */
        .header-table { width: 100%; border-bottom: 2px solid #000; margin-bottom: 20px; }
        .info-table { width: 100%; margin-bottom: 30px; }
        
        .title { font-size: 18pt; font-weight: bold; text-align: right; }
        .company-name { font-size: 14pt; font-weight: bold; }
        
        .label { font-size: 8pt; font-weight: bold; text-decoration: underline; color: #666; }
        
        .items-table { width: 100%; border-collapse: collapse; }
        .items-table th { background-color: #f0f0f0; border: 0.5pt solid #000; padding: 8px; text-transform: uppercase; font-size: 9pt; }
        .items-table td { border: 0.5pt solid #000; padding: 8px; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .signature-table { width: 100%; margin-top: 50px; }
        .sig-line { border-bottom: 0.5pt solid #000; height: 60px; width: 80%; margin: 0 auto; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 8pt; color: #888; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td>
                <div class="company-name"><?= h($deliveryNote->order->company->name) ?></div>
                <div>Service Logistique / Expédition</div>
            </td>
            <td class="title">
                BORDEREAU DE LIVRAISON<br>
                <small>N° <?= h($deliveryNote->delivery_number) ?></small>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td width="50%" valign="top">
                <span class="label">DESTINATAIRE :</span><br>
                <strong><?= h($deliveryNote->order->customer->name) ?></strong><br>
                Tél : <?= h($deliveryNote->order->customer->phone) ?><br>
                Agence : <?= h($deliveryNote->order->agency->name) ?>
            </td>
            <td width="50%" valign="top" class="text-right">
                <span class="label">EXPÉDITION :</span><br>
                Date : <strong><?= $deliveryNote->delivery_date->format('d/m/Y H:i') ?></strong><br>
                Commande : #<?= h($deliveryNote->order->order_number) ?><br>
                Réceptionnaire : <?= h($deliveryNote->received_by) ?>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Désignation</th>
                <th width="15%">Qté Comm.</th>
                <th width="15%">Qté Livrée</th>
                <th width="15%">Reliquat</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($deliveryNote->delivery_note_items as $item): ?>
                <tr>
                    <td>
                        <strong><?= h($item->order_item->product->name) ?></strong><br>
                        <small>Réf: <?= h($item->order_item->product->sku) ?></small>
                    </td>
                    <td class="text-center"><?= $item->order_item->quantity ?></td>
                    <td class="text-center" style="background-color: #fafafa;"><strong><?= $item->quantity_delivered ?></strong></td>
                    <td class="text-center">
                        <?php 
                            $rem = $item->order_item->quantity - $item->quantity_delivered;
                            echo ($rem > 0) ? $rem : '-';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($deliveryNote->notes): ?>
        <div style="margin-top: 20px;">
            <strong>Observations :</strong><br>
            <?= nl2br(h($deliveryNote->notes)) ?>
        </div>
    <?php endif; ?>

    <table class="signature-table">
        <tr>
            <td class="text-center">
                <p>Le Pointeur</p>
                <div class="sig-line"></div>
            </td>
            <td class="text-center">
                <p>Le Client / Chauffeur</p>
                <div class="sig-line"></div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Bordereau <?= h($deliveryNote->delivery_number) ?> - Généré le <?= date('d/m/Y H:i') ?>
    </div>

</body>
</html>