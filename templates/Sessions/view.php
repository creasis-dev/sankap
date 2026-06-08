<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Session $session
 * @var float|null $totalPayments
 * @var float|null $totalExpenses
 * @var float|null $expectedBalance
 * @var bool $isManager
 */
$this->assign('title', 'Détails de la Session #' . h($session->id));

// Normalisation des statuts
$sessionStatus = (int)($session->status ?? 0);
?>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    
    <div class="column column-80">
        <div class="container" style="margin-top: 1.5rem; margin-bottom: 4rem; padding: 0 1rem;">

            <div class="action-bar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; gap: 1rem;">
                <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i> Retour', ['action' => 'index'], ['class' => 'button button-clear', 'style' => 'color:#607d8b; padding:0;', 'escape' => false]) ?>
                
                <div>
                    <?php if ($sessionStatus === 1): ?>
                        <?= $this->Form->postLink(
                            '<i class="fa-solid fa-lock"></i> Clôturer la caisse', 
                            ['action' => 'close', $session->uuid], 
                            [
                                'class' => 'button', 
                                'style' => 'background:#d32f2f; border-color:#d32f2f; font-weight:bold; display: block; text-align: center;', 
                                'escape' => false,
                                'confirm' => __('Êtes-vous sûr de vouloir clôturer définitivement cette session de caisse ?')
                            ]
                        ) ?>
                    <?php else: ?>
                        <?= $this->Html->link('<i class="fa-solid fa-print"></i> Imprimer le rapport', 
                            [
                                'action' => 'report', 
                                $session->uuid,
                            ], [
                                'class' => 'button', 
                                'style' => 'background:#607d8b; border-color:#607d8b; font-weight:bold; display: block; text-align: center;', 
                                'target' => '_blank', 
                                'escape' => false
                            ]) ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="audit-header">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <span style="font-size: 1.1rem; text-transform: uppercase; color:#757575; font-weight:bold; display:block;">Audit de session</span>
                        <h3 style="font-weight: 700; margin: 0.2rem 0; color:#212121;">ID: #<?= h(substr((string)$session->uuid, 0, 8)) ?></h3>
                        <span style="color:#616161; font-size: 1.3rem;"><i class="fa-solid fa-location-dot"></i> <strong><?= h($session->agency->name ?? 'Agence locale') ?></strong></span>
                    </div>
                    <div>
                        <span class="status-indicator <?= $sessionStatus === 1 ? 'status-open' : 'status-closed' ?>">
                            <i class="fa-solid <?= $sessionStatus === 1 ? 'fa-unlock-keyhole' : 'fa-lock' ?>"></i>
                            <?= $sessionStatus === 1 ? 'OUVERTE' : 'CLÔTURÉE' ?>
                        </span>
                    </div>
                </div>

                <div class="meta-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; border-top: 0.1rem solid #eceff1; padding-top: 1.2rem; font-size: 1.25rem; color: #424242;">
                    <div>
                        <p style="margin: 0 0 0.4rem 0;"><i class="fa-regular fa-user" style="width:1.5rem;"></i> Caissier : <strong><?= h($session->user->username ?? 'Non assigné') ?></strong></p>
                        <p style="margin: 0;"><i class="fa-regular fa-calendar-plus" style="width:1.5rem;"></i> Début : <strong><?= $session->opening_date ? $session->opening_date->format('d/m/Y H:i') : 'N/A' ?></strong></p>
                    </div>
                    <div>
                        <?php if ($sessionStatus === 2): ?>
                            <p style="margin: 0 0 0.4rem 0;"><i class="fa-regular fa-user" style="width:1.5rem;"></i> Clôturé par : <strong><?= h($session->closer ?? 'Système') ?></strong></p>
                            <p style="margin: 0;"><i class="fa-regular fa-calendar-minus" style="width:1.5rem;"></i> Fin : <strong><?= $session->closing_date ? $session->closing_date->format('d/m/Y H:i') : 'N/A' ?></strong></p>
                        <?php else: ?>
                            <p style="margin: 0; color:#e65100; font-style:italic;"><i class="fa-solid fa-spinner fa-spin"></i> Service actif...</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="grid-metrics">
                <div class="metric-card" style="border-left: 0.4rem solid #607d8b; padding: 1.2rem;">
                    <small style="color:#757575; font-weight:600; text-transform:uppercase; font-size:1.1rem;">Fond Initial</small>
                    <div style="font-size: 1.8rem; font-weight: 700; color:#212121; margin-top:0.2rem;"><?= number_format((float)($session->opening_balance ?? 0.0), 0, ',', ' ') ?> F</div>
                </div>

                <div class="metric-card" style="border-left: 0.4rem solid #2e7d32; background: #f4fbf7; padding: 1.2rem;">
                    <small style="color:#2e7d32; font-weight:600; text-transform:uppercase; font-size:1.1rem;">Encaissements (+)</small>
                    <div style="font-size: 1.8rem; font-weight: 700; color:#2e7d32; margin-top:0.2rem;">+ <?= number_format((float)($totalPayments ?? 0.0), 0, ',', ' ') ?> F</div>
                </div>

                <div class="metric-card" style="border-left: 0.4rem solid #d32f2f; background: #fdf5f5; padding: 1.2rem;">
                    <small style="color:#d32f2f; font-weight:600; text-transform:uppercase; font-size:1.1rem;">Dépenses (-)</small>
                    <div style="font-size: 1.8rem; font-weight: 700; color:#d32f2f; margin-top:0.2rem;">- <?= number_format((float)($totalExpenses ?? 0.0), 0, ',', ' ') ?> F</div>
                </div>

                <?php 
                    $realBalance = (float)($session->closing_balance ?? 0.0);
                    $expected = (float)($session->expected_balance ?? 0.0);
                    $error = (float)($session->cash_error ?? 0.0);
                ?>
                <div class="metric-card" style="border-left: 0.4rem solid #0288d1; background: #f1f8ff; padding: 1.2rem;">
                    <small style="color:#0288d1; font-weight:600; text-transform:uppercase; font-size:1.1rem;">
                        <?= $sessionStatus === 2 ? 'Solde Réel Constaté' : 'Solde Théorique Attendu' ?>
                    </small>
                    <div style="font-size: 1.8rem; font-weight: 700; color:#0d47a1; margin-top:0.2rem;">
                        <?= number_format($sessionStatus === 2 ? $realBalance : $expected, 0, ',', ' ') ?> F
                    </div>
                    <?php if ($sessionStatus === 2): ?>
                        <div style="font-size: 1.1rem; margin-top: 0.3rem; color: <?= $error === 0.0 ? '#2e7d32' : '#d32f2f' ?>; font-weight:bold;">
                            Écart : <?= ($error > 0 ? '+' : '') . number_format($error, 0, ',', ' ') ?> F
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="tab-container">
                <div class="tab-nav">
                    <button class="tab-btn active" id="btn-payments" onclick="switchTab('payments')">
                        <i class="fa-solid fa-arrow-trend-up"></i> Entrées (<?= count($session->payments ?? []) ?>)
                    </button>
                    <button class="tab-btn" id="btn-expenses" onclick="switchTab('expenses')">
                        <i class="fa-solid fa-arrow-trend-down"></i> Sorties (<?= count($session->expenses ?? []) ?>)
                    </button>
                </div>

                <div id="tab-content-payments">
                    <?php if (empty($session->payments)): ?>
                        <div style="text-align: center; color: #9e9e9e; padding: 3rem 0; background:#fff; border-radius:0.4rem; border:0.1rem solid #e0e0e0;">
                            <p style="margin:0; font-size:1.3rem;">Aucun encaissement sur cette session.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive desktop-table">
                            <table>
                                <thead>
                                    <tr><th>Heure</th><th>Référence</th><th>Libellé</th><th>Mode</th><th style="text-align:right;">Montant</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($session->payments as $p): ?>
                                        <tr>
                                            <td><strong><?= $p->created ? $p->created->format('H:i') : 'N/A' ?></strong></td>
                                            <td><code style="font-size:1.2rem;"><?= h($p->reference) ?></code></td>
                                            <td><?= h($p->description ?? 'Règlement') ?></td>
                                            <td><small><?= h($p->payment_method->name ?? 'Espèces') ?></small></td>
                                            <td style="text-align:right; font-weight:bold; color:#2e7d32;">+ <?= number_format((float)($p->amount ?? 0.0), 0, ',', ' ') ?> F</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php foreach ($session->payments as $p): ?>
                            <div class="mobile-tx-card" style="border-left: 0.3rem solid #2e7d32;">
                                <div style="display:flex; justify-content:space-between; margin-bottom: 0.4rem;">
                                    <span style="font-size:1.1rem; color:#757575;">Heure : <strong><?= $p->created ? $p->created->format('H:i') : 'N/A' ?></strong></span>
                                    <span style="font-weight:bold; color:#2e7d32;">+ <?= number_format((float)($p->amount ?? 0.0), 0, ',', ' ') ?> F</span>
                                </div>
                                <div style="font-size:1.3rem; font-weight:600; color:#212121;"><?= h($p->description ?? 'Règlement client') ?></div>
                                <div style="display:flex; justify-content:space-between; font-size:1.1rem; color:#616161; margin-top:0.4rem; background:#f8f9fa; padding:0.4rem; border-radius:0.3rem;">
                                    <span>Ref: <code><?= h($p->reference) ?></code></span>
                                    <span>Mthd: <strong style="text-transform:uppercase;"><?= h($p->payment_method->name ?? 'Espèces') ?></strong></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div id="tab-content-expenses" style="display: none;">
                    <?php if (empty($session->expenses)): ?>
                        <div style="text-align: center; color: #9e9e9e; padding: 3rem 0; background:#fff; border-radius:0.4rem; border:0.1rem solid #e0e0e0;">
                            <p style="margin:0; font-size:1.3rem;">Aucune dépense imputée sur cette session.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive desktop-table">
                            <table>
                                <thead>
                                    <tr><th>Heure</th><th>N° Pièce</th><th>Bénéficiaire / Motif</th><th>Catégorie</th><th style="text-align:right;">Montant</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($session->expenses as $e): ?>
                                        <tr>
                                            <td><strong><?= $e->created ? $e->created->format('H:i') : 'N/A' ?></strong></td>
                                            <td><code><?= h($e->id_number ?? 'N/A') ?></code></td>
                                            <td><?= h($e->beneficiary) ?></td>
                                            <td><small><?= h($e->category->name ?? 'Exploitation') ?></small></td>
                                            <td style="text-align:right; font-weight:bold; color:#d32f2f;">- <?= number_format((float)($e->amount ?? 0.0), 0, ',', ' ') ?> F</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php foreach ($session->expenses as $e): ?>
                            <div class="mobile-tx-card" style="border-left: 0.3rem solid #d32f2f;">
                                <div style="display:flex; justify-content:space-between; margin-bottom: 0.4rem;">
                                    <span style="font-size:1.1rem; color:#757575;">Heure : <strong><?= $e->created ? $e->created->format('H:i') : 'N/A' ?></strong></span>
                                    <span style="font-weight:bold; color:#d32f2f;">- <?= number_format((float)($e->amount ?? 0.0), 0, ',', ' ') ?> F</span>
                                </div>
                                <div style="font-size:1.3rem; font-weight:600; color:#212121;"><?= h($e->beneficiary ?? $e->reason) ?></div>
                                <div style="display:flex; justify-content:space-between; font-size:1.1rem; color:#616161; margin-top:0.4rem; background:#fff5f5; padding:0.4rem; border-radius:0.3rem;">
                                    <span>Pièce: <code><?= h($e->voucher_number ?? 'N/A') ?></code></span>
                                    <span>Cat: <strong><?= h($e->category->name ?? 'Exploitation') ?></strong></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchTab(type) {
    const btnPayments = document.getElementById('btn-payments');
    const btnExpenses = document.getElementById('btn-expenses');
    const contentPayments = document.getElementById('tab-content-payments');
    const contentExpenses = document.getElementById('tab-content-expenses');

    if (!btnPayments || !btnExpenses || !contentPayments || !contentExpenses) return;

    if (type === 'payments') {
        btnPayments.classList.add('active');
        btnExpenses.classList.remove('active');
        contentPayments.style.display = 'block';
        contentExpenses.style.display = 'none';
    } else {
        btnExpenses.classList.add('active');
        btnPayments.classList.remove('active');
        contentExpenses.style.display = 'block';
        contentPayments.style.display = 'none';
    }
}
</script>

