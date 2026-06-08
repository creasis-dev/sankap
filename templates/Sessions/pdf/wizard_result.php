<?php
/**
 * @var array $groupedRecords
 * @var float $grandTotal
 * @var array $data
 * @var string $reportType
 * @var string $groupBy
 */
?>
<!-- EN-TÊTE CORPORATE DU PDF -->
<table style="width: 100%; border-collapse: collapse; margin-bottom: 25px;">
    <tr>
        <td style="vertical-align: top;">
            <span style="font-size: 9px; color: #7f8c8d; font-weight: bold; letter-spacing: 1.5px; text-transform: uppercase;">SANKAP SYSTEM - FINANCES & AUDIT</span>
            <h1 style="margin: 4px 0 2px 0; font-size: 22px; color: #1e293b; font-weight: 700;">
                Rapport d'Audit : <?= $reportType === 'payments' ? 'Registre des Flux Entrants (Recettes)' : 'Registre des Flux Sortants (Charges)' ?>
            </h1>
            <p style="margin: 0; color: #475569; font-size: 11px;">
                Période : Du <strong><?= !empty($data['start_date']) ? date('d/m/Y', strtotime($data['start_date'])) : 'Origine des flux' ?></strong> au <strong><?= !empty($data['end_date']) ? date('d/m/Y', strtotime($data['end_date'])) : date('d/m/Y') ?></strong> 
                | Pivot de consolidation : [<strong><?= strtoupper($groupBy) ?></strong>]
            </p>
        </td>
        <td style="text-align: right; vertical-align: top; width: 250px;">
            <div style="background-color: #0f172a; color: #ffffff; padding: 12px; border-radius: 4px; text-align: center;">
                <span style="font-size: 8px; display: block; font-weight: bold; letter-spacing: 0.5px; text-transform: uppercase; color: #94a3b8;">Volume Net Consolidé</span>
                <strong style="font-size: 16px; display: block; margin-top: 4px;">
                    <?= $reportType === 'payments' ? '+' : '-' ?> <?= number_format($grandTotal, 0, ',', ' ') ?> F CFA
                </strong>
            </div>
        </td>
    </tr>
</table>

<!-- CAS OÙ LE FILTRE N'A RENVOYÉ AUCUN RÉSULTAT -->
<?php if (empty($groupedRecords)): ?>
    <div style="text-align: center; color: #64748b; padding: 40px 20px; border: 1px dashed #cbd5e1; font-style: italic; background: #f8fafc; font-size: 12px; border-radius: 4px;">
        Aucun enregistrement financier ne correspond aux critères de filtres appliqués pour cette période.
    </div>
<?php else: ?>

    <!-- BOUCLE SUR CHAQUE SEGMENT DE REGROUPEMENT DYNAMIQUE -->
    <?php foreach ($groupedRecords as $groupName => $items): ?>
        <?php $subTotal = array_sum(array_column($items, 'amount')); ?>
        
        <div style="margin-top: 25px; background: #f1f5f9; padding: 6px 10px; border-left: 4px solid #0f172a; font-weight: bold; font-size: 11.5px; color: #1e293b; text-transform: uppercase; letter-spacing: 0.5px;">
            Segment : <?= h($groupName) ?>
            <span style="float: right; color: #475569; font-size: 10px; font-weight: 500; text-transform: none;">
                (Sous-total segment : <strong style="color:#0f172a;"><?= number_format($subTotal, 0, ',', ' ') ?> F</strong>)
            </span>
        </div>

        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 11%;">Date / Heure</th>
                    <th style="width: 14%;">Agence</th>
                    <th style="width: 15%;">Agent / Caissier</th>
                    <?php if ($reportType === 'payments'): ?>
                        <th style="width: 18%;">Compte Client</th>
                        <th style="width: 13%;">Mode Règlement</th>
                    <?php else: ?>
                        <th style="width: 13%;">N° Pièce Comptable</th>
                        <th style="width: 18%;">Nature de Charge</th>
                    <?php endif; ?>
                    <th>Libellé / Motif du mouvement</th>
                    <th style="text-align: right; width: 13%;">Montant Net</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= $item->created->format('d/m/Y H:i') ?></td>
                        <td><strong><?= h($item->agency->name ?? 'N/A') ?></strong></td>
                        <td><?= $item->user ? h($item->user->last_name . ' ' . $item->user->first_name) : '<span style="color:#94a3b8;">Système</span>' ?></td>
                        
                        <?php if ($reportType === 'payments'): ?>
                            <td><?= $item->customer ? h($item->customer->last_name . ' ' . $item->customer->first_name) : '<span style="color:#64748b; font-style:italic;">Client Comptant</span>' ?></td>
                            <td style="text-transform: uppercase; font-size: 9px; font-weight: bold; color: #334155;"><?= h($item->payment_method->name ?? 'N/A') ?></td>
                        <?php else: ?>
                            <td><span class="code-badge"><?= h($item->voucher_number ?? 'N/A') ?></span></td>
                            <td style="font-weight: bold; color: #2563eb;"><?= h($item->expense_category->name ?? 'Générale') ?></td>
                        <?php endif; ?>
                        
                        <td style="color: #475569; font-size: 10px;"><?= h($item->description ?? $item->reason ?? 'Aucune mention explicite') ?></td>
                        <td style="text-align: right; font-weight: bold; color: <?= $reportType === 'payments' ? '#16a34a' : '#dc2626' ?>;">
                            <?= number_format((float)$item->amount, 0, ',', ' ') ?> F
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>

<?php endif; ?>

<!-- ARCHITECTURE STYLES CSS ULTRA PRO (COMPATIBLE AVEC DOMPDF INCLINÉ EN PAYSAGE) -->
<style>
    body { font-family: 'Helvetica Neue', Arial, sans-serif; font-size: 10px; color: #1e293b; line-height: 1.4; }
    .report-table { width: 100%; border-collapse: collapse; margin-top: 5px; margin-bottom: 5px; page-break-inside: avoid; }
    .report-table th { background-color: #f8fafc; color: #475569; padding: 6px; border-bottom: 1.5px solid #0f172a; text-transform: uppercase; font-size: 8px; text-align: left; font-weight: bold; letter-spacing: 0.3px; }
    .report-table td { padding: 6px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; font-size: 9.5px; }
    .report-table tr:nth-child(even) { background-color: #fdfefe; }
    .code-badge { font-family: 'Courier New', Courier, monospace; font-size: 9px; background:#f1f5f9; padding:2px 4px; border-radius: 2px; border:0.5px solid #cbd5e1; color: #0f172a; }
</style>