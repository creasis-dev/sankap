<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Company|\App\Model\Entity\Agency|null $financialData
 * @var iterable<\App\Model\Entity\Session> $activeSessions
 * @var array $chartFlowData
 * @var array $agenciesList
 * @var int|null $userAgencyId
 * @var string|null $selectedAgencyId
 * @var bool $isConsolidated
 * @var string $fromDate
 * @var string $toDate
 */

// Chargement de Chart.js directement depuis le template ou tes layouts administratifs
$this->Html->script('https://cdn.jsdelivr.net/npm/chart.js', ['block' => true]);
?>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="fin-dashboard">
            <div class="fin-header">
                <div class="fin-title">
                    <h1>Tableau de bord financier</h1>
                    <span>Périmètre : <strong><?= $isConsolidated ? 'Consolidé Holding / Siège' : h($financialData->name ?? 'Agence Spécifique') ?></strong></span>
                </div>
            </div>

            <!-- Section Filtrage Avancé -->
            <div class="filter-card">
                <?= $this->Form->create(null, ['type' => 'get', 'class' => 'filter-form']) ?>
                    <?php if ($userAgencyId === null): ?>
                        <div class="input-group">
                            <label>Filtrage de l'établissement</label>
                            <?= $this->Form->control('agency_id', [
                                'type' => 'select',
                                'options' => $agenciesList,
                                'empty' => 'Toutes les agences (Vue globale)',
                                'default' => $selectedAgencyId,
                                'label' => false,
                                'templates' => ['inputContainer' => '{{content}}']
                            ]) ?>
                        </div>
                    <?php endif; ?>

                    <div class="input-group">
                        <label>Date de début</label>
                        <?= $this->Form->control('from_date', [
                            'type' => 'date', 
                            'value' => $fromDate, 
                            'label' => false,
                            'templates' => ['inputContainer' => '{{content}}']
                        ]) ?>
                    </div>

                    <div class="input-group">
                        <label>Date de fin</label>
                        <?= $this->Form->control('to_date', [
                            'type' => 'date', 
                            'value' => $toDate, 
                            'label' => false,
                            'templates' => ['inputContainer' => '{{content}}']
                        ]) ?>
                    </div>

                    <button type="submit" class="btn-filter">Calculer les statistiques</button>
                <?= $this->Form->end() ?>
            </div>

            <?php if ($financialData === null): ?>
                <div class="alert alert-warning">Aucune donnée structurelle disponible pour le scope sélectionné.</div>
            <?php else: ?>
                <!-- Section des KPIs Flash -->
                <div class="kpi-grid">
                    <div class="kpi-card">
                        <h3>Solde Théorique Général</h3>
                        <div class="kpi-value"><?= $this->Number->format($financialData->balance) ?> <small><?= h($financialData->currency_long) ?></small></div>
                    </div>
                    <div class="kpi-card cash">
                        <h3>Liquidités Physiques (Coffre)</h3>
                        <div class="kpi-value"><?= $this->Number->format($financialData->cash_on_hand) ?> <small><?= h($financialData->currency_long) ?></small></div>
                    </div>
                    <div class="kpi-card neutral">
                        <h3>Revenus Bruts (Période)</h3>
                        <div class="kpi-value"><?= $this->Number->format($financialData->gain) ?> <small><?= h($financialData->currency_long) ?></small></div>
                    </div>
                    <div class="kpi-card exits">
                        <h3>Dépenses d'exploitation</h3>
                        <div class="kpi-value"><?= $this->Number->format($financialData->expense) ?> <small><?= h($financialData->currency_long) ?></small></div>
                    </div>
                </div>

                <!-- Section Analytique & Opérations -->
                <div class="dashboard-layout">
                    <!-- Graphique d'évolution journalière -->
                    <div class="board-box">
                        <h2>Rapport Graphique des Mouvements Fond de Caisse</h2>
                        <div style="position: relative; height:320px; width:100%">
                            <canvas id="flowChart"></canvas>
                        </div>
                    </div>

                    <!-- Sessions de caisses ouvertes en direct -->
                    <div class="board-box">
                        <h2>Sessions de Caisses Actives</h2>
                        <table class="fin-table">
                            <thead>
                                <tr>
                                    <th>Responsable/Agence</th>
                                    <th>Fond Initial</th>
                                    <th>Attendu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($activeSessions->isEmpty()): ?>
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: #6c757d;">Aucune session ouverte sur ce périmètre.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($activeSessions as $session): ?>
                                        <tr>
                                            <td>
                                                <strong><?= h($session->user->last_name) ?></strong><br>
                                                <small style="color:#6c757d"><?= h($session->agency->name) ?></small>
                                            </td>
                                            <td><?= $this->Number->format($session->opening_balance) ?></td>
                                            <td><span class="badge"><?= $this->Number->format($session->expected_balance) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $this->append('script'); ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('flowChart').getContext('2d');
    
    // Extraction propre des variables PHP sérialisées en JSON pour Chart.js
    const rawData = <?= json_encode($chartFlowData) ?>;
    const labels = Object.keys(rawData);
    const entriesData = labels.map(date => rawData[date].entries || 0);
    const exitsData = labels.map(date => rawData[date].exits || 0);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Entrées (Encaissements Client)',
                    data: entriesData,
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.05)',
                    tension: 0.2,
                    fill: true
                },
                {
                    label: 'Sorties (Décaissements Dépenses)',
                    data: exitsData,
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.05)',
                    tension: 0.2,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f3f5' } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { position: 'top', labels: { boxWidth: 12, font: { size: 12 } } }
            }
        }
    });
});
</script>
<?php $this->end(); ?>

