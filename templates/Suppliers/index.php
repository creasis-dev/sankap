<?php /** @var \App\View\AppView $this */ ?>

<style>
    .supplier-container { max-width: 1100px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    
    /* En-tête financiers compacts */
    .summary-bar { display: flex; gap: 15px; margin-bottom: 25px; }
    .summary-item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 15px; flex: 1; }
    .summary-label { font-size: 0.75rem; text-transform: uppercase; color: #64748b; font-weight: 600; }
    .summary-value { font-size: 1.2rem; font-weight: 700; color: #0f172a; margin-top: 2px; }

    /* Badges de statut */
    .badge-status { display: inline-block; padding: 2px 6px; font-size: 0.7rem; font-weight: bold; border-radius: 4px; text-transform: uppercase; }
    .status-active { background-color: #e8f5e9; color: #1b5e20; }
    .status-suspended { background-color: #fff3e0; color: #e65100; }
    .status-inactive { background-color: #f1f5f9; color: #475569; }

    /* Tableau des fournisseurs */
    .supplier-table { width: 100%; border-collapse: collapse; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
    .supplier-table th { background: #0f172a; color: #ffffff; padding: 12px 10px; font-size: 0.85rem; text-align: left; font-weight: 600; }
    .supplier-table td { padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-size: 0.88rem; vertical-align: middle; }
    .supplier-table tr:hover { background: #f8fafc; }
    
    .text-muted { color: #64748b; font-size: 0.78rem; }
    .action-links a { color: #3b82f6; text-decoration: none; margin-right: 10px; font-weight: 500; }
    .action-links a:hover { text-decoration: underline; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="supplier-container">

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div>
                    <h2 style="margin:0; font-weight: 700;">🏬 Répertoire des Fournisseurs</h2>
                    <span class="text-muted">Gestion des tiers et de la balance âgée d'achat</span>
                </div>
                <div>
                    <?= $this->Html->link('➕ Nouveau Fournisseur', ['action' => 'add'], ['class' => 'button', 'style' => 'margin:0;']) ?>
                </div>
            </div>

            <div class="summary-bar">
                <div class="summary-item" style="border-left: 3px solid #3b82f6;">
                    <div class="summary-label">Cumul Historique Achats</div>
                    <div class="summary-value"><?= $this->Number->format($totals->total_achats ?? 0) ?> F CFA</div>
                </div>
                <div class="summary-item" style="border-left: 3px solid #ef4444;">
                    <div class="summary-label">Dette Totale Engagée</div>
                    <div class="summary-value" style="color: #b91c1c;"><?= $this->Number->format($totals->total_dettes ?? 0) ?> F CFA</div>
                </div>
                <div class="summary-item" style="border-left: 3px solid #10b981;">
                    <div class="summary-label">Total Fournisseurs</div>
                    <div class="summary-value"><?= count($suppliers) ?> Sociétés</div>
                </div>
            </div>

            <?php if ($suppliers->isEmpty()): ?>
                <div style="text-align: center; padding: 40px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; font-style: italic; color: #64748b;">
                    🤝 Aucun partenaire commercial ou fournisseur enregistré pour le moment.
                </div>
            <?php else: ?>
                <div style="overflow-x: auto; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 8px;">
                    <table class="supplier-table">
                        <thead>
                            <tr>
                                <th>Raison Sociale / Identité</th>
                                <th>Contact & Coordonnées</th>
                                <th>Statut</th>
                                <th style="text-align: right;">Volume d'Achats</th>
                                <th style="text-align: right;">Dette (Dû)</th>
                                <th style="text-align: right; width: 130px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($suppliers as $supplier): ?>
                                <tr>
                                    <td>
                                        <strong style="color: #0f172a; font-size: 0.95rem;"><?= h($supplier->name) ?></strong>
                                        <?php if ($supplier->trade_name): ?>
                                            <div class="text-muted" style="font-style: italic;">(<?= h($supplier->trade_name) ?>)</div>
                                        <?php endif; ?>
                                        <div class="text-muted" style="margin-top: 2px;">
                                            NUI: <code><?= h($supplier->nui ?? 'Non spécifié') ?></code>
                                        </div>
                                    </td>

                                    <td>
                                        <span style="font-weight: 500;"><?= h($supplier->contact_name ?? 'Aucun contact indiqué') ?></span>
                                        <div class="text-muted"><?= h($supplier->phone) ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;"><?= h($supplier->email) ?></div>
                                    </td>

                                    <td>
                                        <span class="badge-status status-<?= h($supplier->status) ?>">
                                            <?= h($supplier->status) ?>
                                        </span>
                                    </td>

                                    <td style="text-align: right; font-weight: 600; color: #1e3a8a;">
                                        <?= $this->Number->format($supplier->total_purchases) ?> F
                                    </td>

                                    <td style="text-align: right; font-weight: 700; color: <?= $supplier->amount_due > 0 ? '#dc2626' : '#16a34a' ?>;">
                                        <?= $this->Number->format($supplier->amount_due) ?> F
                                    </td>

                                    <td style="text-align: right;" class="action-links">
                                        <?= $this->Html->link('👁️ Fiche', ['action' => 'view', $supplier->uuid]) ?>
                                        <?= $this->Html->link('✏️ Modifier', ['action' => 'edit', $supplier->uuid]) ?>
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