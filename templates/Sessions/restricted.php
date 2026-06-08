<?php $this->assign('title', 'Ma Caisse - ' . h($user->agency->name)); ?>

<div class="row">
    <?= $this->element('sidebar') ?>
    
    <div class="column column-80">
        <div class="dashboard-wrapper">
            
            <!-- BARRE D'ACTION : OUVERTURE DE CAISSE -->
            <div class="action-bar card shadow-sm">
                <?php if ($user->role === 'cashier' && !$hasActiveSession): ?>
                    <?= $this->Form->create(null, ['url' => ['action' => 'open'], 'class' => 'inline-form']) ?>
                        <div class="row" style="align-items: center; margin-bottom: 0;">
                            <div class="column column-40">
                                <strong>Prêt pour un nouveau shift ?</strong>
                            </div>
                            <div class="column column-30">
                                <?= $this->Form->control('opening_balance', [
                                    'label' => false, 
                                    'placeholder' => 'Fond de caisse (F)', 
                                    'required' => true
                                ]) ?>
                            </div>
                            <div class="column column-30">
                                <?= $this->Form->button('<i class="fas fa-play"></i> DÉMARRER LA SESSION', ['class' => 'button-primary', 'escapeTitle' => false]) ?>
                            </div>
                        </div>
                    <?= $this->Form->end() ?>
                <?php elseif ($hasActiveSession): ?>
                    <div class="status-msg info">
                        <i class="fas fa-info-circle"></i> <?= __('Vous avez une session active. N\'oubliez pas de la clôturer en fin de journée.') ?>
                    </div>
                <?php else: ?>
                    <div class="status-msg">
                        <i class="fas fa-lock"></i> <?= __('Seul le profil') ?> <strong><?= __('Caissier') ?></strong> <?= __('peut ouvrir une nouvelle session.') ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- KPI SECTION (LOCAL) -->
            <div class="kpi-container">
                <div class="card kpi-card green">
                    <div class="kpi-icon"><i class="fas fa-cash-register"></i></div>
                    <div class="kpi-data">
                        <span class="label">Ma Recette Agence</span>
                        <span class="number"><?= number_format($stats->total_recette ?? 0, 0, '.', ' ') ?> <small>F</small></span>
                    </div>
                </div>
                <div class="card kpi-card blue">
                    <div class="kpi-icon"><i class="fas fa-receipt"></i></div>
                    <div class="kpi-data">
                        <span class="label">Tickets</span>
                        <span class="number"><?= number_format($stats->nb_transactions ?? 0, 0) ?></span>
                    </div>
                </div>
                <div class="card kpi-card orange">
                    <div class="kpi-icon"><i class="fas fa-calculator"></i></div>
                    <div class="kpi-data">
                        <span class="label">Moyenne</span>
                        <span class="number"><?= number_format($stats->avg_paiement ?? 0, 0, '.', ' ') ?> <small>F</small></span>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- MODES DE PAIEMENT -->
                <div class="column column-33">
                    <div class="card shadow-sm">
                        <div class="card-header"><strong>Répartition Agence</strong></div>
                        <div class="card-body">
                            <ul class="method-list">
                                <?php foreach ($paymentMethods as $pm): ?>
                                <li style="padding: 5px;">
                                    <span><?= h($pm->method) ?></span>
                                    <strong><?= number_format($pm->total, 0, '.', ' ') ?> F</strong>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- HISTORIQUE SESSIONS AGENCE -->
                <div class="column column-67">
                    <div class="card shadow-sm">
                        <div class="card-header"><strong>Journal des Sessions</strong></div>
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Caissier</th>
                                    <th>Statut</th>
                                    <th>Attendu</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sessions as $session): ?>
                                <tr>
                                    <td><?= h($session->user->username) ?></td>
                                    <td>
                                        <span class="status-pill <?= $session->status == 1 ? 'open' : 'closed' ?>">
                                            <?= $session->status == 1 ? 'Ouverte' : 'Close' ?>
                                        </span>
                                    </td>
                                    <td><strong><?= number_format($session->expected_balance, 0, '.', ' ') ?> F</strong></td>
                                    <td>
                                        <?= $this->Html->link('<i class="fas fa-eye"></i>', ['action' => 'view', $session->uuid], ['class' => 'button button-outline button-small', 'escapeTitle' => false]) ?>

                                        <?php if ($session->status == 1 && ($session->user_id === $user->id || $user->role === 'manager')): ?>
                                            <!-- Bouton de clôture avec modal ou formulaire simple -->
                                            <?= $this->Form->create(null, ['url' => ['action' => 'close', $session->id], 'style' => 'display:inline']) ?>
                                                <input type="hidden" name="closing_balance" value="<?= $session->expected_balance ?>">
                                                <?= $this->Form->button('<i class="fas fa-stop"></i> Clôturer', [
                                                    'class' => 'button button-outline button-small', 'escapeTitle' => false,
                                                    'confirm' => 'Voulez-vous clôturer la session ?'
                                                ]) ?>
                                            <?= $this->Form->end() ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Styles pour l'optimisation */
    .card { background: white; border-radius: 10px; margin-bottom: 20px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.04); }
    .card-header { padding: 15px 20px; border-bottom: 1px solid #f0f0f0; }
    
    .kpi-container { display: flex; gap: 20px; margin-bottom: 25px; }
    .kpi-card { flex: 1; display: flex; align-items: center; padding: 25px; color: white; }
    .kpi-card.green { background: linear-gradient(135deg, #27ae60, #2ecc71); }
    .kpi-card.blue { background: linear-gradient(135deg, #2980b9, #3498db); }
    .kpi-card.orange { background: linear-gradient(135deg, #e67e22, #f39c12); }
    .kpi-icon { font-size: 2.5rem; margin-right: 20px; opacity: 0.3; }
    .kpi-data .label { display: block; font-size: 0.85rem; opacity: 0.8; text-transform: uppercase; font-weight: 600; }
    .kpi-data .number { font-size: 1.6rem; font-weight: 800; }

    .method-list { list-style: none; padding: 0; margin: 0; }
    .method-list li { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f9f9f9; }
    
    .status-pill { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
    .status-pill.open { background: #e8f5e9; color: #2e7d32; }
    .status-pill.closed { background: #f5f5f5; color: #616161; }
    
    .diff.neg { color: #e74c3c; font-weight: bold; }
    .diff.pos { color: #27ae60; font-weight: bold; }
    .custom-table { width: 100%; border-collapse: collapse; }
    .custom-table th { font-size: 0.8rem; color: #95a5a6; text-transform: uppercase; padding: 15px; }
    .custom-table td { padding: 15px; border-top: 1px solid #f0f0f0; }

    /* Ajouts spécifiques pour l'interface restricted */
    .action-bar { padding: 20px; border-left: 5px solid #27ae60; background: #fff; margin-bottom: 25px; }
    .status-msg { padding: 10px; border-radius: 5px; font-weight: 600; color: #7f8c8d; }
    .status-msg.info { color: #2980b9; background: #ebf5fb; }
    .button-small { padding: 0 10px; height: 30px; line-height: 30px; font-size: 0.7rem; }
    .inline-form input { margin-bottom: 0; }
</style>