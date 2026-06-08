<?php /** @var \App\View\AppView $this */ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport Analytique des Transferts</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1e293b; font-size: 11px; line-height: 1.4; }
        .header { width: 100%; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; text-transform: uppercase; margin: 0; color: #0f172a; }
        
        .report-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .report-table th { background: #0f172a; color: #ffffff; padding: 6px 8px; font-weight: bold; text-align: left; font-size: 10px; text-transform: uppercase; }
        .report-table td { padding: 8px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        
        .status-text { font-weight: bold; text-transform: uppercase; font-size: 9px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 9px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 4px; }
    </style>
</head>
<body>

    <table class="header">
        <tr>
            <td>
                <h1 class="title">Rapport Analytique des Transferts</h1>
                <span style="color: #64748b;">Généré le <?= date('d/m/Y à H:i') ?></span>
            </td>
            <td style="text-align: right; vertical-align: bottom; color: #64748b;">
                Document Interne Entreprise
            </td>
        </tr>
    </table>

    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 12%;">Date / Réf</th>
                <th style="width: 25%;">Agence Source</th>
                <th style="width: 25%;">Agence Destination</th>
                <th style="width: 13%;">Statut</th>
                <th style="width: 25%;">Détail des Ingrédients</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transfers as $transfer): ?>
                <tr>
                    <td>
                        <strong><?= h($transfer->created->format('d/m/Y')) ?></strong><br>
                        <span style="color:#64748b; font-size: 9px;">#<?= substr($transfer->id, 0, 8) ?></span>
                    </td>
                    <td><?= $transfer->source_agency ? h($transfer->source_agency->name) : '📢 Demande ouverte (Réseau)' ?></td>
                    <td><?= h($transfer->destination_agency->name) ?></td>
                    <td>
                        <span class="status-text"><?= h($transfer->status) ?></span>
                    </td>
                    <td>
                        <div style="margin: 0; padding: 0;">
                            <?php foreach ($transfer->ingredient_transfer_items as $item): ?>
                                • <?= $this->Number->format($item->quantity) ?> <?= h($item->ingredient->unit) ?> — <?= h($item->ingredient->name) ?><br>
                            <?php endforeach; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        Rapport de transferts de stocks — Page 1 sur 1
    </div>

</body>
</html>