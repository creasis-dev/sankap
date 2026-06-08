<?php /** @var \App\View\AppView $this */ ?>

<style>
    .report-container { max-width: 1000px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    .filter-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 25px; }
    .filter-grid { display: grid; grid-template-columns: 1fr; gap: 12px; }
    
    .badge-report { display: inline-block; padding: 3px 6px; font-size: 0.75rem; font-weight: bold; border-radius: 4px; text-transform: uppercase; }
    .br-pending { background: #fff3e0; color: #e65100; }
    .br-approved { background: #e0f7fa; color: #006064; }
    .br-transit { background: #fff8e1; color: #ff6f00; }
    .br-delivered { background: #e8f5e9; color: #2e7d32; }
    .br-cancelled { background: #ffebee; color: #c62828; }

    .report-table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 0.9rem; }
    .report-table th { background: #0f172a; color: white; padding: 10px; text-align: left; }
    .report-table td { padding: 10px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
    .report-table tr:hover { background: #f8fafc; }

    @media (min-width: 768px) {
        .filter-grid { grid-template-columns: repeat(4, 1fr); }
    }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="report-container">
            
            <h2>📊 Rapport Analytique des Transferts</h2>

            <div class="filter-card">
                <strong style="display:block; margin-bottom:10px; color:#475569;">🔍 Filtrer les données</strong>
                
                <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => 'query']) ?>
                <div class="filter-grid">
                    
                    <div>
                        <label style="font-size:0.85rem;">Agence Source (Départ)</label>
                        <?= $this->Form->control('source_agency_id', [
                            'type' => 'select', 'options' => $agencies, 'empty' => '--- Toutes ---', 'label' => false
                        ]) ?>
                    </div>

                    <div>
                        <label style="font-size:0.85rem;">Agence Cible (Arrivée)</label>
                        <?= $this->Form->control('destination_agency_id', [
                            'type' => 'select', 'options' => $agencies, 'empty' => '--- Toutes ---', 'label' => false
                        ]) ?>
                    </div>

                    <div>
                        <label style="font-size:0.85rem;">Statut logistique</label>
                        <?= $this->Form->control('status', [
                            'type' => 'select', 'options' => $statuses, 'empty' => '--- Tous ---', 'label' => false
                        ]) ?>
                    </div>

                    <div>
                        <label style="font-size:0.85rem;">Par Ingrédient</label>
                        <?= $this->Form->control('ingredient_id', [
                            'type' => 'select', 'options' => $ingredients, 'empty' => '--- Tous ---', 'label' => false
                        ]) ?>
                    </div>

                </div>

                <div style="margin-top: 15px; display: flex; justify-content: flex-end; gap: 10px;">
                    <div>
                        <?php if (!$transfers->isEmpty()): ?>
                            <?= $this->Html->link('📄 Exporter ce rapport (PDF)', 
                                array_merge(['action' => 'reportPdf'], $this->request->getQuery()), 
                                [
                                    'class' => 'button', 
                                    'style' => 'background-color: #ef4444; border-color: #ef4444; margin:0;'
                                ]
                            ) ?>
                        <?php endif; ?>
                    </div>
                    <?= $this->Html->link('🔄 Réinitialiser', ['action' => 'report'], ['class' => 'button button-outline', 'style' => 'margin:0;']) ?>
                    <?= $this->Form->button('🔎 Appliquer les filtres', ['class' => 'button', 'style' => 'margin:0;']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>

            <?php if ($transfers->isEmpty()): ?>
                <div style="text-align: center; padding: 40px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; font-style: italic; color: #64748b;">
                    ℹ️ Aucun transfert ne correspond aux critères sélectionnés.
                </div>
            <?php else: ?>
                <div style="overflow-x: auto; background: #ffffff; border-radius: 6px; border: 1px solid #e2e8f0;">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Date & Réf</th>
                                <th>Flux (Source ➡️ Cible)</th>
                                <th>Statut</th>
                                <th>Contenu du transfert</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transfers as $transfer): ?>
                                <tr>
                                    <td>
                                        <span style="font-weight: 600;"><?= h($transfer->created->format('d/m/Y')) ?></span>
                                        <div style="font-size:0.75rem; color:#64748b;">#<?= substr($transfer->id, 0, 8) ?></div>
                                    </td>

                                    <td>
                                        <div style="font-size:0.85rem; color:#64748b;">De : <strong style="color:#0f172a;"><?= $transfer->source_agency ? h($transfer->source_agency->name) : '📢 Demande ouverte' ?></strong></div>
                                        <div style="font-size:0.85rem; color:#64748b;">À : <strong style="color:#0f172a;"><?= h($transfer->destination_agency->name) ?></strong></div>
                                    </td>

                                    <td>
                                        <span class="badge-report br-<?= h($transfer->status) ?>">
                                            <?= h($transfer->status) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <ul style="margin: 0; padding-left: 15px; font-size: 0.85rem; color: #334155;">
                                            <?php foreach ($transfer->ingredient_transfer_items as $item): ?>
                                                <li>
                                                    <strong><?= $this->Number->format($item->quantity) ?></strong> 
                                                    <?= h($item->ingredient->unit) ?> — <?= h($item->ingredient->name) ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>