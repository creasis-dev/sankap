<?php
/**
 * @var \App\Model\Entity\Session $session
 */
?>
<style>
    .pdf-container { font-family: Arial, sans-serif; color: #333; font-size: 11px; line-height: 1.4; }
    .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #d32f2f; padding-bottom: 8px; }
    .header h1 { margin: 0; color: #d32f2f; font-size: 18px; text-transform: uppercase; }
    .header p { margin: 4px 0 0 0; color: #757575; font-size: 10px; }
    
    .section-title { font-size: 11px; font-weight: bold; background: #f5f5f5; padding: 5px 10px; margin-top: 15px; margin-bottom: 10px; border-left: 3px solid #d32f2f; text-transform: uppercase; }
    
    .grid-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    .grid-table td { padding: 4px 0; vertical-align: top; }
    
    table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    table.data-table th { background: #607d8b; color: #fff; text-align: left; padding: 6px 10px; font-size: 10px; text-transform: uppercase; }
    table.data-table td { padding: 6px 10px; border-bottom: 1px solid #e0e0e0; }
    
    .text-right { text-align: right; }
    .text-bold { font-weight: bold; }
    
    .box-balance { background: #f1f8ff; border: 1px dashed #0366d6; padding: 12px; text-align: center; margin-top: 15px; }
    .box-balance h2 { margin: 5px 0 0 0; color: #05264c; font-size: 20px; }
    
    .badge-error { color: #c62828; font-weight: bold; }
    .badge-success { color: #2e7d32; font-weight: bold; }
    
    .footer-signatures { width: 100%; margin-top: 40px; table-layout: fixed; }
    .signature-block { text-align: center; vertical-align: top; padding-top: 10px; }
</style>

<div class="pdf-container">
    <div class="header">
        <h1>Rapport Officiel de Fin de Session</h1>
        <p>Généré informatiquement le <?= (new \DateTime())->format('d/m/Y à H:i:s') ?></p>
        <p>ID unique : <?= h($session->uuid) ?></p>
    </div>

    <div class="section-title">Métadonnées d'Audit & Surveillance</div>
    <table class="grid-table">
        <tr>
            <td style="width: 50%;">
                <strong>Caisse Physique :</strong> <?= !empty($session->till) ? h($session->till->name) . ' (' . h($session->till->code) . ')' : __('N/A') ?><br>
                <strong>Statut Réglementaire :</strong> Clôturée (Données figées)
            </td>
            <td style="width: 50%;">
                <strong>Ouverte le :</strong> <?= $session->opening_date ? $session->opening_date->format('d/m/Y à H:i') : '-' ?> par <?= h($session->opener_name) ?><br>
                <strong>Clôturée le :</strong> <?= $session->closing_date ? $session->closing_date->format('d/m/Y à H:i') : '-' ?> par <?= h($session->closer_name) ?>
            </td>
        </tr>
    </table>

    <div class="section-title">Équation Financière Globale (Flux Réels d'Encaisse)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Nature du Flux Comptable</th>
                <th class="text-right">Impact Espèces</th>
                <th class="text-right">Traçabilité</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Fond de Caisse Initial</strong></td>
                <td class="text-right text-bold"><?= number_format($session->opening_balance, 2, ',', ' ') ?> F</td>
                <td class="text-right" style="color:#757575;">Disponibilité de départ</td>
            </tr>
            <tr>
                <td style="color:#2e7d32;">+ Encaissements Validés (Paiements Clients)</td>
                <td class="text-right" style="color:#2e7d32; font-weight: bold;">+ <?= number_format($session->calculated_pure_incomes, 2, ',', ' ') ?> F</td>
                <td class="text-right" style="color:#757575;">Ventes au comptant</td>
            </tr>
            <tr>
                <td style="color:#2e7d32;">+ Reliquats Conservés (Avoirs Générés)</td>
                <td class="text-right" style="color:#2e7d32;">+ <?= number_format($session->total_credit_generated, 2, ',', ' ') ?> F</td>
                <td class="text-right" style="color:#757575;">Monnaie restée en caisse</td>
            </tr>
            <tr>
                <td style="color:#2e7d32; font-weight: bold;">+ Approvisionnements Reçus (Transferts Entrants)</td>
                <td class="text-right" style="color:#2e7d32; font-weight: bold;">+ <?= number_format($session->total_incoming_transfers, 2, ',', ' ') ?> F</td>
                <td class="text-right" style="color:#757575;">Entrées depuis d'autres caisses</td>
            </tr>
            <tr>
                <td style="color:#c62828;">- Dépenses Agence (Décaissements)</td>
                <td class="text-right" style="color:#c62828;">- <?= number_format($session->calculated_pure_expenses, 2, ',', ' ') ?> F</td>
                <td class="text-right" style="color:#757575;">Frais d'exploitation réglés</td>
            </tr>
            <tr>
                <td style="color:#c62828;">- Restitution d'Avoirs aux Clients</td>
                <td class="text-right" style="color:#c62828;">- <?= number_format($session->total_credit_refunded, 2, ',', ' ') ?> F</td>
                <td class="text-right" style="color:#757575;">Avoirs convertis en monnaie</td>
            </tr>
            <tr>
                <td style="color:#c62828; font-weight: bold;">- Versements Effectués (Transferts Sortants)</td>
                <td class="text-right" style="color:#c62828; font-weight: bold;">- <?= number_format($session->total_outgoing_transfers, 2, ',', ' ') ?> F</td>
                <td class="text-right" style="color:#757575;">Fonds envoyés (Centrale/Banque)</td>
            </tr>
        </tbody>
    </table>

    <div class="box-balance">
        <span style="font-weight: 600; text-transform: uppercase; color: #0366d6; font-size: 10px;">Solde Théorique Final Exigé par le Système</span>
        <h2><?= number_format($session->expected_balance, 2, ',', ' ') ?> FCFA</h2>
    </div>

    <div class="section-title">Résultat de l'Audit Réel Physique</div>
    <table class="data-table" style="margin-top:10px;">
        <tr>
            <td class="text-bold" style="width: 60%;">Montant Réel Physique Saisi au Comptage :</td>
            <td class="text-right text-bold" style="font-size: 12px;"><?= number_format($session->closing_balance, 2, ',', ' ') ?> FCFA</td>
        </tr>
        <tr>
            <td class="text-bold">Écart de Caisse Constaté :</td>
            <td class="text-right">
                <?php if ($session->cash_error == 0): ?>
                    <span class="badge-success">0,00 F (Caisse Juste)</span>
                <?php else: ?>
                    <span class="badge-error"><?= number_format($session->cash_error, 2, ',', ' ') ?> FCFA</span>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <table class="footer-signatures">
        <tr>
            <td class="signature-block" style="width: 50%;">
                <strong>Visa de l'Opérateur de Caisse</strong><br><br><br><br>
                <span style="color:#9e9e9e; font-size:9px;">Date : ____/____/20___</span>
            </td>
            <td class="signature-block" style="width: 50%;">
                <strong>Visa du Responsable d'Agence</strong><br><br><br><br>
                <span style="color:#9e9e9e; font-size:9px;">Date : ____/____/20___</span>
            </td>
        </tr>
    </table>
</div>