<div class="print-container" style="padding: 20px; font-family: sans-serif;">
    <div style="text-align: center; margin-bottom: 20px;">
        <h2>RAPPORT DE CLÔTURE DE CAISSE</h2>
        <p><strong>Agence :</strong> <?= h($lastSession->agency->name) ?></p>
        <p><strong>Caissier :</strong> <?= h($lastSession->user->first_name . ' ' . $lastSession->user->last_name) ?></p>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <tr style="background: #f2f2f2;">
            <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Détails Session</th>
            <th style="border: 1px solid #ddd; padding: 8px; text-align: right;">Valeurs</th>
        </tr>
        <tr>
            <td style="border: 1px solid #ddd; padding: 8px;">Ouverture (<?= $lastSession->opening_date->format('d/m H:i') ?>)</td>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: right;"><?= $this->Number->format($lastSession->opening_balance) ?> CFA</td>
        </tr>
        <tr>
            <td style="border: 1px solid #ddd; padding: 8px;">Encaissé (Total Flux)</td>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: right; font-weight: bold;"><?= $this->Number->format($lastSession->total_collected) ?> CFA</td>
        </tr>
        <tr style="background: #eee;">
            <td style="border: 1px solid #ddd; padding: 8px;"><strong>Solde Théorique attendu</strong></td>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: right; font-weight: bold;">
                <?= $this->Number->format($lastSession->opening_balance + $lastSession->total_collected) ?> CFA
            </td>
        </tr>
        <tr>
            <td style="border: 1px solid #ddd; padding: 8px;">Solde Réel déclaré</td>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: right;"><?= $this->Number->format($lastSession->closing_balance) ?> CFA</td>
        </tr>
    </table>

    <h4>Détail des transactions</h4>
    <table style="width: 100%; font-size: 12px; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #000;">
                <th>Heure</th>
                <th>Client</th>
                <th style="text-align: right;">Montant</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($payments as $p): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 5px;"><?= $p->created->format('H:i') ?></td>
                <td style="padding: 5px;"><?= h($p->customer->last_name) ?></td>
                <td style="padding: 5px; text-align: right;"><?= $this->Number->format($p->amount) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top: 50px; display: flex; justify-content: space-between;">
        <p>Signature Caissier</p>
        <p>Signature Superviseur</p>
    </div>

    <!-- Script pour lancer l'impression automatiquement -->
    <script>
        window.onload = function() { window.print(); }
    </script>
</div>