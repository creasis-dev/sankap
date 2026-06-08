<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Session $currentSession
 * @var iterable<\App\Model\Entity\Payment> $recentPayments
 * @var iterable<\App\Model\Entity\Expense> $recentExpenses
 * @var float $totalCreditsIssued
 * @var array $paymentMethods
 * @var array $comparisonData
 * @var string $periodType
 * @var array $authUser
 */

$this->Html->script('https://cdn.jsdelivr.net/npm/chart.js', ['block' => true]);
?>

<style>
    /* --- Base & Architecture Mobile-First --- */
    .session-dashboard { 
        font-family: system-ui, -apple-system, sans-serif; 
        padding: 12px; 
        background: #f4f6f9; 
        max-width: 1200px;
        margin: 0 auto;
    }
    
    /* En-tête Adaptatif */
    .session-card-header { 
        background: #fff; 
        padding: 16px; 
        border-radius: 8px; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.05); 
        display: flex; 
        flex-direction: column; /* Empilé sur mobile */
        gap: 12px;
        margin-bottom: 16px; 
    }
    .session-status { 
        display: inline-flex; 
        align-items: center; 
        align-self: flex-start; /* Aligné à gauche sur mobile */
        gap: 6px; 
        font-weight: 600; 
        padding: 6px 12px; 
        border-radius: 20px; 
        font-size: 13px; 
    }
    .status-1 { background: #e8f5e9; color: #2e7d32; }
    .status-2 { background: #fef7e0; color: #b06000; }
    .status-3 { background: #fce8e6; color: #c5221f; }

    /* --- Barre d'Actions Sécurisée --- */
    .action-bar {
        background: #fff;
        padding: 16px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        margin-bottom: 16px;
    }
    .action-bar-title {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #6c757d;
        margin-bottom: 12px;
        letter-spacing: 0.5px;
    }
    .action-buttons {
        display: flex;
        flex-direction: column; /* Pleine largeur et empilés sur mobile */
        gap: 10px;
    }
    .action-buttons .button,
    .action-buttons button,
    .action-buttons form {
        margin: 0 !important;
        width: 100%;
    }
    .action-buttons .button,
    .action-buttons button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        font-weight: 600;
        font-size: 14px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        transition: background 0.15s ease;
        height: auto;
        line-height: normal;
        text-decoration: none;
        text-align: center;
    }
    .btn-lock { background-color: #f59e0b; color: #fff; }
    .btn-lock:hover { background-color: #d97706; }
    .btn-close { background-color: #dc3545; color: #fff; }
    .btn-close:hover { background-color: #bd2130; }
    .btn-print { background-color: #0d6efd; color: #fff; }
    .btn-print:hover { background-color: #0b5ed7; }

    /* Grids Responsives */
    .summary-grid { 
        display: grid; 
        grid-template-columns: 1fr; /* 1 col sur mobile */
        gap: 12px; 
        margin-bottom: 20px; 
    }
    .charts-grid { 
        display: grid; 
        grid-template-columns: 1fr; /* 1 col sur mobile */
        gap: 16px; 
        margin-bottom: 20px; 
    }
    .lists-grid { 
        display: grid; 
        grid-template-columns: 1fr; /* 1 col sur mobile */
        gap: 16px; 
    }

    /* Composants de cartes */
    .summary-card { background: #fff; padding: 16px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); border-top: 4px solid #20c997; }
    .summary-card.entries { border-top-color: #0d6efd; }
    .summary-card.exits { border-top-color: #dc3545; }
    .summary-card.credits { border-top-color: #6f42c1; }
    .summary-card h4 { margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; color: #6c757d; }
    .summary-value { font-size: 22px; font-weight: 700; color: #212529; }
    .summary-sub { font-size: 11px; color: #868e96; margin-top: 4px; }

    .chart-box { background: #fff; padding: 16px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); height: 280px; }
    .chart-box h3 { margin-top: 0; font-size: 14px; color: #495057; border-bottom: 1px solid #f1f3f5; padding-bottom: 8px; margin-bottom: 12px; }

    .list-box { background: #fff; padding: 16px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .list-box-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid #f1f3f5; padding-bottom: 10px; }
    .list-box-header h3 { margin: 0; font-size: 15px; color: #212529; }
    .btn-more { font-size: 12px; color: #0d6efd; text-decoration: none; font-weight: 500; border: 1px solid #0d6efd; padding: 4px 10px; border-radius: 4px; }
    .btn-more:hover { background: #0d6efd; color: #fff; }

    .op-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .op-table td { padding: 10px 8px; border-bottom: 1px solid #f1f3f5; }
    .price-tag { font-weight: 600; text-align: right; white-space: nowrap; }
    .price-tag.plus { color: #0d6efd; }
    .price-tag.minus { color: #dc3545; }

    /* --- RESPONSIVE TABLETTE & DESKTOP (Media Queries) --- */
    @media (min-width: 768px) {
        .session-dashboard { padding: 20px; }
        .session-card-header { flex-direction: row; justify-content: space-between; align-items: center; padding: 20px; }
        .session-status { align-self: center; }
        .action-buttons { flex-direction: row; }
        .action-buttons .button, .action-buttons button, .action-buttons form { width: auto; }
        .summary-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
    }

    @media (min-width: 1200px) {
        .summary-grid { grid-template-columns: repeat(4, 1fr); }
        .charts-grid { grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .lists-grid { grid-template-columns: 1fr 1fr; gap: 20px; }
    }

    /* --- REGLES D'IMPRESSION --- */
    @media print {
        .action-bar, form, .btn-more, header, footer, .navigation { display: none !important; }
        .session-dashboard { padding: 0; background: #fff; }
        .chart-box, .list-box, .summary-card, .session-card-header { box-shadow: none !important; border: 1px solid #ddd !important; page-break-inside: avoid; }
    }
</style>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="session-dashboard">
            <!-- En-tête Contextuel -->
            <div class="session-card-header">
                <div>
                    <h2 style="margin:0; font-size:20px;">Session de Caisse #<?= $currentSession->id ?></h2>
                    <small style="color: #6c757d;">Ouverte le <?= $currentSession->opening_date->format('d/m/Y à H:i') ?> | Agence : <strong><?= h($currentSession->agency->name) ?></strong></small>
                </div>
                <div>
                    <?php if ($currentSession->is_opened): ?>
                        <div class="session-status status-1">
                            <span style="height: 8px; width: 8px; background: #2e7d32; border-radius: 50%;"></span> Session Ouverte
                        </div>
                    <?php endif; ?>
                    <?php if ($currentSession->is_locked): ?>
                        <div class="session-status status-2">
                            <span style="height: 8px; width: 8px; background: #b06000; border-radius: 50%;"></span> Session Verrouillée
                        </div>
                    <?php endif; ?>
                    <?php if ($currentSession->is_closed): ?>
                        <div class="session-status status-3">
                            <span style="height: 8px; width: 8px; background: #c5221f; border-radius: 50%;"></span> Session Clôturée
                        </div>
                    <?php endif; ?>
                </div>
            </div>
<!-- Barre d'actions sécurisée par ID utilisateur -->
            <?php if ($user['id'] === $currentSession->user_id): ?>
                <div class="action-bar">
                    <span class="action-bar-title"><?= __('Actions de Caisse') ?></span>
                    <div class="action-buttons">
                        
                        <!-- 1. Bouton Verrouiller (Statut 1) -->
                        <?php if ($currentSession->is_opened): ?>
                            <?= $this->Form->postLink(
                                '<i class="fas fa-lock"></i>',
                                ['action' => 'lock', $currentSession->uuid],
                                [
                                    'escape' => false,
                                    'class' => 'button btn-lock',
                                    'title' => __('Verrouiller la session'),
                                    'confirm' => __('Voulez-vous verrouiller la session ? Cela bloquera les transactions en attente.')
                                ]
                            ) ?>
                        <?php endif; ?>
                        
                        <!-- 2. Bouton Déverrouiller (Statut 2) -->
                        <?php if ($currentSession->is_locked): ?>
                            <?= $this->Form->postLink(
                                '<i class="fas fa-lock-open"></i>',
                                ['action' => 'unlock', $currentSession->uuid],
                                [
                                    'escape' => false,
                                    'class' => 'button btn-unlock',
                                    'title' => __('Déverrouiller la session'),
                                    'confirm' => __('Voulez-vous déverrouiller la session ? Cela rouvrira les transactions en attente.')
                                ]
                            ) ?>
                        <?php endif; ?>

                        <!-- 3. Bouton Clôturer (Si verrouillée ou fermée) -->
                        <?php if ($currentSession->is_locked || $currentSession->is_closed): ?>
                            <?= $this->Html->link(
                                '<i class="fas fa-cash-register"></i>',
                                ['action' => 'close', $currentSession->uuid],
                                [
                                    'escape' => false,
                                    'class' => 'button btn-close',
                                    'title' => __('Clôturer et Fermer')
                                ]
                            ) ?>
                        <?php endif; ?>

                        <!-- 4. Bouton Détail -->
                        <?= $this->Html->link(
                            '<i class="fas fa-eye"></i>',
                            ['action' => 'view', $currentSession->uuid],
                            [
                                'escape' => false,
                                'class' => 'button btn-view',
                                'title' => __('Détail de la session')
                            ]
                        ) ?>


                        <!-- 6. Bouton Imprimer (Fenêtre active - Optionnel selon statut) -->
                        <?php if ($currentSession->is_locked || $currentSession->is_closed): ?>
                        <!-- 5. Bouton Imprimer (Action URL) -->
                        <?= $this->Html->link(
                            '<i class="fas fa-print"></i>',
                            ['action' => 'report', $currentSession->uuid],
                            [
                                'escape' => false,
                                'target' => '_blank',
                                'class' => 'button btn-print-link',
                                'title' => __('Rapport de la session (PDF/Print)')
                            ]
                        ) ?>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endif; ?>

            <!-- Filtre temporel pour l'analyse -->
            <div style="margin-bottom: 15px; text-align: right;">
                <?= $this->Form->create(null, ['type' => 'get', 'class' => 'form-inline']) ?>
                    <label style="font-size:12px; font-weight:600; color:#495057;">Analyse comparative : </label>
                    <?= $this->Form->select('period', ['day' => 'Aujourd\'hui vs Hier', 'week' => 'Cette Semaine vs Précédente', 'month' => 'Ce Mois vs Mois Dernier'], [
                        'default' => $periodType,
                        'onChange' => 'this.form.submit()',
                        'style' => 'padding: 4px 8px; border-radius:4px; border:1px solid #ced4da; font-size:13px;'
                    ]) ?>
                <?= $this->Form->end() ?>
            </div>

            <!-- Rangée de Compteurs et d'Avoirs -->
            <div class="summary-grid">
                <div class="summary-card">
                    <h4>Fond de Caisse Initial</h4>
                    <div class="summary-value"><?= $this->Number->format($currentSession->opening_balance) ?></div>
                    <div class="summary-sub">Espèces injectées à l'ouverture</div>
                </div>
                <div class="summary-card entries">
                    <h4>Total Entrées (Paiements)</h4>
                    <div class="summary-value"><?= $this->Number->format($currentSession->expected_balance - $currentSession->opening_balance + $currentSession->expense) ?></div>
                    <div class="summary-sub">Mouvements de paiement validés</div>
                </div>
                <div class="summary-card exits">
                    <h4>Total Décaissements</h4>
                    <div class="summary-value"><?= $this->Number->format($currentSession->expense) ?></div>
                    <div class="summary-sub">Dépenses directes payées</div>
                </div>
                <div class="summary-card credits">
                    <h4>Avoirs Émis (Session)</h4>
                    <div class="summary-value"><?= $this->Number->format($currentSession->total_credit_generated) ?></div>
                    <div class="summary-sub">Génération d'avoirs clients numériques</div>
                </div>
            </div>

            <!-- Zone Analytics (Graphiques) -->
            <div class="charts-grid">
                <div class="chart-box">
                    <h3>Encaissements Clients (N vs N-1)</h3>
                    <div style="height:200px; width:100%"><canvas id="chartPaymentsCompare"></canvas></div>
                </div>
                <div class="chart-box">
                    <h3>Volume des Dépenses (N vs N-1)</h3>
                    <div style="height:200px; width:100%"><canvas id="chartExpensesCompare"></canvas></div>
                </div>
                <div class="chart-box">
                    <h3>Mix des Modes de Paiements</h3>
                    <div style="height:200px; width:100%"><canvas id="chartPaymentMethods"></canvas></div>
                </div>
            </div>

            <!-- Zone Listes Courantes -->
            <div class="lists-grid">
                <!-- Liste des encaissements récents -->
                <div class="list-box">
                    <div class="list-box-header">
                        <h3>Derniers Encaissements Reçus</h3>
                        <?= $this->Html->link('Voir plus', ['controller' => 'Payments', 'action' => 'index', '?' => ['session_id' => $currentSession->id]], ['class' => 'btn-more']) ?>
                    </div>
                    <table class="op-table">
                        <tbody>
                            <?php if ($recentPayments->isEmpty()): ?>
                                <tr><td style="color:#6c757d; text-align:center;">Aucun encaissement sur cette session.</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentPayments as $payment): ?>
                                    <tr>
                                        <td>
                                            <strong>Ref #<?= h($payment->id) ?></strong> — <small style="text-transform: uppercase; color:#6c757d;"><?= h($payment->payment_method) ?></small><br>
                                            <small><?= $payment->payment_date->format('d/m H:i') ?></small>
                                        </td>
                                        <td class="price-tag plus">+ <?= $this->Number->format($payment->amount) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Liste des denses récentes -->
                <div class="list-box">
                    <div class="list-box-header">
                        <h3>Dernières Dépenses Effectuées</h3>
                        <?= $this->Html->link('Voir plus', ['controller' => 'Expenses', 'action' => 'index', '?' => ['session_id' => $currentSession->id]], ['class' => 'btn-more']) ?>
                    </div>
                    <table class="op-table">
                        <tbody>
                            <?php if ($recentExpenses->isEmpty()): ?>
                                <tr><td style="color:#6c757d; text-align:center;">Aucune dépense enregistrée sur cette session.</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentExpenses as $expense): ?>
                                    <tr>
                                        <td>
                                            <strong><?= h($expense->reason) ?></strong><br>
                                            <small><?= $expense->created->format('d/m H:i') ?> | Statut : <?= h($expense->status) ?></small>
                                        </td>
                                        <td class="price-tag minus">- <?= $this->Number->format($expense->amount) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->append('script'); ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Setup Données N vs N-1
    const compData = <?= json_encode($comparisonData) ?>;
    const labelsPeriod = ["Période Précédente (N-1)", "Période Actuelle (N)"];
    const isMobile = window.innerWidth < 768;

    // Graphique Comparatif Recettes
    new Chart(document.getElementById('chartPaymentsCompare').getContext('2d'), {
        type: 'bar',
        data: {
            labels: labelsPeriod,
            datasets: [{
                label: 'Montant Total',
                data: [compData.payments.n_1, compData.payments.n],
                backgroundColor: ['#ced4da', '#0d6efd'],
                borderRadius: 4
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    // Graphique Comparatif Dépenses
    new Chart(document.getElementById('chartExpensesCompare').getContext('2d'), {
        type: 'bar',
        data: {
            labels: labelsPeriod,
            datasets: [{
                label: 'Montant Total',
                data: [compData.expenses.n_1, compData.expenses.n],
                backgroundColor: ['#ced4da', '#dc3545'],
                borderRadius: 4
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    // 2. Setup Mode de Paiement (Données Dynamiques avec repli sécurisé)
    const methodLabelsData = <?= json_encode(!empty($methodLabels) ? $methodLabels : new \stdClass()) ?>;
    let methodLabels = Object.keys(methodLabelsData).map(key => methodLabelsData[key]);
    const methodValuesData = <?= json_encode(!empty($methodValues) ? $methodValues : new \stdClass()) ?>;
    let methodValues = Object.keys(methodValuesData).map(key => methodValuesData[key]);

    if (methodLabels.length === 0) {
        methodLabels = ['Aucun paiement'];
        methodValues = [0];
    }

    new Chart(document.getElementById('chartPaymentMethods').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: methodLabels,
            datasets: [{
                data: methodValues,
                backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#6f42c1', '#fd7e14']
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            plugins: { 
                legend: { 
                    position: isMobile ? 'bottom' : 'right', 
                    labels: { boxWidth: 10, font: { size: 11 } } 
                } 
            } 
        }
    });
});
</script>
<?php $this->end(); ?>