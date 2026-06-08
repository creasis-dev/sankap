<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Session $session
 * @var array $paymentsByMethod
 * @var array $expensesByCategory
 * @var float $totalPayments
 * @var float $totalExpenses
 * @var float $totalRefunds
 * @var float $expectedBalance
 */
?>

<!-- EN-TÊTE DU DOCUMENT -->
<table class="header-table">
    <tr>
        <td>
            <span class="document-type">RAPPORT D'AUDIT COMPTABLE</span>
            <h1 class="session-id">Fermeture de Caisse #<?= h(substr($session->uuid, 0, 8)) ?></h1>
            <p class="agency-title">Agent : <strong><?= h($session->agent_name ?? 'Non assigné') ?></strong> | Émis le <?= date('d/m/Y à H:i') ?></p>
        </td>
    </tr>
</table>

<div class="divider"></div>

<!-- 1. ÉTAT SYNTHÉTISÉ DES CHIFFRES & INDICES DE PERFORMANCE -->
<div class="section-title">1. État Synthétique des Chiffres & Indicateurs</div>
<table class="metrics-table">
    <tr>
        <td style="width: 25%;">
            <div class="metric-card card-grey">
                <span class="metric-label">ENCAISSE INITIALE</span>
                <span class="metric-value"><?= number_format((float)$session->opening_balance, 0, ',', ' ') ?> F</span>
            </div>
        </td>
        <td style="width: 25%;">
            <div class="metric-card card-green">
                <span class="metric-label">ENCAISSEMENTS</span>
                <span class="metric-value">+ <?= number_format($totalPayments, 0, ',', ' ') ?> F</span>
            </div>
        </td>
        <td style="width: 25%;">
            <div class="metric-card card-orange">
                <span class="metric-label">AVOIRS ÉMIS</span>
                <span class="metric-value">+ <?= number_format($session->total_credit_generated, 0, ',', ' ') ?> F</span>
            </div>
        </td>
        <td style="width: 25%;">
            <div class="metric-card card-red">
                <span class="metric-label">DÉPENSES</span>
                <span class="metric-value">- <?= number_format($totalExpenses, 0, ',', ' ') ?> F</span>
            </div>
        </td>
    </tr>
</table>

<!-- Indicateurs de performance de caisse -->
<table class="metrics-table" style="margin-top: 0;">
    <tr>
        <td style="width: 50%;">
            <div class="metric-card card-blue">
                <span class="metric-label">SOLDE THÉORIQUE ATTENDU</span>
                <span class="metric-value"><?= number_format($expectedBalance, 0, ',', ' ') ?> F</span>
            </div>
        </td>
        <td style="width: 50%;">
            <?php if ((int)$session->status === 2): ?>
                <div class="metric-card card-blue">
                    <span class="metric-label">SOLDE RÉEL CONSTATÉ</span>
                    <span class="metric-value"><?= number_format((float)$session->closing_balance, 0, ',', ' ') ?> F</span>
                </div>
            <?php else: ?>
                <div class="metric-card card-grey" style="border-left-color: #f39c12;">
                    <span class="metric-label">STATUT DE FLUX</span>
                    <span class="metric-value" style="font-size: 13px; color: #b7950b; padding-top: 4px;">SESSION EN COURS / PROVISOIRE</span>
                </div>
            <?php endif; ?>
        </td>
    </tr>
</table>

<?php if ((int)$session->status === 2 && isset($session->cash_error)): ?>
    <div class="error-box <?= (float)$session->cash_error === 0.0 ? 'error-zero' : 'error-active' ?>">
        <strong>Indice de Performance (Écart de caisse) :</strong> 
        <?= (float)$session->cash_error === 0.0 ? '0 F (Conformité parfaite)' : number_format((float)$session->cash_error, 0, ',', ' ') . ' F (Écart à régulariser)' ?>
    </div>
<?php endif; ?>


<!-- 2. POINT SYNTHÉTIQUE SUR LES MODES DE PAIEMENT -->
<div class="section-title" style="margin-top: 25px;">2. Synthèse des Modes de Paiement</div>
<table class="data-table">
    <thead>
        <tr>
            <th>Mode de règlement</th>
            <th class="text-right" style="width: 30%;">Nombre de transactions</th>
            <th class="text-right" style="width: 40%;">Total perçu</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($paymentsByMethod as $method => $items): ?>
            <tr>
                <td style="font-weight: bold; color: #2c3e50;"><?= h($method) ?></td>
                <td class="text-right"><?= count($items) ?></td>
                <td class="text-right text-green" style="font-weight: bold;"><?= number_format(array_sum(array_column($items, 'amount')), 0, ',', ' ') ?> F</td>
            </tr>
        <?php endforeach; ?>
        <tr class="total-row">
            <td colspan="2" class="text-right">Volume global perçu :</td>
            <td class="text-right" style="color: #27ae60;">+ <?= number_format($totalPayments, 0, ',', ' ') ?> F</td>
        </tr>
    </tbody>
