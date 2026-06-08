<!DOCTYPE html>
<html>
<head>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #333; line-height: 1.4; }
        
        /* En-tête Entreprise */
        .company-header { width: 100%; border-bottom: 2px solid #444; padding-bottom: 10px; margin-bottom: 20px; }
        .company-name { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .report-title { text-align: center; background: #eee; padding: 5px; margin: 10px 0; font-size: 14px; }
        
        /* Tableaux */
        table { width: 100%; border-collapse: collapse; }
        th { background: #444; color: #fff; padding: 8px; text-align: left; text-transform: uppercase; }
        td { border-bottom: 1px solid #ddd; padding: 8px; vertical-align: top; }
        
        /* Sommaire Global */
        .summary-box { margin-top: 20px; width: 300px; margin-left: auto; border: 1px solid #444; }
        .summary-box td { border: none; padding: 5px 10px; }
        .bg-dark { background: #444; color: #fff; font-weight: bold; }

        /* Zone de Signature */
        .signature-area { margin-top: 50px; width: 100%; }
        .signature-box { width: 45%; display: inline-block; text-align: center; border-top: 1px dashed #333; padding-top: 10px; }
        .float-right { float: right; }
    </style>
</head>
<body>

    <!-- 1. En-tête de l'entreprise -->
    <div class="company-header">
        <table style="border:none;">
            <tr style="border:none;">
                <td style="border:none; width: 70%;">
                    <div class="company-name"><?= $company->name ?></div>
                    <div><?= $company->city . ' - ' . $company->country ?></div>
                    <div><?= __('Contact : {0}', $company->phone) ?></div>
                </td>
                <td style="border:none; text-align: right; width: 30%;">
                    <!-- Mention de l'Agence -->
                    <?php if (!empty($data['agency_id'])): ?>
                        <div style="font-weight: bold;">AGENCE : <?= h($agency->name ?? 'N/A') ?></div>
                    <?php else: ?>
                        <div style="font-weight: bold;">RAPPORT MULTI-AGENCES</div>
                    <?php endif; ?>
                    <div>Date : <?= date('d/m/Y') ?></div>
                </td>
            </tr>
        </table>
    </div>

    <div class="report-title">
        RAPPORT DE LIVRAISON DÉTAILLÉ (<?= strtoupper($data['report_type']) ?>)
    </div>

    <!-- 2. Corps du rapport -->
    <table>
        <thead>
            <tr>
                <th>Date / Réf</th>
                <th>Client</th>
                <th>Articles Livrés</th>
                <th>Livreur</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($deliveries as $delivery): ?>
            <tr>
                <td>
                    <strong><?= $delivery->delivery_date->format('d/m/Y') ?></strong><br>
                    <small><?= h($delivery->delivery_number) ?></small>
                </td>
                <td>
                    <?= h($delivery->customer->last_name) ?><br>
                    <small>Agence: <?= h($delivery->agency->name) ?></small>
                </td>
                <td>
                    <?php foreach ($delivery->delivery_note_items as $item): ?>
                        • <?= h($item->product->name) ?> <strong>(x<?= $item->quantity_delivered ?>)</strong><br>
                    <?php endforeach; ?>
                </td>
                <td><?= h($delivery->user->last_name) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- 3. Quantité Globale -->
    <table class="summary-box">
        <tr>
            <td><?= __('Nombre de bons de livraison :') ?></td>
            <td class="text-right"><?= count($deliveries) ?></td>
        </tr>
        <tr class="bg-dark">
            <td><?= __('TOTAL ARTICLES LIVRÉS :') ?></td>
            <td class="text-right"><?= $totalArticles ?> unitées</td>
        </tr>
    </table>

    <!-- 4. Espace de signature -->
    <div class="signature-area">
        <div class="signature-box">
            <strong><?= __('Le Responsable Logistique') ?></strong><br>
            <small><?= __('(Nom et Signature)') ?></small>
        </div>
        <div class="signature-box float-right">
            <strong><?= __('La Direction / Chef d\'Agence') ?></strong><br>
            <small><?= __('(Cachet et Signature)') ?></small>
        </div>
    </div>

    <?php if ($data['output_format'] === 'print'): ?>
        <script>window.onload = function() { window.print(); }</script>
    <?php endif; ?>

</body>
</html>