<style>
    .fin-dashboard { font-family: system-ui, -apple-system, sans-serif; padding: 20px; background: #f8f9fa; }
    .fin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 2px solid #e9ecef; padding-bottom: 15px; }
    .fin-title h1 { margin: 0; font-size: 24px; color: #212529; }
    .fin-title span { color: #6c757d; font-size: 14px; }
    
    /* Zone Filtrage */
    .filter-card { background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.04); margin-bottom: 25px; }
    .filter-form { display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end; }
    .input-group { display: flex; flex-direction: column; gap: 5px; }
    .input-group label { font-size: 12px; font-weight: 600; color: #495057; }
    .input-group select, .input-group input { padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px; min-width: 180px; }
    .btn-filter { background: #0d6efd; color: #fff; border: none; padding: 9px 20px; border-radius: 4px; cursor: pointer; font-weight: 500; height: 38px; }
    .btn-filter:hover { background: #0b5ed7; }

    /* Grille KPI */
    .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px; }
    .kpi-card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-left: 5px solid #0d6efd; }
    .kpi-card.exits { border-left-color: #dc3545; }
    .kpi-card.cash { border-left-color: #198754; }
    .kpi-card.neutral { border-left-color: #ffc107; }
    .kpi-card h3 { margin: 0 0 10px 0; font-size: 13px; text-transform: uppercase; color: #6c757d; letter-spacing: 0.5px; }
    .kpi-value { font-size: 22px; font-weight: 700; color: #212529; }

    /* Layout Data */
    .dashboard-layout { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
    @media (max-width: 992px) { .dashboard-layout { grid-template-columns: 1fr; } }
    .board-box { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.03); }
    .board-box h2 { margin-top: 0; font-size: 16px; margin-bottom: 20px; color: #343a40; border-bottom: 1px solid #f1f3f5; padding-bottom: 10px; }
    
    /* Tableaux */
    .fin-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
    .fin-table th { background: #f8f9fa; padding: 12px; font-weight: 600; color: #495057; border-bottom: 2px solid #dee2e6; }
    .fin-table td { padding: 12px; border-bottom: 1px solid #dee2e6; color: #212529; }
    .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; background: #e8f5e9; color: #2e7d32; }
</style>