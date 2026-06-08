<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Till $till
 * @var array $availableUsers
 * @var array $destinationTills
 * @var array $recentTransfers
 * @var array $recentPayments
 * @var array $recentExpenses
 * @var array $chartData
 */
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    
    <div class="column column-80 main-content-wrapper">
        <div class="tills view content">
            
            <div class="dashboard-header-banner">
                <div class="header-main">
                    <h1>
                        <i class="fas fa-cash-register"></i> <?= h($till->name) ?>
                        <?php if ($till->is_main): ?>
                            <span class="badge-main-till"><i class="fas fa-star"></i> Principale</span>
                        <?php endif; ?>
                    </h1>
                    <p>Code : <code><?= h($till->code) ?></code> | Agence : <strong><?= h($till->agency->name) ?></strong></p>
                </div>
                <div class="header-badge-status">
                    <span class="badge-open-banner">Espace Caissier</span>
                </div>
            </div>

            <div class="kpi-grid-container">
                <div class="kpi-card-till">
                    <small>SOLDE ACTUEL EN CAISSE</small>
                    <div class="value-till amount"><?= $this->Number->format($till->net_balance) ?> <small>FCFA</small></div>
                </div>
                <div class="kpi-card-till">
                    <small>STATUT TECHNIQUE</small>
                    <div class="value-till">
                        <?= $till->status ? '<span style="color: #2e7d32;"><i class="fas fa-check-circle"></i> Actif</span>' : '<span class="text-danger"><i class="fas fa-ban"></i> Bloqué</span>' ?>
                    </div>
                </div>
                <div class="kpi-card-till">
                    <small>SESSION DE TRAVAIL</small>
                    <div class="value-till">
                        <?= $till->is_open ? '<span class="badge-open">OUVERTE</span>' : '<span class="badge-closed">FERMÉE</span>' ?>
                    </div>
                </div>
            </div>

            <div class="main-dashboard-grid">
                
                <div class="data-display-column">
                    
                    <div class="charts-flex-container">
                        <div class="chart-block line-chart-wrapper">
                            <div class="content-section">
                                <h4><i class="fas fa-chart-line" style="color: #2e7d32;"></i> <?= __('Évolution des Flux (Mois N vs N-1)') ?></h4>
                                <div class="canvas-container">
                                    <canvas id="lineFlowChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="chart-block pie-chart-wrapper">
                            <div class="content-section">
                                <h4><i class="fas fa-chart-bar" style="color: #3498db;"></i> <?= __('Volume par Mode (N vs N-1)') ?></h4>
                                <div class="canvas-container">
                                    <canvas id="paymentMethodChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="content-section">
                        <div class="section-header">
                            <h3><i class="fas fa-arrow-down" style="color:#2e7d32;"></i> <?= __('10 Derniers Encaissements Client') ?></h3>
                        </div>
                        <?php if (!empty($recentPayments)): ?>
                            <div class="desktop-only table-responsive">
                                <table class="table-compact-till">
                                    <thead>
                                        <tr><th>Date</th><th>Client</th><th>Mode</th><th class="text-right">Montant</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentPayments as $payment): ?>
                                        <tr>
                                            <td><?= h($payment->created->format('d/m/Y H:i')) ?></td>
                                            <td><?= h($payment->customer->last_name ?? 'Client Divers') ?></td>
                                            <td><span class="role-badge"><?= h($payment->payment_method->name ?? 'N/A') ?></span></td>
                                            <td class="text-right font-weight-bold" style="color:#2e7d32;"><?= $this->Number->format($payment->amount) ?> F</td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="mobile-only text-cards-stack">
                                <?php foreach ($recentPayments as $payment): ?>
                                    <div class="mobile-data-card card-income">
                                        <div class="card-row"><strong><?= h($payment->customer->last_name ?? 'Client Divers') ?></strong><span class="amount-green">+ <?= $this->Number->format($payment->amount) ?> F</span></div>
                                        <div class="card-row-sub"><span><?= h($payment->created->format('d/m/Y H:i')) ?></span><span class="role-badge"><?= h($payment->payment_method->name ?? 'N/A') ?></span></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted"><i class="fas fa-info-circle"></i> Aucun encaissement enregistré récemment.</p>
                        <?php endif; ?>
                    </div>

                    <div class="content-section">
                        <div class="section-header">
                            <h3><i class="fas fa-arrow-up" style="color:#e74c3c;"></i> <?= __('10 Dernières Dépenses') ?></h3>
                        </div>
                        <?php if (!empty($recentExpenses)): ?>
                            <div class="desktop-only table-responsive">
                                <table class="table-compact-till">
                                    <thead>
                                        <tr><th>Date</th><th>Motif / Raison</th><th>Bénéficiaire</th><th class="text-right">Montant</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentExpenses as $expense): ?>
                                        <tr>
                                            <td><?= h($expense->created->format('d/m/Y H:i')) ?></td>
                                            <td><?= h($expense->reason ?? 'Non spécifié') ?></td>
                                            <td><?= h($expense->beneficiary ?? '-') ?></td>
                                            <td class="text-right font-weight-bold" style="color:#e74c3c;"><?= $this->Number->format($expense->amount) ?> F</td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mobile-only text-cards-stack">
                                <?php foreach ($recentExpenses as $expense): ?>
                                    <div class="mobile-data-card card-expense">
                                        <div class="card-row"><strong><?= h($expense->reason ?? 'Non spécifié') ?></strong><span class="amount-red">- <?= $this->Number->format($expense->amount) ?> F</span></div>
                                        <div class="card-row-sub"><span><?= h($expense->created->format('d/m/Y H:i')) ?></span><span>Bénéf: <?= h($expense->beneficiary ?? '-') ?></span></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted"><i class="fas fa-info-circle"></i> Aucune dépense enregistrée récemment.</p>
                        <?php endif; ?>
                    </div>

                    <div class="content-section">
                        <div class="section-header transfer-header">
                            <h3><i class="fas fa-exchange-alt"></i> <?= __('10 Derniers Transferts Inter-caisses') ?></h3>
                            <button type="button" class="button button-small button-outline btn-transfer-action" onclick="openTransferModal()">
                                <i class="fas fa-paper-plane"></i> Transférer
                            </button>
                        </div>
                        <?php if (!empty($recentTransfers)): ?>
                            <div class="desktop-only table-responsive">
                                <table class="table-compact-till">
                                    <thead>
                                        <tr><th>Date</th><th>Flux</th><th class="text-right">Montant</th><th class="text-center">Statut</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentTransfers as $transfer): ?>
                                        <tr>
                                            <td><?= h($transfer->created->format('d/m/Y H:i')) ?></td>
                                            <td>
                                                <?php if ($transfer->source_till_id == $till->id): ?>
                                                    <span class="badge-closed" style="padding: 2px 8px; white-space: nowrap;"><i class="fas fa-arrow-up"></i> Vers: <?= h($transfer->destination_till->name ?? 'Autre') ?></span>
                                                <?php else: ?>
                                                    <span class="badge-open" style="padding: 2px 8px; white-space: nowrap;"><i class="fas fa-arrow-down"></i> De: <?= h($transfer->source_till->name ?? 'Autre') ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-right font-weight-bold"><?= $this->Number->format($transfer->amount) ?> F</td>
                                            <td class="text-center" style="white-space: nowrap;">
                                                <?php if($transfer->status === 'completed'): ?>
                                                    <span class="dot-open">● Validé</span>
                                                <?php elseif($transfer->status === 'rejected'): ?>
                                                    <span class="text-danger">● Rejeté</span>
                                                <?php else: ?>
                                                    <span class="dot-closed">● En attente</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mobile-only text-cards-stack">
                                <?php foreach ($recentTransfers as $transfer): ?>
                                    <div class="mobile-data-card">
                                        <div class="card-row">
                                            <span>
                                                <?php if ($transfer->source_till_id == $till->id): ?>
                                                    <i class="fas fa-arrow-up text-danger"></i> Vers: <?= h($transfer->destination_till->name ?? 'Autre') ?>
                                                <?php else: ?>
                                                    <i class="fas fa-arrow-down text-success"></i> De: <?= h($transfer->source_till->name ?? 'Autre') ?>
                                                <?php endif; ?>
                                            </span>
                                            <strong><?= $this->Number->format($transfer->amount) ?> F</strong>
                                        </div>
                                        <div class="card-row-sub">
                                            <span><?= h($transfer->created->format('d/m/Y H:i')) ?></span>
                                            <span><?= $transfer->status === 'completed' ? 'Validé' : ($transfer->status === 'rejected' ? 'Rejeté' : 'En attente') ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted"><i class="fas fa-info-circle"></i> Aucun transfert enregistré.</p>
                        <?php endif; ?>
                    </div>

                    <div class="content-section">
                        <div class="section-header">
                            <h3><i class="fas fa-history"></i> <?= __('Historique des 10 dernières sessions') ?></h3>
                        </div>
                        <?php if (!empty($till->sessions)): ?>
                            <div class="table-responsive">
                                <table class="table-compact-till">
                                    <thead>
                                        <tr>
                                            <th>Ouverture</th>
                                            <th>Solde theorique</th>
                                            <th class="text-center" style="min-width:140px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($till->sessions as $session): ?>
                                        <tr>
                                            <td><?= h($session->created->format('d/m/Y H:i')) ?></td>
                                            <td class="font-weight-bold"><?= $session->closing_balance ? $this->Number->format($session->expected_balance) . ' F' : '<i>En cours...</i>' ?></td>
                                            <td>
                                                <div class="session-action-btns-flex">
                                                    <?= $this->Html->link('<i class="fas fa-eye"></i>', ['controller' => 'Sessions', 'action' => 'view', $session->id], ['escape' => false, 'class' => 'btn-action-till btn-details', 'title' => 'Détails']) ?>
                                                    <?php if (!$session->is_opened): ?>
                                                        <?= $this->Form->postLink('<i class="fas fa-unlock"></i>', ['controller' => 'Sessions', 'action' => 'unlock', $session->uuid], ['escape' => false, 'class' => 'btn-action-till btn-block-session', 'confirm' => __('Débloquer cette session ?')]) ?>
                                                    	<?= $this->Html->link('<i class="fas fa-print"></i>', ['controller' => 'Sessions', 'action' => 'report', $session->uuid], ['escape' => false, 'class' => 'btn-action-till btn-print', 'title' => 'Imprimer']) ?>
                                                    <?php else: ?>
                                                        <?= $this->Form->postLink('<i class="fas fa-lock"></i>', ['controller' => 'Sessions', 'action' => 'lock', $session->uuid], ['escape' => false, 'class' => 'btn-action-till btn-block-session', 'confirm' => __('Bloquer temporairement cette session ?')]) ?>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted"><i class="fas fa-info-circle"></i> Aucune session enregistrée.</p>
                        <?php endif; ?>
                    </div>

                </div>

                <div class="side-panel-column">
                    <div class="content-section side-panel-till">
                        <h4><i class="fas fa-bolt"></i> États & Actions Rapides</h4>
                        <?php if ($till->status): ?>
                            <?php if (!$till->is_open): ?>
                                <?= $this->Html->link(__('<i class="fas fa-door-open"></i> Ouvrir la caisse'), ['controller' => 'Sessions', 'action' => 'open'], ['escape' => false, 'class' => 'button till-btn-success full-width-btn']) ?>
                            <?php else: ?>
                                <?= $this->Html->link(__('<i class="fas fa-door-closed"></i> Clôturer la caisse'), ['controller' => 'Sessions', 'action' => 'close', '?' => ['till_uuid' => $till->uuid]], ['escape' => false, 'class' => 'button till-btn-danger full-width-btn']) ?>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="text-danger-box"><i class="fas fa-lock"></i> Caisse bloquée administrativement.</div>
                        <?php endif; ?>
                    </div>

                    <div class="content-section">
                        <h3><i class="fas fa-users-cog"></i> <?= __('Équipe de la Caisse') ?></h3>
                        <ul class="team-list">
                            <?php foreach ($till->users as $assignedUser): ?>
                                <li><strong><?= h($assignedUser->first_name . ' ' . $assignedUser->last_name) ?></strong> <small class="role-badge"><?= h($assignedUser->role) ?></small></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="content-section">
                        <h4><i class="fas fa-sticky-note"></i> Description & Consignes</h4>
                        <p class="text-description"><?= !empty($till->description) ? nl2br(h($till->description)) : __('Aucune consigne rédigée.') ?></p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<div id="transferFundsModal" class="custom-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4><i class="fas fa-paper-plane"></i> Initier un Transfert de Fonds</h4>
            <span class="close-modal-btn" onclick="closeTransferModal()">&times;</span>
        </div>
        <?= $this->Form->create(null, ['url' => ['action' => 'createTransfer', $till->uuid]]) ?>
        <div class="modal-body">
            <?= $this->Form->control('destination_till_id', ['type' => 'select', 'options' => $destinationTills, 'label' => 'Caisse de destination *', 'empty' => '-- Choisir --', 'required' => true]) ?>
            <?= $this->Form->control('amount', ['type' => 'number', 'label' => 'Montant (FCFA) *', 'min' => 1, 'required' => true]) ?>
            <?= $this->Form->control('reference', ['type' => 'text', 'label' => 'Référence (Optionnel)', 'placeholder' => 'Ex: TXN-TRANSFERT']) ?>
            <?= $this->Form->control('note', ['type' => 'textarea', 'label' => 'Commentaires', 'rows' => 2]) ?>
        </div>
        <div class="modal-footer">
            <button type="button" class="button button-clear" onclick="closeTransferModal()">Annuler</button>
            <?= $this->Form->button('Envoyer', ['class' => 'button']) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>

