<?php /** @var \App\View\AppView $this */ ?>

<style>
    .db-container { display: flex; flex-direction: column; gap: 20px; font-family: system-ui, -apple-system, sans-serif; padding: 10px; }
    .db-header { margin-bottom: 5px; }
    .db-header h2 { font-size: 1.5rem; margin-bottom: 5px; }
    
    /* Zone d'actions rapides (Boutons tactiles) */
    .quick-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; margin-bottom: 15px; }
    .btn-quick { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 12px 8px; border-radius: 8px; text-align: center; font-weight: bold; font-size: 0.85rem; text-decoration: none; color: #fff !important; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: transform 0.1s ease; }
    .btn-quick:active { transform: scale(0.96); }
    .btn-quick i { font-size: 1.4rem; margin-bottom: 4px; }
    .bg-blue { background-color: #2196f3; }
    .bg-green { background-color: #4caf50; }
    .bg-orange { background-color: #ff9800; }

    /* Grille de cartes KPI */
    .kpi-grid { display: grid; grid-template-columns: 1fr; gap: 15px; margin-bottom: 20px; }
    .kpi-card { border-radius: 8px; padding: 15px; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 5px solid #ccc; }
    .kpi-card h3 { margin-top: 0; font-size: 1.1rem; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
    .kpi-card.critical { border-left-color: #ff4a4a; background-color: #fff8f8; }
    .kpi-card.success { border-left-color: #4caf50; background-color: #f8fff8; }
    .kpi-card.info { border-left-color: #2196f3; background-color: #f8fbfd; }
    .kpi-card.purple { border-left-color: #9c27b0; background-color: #fdf8ff; }
    
    /* Listes épurées pour remplacer les tableaux sur mobile */
    .mobile-list-title { font-size: 1.2rem; margin: 20px 0 10px 0; font-weight: bold; }
    .data-list { display: flex; flex-direction: column; gap: 10px; }
    .data-row { background: #fff; padding: 12px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); display: flex; flex-direction: column; gap: 6px; border: 1px solid #eee; }
    .row-header { display: flex; justify-content: space-between; align-items: center; font-weight: bold; }
    .row-body { display: flex; justify-content: space-between; font-size: 0.9rem; color: #555; }
    .badge { padding: 3px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: bold; }
    .badge-in { background: #e8f5e9; color: #2e7d32; }
    .badge-out { background: #e3f2fd; color: #1565c0; }
    .badge-status { background: #eee; color: #333; }

    /* Ajustements tablettes et ordinateurs de bureau */
    @media (min-width: 768px) {
        .db-container { padding: 20px; }
        .db-header h2 { font-size: 2rem; }
        .kpi-grid { grid-template-columns: repeat(2, 1fr); }
        .data-row { flex-direction: row; justify-content: space-between; align-items: center; padding: 15px; }
        .row-header { gap: 15px; }
        .row-body { gap: 20px; }
    }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>
    
    <div class="column column-80">
        <div class="db-container">
            
            <div class="db-header">
                <h2>📊 Ingrédients — <?= $userRole === 'owner' ? 'Manager Général' : 'Chef d\'Agence' ?></h2>
                <hr>
            </div>

            <div class="quick-actions">
                <?= $this->Html->link('<span>🔄</span> Demander Transfert', ['controller' => 'IngredientTransfers', 'action' => 'add'], ['escape' => false, 'class' => 'btn-quick bg-blue']) ?>
                <?= $this->Html->link('<span>📋</span> Faire Inventaire', ['controller' => 'IngredientInventories', 'action' => 'add'], ['escape' => false, 'class' => 'btn-quick bg-green']) ?>
                <?= $this->Html->link('<span>📦</span> Fiche de Stock', ['controller' => 'IngredientInventories', 'action' => 'myStock'], ['escape' => false, 'class' => 'btn-quick bg-orange']) ?>
            </div>

            <?php if ($userRole === 'manager'): ?>
                <div class="kpi-grid">
                    <div class="kpi-card critical">
                        <h3>⚠️ Stocks Critiques</h3>
                        <p><strong><?= count($criticalStocks) ?></strong> ingrédient(s) sous le seuil d'alerte.</p>
                        <ul style="margin: 5px 0 0 18px; padding: 0; font-size: 0.9rem;">
                            <?php foreach ($criticalStocks as $crit): ?>
                                <li><?= h($crit->ingredient->name) ?> : <strong style="color: red;"><?= $this->Number->format($crit->quantity) ?> <?= h($crit->ingredient->unit) ?></strong></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <div class="kpi-card success">
                        <h3>📋 Statut Inventaire</h3>
                        <?php if ($latestInventory): ?>
                            <p>Dernier contrôle : <strong><?= h($latestInventory->inventory_date->format('d/m/Y')) ?></strong></p>
                            <p>Statut : <span class="badge badge-status"><?= h(strtoupper($latestInventory->status)) ?></span></p>
                        <?php else: ?>
                            <p style="color: orange; font-weight: bold;">⚠️ Aucun inventaire enregistré.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mobile-list-title">📦 Flux des Transferts en Cours</div>
                <div class="data-list">
                    <?php if (count($pendingTransfers) === 0): ?>
                        <div class="data-row" style="text-align: center; color: #777;">Aucun transfert en cours.</div>
                    <?php endif; ?>
                    
                    <?php foreach ($pendingTransfers as $transfer): ?>
                        <?php $isIncoming = ($transfer->destination_agency_id == $this->request->getAttribute('identity')->get('agency_id')); ?>
                        <div class="data-row">
                            <div class="row-header">
                                <span>
                                    <?php foreach ($transfer->ingredient_transfer_items as $iti): ?>
                                        <i class="badge <?= $isIncoming ? 'badge-in' : 'badge-out' ?>"><?= $iti->ingredient->name .' ['. $iti->quantity . $iti->ingredient->unit .'] ' ?></i>
                                    <?php endforeach ?>
                                </span>
                                <span class="badge <?= $isIncoming ? 'badge-in' : 'badge-out' ?>">
                                    <?= $isIncoming ? '⬇️ ENTRANT' : '⬆️ SORTANT' ?>
                                </span>
                            </div>
                            <div class="row-body">
                                <div>Quantité : <strong><?= $this->Number->format($transfer->quantity) ?></strong></div>
                                <div>Statut : <strong style="color: #333;"><?= h(str_replace('_', ' ', strtoupper($transfer->status))) ?></strong></div>
                            </div>
                            <div class="row-body" style="font-size: 0.8rem; border-top: 1px dashed #eee; padding-top: 4px;">
                                <?php if ($transfer->status != 'pending'): ?>
                                    <div>De : <?= h($transfer->source_agency->name) ?></div>
                                <?php endif ?>
                                <div>À : <?= h($transfer->destination_agency->name) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php elseif ($userRole === 'owner'): ?>
                <div class="kpi-grid">
                    <div class="kpi-card info">
                        <h3>🛡️ Approbations Requises</h3>
                        <p>Vous avez <strong><?= count($transfersToApprove) ?></strong> transfert(s) en attente de validation financière finale.</p>
                        <div style="margin-top: 10px;">
                            <?= $this->Html->link(__('Traiter les demandes'), ['controller' => 'IngredientTransfers', 'action' => 'index'], ['class' => 'button button-small']) ?>
                        </div>
                    </div>

                    <div class="kpi-card purple">
                        <h3>🚚 Capital Circulant (En Transit)</h3>
                        <ul style="margin: 5px 0 0 18px; padding: 0; font-size: 0.9rem;">
                            <?php foreach ($totalInTransit as $transit): ?>
                                <li><?= h($transit->ingredient->name) ?> : <strong><?= $this->Number->format($transit->total_quantity) ?></strong></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="mobile-list-title">📊 État Consolidé des Stocks Globaux</div>
                <div class="data-list">
                    <?php $currentAgency = ''; foreach ($globalStocks as $stock): ?>
                        <div class="data-row" style="<?= $currentAgency !== $stock->agency->name ? 'border-top: 3px solid #2196f3;' : '' ?>">
                            <div class="row-header">
                                <span style="color: #1565c0; font-size: 0.9rem;"><?= h($stock->agency->name) ?></span>
                                <strong style="font-size: 1.05rem;"><?= h($stock->ingredient->name) ?></strong>
                            </div>
                            <div class="row-body" style="justify-content: flex-end;">
                                <div>Dispo : <strong style="font-size: 1.1rem; color: #333;"><?= $this->Number->format($stock->quantity) ?> <?= h($stock->ingredient->unit) ?></strong></div>
                            </div>
                        </div>
                        <?php $currentAgency = $stock->agency->name; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>