<style>
    /* --- STRUCTURE DE BASE & RESPONSIVE --- */
    .audit-header {
        background: #ffffff;
        border: 0.1rem solid #e0e0e0;
        border-radius: 0.6rem;
        padding: 2rem;
        margin-bottom: 2rem;
    }
    .grid-metrics {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(22rem, 1fr));
        gap: 1.2rem;
        margin-bottom: 2.5rem;
    }
    .metric-card {
        background: #ffffff;
        border: 0.1rem solid #e0e0e0;
        border-radius: 0.6rem;
        padding: 1.5rem;
    }
    
    /* --- ONGLET COMPATIBLE MOBILE --- */
    .tab-nav {
        display: flex;
        border-bottom: 0.2rem solid #eceff1;
        margin-bottom: 1.5rem;
    }
    .tab-btn {
        flex: 1;
        text-align: center;
        padding: 1.2rem 1rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
        background: none;
        color: #757575;
        font-size: 1.3rem;
        border-bottom: 0.3rem solid transparent;
        margin-bottom: -0.2rem;
        white-space: nowrap;
        transition: all 0.2s ease-in-out;
    }
    .tab-btn.active {
        color: #0366d6;
        border-bottom-color: #0366d6;
    }
    
    .status-indicator {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 1rem;
        border-radius: 2rem;
        font-weight: bold;
        font-size: 1.1rem;
    }
    .status-open { background: #e8f5e9; color: #2e7d32; }
    .status-closed { background: #eceff1; color: #455a64; }

    /* --- CARTES DE TRANSACTIONS (MOBILE ONLY) --- */
    .mobile-tx-card {
        display: none;
        background: #ffffff;
        border: 0.1rem solid #e2e8f0;
        border-radius: 0.6rem;
        padding: 1.2rem;
        margin-bottom: 1rem;
        box-shadow: 0 0.1rem 0.2rem rgba(0,0,0,0.02);
    }
    .desktop-table { display: table; width: 100%; }

    /* --- RESPONSIVE BREAKPOINT --- */
    @media (max-width: 768px) {
        .desktop-table { display: none !important; }
        .mobile-tx-card { display: block; }
        
        .grid-metrics { grid-template-columns: 1fr; }
        .meta-grid { grid-template-columns: 1fr !important; gap: 1rem; }
        
        .audit-header { padding: 1.5rem; }
        .action-bar { 
            flex-direction: column-reverse; 
            align-items: stretch !important; 
        }
        .action-bar .button, .action-bar form, .action-bar form button { width: 100%; text-align: center; }
        
        .tab-btn { font-size: 1.2rem; padding: 1rem 0.5rem; }
    }
</style>