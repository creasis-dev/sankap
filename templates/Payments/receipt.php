<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Payment $payment
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Paiement - <?= h($payment->reference ?: $payment->id) ?></title>
    <style>
        @media print {
            @page { margin: 0; }
            body { margin: 0.5cm; }
            /* Masque complètement le bouton et son espace sur le ticket imprimé */
            .no-print { display: none !important; }
        }
        
        body {
            font-family: 'Courier New', Courier, monospace; /* Style authentique ticket de caisse */
            font-size: 13px;
            line-height: 1.4;
            color: #000;
            max-width: 320px; /* Largeur standard rouleau thermique 80mm */
            margin: 0 auto;
            padding: 10px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .meta-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        .amount-bloc {
            font-size: 15px;
            margin: 10px 0;
        }

        /* Style du bouton Retour (Interface Écran uniquement) */
        .back-action-bar {
            margin-bottom: 20px;
            text-align: center;
        }
        .btn-back {
            display: inline-block;
            background-color: #2ec4b6; /* Changement de couleur pour marquer l'action de validation/refresh */
            color: #fff;
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 8px;
            font-family: 'Segoe UI', system-ui, sans-serif;
            font-size: 13px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            width: 100%;
            box-sizing: border-box;
            box-shadow: 0 4px 6px -1px rgba(46, 196, 182, 0.2);
            transition: background-color 0.2s, transform 0.1s;
        }
        .btn-back:hover {
            background-color: #25a195;
        }
        .btn-back:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>

    <!-- BOUTON DE RETOUR ET REFRESH (Invisible à l'impression physique) -->
    <div class="back-action-bar no-print">
        <button onclick="handleBackAndRefresh()" class="btn-back">
            ✓ <?= __('Terminer & Actualiser les paiements') ?>
        </button>
    </div>

    <!-- EN-TÊTE ENSEIGNE -->
    <div class="text-center">
        <h2 style="margin: 0 0 5px 0; text-transform: uppercase;"><?= h($payment->company->name ?? 'NOTRE ENTREPRISE') ?></h2>
        <p style="margin: 0; font-size: 11px;">
            <?= h($payment->agency->name ?? 'Agence Principale') ?><br>
            Tél: <?= h($payment->agency->phone ?? 'N/A') ?>
        </p>
    </div>

    <div class="divider"></div>

    <!-- INFOS REÇU -->
    <div class="text-center bold" style="font-size: 14px; margin-bottom: 5px;">
        REÇU DE PAIEMENT
    </div>
    <div class="text-center" style="font-size: 11px; margin-bottom: 10px;">
        Réf: <?= h($payment->reference ?: 'PAY-' . $payment->id) ?>
    </div>

    <table class="meta-table">
        <tr>
            <td>Date :</td>
            <td class="text-right"><?= $payment->payment_date->format('d/m/Y H:i') ?></td>
        </tr>
        <tr>
            <td>Caissier :</td>
            <td class="text-right"><?= h($payment->user->first_name ?: $payment->user->username) ?></td>
        </tr>
        <tr>
            <td>Client :</td>
            <td class="text-right bold"><?= h($payment->customer->name ?? 'Client Comptant') ?></td>
        </tr>
        <?php if (!empty($payment->order_id)): ?>
        <tr>
            <td>Commande :</td>
            <td class="text-right">#<?= h($payment->order->order_number) ?></td>
        </tr>
        <?php endif; ?>
    </table>

    <div class="divider"></div>

    <!-- DÉTAILS FINANCIERS -->
    <table class="meta-table amount-bloc">
        <tr class="bold">
            <td>MONTANT IMPUTÉ :</td>
            <td class="text-right"><?= number_format($payment->amount, 0, ',', ' ') ?> F</td>
        </tr>
        <tr>
            <td style="font-size: 12px;">Montant Perçu :</td>
            <td class="text-right" style="font-size: 12px;"><?= number_format($payment->amount_tendered, 0, ',', ' ') ?> F</td>
        </tr>
        
        <?php if ($payment->amount_refunded > 0): ?>
        <tr style="color: #000;">
            <td style="font-size: 12px;">Monnaie Rendue :</td>
            <td class="text-right" style="font-size: 12px;">- <?= number_format($payment->amount_refunded, 0, ',', ' ') ?> F</td>
        </tr>
        <?php endif; ?>

        <?php if ($payment->amount_retained > 0): ?>
        <tr class="bold">
            <td style="font-size: 12px;">Converti en Avoir :</td>
            <td class="text-right" style="font-size: 12px;"><?= number_format($payment->amount_retained, 0, ',', ' ') ?> F</td>
        </tr>
        <?php endif; ?>
    </table>

    <div class="divider"></div>

    <!-- MODE DE RÈGLEMENT -->
    <table class="meta-table">
        <tr>
            <td>Mode de règlement :</td>
            <td class="text-right bold"><?= h($payment->payment_method->name) ?></td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- PIED DE PAGE -->
    <div class="text-center" style="font-size: 11px; margin-top: 15px;">
        <p class="bold">Merci de votre confiance !</p>
        <p style="font-style: italic;">Imprimé le <?= (new \Cake\I18n\DateTime('now'))->format('d/m/Y H:i:s') ?></p>
    </div>

    <!-- SCRIPT D'IMPRESSION ET REFRESH DE L'ÉCRAN PARENT -->
    <script>
        window.onload = function() {
            // Déclenche automatiquement l'impression à l'ouverture de la page
            window.print();
        }

        function handleBackAndRefresh() {
            // Cas 1 : Le reçu est ouvert dans un onglet ou popup séparé
            if (window.opener && !window.opener.closed) {
                try {
                    // Actualise l'onglet parent (la liste des commandes)
                    window.opener.location.reload();
                } catch (e) {
                    console.log("Impossible de rafraîchir l'onglet parent (Origines différentes).");
                }
                window.close();
            } else {
                // Cas 2 : Le reçu est chargé dans le même onglet
                // On redirige explicitement vers la liste pour forcer la mise à jour des données
                // NOTE: Remplacez '/orders' par l'URL exacte de votre gestionnaire de commandes si nécessaire
                window.location.href = '<?= $this->Url->build(['controller' => 'Customers', 'action' => 'debtors']) ?>';
            }
        }
    </script>
</body>
</html>