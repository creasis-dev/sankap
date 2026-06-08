<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Till $till
 * @var array $availableUsers
 * @var array $recentTransfers
 * @var array $chartData
 */
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="row">
    <?= $this->element('sidebar') ?>
    
    <div class="column column-80">
        <div class="tills view content">
            
            <div class="breadcrumb" style="margin-bottom: 15px;">
                <?= $this->Html->link(
                    sprintf('<i class="fas fa-arrow-left"></i> Retour à l\'agence : %s', h($till->agency->name)), 
                    ['controller' => 'Agencies', 'action' => 'view', $till->agency->uuid], 
                    ['escape' => false, 'class' => 'back-link']
                ) ?>
            </div>

            <div class="dashboard-header-banner" style="background: #2c3e50; color: white; padding: 25px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                <div class="header-main">
                    <h1 style="color: white; margin: 0 0 5px 0;">
                        <i class="fas fa-cash-register"></i> <?= h($till->name) ?>
                        <?php if ($till->is_main): ?>
                            <span class="badge-main-till"><i class="fas fa-star"></i> Principale</span>
                        <?php endif; ?>
                    </h1>
                    <p style="margin: 0;">Code : <code><?= h($till->code) ?></code> | Type : <strong style="text-transform: uppercase; font-size:0.8rem;"><?= h($till->type_labeled ?? $till->type) ?></strong></p>
                </div>
                <div class="header-actions">
                    <?= $this->Html->link(__('<i class="fas fa-edit"></i> Configurer'), ['action' => 'edit', $till->uuid], ['escape' => false, 'class' => 'button button-outline', 'style' => 'color: white; border-color: white;']) ?>
                </div>
            </div>

            <div class="kpi-container" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin: 20px 0;">
                <div class="kpi-card-till">
                    <small>SOLDE ACTUEL EN CAISSE</small>
                    <div class="value-till amount"><?= $this->Number->format($till->net_balance) ?> <small>FCFA</small></div>
                </div>
                <div class="kpi-card-till">
                    <small>STATUT DE LA CAISSE</small>
                    <div class="value-till">
                        <?= $till->status ? '<span style="color: #2e7d32;"><i class="fas fa-check-circle"></i> Active</span>' : '<span class="text-danger"><i class="fas fa-ban"></i> Bloquée</span>' ?>
                    </div>
                </div>
                <div class="kpi-card-till">
                    <small>SESSION EN COURS</small>
                    <div class="value-till">
                        <?= $till->is_open ? '<span class="badge-open">OUVERTE</span>' : '<span class="badge-closed">FERMÉE</span>' ?>
                    </div>
                </div>
            </div>

            <div class="row" style="margin-bottom: 25px;">
                <div class="column column-50">
                    <div class="content-section">
                        <h4 style="margin-top: 0; color: #2c3e50;"><i class="fas fa-chart-line" style="color: #2e7d32;"></i> <?= __('Évolution des Encaissements (Entrées)') ?></h4>
                        <div style="max-height: 220px; position: relative;">
                            <canvas id="incomeChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="column column-50">
                    <div class="content-section">
                        <h4 style="margin-top: 0; color: #2c3e50;"><i class="fas fa-chart-line" style="color: #e74c3c;"></i> <?= __('Évolution des Dépenses (Sorties)') ?></h4>
                        <div style="max-height: 220px; position: relative;">
                            <canvas id="expenseChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="column column-60">
                    
                    <div class="content-section" style="margin-bottom: 20px;">
                        <div class="section-header">
                            <h3><i class="fas fa-users-cog"></i> <?= __('Personnel affecté à cette caisse') ?></h3>
                            <button type="button" class="button button-small button-outline" onclick="openAssignModal()">
                                <i class="fas fa-user-plus"></i> Affecter un agent
                            </button>
                        </div>
                        
                        <?php if (!empty($till->users)): ?>
                            <table class="table-compact-till">
                                <thead>
                                    <tr>
                                        <th>Nom complet</th>
                                        <th>Rôle</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($till->users as $assignedUser): ?>
                                    <tr>
                                        <td><strong><?= h($assignedUser->first_name . ' ' . $assignedUser->last_name) ?></strong></td>
                                        <td><span class="role-badge"><?= h($assignedUser->role) ?></span></td>
                                        <td class="text-center">
                                            <?= $this->Form->postLink(
                                                __('<i class="fas fa-user-minus"></i> Dissocier'),
                                                ['action' => 'removeUser', $till->uuid, $assignedUser->id],
                                                [
                                                    'escape' => false, 
                                                    'confirm' => __('Retirer cet utilisateur de la gestion de cette caisse ?'),
                                                    'class' => 'text-danger font-weight-bold',
                                                    'style' => 'font-size: 0.85rem;'
                                                ]
                                            ) ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-warning" style="padding: 10px 0;"><i class="fas fa-exclamation-triangle"></i> Aucun caissier n'est affecté à cette caisse. Elle est actuellement inutilisable sur le terrain.</p>
                        <?php endif; ?>
                    </div>

                    <div class="content-section" style="margin-bottom: 20px;">
                        <div class="section-header">
                            <h3><i class="fas fa-exchange-alt"></i> <?= __('10 Derniers Transferts de Fonds') ?></h3>
                        </div>
                        <?php if (!empty($recentTransfers)): ?>
                            <table class="table-compact-till">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Référence</th>
                                        <th>Type / Flux</th>
                                        <th class="text-right">Montant</th>
                                        <th class="text-center">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentTransfers as $transfer): ?>
                                    <tr>
                                        <td><?= h($transfer->created->format('d/m/Y H:i')) ?></td>
                                        <td><code><?= h($transfer->reference) ?></code></td>
                                        <td>
                                            <?php if ($transfer->source_till_id == $till->id): ?>
                                                <span class="badge-closed" style="padding: 2px 8px;"><i class="fas fa-arrow-up"></i> Envoi vers: <?= h($transfer->destination_till->name ?? 'Autre') ?></span>
                                            <?php else: ?>
                                                <span class="badge-open" style="padding: 2px 8px;"><i class="fas fa-arrow-down"></i> Reçu de: <?= h($transfer->source_till->name ?? 'Autre') ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right font-weight-bold"><?= $this->Number->format($transfer->amount) ?> F</td>
                                        <td class="text-center">
                                            <?= $transfer->status === 'completed' ? '<span class="dot-open">● Validé</span>' : '<span class="dot-closed">● En attente</span>' ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-muted"><i class="fas fa-info-circle"></i> Aucun mouvement de transfert inter-caisses enregistré récemment.</p>
                        <?php endif; ?>
                    </div>

                    <div class="content-section">
                        <div class="section-header">
                            <h3><i class="fas fa-history"></i> <?= __('Historique des 10 dernières sessions') ?></h3>
                        </div>
                        <?php if (!empty($till->sessions)): ?>
                            <table class="table-compact-till">
                                <thead>
                                    <tr>
                                        <th>Ouverture</th>
                                        <th>Clôture</th>
                                        <th class="text-right">Fond Initial</th>
                                        <th class="text-right">Solde Final</th>
                                        <th class="text-center">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($till->sessions as $session): ?>
                                    <tr>
                                        <td><?= h($session->created->format('d/m/Y H:i')) ?></td>
                                        <td><?= $session->closed_at ? h($session->closed_at->format('d/m/Y H:i')) : '<i>En cours...</i>' ?></td>
                                        <td class="text-right"><?= $this->Number->format($session->opening_balance ?? 0) ?> F</td>
                                        <td class="text-right font-weight-bold"><?= $session->closing_balance ? $this->Number->format($session->closing_balance) . ' F' : '-' ?></td>
                                        <td class="text-center">
                                            <?= $session->status == 1 ? '<span class="dot-open">● Ouverte</span>' : '<span class="dot-closed">● Clôturée</span>' ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-muted"><i class="fas fa-info-circle"></i> Aucune session enregistrée.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column column-40">
                    <div class="content-section side-panel-till">
                        <h4><i class="fas fa-bolt"></i> États de la caisse</h4>
                        
                        <?php if ($till->status): ?>
                            <?php if (!$till->is_open): ?>
                                <?= $this->Html->link(__('<i class="fas fa-door-open"></i> Ouvrir la caisse'), ['controller' => 'Sessions', 'action' => 'open', '?' => ['till_uuid' => $till->uuid]], ['escape' => false, 'class' => 'button till-btn-success']) ?>
                            <?php else: ?>
                                <?= $this->Html->link(__('<i class="fas fa-door-closed"></i> Clôturer la caisse'), ['controller' => 'Sessions', 'action' => 'close', '?' => ['till_uuid' => $till->uuid]], ['escape' => false, 'class' => 'button till-btn-danger']) ?>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="text-danger" style="font-size: 0.85rem; margin-bottom: 15px; font-weight: bold; text-align: center; background: #fdf2f2; padding: 8px; border-radius: 4px; border: 1px solid #fde2e2;">
                                <i class="fas fa-lock"></i> Caisse bloquée. Opérations impossibles.
                            </div>
                        <?php endif; ?>

                        <?php if ($till->status): ?>
                            <?= $this->Form->postLink(
                                __('<i class="fas fa-ban"></i> Désactiver la caisse'),
                                ['action' => 'toggleStatus', $till->uuid],
                                [
                                    'escape' => false,
                                    'confirm' => __('Êtes-vous sûr de vouloir désactiver et bloquer cette caisse ? Aucun caissier ne pourra y ouvrir de session.'),
                                    'class' => 'button till-btn-warning'
                                ]
                            ) ?>
                        <?php else: ?>
                            <?= $this->Form->postLink(
                                __('<i class="fas fa-check-circle"></i> Réactiver la caisse'),
                                ['action' => 'toggleStatus', $till->uuid],
                                [
                                    'escape' => false,
                                    'confirm' => __('Voulez-vous réactiver cette caisse pour la rendre à nouveau opérationnelle ?'),
                                    'class' => 'button till-btn-activate'
                                ]
                            ) ?>
                        <?php endif; ?>
                    </div>

                    <div class="content-section" style="margin-top: 20px;">
                        <h4><i class="fas fa-sticky-note"></i> Description / Notes</h4>
                        <p class="text-description">
                            <?= !empty($till->description) ? nl2br(h($till->description)) : __('Aucune consigne rédigée pour cette caisse.') ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="assignUserModal" class="custom-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4><i class="fas fa-user-plus"></i> Affecter un agent à la caisse</h4>
            <span class="close-modal-btn" onclick="closeAssignModal()">&times;</span>
        </div>
        <?= $this->Form->create(null, ['url' => ['action' => 'assignUser', $till->uuid]]) ?>
        <div class="modal-body">
            <?php if (!empty($availableUsers->toArray())): ?>
                <p style="font-size: 0.9rem; color: #666;">Sélectionnez un employé de l'agence (affichés uniquement s'ils n'ont pas encore de caisse attitrée) :</p>
                <?= $this->Form->control('user_id', [
                    'type' => 'select', 
                    'options' => $availableUsers, 
                    'label' => 'Choisir l\'agent *',
                    'required' => true
                ]) ?>
            <?php else: ?>
                <div class="text-warning" style="padding: 15px 0; text-align: center;">
                    <i class="fas fa-exclamation-circle fa-2x"></i><br><br>
                    Tout le personnel actif de cette agence possède déjà une caisse attitrée ou aucun personnel n'est disponible.
                </div>
            <?php endif; ?>
        </div>
        <div class="modal-footer">
            <button type="button" class="button button-clear" onclick="closeAssignModal()">Annuler</button>
            <?php if (!empty($availableUsers->toArray())): ?>
                <?= $this->Form->button('Confirmer l\'affectation', ['class' => 'button']) ?>
            <?php endif; ?>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>

