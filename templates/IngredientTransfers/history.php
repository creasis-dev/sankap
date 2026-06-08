<?php /** @var \App\View\AppView $this */ ?>

<style>
    .history-container { max-width: 850px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    
    /* Statuts archivés */
    .badge-archive { display: inline-block; padding: 4px 8px; font-size: 0.75rem; font-weight: bold; border-radius: 4px; margin-bottom: 10px; text-transform: uppercase; }
    .status-delivered { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
    .status-cancelled { background-color: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
    
    .history-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 20px; }
    .item-table { width: 100%; border-collapse: collapse; margin: 10px 0; font-size: 0.9rem; }
    .item-table th { background: #f8fafc; color: #475569; padding: 6px 10px; text-align: left; font-weight: 600; }
    .item-table td { padding: 6px 10px; border-bottom: 1px solid #f1f5f9; color: #0f172a; }
    
    /* Style de la mini-timeline des logs */
    .timeline-wrapper { background: #f8fafc; border-radius: 6px; padding: 12px; margin-top: 15px; border-left: 2px solid #cbd5e1; }
    .timeline-title { font-size: 0.8rem; font-weight: bold; color: #64748b; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 0.5px; }
    .timeline-item { font-size: 0.85rem; color: #334155; margin-bottom: 6px; display: flex; justify-content: space-between; }
    .timeline-item:last-child { margin-bottom: 0; font-weight: 600; }
    .timeline-status { color: #0f172a; }
    .timeline-date { color: #64748b; font-variant-numeric: tabular-nums; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="history-container">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="margin: 0; font-weight: 700;">📜 Historique des Transferts</h2>
                <?= $this->Html->link('🔙 Dashboard', ['controller' => 'ingredients', 'action' => 'dashboard'], ['class' => 'button button-outline button-small', 'style' => 'margin:0;']) ?>
            </div>

            <?php if ($transfers->isEmpty()): ?>
                <div class="history-card" style="text-align: center; color: #64748b; padding: 40px 20px; font-style: italic;">
                    📭 Aucun transfert archivé ou complété dans l'historique pour le moment.
                </div>
            <?php endif; ?>

            <?php foreach ($transfers as $transfer): ?>
                <div class="history-card" style="border-top: 4px solid <?= $transfer->status === 'delivered' ? '#4caf50' : '#f44336' ?>;">
                    
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <span class="badge-archive <?= $transfer->status === 'delivered' ? 'status-delivered' : 'status-cancelled' ?>">
                                <?= $transfer->status === 'delivered' ? '✅ Livré / Reçu' : '❌ Annulé' ?>
                            </span>
                            <div style="font-size: 0.85rem; color: #64748b;">Ref: <strong>#<?= substr($transfer->id, 0, 8) ?></strong></div>
                        </div>
                        
                        <div style="text-align: right;">
                            <?php if ($transfer->status === 'delivered'): ?>
                                <?= $this->Html->link('📄 Télécharger le PDF', 
                                    ['action' => 'downloadPdf', $transfer->id], 
                                    [
                                        'class' => 'button button-small', 
                                        'style' => 'background-color: #475569; border-color: #475569; margin: 0 0 5px 0; font-size: 0.75rem; padding: 0 10px;'
                                    ]
                                ) ?>
                            <?php endif; ?>
                            <div style="font-size: 0.85rem; color: #64748b; margin-top: 4px;">
                                Fermé le <?= h($transfer->modified->format('d/m/Y à H:i')) ?>
                            </div>
                        </div>
                    </div>

                    <div style="margin: 15px 0 10px 0; display: flex; gap: 15px; font-size: 0.95rem;">
                        <div style="flex: 1;">
                            <span style="color:#64748b; font-size: 0.8rem; display:block; text-transform:uppercase;">De (Source)</span>
                            <strong><?= $transfer->source_agency ? h($transfer->source_agency->name) : '📢 Demande ouverte' ?></strong>
                        </div>
                        <div style="display: flex; align-items: center; color: #cbd5e1;">➡️</div>
                        <div style="flex: 1;">
                            <span style="color:#64748b; font-size: 0.8rem; display:block; text-transform:uppercase;">À (Destination)</span>
                            <strong><?= h($transfer->destination_agency->name) ?></strong>
                        </div>
                    </div>

                    <table class="item-table">
                        <thead>
                            <tr>
                                <th>Ingrédient</th>
                                <th style="text-align: right; width: 120px;">Quantité</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transfer->ingredient_transfer_items as $item): ?>
                                <tr>
                                    <td><?= h($item->ingredient->name) ?></td>
                                    <td style="text-align: right; font-weight: bold;">
                                        <?= $this->Number->format($item->quantity) ?> <?= h($item->ingredient->unit) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <?php if (!empty($transfer->ingredient_transfer_logs)): ?>
                        <div class="timeline-wrapper">
                            <div class="timeline-title">⏱️ Suivi des étapes du bon</div>
                            <?php foreach ($transfer->ingredient_transfer_logs as $log): ?>
                                <div class="timeline-item">
                                    <span class="timeline-status">
                                        <?php 
                                            switch($log->status) {
                                                case 'pending': echo '🔹 Demande créée et mise en attente'; break;
                                                case 'approved': echo '🛠️ Acceptée et mise en préparation'; break;
                                                case 'in_transit': echo '🚚 Remise au transporteur (En transit)'; break;
                                                case 'delivered': echo '✅ Reçue et ajoutée au stock cible'; break;
                                                case 'cancelled': echo '❌ Flux annulé'; break;
                                                default: echo '• Statut : ' . h($log->status);
                                            }
                                        ?>
                                    </span>
                                    <span class="timeline-date"><?= h($log->created->format('d/m H:i')) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>