<style>
    .finance-card { border-left: 5px solid #28a745; background: #fff; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .money { font-family: 'Courier New', monospace; font-weight: bold; color: #28a745; }
    .table-finance { width: 100%; border-collapse: collapse; }
    .table-finance th { background: #f8f9fa; padding: 12px; border-bottom: 2px solid #dee2e6; }
    .table-finance td { padding: 12px; border-bottom: 1px solid #eee; }
    .progress-finance { height: 8px; background: #e9ecef; border-radius: 4px; overflow: hidden; margin-top: 5px; }
    .progress-bar { background: #28a745; height: 100%; }
</style>

<div class="finance-header">
    <h2>💰 Rapport de Performance Financière</h2>
    <p>Période du <?= h($data['start_date']) ?> au <?= h($data['end_date']) ?></p>
</div>

<!-- KPIs Financiers -->
<div class="row">
    <div class="column finance-card">
        <span>CHIFFRE D'AFFAIRES GLOBAL</span>
        <h2 class="money"><?= number_format($stats['total_ca'], 0, '.', ' ') ?> FCFA</h2>
    </div>
    <div class="column finance-card" style="border-left-color: #17a2b8;">
        <span>VALEUR MOYENNE / LIVRAISON</span>
        <h2 class="money" style="color: #17a2b8;"><?= number_format($stats['panier_moyen'], 0, '.', ' ') ?> FCFA</h2>
    </div>
</div>

<!-- Tableau Analytique -->
<table class="table-finance">
    <thead>
        <tr>
            <th>Dimension (<?= h($data['group_by']) ?>)</th>
            <th>Volume</th>
            <th>Nombre BL</th>
            <th class="text-right">Valeur Totale</th>
            <th>Part du CA</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($groupedFinance as $label => $values): 
            $share = ($stats['total_ca'] > 0) ? ($values['ca'] / $stats['total_ca']) * 100 : 0;
        ?>
        <tr>
            <td><strong><?= h($label) ?></strong></td>
            <td><?= number_format($values['qty']) ?> u.</td>
            <td><?= count(array_unique($values['nb_bl'])) ?></td>
            <td class="text-right money"><?= number_format($values['ca'], 0, '.', ' ') ?></td>
            <td width="150">
                <small><?= round($share, 1) ?>%</small>
                <div class="progress-finance">
                    <div class="progress-bar" style="width: <?= $share ?>%"></div>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>