<script>
function openAssignModal() { document.getElementById('assignUserModal').style.display = 'block'; }
function closeAssignModal() { document.getElementById('assignUserModal').style.display = 'none'; }
window.onclick = function(event) {
    let modal = document.getElementById('assignUserModal');
    if (event.target == modal) { modal.style.display = "none"; }
}

const daysLabels = <?= json_encode($chartData['days'] ?? range(1, 31)) ?>;

// Graphe des Encaissements
new Chart(document.getElementById('incomeChart'), {
    type: 'line',
    data: {
        labels: daysLabels,
        datasets: [
            {
                label: 'Mois en cours',
                data: <?= json_encode($chartData['current_month_income'] ?? []) ?>,
                borderColor: '#2e7d32',
                backgroundColor: 'rgba(46, 125, 50, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            },
            {
                label: 'Mois précédent',
                data: <?= json_encode($chartData['last_month_income'] ?? []) ?>,
                borderColor: '#a0aec0',
                borderDash: [5, 5],
                borderWidth: 1.5,
                tension: 0.3,
                fill: false
            }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } } }
});

// Graphe des Dépenses
new Chart(document.getElementById('expenseChart'), {
    type: 'line',
    data: {
        labels: daysLabels,
        datasets: [
            {
                label: 'Mois en cours',
                data: <?= json_encode($chartData['current_month_expense'] ?? []) ?>,
                borderColor: '#e74c3c',
                backgroundColor: 'rgba(231, 76, 60, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            },
            {
                label: 'Mois précédent',
                data: <?= json_encode($chartData['last_month_expense'] ?? []) ?>,
                borderColor: '#a0aec0',
                borderDash: [5, 5],
                borderWidth: 1.5,
                tension: 0.3,
                fill: false
            }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } } }
});
</script>

