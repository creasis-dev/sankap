<div class="report-container">
    <div class="report-header">
        <h2><i class="fas fa-file-invoice"></i> Mon Rapport de Livraison</h2>
    </div>

    <!-- Formulaire de sélection -->
    <div class="filter-card">
        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'filter-form']) ?>
        <div class="row">
            <div class="column">
                <label>Début (Date et Heure)</label>
                <?= $this->Form->control('start_date', [
                    'type' => 'datetime-local', 
                    'label' => false, 
                    'value' => $startDate,
                    'required' => true
                ]) ?>
            </div>
            <div class="column">
                <label>Fin (Date et Heure)</label>
                <?= $this->Form->control('end_date', [
                    'type' => 'datetime-local', 
                    'label' => false, 
                    'value' => $endDate,
                    'required' => true
                ]) ?>
            </div>
            <div class="column" style="display:flex; align-items:flex-end;">
                <?= $this->Form->button('Générer le Rapport', ['class' => 'btn-generate']) ?>
            </div>
        </div>
        <?= $this->Form->end() ?>
    </div>

    <!-- Affichage des résultats -->
    <?php if ($startDate && $endDate): ?>
        <div class="results-card">
            <h3>Livraisons du <?= h($startDate) ?> au <?= h($endDate) ?></h3>
            
            <?php if ($reportData->isEmpty()): ?>
                <p class="no-data">Aucune livraison effectuée sur cette période.</p>
            <?php else: ?>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Désignation du Produit</th>
                            <th>Quantité Totale Livrée</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reportData as $row): ?>
                            <tr>
                                <td><strong><?= h($row->product_name) ?></strong></td>
                                <td class="qty-cell"><?= number_format($row->total_qty, 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="report-actions">
                    <button onclick="window.print();" class="btn-print">
                        <i class="fas fa-print"></i> Imprimer le rapport
                    </button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .report-container { max-width: 800px; margin: 20px auto; padding: 10px; }
    .filter-card, .results-card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
    .btn-generate { background: #2c3e50; color: white; border: none; padding: 12px 20px; border-radius: 4px; cursor: pointer; width: 100%; }
    .report-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .report-table th { background: #f8f9fa; padding: 12px; border-bottom: 2px solid #dee2e6; text-align: left; }
    .report-table td { padding: 12px; border-bottom: 1px solid #eee; }
    .qty-cell { font-size: 1.2rem; font-weight: bold; color: #27ae60; }
    .btn-print { margin-top: 20px; background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
    
    @media print {
        .filter-card, .btn-print, .pos-nav { display: none; }
        .results-card { box-shadow: none; border: none; }
    }
</style>