</table>


<!-- 3. LISTE DÉTAILLÉE DES ENCAISSEMENTS GROUPÉS PAR MODE -->
<div class="section-title" style="margin-top: 25px;">3. Détail des Encaissements par Mode de Règlement</div>
<?php if (empty($paymentsByMethod)): ?>
    <p class="empty-text">Aucun encaissement enregistré.</p>
<?php else: ?>
    <?php foreach ($paymentsByMethod as $method => $items): ?>
        <h4 class="sub-title">• Mode : <?= h($method) ?></h4>
        <table class="data-table" style="margin-bottom: 15px;">
            <thead>
                <tr>
                    <th style="width: 15%;">Date / Heure</th>
                    <th style="width: 25%;">Référence / Client</th>
                    <th>Description / Libellé</th>
                    <th class="text-right" style="width: 25%;">Montant</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $p): ?>
                    <tr>
                        <td><?= $p->created->format('d/m H:i') ?></td>
                        <td><span class="code"><?= h($p->customer->last_name ?? 'N/A') ?></span></td>
                        <td><?= h($p->label ?? 'Encaissement direct') ?></td>
                        <td class="text-right text-green"><?= number_format((float)$p->amount, 0, ',', ' ') ?> F</td>
                    </tr>
                <?php endforeach; ?>
                <tr class="sub-total-row">
                    <td colspan="3" class="text-right">Sous-total <?= h($method) ?> :</td>
                    <td class="text-right"><?= number_format(array_sum(array_column($items, 'amount')), 0, ',', ' ') ?> F</td>
                </tr>
            </tbody>
        </table>
    <?php endforeach; ?>
<?php endif; ?>


<!-- 4. POINT SYNTHÉTIQUE DES CATÉGORIES DE DÉPENSES -->
<div class="section-title" style="margin-top: 25px;">4. Synthèse des Catégories de Dépenses</div>
<table class="data-table">
    <thead>
        <tr>
            <th>Nature de la dépense (Catégorie)</th>
            <th class="text-right" style="width: 30%;">Nombre de pièces</th>
            <th class="text-right" style="width: 40%;">Total décaissé</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($expensesByCategory)): ?>
            <tr><td colspan="3" class="empty-trigger">Aucune dépense enregistrée.</td></tr>
        <?php else: ?>
            <?php foreach ($expensesByCategory as $category => $items): ?>
                <tr>
                    <td style="font-weight: bold; color: #2c3e50;"><?= h($category) ?></td>
                    <td class="text-right"><?= count($items) ?></td>
                    <td class="text-right text-red" style="font-weight: bold;"><?= number_format(array_sum(array_column($items, 'amount')), 0, ',', ' ') ?> F</td>
                </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="2" class="text-right">Volume global décaissé :</td>
                <td class="text-right" style="color: #c0392b;">- <?= number_format($totalExpenses, 0, ',', ' ') ?> F</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>


<!-- 5. LISTE DES DÉPENSES GROUPÉES PAR CATÉGORIES -->
<div class="section-title" style="margin-top: 25px;">5. Détail des Dépenses par Catégorie</div>
<?php if (empty($expensesByCategory)): ?>
    <p class="empty-text">Aucune dépense enregistrée.</p>
<?php else: ?>
    <?php foreach ($expensesByCategory as $category => $items): ?>
        <h4 class="sub-title">• Catégorie : <?= h($category) ?></h4>
        <table class="data-table" style="margin-bottom: 15px;">
            <thead>
                <tr>
                    <th style="width: 15%;">Heure</th>
                    <th style="width: 25%;">N° Pièce comptable</th>
                    <th>Bénéficiaire / Motif</th>
                    <th class="text-right" style="width: 25%;">Montant</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $e): ?>
                    <tr>
                        <td><?= $e->created->format('H:i') ?></td>
                        <td><span class="code"><?= h($e->voucher_number ?? 'N/A') ?></span></td>
                        <td><?= h($e->beneficiary ?? $e->reason) ?></td>
                        <td class="text-right text-red">- <?= number_format((float)$e->amount, 0, ',', ' ') ?> F</td>
                    </tr>
                <?php endforeach; ?>
                <tr class="sub-total-row">
                    <td colspan="3" class="text-right">Sous-total <?= h($category) ?> :</td>
                    <td class="text-right" style="color: #c0392b;">- <?= number_format(array_sum(array_column($items, 'amount')), 0, ',', ' ') ?> F</td>
                </tr>
            </tbody>
        </table>
    <?php endforeach; ?>
<?php endif; ?>


<!-- 6. BLOC DES SIGNATURES -->
<table class="signature-section">
    <tr>
        <td>
            <p class="sig-title">Signature de l'Opérateur (Caissier)</p>
            <div class="sig-box">
                <p class="sig-name"><?= h($session->agent_name ?? 'Agent de caisse') ?></p>
                <span class="sig-date">Date : ____/____/______</span>
            </div>
        </td>
        <td>
            <p class="sig-title">Visa du Superviseur / Validateur</p>
            <div class="sig-box">
                <p class="sig-name" style="color: #95a5a6; font-style: italic; font-weight: normal;">Pour approbation</p>
                <span class="sig-date">Date : ____/____/______</span>
            </div>
        </td>
    </tr>