<script>
function openTransferModal() { document.getElementById('transferFundsModal').style.display = 'block'; }
function closeTransferModal() { document.getElementById('transferFundsModal').style.display = 'none'; }

const chartLabelsDays = <?= json_encode($chartData['days']) ?>;

// 1. Graphique d'Évolution Comparée (Lignes)
new Chart(document.getElementById('lineFlowChart'), {
    type: 'line',
    data: {
        labels: chartLabelsDays,
        datasets: [
            {
                label: 'Encaissements (Mois N)',
                data: <?= json_encode($chartData['current_month_income']) ?>,
                borderColor: '#2e7d32',
                backgroundColor: 'transparent',
                borderWidth: 2.5,
                tension: 0.15
            },
            {
                label: 'Encaissements (Mois N-1)',
                data: <?= json_encode($chartData['last_month_income']) ?>,
                borderColor: '#a5d6a7',
                borderDash: [5, 5],
                backgroundColor: 'transparent',
                borderWidth: 1.5,
                tension: 0.15
            },
            {
                label: 'Dépenses (Mois N)',
                data: <?= json_encode($chartData['current_month_expense']) ?>,
                borderColor: '#c62828',
                backgroundColor: 'transparent',
                borderWidth: 2.5,
                tension: 0.15
            },
            {
                label: 'Dépenses (Mois N-1)',
                data: <?= json_encode($chartData['last_month_expense']) ?>,
                borderColor: '#ef9a9a',
                borderDash: [5, 5],
                backgroundColor: 'transparent',
                borderWidth: 1.5,
                tension: 0.15
            }
        ]
    },
    options: { 
        responsive: true, 
        maintainAspectRatio: false,
        plugins: { legend: { labels: { boxWidth: 12, font: { size: 11 } } } }
    }
});