<style>
    .back-link { color: #555; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
    .back-link:hover { color: #2e7d32; }
    .badge-main-till { background: #f1c40f; color: #2c3e50; font-size: 0.75rem; padding: 3px 8px; border-radius: 4px; margin-left: 10px; font-weight: bold; vertical-align: middle; }
    .kpi-card-till { background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .kpi-card-till small { font-weight: bold; color: #718096; letter-spacing: 0.5px; }
    .value-till { font-size: 1.5rem; font-weight: bold; margin-top: 10px; color: #2d3748; }
    
    .value-till.amount { color: #2e7d32; }
    .till-btn-success { width: 100%; background-color: #2e7d32; border-color: #2e7d32; margin-bottom: 10px; color: white !important; }
    .till-btn-success:hover { background-color: #1b5e20; }
    .dot-open { color: #2e7d32; font-weight: bold; }
    .badge-open { background: #e8f5e9; color: #2e7d32; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; }
    
    .till-btn-danger { width: 100%; background-color: #e74c3c; border-color: #e74c3c; margin-bottom: 10px; }
    .till-btn-danger:hover { background-color: #c0392b; }
    .badge-closed { background: #ffebee; color: #c62828; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; }
    
    /* STYLES DES NOUVEAUX BOUTONS D'ACTIVATION */
    .till-btn-warning { width: 100%; background-color: #e67e22; border-color: #e67e22; color: white !important; margin-bottom: 10px; }
    .till-btn-warning:hover { background-color: #d35400; border-color: #d35400; }
    .till-btn-activate { width: 100%; background-color: #27ae60; border-color: #27ae60; color: white !important; margin-bottom: 10px; }
    .till-btn-activate:hover { background-color: #219653; border-color: #219653; }

    .content-section { background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #eee; }
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid #f0f0f0; padding-bottom: 10px; }
    .table-compact-till { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
    .table-compact-till th, .table-compact-till td { padding: 12px 10px; border-bottom: 1px solid #edf2f7; text-align: left; }
    .table-compact-till th { background: #f7fafc; color: #4a5568; }
    .text-danger { color: #c62828 !important; }
    .role-badge { background: #e1f5fe; color: #0288d1; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem; text-transform: uppercase; }
    .dot-closed { color: #a0aec0; }
    .text-description { font-size: 0.9rem; color: #4a5568; line-height: 1.5; }

    .custom-modal { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); }
    .modal-content { background-color: #fefefe; margin: 10% auto; padding: 0; border: 1px solid #888; width: 450px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); animation: animatetop 0.3s; }
    @keyframes animatetop { from {top:-300px; opacity:0} to {top:0; opacity:1} }
    .modal-header { padding: 15px 20px; background: #2c3e50; color: white; border-top-left-radius: 7px; border-top-right-radius: 7px; display: flex; justify-content: space-between; align-items: center; }
    .modal-header h4 { margin: 0; color: white; font-size: 1.1rem; }
    .close-modal-btn { color: #aaa; font-size: 28px; font-weight: bold; cursor: pointer; }
    .close-modal-btn:hover { color: white; }
    .modal-body { padding: 20px; }
    .modal-footer { padding: 15px 20px; border-top: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
</style>