</table>

<!-- FEUILLE DE STYLE ADAPTÉE ET SÉCURISÉE POUR DOMPDF -->
<style>
    body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; color: #2c3e50; line-height: 1.4; }
    
    .header-table, .metrics-table, .data-table, .signature-section { width: 100%; border-collapse: collapse; }
    .header-table td, .signature-section td { border: none; padding: 0; }
    
    .document-type { font-size: 9px; color: #7f8c8d; font-weight: bold; letter-spacing: 1px; display: block; }
    .session-id { margin: 2px 0; font-size: 18px; color: #1a252f; font-weight: bold; }
    .agency-title { margin: 0; font-size: 11px; color: #566573; }
    
    .divider { border-top: 1px solid #bdc3c7; margin: 10px 0 15px 0; }
    
    /* Blocs Financiers KPI (Mise en page fluide en ligne) */
    .metrics-table { margin-bottom: 10px; }
    .metrics-table td { padding: 3px; }
    .metric-card { padding: 8px 10px; border-radius: 2px; border-left: 3px solid #7f8c8d; }
    .metric-label { font-size: 8px; color: #7f8c8d; display: block; font-weight: bold; }
    .metric-value { font-size: 13px; font-weight: bold; display: block; margin-top: 1px; }
    
    .card-grey { background-color: #f8f9f9; border-left-color: #34495e; }
    .card-green { background-color: #f4fbf7; border-left-color: #27ae60; .metric-value { color:#27ae60; } }
    .card-red { background-color: #fdf5f5; border-left-color: #c0392b; .metric-value { color:#c0392b; } }
    .card-orange { background-color: #fef5eb; border-left-color: #e67e22; .metric-value { color: #e67e22; } }
    .card-blue { background-color: #eaecf1; border-left-color: #2980b9; .metric-value { color:#2c3e50; } }
    
    /* Boxes d'alertes d'indices */
    .error-box { padding: 6px 10px; margin: 10px 3px; border-radius: 2px; font-size: 10.5px; }
    .error-zero { background-color: #e8f8f5; border: 1px solid #27ae60; color: #117a65; }
    .error-active { background-color: #fef9e7; border: 1px solid #f39c12; color: #b7950b; }

    /* Tables de Données */
    .section-title { font-size: 10.5px; font-weight: bold; color: #1a252f; border-bottom: 1.5px solid #34495e; padding-bottom: 2px; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; page-break-after: avoid; }
    .sub-title { font-size: 9.5px; color: #2980b9; margin: 8px 0 4px 0; font-weight: bold; text-transform: uppercase; page-break-after: avoid; }
    
    .data-table { margin-bottom: 15px; page-break-inside: avoid; }
    .data-table th { background-color: #f2f4f4; color: #34495e; font-weight: bold; font-size: 9px; padding: 5px; border-bottom: 1px solid #bdc3c7; text-align: left; text-transform: uppercase; }
    .data-table td { padding: 5px; border-bottom: 1px solid #ecf0f1; font-size: 10px; color: #2c3e50; }
    .data-table tr:nth-child(even) { background-color: #fbfcfc; }
    .empty-trigger { text-align: center; color: #95a5a6; padding: 10px 0 !important; font-style: italic; }
    .empty-text { font-style: italic; color: #95a5a6; padding-left: 5px; margin-bottom: 15px; }
    
    .code { font-family: Courier, monospace; background-color: #f4f6f6; padding: 1px 3px; border-radius: 2px; font-size: 9.5px; border: 0.5px solid #d5dbdb; }
    .text-right { text-align: right; }
    .text-green { color: #27ae60; }
    .text-red { color: #c0392b; }
    
    .total-row td { font-weight: bold; background-color: #eaecf1 !important; border-top: 1px solid #34495e; border-bottom: 2px double #34495e; }
    .sub-total-row td { font-weight: bold; background-color: #f8f9f9 !important; color: #7f8c8d; border-top: 1px dashed #bdc3c7; font-size: 9.5px; }

    /* Signatures */
    .signature-section { margin-top: 35px; page-break-inside: avoid; }
    .signature-section td { width: 50%; padding: 0 10px; }
    .sig-title { font-size: 9.5px; font-weight: bold; color: #34495e; text-transform: uppercase; margin-bottom: 4px; text-align: center; }
    .sig-box { border: 1px solid #bdc3c7; border-radius: 2px; height: 65px; padding: 6px; position: relative; background-color: #fdfefe; }
    .sig-name { font-weight: bold; margin: 0; color: #2c3e50; }
    .sig-date { position: absolute; bottom: 6px; left: 6px; font-size: 8.5px; color: #7f8c8d; }
</style>