// 2. Graphique des Modes de Paiement Comparés (Barres Groupées)
new Chart(document.getElementById('paymentMethodChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($chartData['methods_labels']) ?>,
        datasets: [
            {
                label: 'Mois N',
                data: <?= json_encode($chartData['methods_values_n']) ?>,
                backgroundColor: '#3498db',
                borderWidth: 1
            },
            {
                label: 'Mois N-1',
                data: <?= json_encode($chartData['methods_values_n1']) ?>,
                backgroundColor: '#bdc3c7',
                borderWidth: 1
            }
        ]
    },
    options: { 
        responsive: true, 
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<style>
    /* CSS UNIFIÉ ET ADAPTATIF SECURISE */
    .layout-container { display: flex; flex-wrap: wrap; margin: 0; padding: 0; }
    .main-content-wrapper { width: 100%; padding: 15px; box-sizing: border-box; }
    .content-section { background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.02); display: flex; flex-direction: column; gap: 15px; }
    .content-section h4 { margin-top: 0; font-size: 1.1rem; font-weight: 600; color: #2c3e50; }

    .dashboard-header-banner { background: #2c3e50; color: white; padding: 20px; border-radius: 8px; display: flex; flex-direction: column; gap: 15px; }
    .dashboard-header-banner h1 { color: white; margin: 0; font-size: 1.5rem; display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
    .dashboard-header-banner p { margin: 0; font-size: 0.9rem; opacity: 0.9; }

    .kpi-grid-container { display: grid; grid-template-columns: 1fr; gap: 15px; margin: 20px 0; }
    .kpi-card-till { background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
    .kpi-card-till small { font-weight: 700; color: #718096; letter-spacing: 0.5px; font-size: 0.75rem; }
    .value-till { font-size: 1.4rem; font-weight: bold; margin-top: 8px; color: #2d3748; }
    .value-till.amount { color: #2e7d32; }

    .main-dashboard-grid { display: grid; grid-template-columns: 1fr; gap: 20px; }
    .data-display-column, .side-panel-column { display: flex; flex-direction: column; gap: 20px; }
    .charts-flex-container { display: flex; flex-direction: column; gap: 20px; }
    .canvas-container { height: 260px; position: relative; width: 100%; }

    /* STRUCTURES DES TABLEAUX */
    .table-responsive { width: 100%; overflow-x: auto; border: 1px solid #edf2f7; border-radius: 6px; }
    .table-compact-till { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
    .table-compact-till th, .table-compact-till td { padding: 12px; border-bottom: 1px solid #edf2f7; }
    .table-compact-till th { background: #f7fafc; color: #4a5568; font-weight: 600; text-align: left; }

    /* CARTES MOBILE STACK */
    .text-cards-stack { display: flex; flex-direction: column; gap: 10px; }
    .mobile-data-card { background: #fff; border: 1px solid #edf2f7; padding: 12px; border-radius: 6px; display: flex; flex-direction: column; gap: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.01); }
    .mobile-data-card.card-income { border-left: 4px solid #2e7d32; }
    .mobile-data-card.card-expense { border-left: 4px solid #e74c3c; }
    .card-row { display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; }
    .card-row-sub { display: flex; justify-content: space-between; align-items: center; font-size: 0.75rem; color: #718096; }
    .amount-green { color: #2e7d32; font-weight: bold; }
    .amount-red { color: #e74c3c; font-weight: bold; }

    /* UTILS & BADGES */
    .badge-open { background: #e8f5e9; color: #2e7d32; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
    .badge-closed { background: #ffebee; color: #c62828; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
    .role-badge { background: #e1f5fe; color: #0288d1; padding: 2px 6px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase; }
    .session-action-btns-flex { display: flex; gap: 6px; }
    .btn-action-till { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 6px; color: white !important; font-size: 0.85rem; }
    .btn-details { background: #34495e; } .btn-print { background: #3498db; } .btn-block-session { background: #e67e22; }

    /* MODALE FUND TRANSFER */
    .custom-modal { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); overflow-y: auto; }
    .modal-content { background: #fff; margin: 15% auto; width: 90%; max-width: 480px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); overflow: hidden; }
    .modal-header { padding: 15px 20px; background: #2c3e50; color: white; display: flex; justify-content: space-between; align-items: center; }
    .modal-header h4 { margin: 0; color: white; font-size: 1rem; }
    .close-modal-btn { color: white; font-size: 24px; cursor: pointer; opacity: 0.8; }
    .modal-body { padding: 20px; }
    .modal-footer { padding: 15px 20px; border-top: 1px solid #edf2f7; display: flex; justify-content: space-between; }
    .full-width-btn { display: block; width: 100%; text-align: center; }

    /* ==========================================
       GESTION ET AFFICHAGE RESPONSIVE STRICT
       ========================================== */

    /* 1. COMPORTEMENT PAR DÉFAUT (MOBILE) */
    .desktop-only {
        display: none !important;
    }
    .mobile-only {
        display: block !important;
    }

    /* 2. ÉCRANS MOYENS (TABLETTES) */
    @media (min-width: 600px) {
        .kpi-grid-container { grid-template-columns: repeat(3, 1fr); }
    }

    /* 3. GRANDS ÉCRANS (PC & LAPTOPS >= 769px) */
    @media screen and (min-width: 769px) {
        /* Masquage forcé du bloc mobile */
        .mobile-only {
            display: none !important;
        }
        /* Restauration propre des éléments de bureau */
        .desktop-only {
            display: block !important;
        }
        table.desktop-only {
            display: table !important;
        }

        /* Organisation structurelle en grilles avancées */
        .charts-flex-container { flex-direction: row; }
        .chart-block { flex: 1; min-width: 0; }
        .main-dashboard-grid { grid-template-columns: 65% 35%; align-items: start; }
    }
</style>