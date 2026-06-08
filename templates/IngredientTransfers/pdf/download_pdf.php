<?php /** @var \App\View\AppView $this */ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bordereau de Livraison</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; font-size: 13px; line-height: 1.4; }
        .header-table { width: 100%; border-bottom: 2px solid #333; padding-bottom: 15px; margin-bottom: 30px; }
        .title { font-size: 24px; font-weight: bold; text-transform: uppercase; margin: 0; color: #111; }
        .meta-box { width: 100%; margin-bottom: 30px; }
        .meta-col { width: 48%; vertical-align: top; }
        .panel { background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px; border-radius: 4px; }
        .panel h3 { margin-top: 0; margin-bottom: 8px; font-size: 11px; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .items-table th { background: #0f172a; color: #ffffff; padding: 8px 10px; font-weight: bold; text-align: left; font-size: 11px; text-transform: uppercase; }
        .items-table td { padding: 10px; border-bottom: 1px solid #e2e8f0; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 5px; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td>
                <h1 class="title">Bordereau de Livraison</h1>
                <span style="color: #64748b;">Document officiel de transfert de stock</span>
            </td>
            <td style="text-align: right; vertical-align: bottom;">
                <strong>Référence :</strong> #<?= strtoupper(substr($transfer->id, 0, 8)) ?><br>
                <strong>Date de transfert :</strong> <?= h($transfer->modified->format('d/m/Y à H:i')) ?>
            </td>
        </tr>
    </table>

    <table class="meta-box">
        <tr>
            <td class="meta-col" style="padding-right: 4%;">
                <div class="panel">
                    <h3>Expéditeur (Source)</h3>
                    <strong style="font-size: 14px; color: #0f172a;"><?= h($transfer->source_agency->name) ?></strong>
                </div>
            </td>
            <td class="meta-col">
                <div class="panel">
                    <h3>Destinataire (Cible)</h3>
                    <strong style="font-size: 14px; color: #0f172a;"><?= h($transfer->destination_agency->name) ?></strong>
                </div>
            </td>
        </tr>
    </table>

    <?php if (!empty($transfer->notes)): ?>
        <div class="panel" style="margin-bottom: 30px; font-style: italic;">
            <h3>Commentaires / Instructions :</h3>
            "<?= h($transfer->notes) ?>"
        </div>
    <?php endif; ?>

    <table class="items-table">
        <thead>
            <tr>
                <th>Désignation de l'ingrédient</th>
                <th style="text-align: right; width: 150px;">Quantité Livrée</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transfer->ingredient_transfer_items as $item): ?>
                <tr>
                    <td style="font-weight: bold; color: #0f172a;"><?= h($item->ingredient->name) ?></td>
                    <td style="text-align: right; font-weight: bold; font-size: 14px;">
                        <?= $this->Number->format($item->quantity) ?> <?= h($item->ingredient->unit) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table style="width: 100%; margin-top: 60px;">
        <tr>
            <td style="width: 50%; text-align: center; vertical-align: top;">
                <span style="text-decoration: underline; font-weight: bold; color: #475569;">Visa Expéditeur</span>
                <div style="margin-top: 50px; border-bottom: 1px dashed #cbd5e1; width: 150px; margin-left: auto; margin-right: auto;"></div>
            </td>
            <td style="width: 50%; text-align: center; vertical-align: top;">
                <span style="text-decoration: underline; font-weight: bold; color: #475569;">Visa Réceptionnaire</span>
                <div style="margin-top: 50px; border-bottom: 1px dashed #cbd5e1; width: 150px; margin-left: auto; margin-right: auto;"></div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Émis automatiquement le <?= date('d/m/Y') ?>. ID Unique système : <?= h($transfer->id) ?>
    </div>

</body>
</html>