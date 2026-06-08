<?php
/**
 * @var \App\View\AppView $this
 * @var array $results
 * @var array $stats
 * @var array $groupedData
 * @var array $data
 */
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Helvetica', sans-serif; color: #333; font-size: 12px; line-height: 1.5; }
        
        /* En-tête */
        .company-header { border-bottom: 2px solid #606cbe; padding-bottom: 10px; margin-bottom: 20px; }
        .company-name { font-size: 20px; font-weight: bold; color: #606cbe; text-transform: uppercase; }
        .report-title { text-align: center; font-size: 16px; font-weight: bold; margin: 20px 0; background: #f4f4f4; padding: 10px; border-radius: 5px; }

        /* Bandeau de Statistiques (KPIs) */
        .kpi-container { display: table; width: 100%; border-collapse: separate; border-spacing: 10px 0; margin-bottom: 30px; }
        .kpi-box { display: table-cell; background: #f8f9fc; border: 1px solid #e3e6f0; padding: 15px; text-align: center; border-radius: 8px; width: 25%; }
        .kpi-box strong { display: block; font-size: 18px; color: #606cbe; }
        .kpi-box span { font-size: 10px; text-transform: uppercase; color: #858796; font-weight: bold; }
        .kpi-box.highlight { border-left: 4px solid #1cc88a; background: #f0fff4; }

        /* Groupements */
        .group-section { margin-bottom: 25px; border: 1px solid #ddd; border-radius: 5px; overflow: hidden; }
        .group-header { background: #606cbe; color: white; padding: 10px 15px; font-weight: bold; display: flex; justify-content: space-between; }
        .group-header .qty-total { float: right; background: rgba(255,255,255,0.2); padding: 2px 10px; border-radius: 10px; }
        
        .detail-table { width: 100%; border-collapse: collapse; }
        .detail-table td { padding: 8px 15px; border-bottom: 1px solid #eee; }
        .detail-table tr:last-child td { border-bottom: none; }
        .detail-table tr:nth-child(even) { background: #fafafa; }
        .text-right { text-align: right; }
        
        /* Signature */
        .signature-section { margin-top: 50px; width: 100%; }
        .sig-box { width: 45%; display: inline-block; border-top: 1px solid #333; text-align: center; padding-top: 10px; }
        .float-right { float: right; }
    </style>
</head>
<body>

    <!-- 1. EN-TÊTE ENTREPRISE -->
    <div class="company-header">
        <div class="company-name"><?= $company->name ?></div>
        <div style="display: flex; justify-content: space-between;">
            <?php if ($agency): ?>
                <span><?= __('Agence : {0}', $agency->name) ?></span>
            <?php else: ?> 
                <span><?= __('Rapport multi agence') ?></span>
            <?php endif ?>
            <span></span>
            <span style="float: right;">Édité le : <?= date('d/m/Y H:i') ?></span>
        </div>
    </div>

    <div class="report-title">
        SYNTHÈSE GLOBALE DES LIVRAISONS<br>
        <small style="font-size: 11px; color: #666;">Période du <?= h($data['start_date']) ?> au <?= h($data['end_date']) ?></small>
    </div>

    <!-- 2. BANDEAU DE RÉPONSE AUX QUESTIONS MÉTIER -->
    <div class="kpi-container">
        <div class="kpi-box">
            <span>Volume Global</span>
            <strong><?= number_format($stats['totalQty']) ?> Unités</strong>
        </div>
        <div class="kpi-box">
            <span>Flux Documentaire</span>
            <strong><?= $stats['totalBL'] ?> Bons (BL)</strong>
        </div>
        <div class="kpi-box">
            <span>Diversité Stock</span>
            <strong><?= $stats['totalProducts'] ?> Articles</strong>
        </div>
        <div class="kpi-box highlight">
            <span>Produit Leader</span>
            <strong><?= h($stats['topProduct']['name']) ?></strong>
            <small style="color: #1cc88a;"><?= $stats['topProduct']['percent'] ?>% du volume</small>
        </div>
    </div>

    <!-- 3. AFFICHAGE DES ÉLÉMENTS GROUPÉS -->
    <h3 style="color: #606cbe; border-bottom: 1px solid #eee; padding-bottom: 5px;">
        Détail analytique par <?= h(ucfirst(str_replace('_id', '', $data['group_by']))) ?>
    </h3>

    <?php if (empty($groupedData)): ?>
        <p style="text-align: center; padding: 50px; color: #999;">Aucune donnée disponible pour les filtres sélectionnés.</p>
    <?php else: ?>
        <?php foreach ($groupedData as $groupName => $group): ?>
            <div class="group-section">
                <div class="group-header">
                    <span><?= h($groupName) ?></span>
                    <span class="qty-total"><?= number_format($group['total']) ?> unités au total</span>
                </div>
                <table class="detail-table">
                    <thead>
                        <tr style="background: #f1f1f1; font-size: 10px;">
                            <th style="text-align: left; padding: 5px 15px;">DÉTAIL DES ARTICLES / DESTINATAIRES</th>
                            <th style="text-align: right; padding: 5px 15px;">QUANTITÉ LIVRÉE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($group['details'] as $subLabel => $qty): ?>
                        <tr>
                            <td><?= h($subLabel) ?></td>
                            <td class="text-right"><strong><?= number_format($qty) ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- 4. ZONE DE VALIDATION -->
    <div class="signature-section">
        <div class="sig-box">
            <strong>Visa Responsable Logistique</strong><br>
            <small>(Date et Signature)</small>
        </div>
        <div class="sig-box float-right">
            <strong>Visa Direction Générale</strong><br>
            <small>(Cachet et Signature)</small>
        </div>
    </div>

    <!-- Script pour impression auto si mode print -->
    <?php if (($data['output_format'] ?? '') === 'print'): ?>
    <script>
        window.onload = function() { window.print(); }
    </script>
    <?php endif; ?>

</body>
</html>