<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Till|null $selectedTill
 * @var iterable<\App\Model\Entity\Till> $tillsData
 * @var \App\Model\Entity\Session|null $currentSession
 * @var iterable<\App\Model\Entity\Session> $recentClosures
 * @var bool $isConsolidatedView
 * @var array $agencies
 * @var array $tillsList
 * @var string|null $agencyFilter
 * @var string|null $tillFilter
 * @var string $currentUserRole
 */
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="row" style="margin: 0; font-family: 'Segoe UI', system-ui, sans-serif;">
    <?= $this->element('sidebar') ?>
    
    <div class="column column-80" style="padding: 25px; background: #f8fafc; min-height: 100vh;">
        <div class="tills dashboard content" style="max-width: 1300px; margin: 0 auto;">

            <?php if (in_array($currentUserRole, ['owner', 'admin', 'manager', 'auditor'])): ?>
                <div style="background: white; padding: 15px 20px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                    <span style="font-size: 0.75rem; text-transform: uppercase; color: #64748b; font-weight: bold; letter-spacing: 0.05em;"><i class="fas fa-filter"></i> Entonnoir Multi-Niveaux</span>
                    <?= $this->Form->create(null, ['type' => 'get', 'style' => 'display: flex; gap: 15px; align-items: flex-end; margin: 8px 0 0 0;']) ?>
                        <div style="flex: 1;">
                            <?= $this->Form->control('agency_id', [
                                'type' => 'select', 'options' => $agencies, 'empty' => 'Toutes les agences',
                                'label' => false, 'value' => $agencyFilter, 'id' => 'agency-select',
                                'style' => 'margin:0; width:100%; height:38px; border-radius:6px; border:1px solid #cbd5e1;'
                            ]) ?>
                        </div>
                        <div style="flex: 1;">
                            <?= $this->Form->control('till_id', [
                                'type' => 'select', 'options' => $tillsList, 
                                'empty' => empty($agencyFilter) ? 'Choisir d\'abord une agence' : 'Toutes les caisses de cette agence',
                                'label' => false, 'value' => $tillFilter, 'id' => 'till-select',
                                'disabled' => empty($agencyFilter), 'style' => 'margin:0; width:100%; height:38px; border-radius:6px; border:1px solid #cbd5e1;'
                            ]) ?>
                        </div>
                        <div>
                            <?= $this->Form->button('<i class="fas fa-sync-alt"></i> Filtrer', ['type' => 'submit', 'class' => 'button', 'escapeTitle' => false, 'style' => 'margin:0; height:38px; background:#334155; border-color:#334155;']) ?>
                            <?php if ($selectedTill || !empty($agencyFilter)): ?>
                                <?= $this->Html->link('Réinitialiser', ['action' => 'dashboard'], ['class' => 'button button-clear', 'style' => 'margin:0 0 0 10px; height:38px; color:#64748b;']) ?>
                            <?php endif; ?>
                        </div>
                    <?= $this->Form->end() ?>
                </div>
            <?php endif; ?>

            <?php if ($isConsolidatedView): ?>
                
                <div style="background: #0f172a; color: white; padding: 20px; border-radius: 8px; margin-bottom: 25px;">
                    <h2 style="color: white; margin: 0; font-weight: 700;"><i class="fas fa-chart-line"></i> Rapport Financier Consolidé</h2>
                    <p style="margin: 4px 0 0 0; opacity: 0.8; font-size: 0.85rem;">Analyse cumulée de <strong><?= count($tillsData) ?></strong> caisse(s).</p>
                </div>

                <?php 
                $gBalance = 0; $gIncomes = 0; $gExpenses = 0;
                foreach ($tillsData as $t) { $gBalance += $t->net_balance; $gIncomes += $t->total_incomes; $gExpenses += $t->total_expenses; }
                ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 25px;">
                    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; border-left: 4px solid #0f172a;">
                        <span style="font-size:0.75rem; font-weight:600; color:#64748b; text-transform:uppercase;">Trésorerie Globale</span>
                        <h3 style="margin:8px 0 0 0; font-weight:800; color:#0f172a;"><?= $this->Number->format($gBalance) ?> F</h3>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; border-left: 4px solid #10b981;">
                        <span style="font-size:0.75rem; font-weight:600; color:#64748b; text-transform:uppercase;">CA Cumulé</span>
                        <h3 style="margin:8px 0 0 0; font-weight:800; color:#10b981;"><?= $this->Number->format($gIncomes) ?> F</h3>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; border-left: 4px solid #ef4444;">
                        <span style="font-size:0.75rem; font-weight:600; color:#64748b; text-transform:uppercase;">Dépenses Cumulées</span>
                        <h3 style="margin:8px 0 0 0; font-weight:800; color:#ef4444;"><?= $this->Number->format($gExpenses) ?> F</h3>
                    </div>
                </div>

                <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
                        <thead>
                            <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0;">
                                <th style="padding:10px; text-align:left;">Désignation</th>
                                <th style="padding:10px; text-align:center;">Statut</th>
                                <th style="padding:10px; text-align:right;">Chiffre d'Affaires</th>
                                <th style="padding:10px; text-align:right;">Dépenses</th>
                                <th style="padding:10px; text-align:right;">Solde Net</th>
                                <th style="padding:10px; text-align:center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tillsData as $t): ?>
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td style="padding:10px;"><strong><?= h($t->name) ?></strong> <br><small style="color:#64748b;"><?= h($t->code) ?></small></td>
                                    <td style="padding:10px; text-align:center;">
                                        <span style="padding:2px 8px; border-radius:12px; font-size:0.75rem; font-weight:bold; <?= $t->is_open ? 'background:#e6f4ea; color:#137333;' : 'background:#fce8e6; color:#c5221f;' ?>">
                                            <?= $t->is_open ? 'Ouverte' : 'Clôturée' ?>
                                        </span>
                                    </td>
                                    <td style="padding:10px; text-align:right; color:#137333; font-weight:600;"><?= $this->Number->format($t->total_incomes) ?> F</td>
                                    <td style="padding:10px; text-align:right; color:#c5221f; font-weight:600;"><?= $this->Number->format($t->total_expenses) ?> F</td>
                                    <td style="padding:10px; text-align:right; font-weight:700;"><?= $this->Number->format($t->net_balance) ?> F</td>
                                    <td style="padding:10px; text-align:center;">
                                        <?= $this->Html->link('Visualiser', ['action' => 'dashboard', $t->uuid], ['class' => 'button button-outline', 'style' => 'padding: 2px 8px; font-size:0.75rem; margin:0; height:auto; line-height:2;']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #cbd5e1; display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                    <div>
                        <span style="font-size: 0.72rem; text-transform: uppercase; color: #64748b; font-weight: bold; letter-spacing: 0.05em;">
                            Type : Caisse <?= h($selectedTill->type) ?> <?= $selectedTill->is_main ? '• [PRINCIPALE]' : '' ?>
                        </span>
                        <h2 style="margin: 4px 0; color: #1e293b; font-weight: 800;"><?= h($selectedTill->name) ?> <span style="font-size: 1rem; color: #64748b; font-weight: 400;">(ID: <?= h($selectedTill->code) ?>)</span></h2>
                        <p style="margin: 0; font-size: 0.85rem; color: #475569;">
                            <?php if ($selectedTill->is_open && $currentSession): ?>
                                <i class="fas fa-user" style="color: #10b981;"></i> Session active : <strong><?= h($currentSession->user->first_name . ' ' . $currentSession->user->last_name) ?></strong> • Début : <?= $this->Time->format($currentSession->created, 'dd/MM à HH:mm') ?>
                            <?php else: ?>
                                <i class="fas fa-lock" style="color: #ef4444;"></i> Aucun opérateur assigné. Tiroir-caisse consigné physiquement.
                            <?php endif; ?>
                        </p>
                    </div>
                    <div>
                        <?php if ($selectedTill->is_open): ?>
                            <span style="background: #e6f4ea; color: #137333; padding: 8px 18px; border-radius: 20px; font-weight: 800; font-size: 0.8rem; border: 1px solid #b7e1cd;">CAISSE OUVERTE</span>
                        <?php else: ?>
                            <span style="background: #fce8e6; color: #c5221f; padding: 8px 18px; border-radius: 20px; font-weight: 800; font-size: 0.8rem; border: 1px solid #f4c7c3;">CAISSE CLÔTURÉE</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="margin-bottom: 25px; display: flex; gap: 10px; flex-wrap: wrap;">
                    <?php if ($selectedTill->is_open): ?>
                        <?= $this->Html->link('<i class="fas fa-shopping-basket"></i> Encaisser une vente', ['controller' => 'Payments', 'action' => 'add', '?' => ['till_id' => $selectedTill->id]], ['escape' => false, 'class' => 'button', 'style' => 'background:#10b981; border-color:#10b981; margin:0; font-size:0.8rem; height:36px; line-height:36px; padding:0 12px;']) ?>
                        <?= $this->Html->link('<i class="fas fa-receipt"></i> Déclarer une dépense', ['controller' => 'Expenses', 'action' => 'add', '?' => ['till_id' => $selectedTill->id]], ['escape' => false, 'class' => 'button', 'style' => 'background:#ef4444; border-color:#ef4444; margin:0; font-size:0.8rem; height:36px; line-height:36px; padding:0 12px;']) ?>
                        <?= $this->Html->link('<i class="fas fa-share-square"></i> Initier un transfert', ['controller' => 'TillTransfers', 'action' => 'add', '?' => ['source_id' => $selectedTill->id]], ['escape' => false, 'class' => 'button', 'style' => 'background:#f59e0b; border-color:#f59e0b; margin:0; font-size:0.8rem; height:36px; line-height:36px; padding:0 12px;']) ?>
                        <?= $this->Html->link('<i class="fas fa-power-off"></i> Clôturer la caisse', ['controller' => 'Sessions', 'action' => 'close', $selectedTill->id], ['escape' => false, 'class' => 'button', 'style' => 'background:#475569; border-color:#475569; margin:0; font-size:0.8rem; height:36px; line-height:36px; padding:0 12px;']) ?>
                    <?php else: ?>
                        <?= $this->Html->link('<i class="fas fa-play"></i> Ouvrir la session (Saisie Fond Initial)', ['controller' => 'Sessions', 'action' => 'open', $selectedTill->id], ['escape' => false, 'class' => 'button', 'style' => 'background:#2563eb; border-color:#2563eb; margin:0; font-size:0.8rem; height:36px; line-height:36px; padding:0 12px;']) ?>
                    <?php endif; ?>

                    <?php if (in_array($currentUserRole, ['owner', 'admin', 'manager', 'auditor'])): ?>
                        <?= $this->Html->link('<i class="fas fa-history"></i> Livre de Caisse', ['action' => 'cashJournal', $selectedTill->uuid], ['escape' => false, 'class' => 'button button-clear', 'style' => 'margin:0; border:1px solid #cbd5e1; background:white; color:#334155; font-size:0.8rem; height:36px; line-height:34px; padding:0 12px;']) ?>
                        <?= $this->Html->link('<i class="fas fa-tools"></i> Ajuster', ['action' => 'adjust', $selectedTill->id], ['escape' => false, 'class' => 'button button-clear', 'style' => 'margin:0; color:#475569; font-size:0.8rem;']) ?>
                    <?php endif; ?>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 20px; margin-bottom: 25px;">
                    <div style="background: #1e293b; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                        <span style="font-size:0.75rem; font-weight:600; opacity:0.7; text-transform:uppercase;">Solde Net Actuel (En Tiroir)</span>
                        <h2 style="color:white; font-size:1.8rem; font-weight:800; margin:8px 0 0 0;"><?= $this->Number->format($selectedTill->net_balance) ?> F</h2>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 8px; border:1px solid #e2e8f0;">
                        <span style="font-size:0.75rem; font-weight:600; color:#64748b; text-transform:uppercase;">Chiffre d'Affaires (Ventes)</span>
                        <h2 style="color:#10b981; font-size:1.8rem; font-weight:800; margin:8px 0 0 0;"><?= $this->Number->format($selectedTill->total_incomes) ?> F</h2>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 8px; border:1px solid #e2e8f0;">
                        <span style="font-size:0.75rem; font-weight:600; color:#64748b; text-transform:uppercase;">Total Dépenses Décaissements</span>
                        <h2 style="color:#ef4444; font-size:1.8rem; font-weight:800; margin:8px 0 0 0;"><?= $this->Number->format($selectedTill->total_expenses) ?> F</h2>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 8px; border:1px solid #e2e8f0;">
                        <span style="font-size:0.75rem; font-weight:600; color:#64748b; text-transform:uppercase;">Balance des Transferts</span>
                        <h2 style="color:#2563eb; font-size:1.8rem; font-weight:800; margin:8px 0 0 0;">
                            <?= $this->Number->format($selectedTill->total_transfers_in - $selectedTill->total_transfers_out) ?> F
                        </h2>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 450px 1fr; gap: 25px; align-items: start; margin-top:25px;">
                    
                    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <h3 style="font-size: 0.9rem; color: #0f172a; font-weight: bold; margin-top:0; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 20px;"><i class="fas fa-chart-pie"></i> Ventilation Graphique des Flux</h3>
                        
                        <div style="display: flex; flex-direction: column; gap: 30px; align-items: center;">
                            <div style="width: 220px; text-align:center;">
                                <span style="font-size:0.75rem; font-weight:700; color:#475569; display:block; margin-bottom:10px;">Structure des Entrées Courantes</span>
                                <canvas id="chartInputs"></canvas>
                            </div>
                            <div style="width: 220px; text-align:center;">
                                <span style="font-size:0.75rem; font-weight:700; color:#475569; display:block; margin-bottom:10px;">Structure des Sorties Courantes</span>
                                <canvas id="chartOutputs"></canvas>
                            </div>
                        </div>
                    </div>

                    <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <h3 style="font-size: 0.9rem; color: #0f172a; font-weight: bold; margin-top:0; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 15px;"><i class="fas fa-shield-alt"></i> Volet d'Audit & Conformité Sûreté</h3>
                        
                        <?php $disc = $selectedTill->total_discrepancies; ?>
                        <div style="display:flex; align-items:center; justify-content:space-between; padding:12px; border-radius:6px; margin-bottom:20px; font-size:0.85rem;
                            <?= $disc == 0 ? 'background:#f0fdf4; border:1px solid #bbf7d0; color:#166534;' : ($disc < 0 ? 'background:#fef2f2; border:1px solid #fca5a5; color:#991b1b;' : 'background:#fff7ed; border:1px solid #ffedd5; color:#9a3412;') ?>">
                            <div>
                                <strong style="display:block;">Thermomètre des Écarts Cumulés</strong>
                                <span><?= $disc == 0 ? 'Parfaitement conforme' : ($disc < 0 ? 'Alerte : Déficit constaté' : 'Alerte : Excédent détecté') ?></span>
                            </div>
                            <div style="font-size:1.1rem; font-weight:800;"><?= $this->Number->format($disc) ?> F</div>
                        </div>

                        <span style="display:block; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; margin-bottom:10px;">Écarts de Clôture (5 dernières sessions)</span>
                        <table style="width:100%; font-size:0.78rem; border-collapse:collapse;">
                            <thead>
                                <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                                    <th style="padding:6px; text-align:left;">Fermeture</th>
                                    <th style="padding:6px; text-align:right;">Théorique attendu</th>
                                    <th style="padding:6px; text-align:right;">Physique Déclaré</th>
                                    <th style="padding:6px; text-align:center;">Écart</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recentClosures) && count($recentClosures) > 0): ?>
                                    <?php foreach ($recentClosures as $cls): 
                                        $variance = $cls->closing_balance - $cls->expected_balance;
                                    ?>
                                    <tr style="border-bottom:1px solid #f1f5f9;">
                                        <td style="padding:8px 6px;"><?= $this->Time->format($cls->closed_at, 'dd/MM/yy HH:mm') ?></td>
                                        <td style="padding:8px 6px; text-align:right;"><?= $this->Number->format($cls->expected_balance) ?> F</td>
                                        <td style="padding:8px 6px; text-align:right; font-weight:600;"><?= $this->Number->format($cls->closing_balance) ?> F</td>
                                        <td style="padding:8px 6px; text-align:center; font-weight:700;">
                                            <?php if ($variance == 0): ?>
                                                <span style="color:#166534;">0 F</span>
                                            <?php else: ?>
                                                <span style="color:<?= $variance < 0 ? '#991b1b' : '#9a3412' ?>;"><?= $variance > 0 ? '+' : '' ?><?= $this->Number->format($variance) ?> F</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" style="text-align:center; padding:15px; color:#94a3b8;">Aucun historique archivé sur cette machine.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <script>
                    const ctxIn = document.getElementById('chartInputs').getContext('2d');
                    new Chart(ctxIn, {
                        type: 'doughnut',
                        data: {
                            labels: ['CA Ventes', 'Transferts Reçus'],
                            datasets: [{
                                data: [<?= (float)$selectedTill->total_incomes ?>, <?= (float)$selectedTill->total_transfers_in ?>],
                                backgroundColor: ['#10b981', '#3b82f6'],
                                borderWidth: 1
                            }]
                        },
                        options: { plugins: { legend: { display: false } }, cutout: '65%' }
                    });

                    const ctxOut = document.getElementById('chartOutputs').getContext('2d');
                    new Chart(ctxOut, {
                        type: 'doughnut',
                        data: {
                            labels: ['Frais Généraux', 'Transferts Émis'],
                            datasets: [{
                                data: [<?= (float)$selectedTill->total_expenses ?>, <?= (float)$selectedTill->total_transfers_out ?>],
                                backgroundColor: ['#ef4444', '#f59e0b'],
                                borderWidth: 1
                            }]
                        },
                        options: { plugins: { legend: { display: false } }, cutout: '65%' }
                    });
                </script>

            <?php endif; ?>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const agencySelect = document.getElementById('agency-select');
    const tillSelect = document.getElementById('till-select');

    if (agencySelect && tillSelect) {
        agencySelect.addEventListener('change', function() {
            const agencyId = this.value;

            if (!agencyId) {
                tillSelect.innerHTML = '<option value="">Choisir d\'abord une agence</option>';
                tillSelect.disabled = true;
                return;
            }

            const apiUrl = '<?= $this->Url->build(['action' => 'getTillsByAgency']) ?>?agency_id=' + agencyId;

            fetch(apiUrl)
                .then(response => response.json())
                .then(data => {
                    tillSelect.innerHTML = '<option value="">Toutes les caisses de cette agence</option>';
                    data.forEach(till => {
                        const option = document.createElement('option');
                        option.value = till.id;
                        option.textContent = till.name;
                        tillSelect.appendChild(option);
                    });
                    tillSelect.disabled = false;
                })
                .catch(error => console.error('Erreur d\'incrémentation asynchrone:', error));
        });
    }
});
</script>