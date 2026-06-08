<?php /** @var \App\View\AppView $this */ ?>

<style>
    .supplier-dashboard { max-width: 1100px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    
    /* Grille KPI */
    .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 30px; }
    .kpi-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
    .kpi-title { font-size: 0.8rem; text-transform: uppercase; color: #64748b; font-weight: 600; letter-spacing: 0.5px; }
    .kpi-value { font-size: 1.6rem; font-weight: 700; color: #0f172a; margin-top: 5px; }
    
    /* Layout Blocs de Performance */
    .perf-grid { display: grid; grid-template-columns: 1fr; gap: 20px; }
    @media (min-width: 768px) { .perf-grid { grid-template-columns: 1fr 1fr; } }
    
    .perf-block { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; }
    .block-title { font-size: 1rem; font-weight: 700; color: #0f172a; margin-bottom: 15px; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px; }
    
    .perf-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    .perf-table th { color: #64748b; text-align: left; padding: 8px; font-weight: 600; background: #f8fafc; }
    .perf-table td { padding: 10px 8px; border-bottom: 1px solid #f1f5f9; color: #334155; }
    .perf-table tr:last-child td { border-bottom: none; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="supplier-dashboard">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div>
                    <h2 style="margin:0; font-weight: 700;">📊 Performance & Approvisionnements</h2>
                    <span style="color:#64748b; font-size:0.9rem;">Vue stratégique sur la supply chain extérieure</span>
                </div>
                <div style="display:flex; gap: 10px;">
                    <?= $this->Html->link('🏬 Fournisseurs', ['action' => 'index'], ['class' => 'button button-outline', 'style' => 'margin:0;']) ?>
                    <?= $this->Html->link('🛒 Acheter / Commander', ['controller' => 'SupplyOrders', 'action' => 'add'], ['class' => 'button', 'style' => 'margin:0;']) ?>
                </div>
            </div>

            <div class="kpi-grid">
                <div class="kpi-card" style="border-left: 4px solid #3b82f6;">
                    <div class="kpi-title">🛒 Volume d'Achats Global</div>
                    <div class="kpi-value"><?= $this->Number->format($statsFinancieres->total_achats ?? 0) ?> <span style="font-size:0.9rem;">F</span></div>
                </div>

                <div class="kpi-card" style="border-left: 4px solid #ef4444;">
                    <div class="kpi-title">💸 Encours Dette Fournisseur</div>
                    <div class="kpi-value" style="color:#b91c1c;"><?= $this->Number->format($statsFinancieres->total_dettes ?? 0) ?> <span style="font-size:0.9rem;">F</span></div>
                </div>

                <div class="kpi-card" style="border-left: 4px solid #10b981;">
                    <div class="kpi-title">🤝 Catalogue Fournisseurs</div>
                    <div class="kpi-value"><?= $this->Number->format($statsFinancieres->nombre_fournisseurs ?? 0) ?> <span style="font-size:0.9rem;">Actifs</span></div>
                </div>

                <div class="kpi-card" style="border-left: 4px solid #f59e0b;">
                    <div class="kpi-title">📦 Commandes En Attente</div>
                    <div class="kpi-value" style="color: #d97706;">
                        <?= $this->Number->format($statsCommandes->en_attente ?? 0) ?> 
                        <span style="font-size:0.8rem; font-weight: normal; color:#64748b;">/ <?= $this->Number->format($statsCommandes->total_commandes ?? 0) ?> au total</span>
                    </div>
                </div>
            </div>

            <div class="perf-grid">
                
                <div class="perf-block">
                    <div class="block-title">🏆 Top 5 Fournisseurs (Partenaires Majeurs)</div>
                    <?php if ($topSuppliers->isEmpty()): ?>
                        <p style="font-style:italic; color:#64748b; text-align:center; padding: 20px 0;">Aucun achat enregistré.</p>
                    <?php else: ?>
                        <table class="perf-table">
                            <thead>
                                <tr>
                                    <th>Nom / Raison Sociale</th>
                                    <th style="text-align: right;">Cumul Achats</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topSuppliers as $supplier): ?>
                                    <tr>
                                        <td>
                                            <strong><?= h($supplier->name) ?></strong><br>
                                            <span style="font-size: 0.75rem; color:#64748b;"><?= h($supplier->contact_name ?? 'Pas de contact') ?></span>
                                        </td>
                                        <td style="text-align: right; font-weight: 600; color: #1e3a8a;">
                                            <?= $this->Number->format($supplier->total_purchases) ?> F
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <div class="perf-block">
                    <div class="block-title">⚠️ Risques Trésorerie : Plus Grosses Dettes</div>
                    <?php if ($topDettes->isEmpty()): ?>
                        <p style="font-style:italic; color:#16a34a; text-align:center; padding: 20px 0;">✅ Félicitations, vous n'avez aucune dette fournisseur !</p>
                    <?php else: ?>
                        <table class="perf-table">
                            <thead>
                                <tr>
                                    <th>Fournisseur</th>
                                    <th style="text-align: right;">Reste à Payer</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topDettes as $supplier): ?>
                                    <tr>
                                        <td>
                                            <strong style="color: #b91c1c;"><?= h($supplier->name) ?></strong><br>
                                            <span style="font-size: 0.75rem; color:#64748b;">NUI: <?= h($supplier->nui ?? 'Non spécifié') ?></span>
                                        </td>
                                        <td style="text-align: right; font-weight: 700; color: #dc2626;">
                                            <?= $this->Number->format($supplier->amount_due) ?> F
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <div class="perf-block" style="grid-column: 1 / -1;">
                    <div class="block-title">📈 Efficacité Générale des Flux d'Approvisionnement</div>
                    <div style="display: flex; gap: 20px; justify-content: space-around; background: #f8fafc; padding: 15px; border-radius: 6px; text-align: center;">
                        <div>
                            <span style="display:block; font-size: 1.5rem; font-weight: bold; color: #16a34a;"><?= $this->Number->format($statsCommandes->recues ?? 0) ?></span>
                            <span style="font-size: 0.8rem; color:#64748b; text-transform: uppercase;">Livrées & Stockées</span>
                        </div>
                        <div style="border-left: 1px solid #cbd5e1;"></div>
                        <div>
                            <span style="display:block; font-size: 1.5rem; font-weight: bold; color: #d97706;"><?= $this->Number->format($statsCommandes->en_attente ?? 0) ?></span>
                            <span style="font-size: 0.8rem; color:#64748b; text-transform: uppercase;">En cours de Route</span>
                        </div>
                        <div style="border-left: 1px solid #cbd5e1;"></div>
                        <div>
                            <span style="display:block; font-size: 1.5rem; font-weight: bold; color: #dc2626;"><?= $this->Number->format($statsCommandes->annulees ?? 0) ?></span>
                            <span style="font-size: 0.8rem; color:#64748b; text-transform: uppercase;">Rejetées / Annulées</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>