<?php 
$session = $this->request->getSession();
$role = $session->read('Config.role');
$currentAgency = $session->read('Config.agency_id');
$currentCompany = $session->read('Config.company_id');
$active = $this->request->getParam('controller');

/**
 * Helper logique pour éviter de répéter les conditions complexes
 */
$isOwner = ($role === 'owner');
$isManager = ($role === 'manager');
$isCashier = ($role === 'cashier');
$isDeliver = ($role === 'deliver');
$isAdmin = ($role === 'super_admin');
?>
<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="container fin-dashboard" style="margin-top: 2rem;">
            
            <!-- EN-TÊTE -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 2rem;">
                <div>
                    <h2 style="font-weight: 600; margin-bottom: 0.2rem;"><i class="fa-solid fa-cash-register" style="color:#607d8b; margin-right: 1rem;"></i>Sessions de Caisse</h2>
                    <p style="color: #757575; margin: 0;">Historique et suivi des audits de fonds de caisse</p>
                </div>
                <div style="margin-top: 1rem;">
                    <?= $this->Html->link('<i class="fa-solid fa-plus-circle"></i> Ouvrir une caisse', ['action' => 'open'], ['class' => 'button', 'style' => 'background:#2e7d32; border-color:#2e7d32; font-weight:bold;', 'escape' => false]) ?>
                </div>
            </div>

            <!-- ONGLETS DE SCOPE -->
            <div class="scope-tabs">
                <?= $this->Html->link('<i class="fas fa-user" style="margin-right:0.5rem;"></i> Mes Sessions', ['action' => 'index', 'mine'], ['escape' => false, 'class' => 'tab-item ' . ($scope === 'mine' ? 'active' : '')]) ?>
                <?= $this->Html->link('<i class="fas fa-users" style="margin-right:0.5rem;"></i> Toutes les Sessions', ['action' => 'index', 'all'], ['escape' => false, 'class' => 'tab-item ' . ($scope === 'all' ? 'active' : '')]) ?>
            </div>

            <!-- BLOC DES FILTRES -->
            <div class="filter-box">
                <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => 'query']) ?>
                <div class="grid-filters">
                    <?php if (count($agencies) > 1): ?>
                        <div>
                            <label style="font-weight: 600; font-size: 1.2rem;">Agence</label>
                            <?= $this->Form->control('agency_id', ['options' => $agencies, 'empty' => 'Toutes les agences', 'label' => false, 'onchange' => 'this.form.submit()', 'value' => $filters['agency_id'] ?? '']) ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <label style="font-weight: 600; font-size: 1.2rem;">Caissier / Agent</label>
                        <?= $this->Form->control('user_id', ['options' => $users, 'empty' => 'Tous les agents', 'label' => false, 'onchange' => 'this.form.submit()', 'value' => $filters['user_id'] ?? '']) ?>
                    </div>
                    <div>
                        <label style="font-weight: 600; font-size: 1.2rem;">Statut</label>
                        <?= $this->Form->control('status', ['options' => [1 => 'Ouverte', 2 => 'Clôturée'], 'empty' => 'Tous les statuts', 'label' => false, 'onchange' => 'this.form.submit()', 'value' => $filters['status'] ?? '']) ?>
                    </div>
                    <div>
                        <label style="font-weight: 600; font-size: 1.2rem;">Du</label>
                        <?= $this->Form->control('start_date', ['type' => 'date', 'label' => false, 'value' => $filters['start_date'] ?? '']) ?>
                    </div>
                    <div>
                        <label style="font-weight: 600; font-size: 1.2rem;">Au</label>
                        <?= $this->Form->control('end_date', ['type' => 'date', 'label' => false, 'value' => $filters['end_date'] ?? '']) ?>
                    </div>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-bottom: 1.5rem;">
                    <?= $this->Html->link(__('Effacer'), ['action' => 'index', $scope], ['class' => 'button button-clear', 'style' => 'color: #757575; height:3.5rem; line-height:3.5rem; font-size:1.2rem;']) ?>
                    <?= $this->Form->button('<i class="fa-solid fa-filter"></i> Filtrer', ['class' => 'button', 'style' => 'height:3.5rem; line-height:3.5rem; font-size:1.2rem; padding: 0 1.5rem;', 'escapeTitle' => false]) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>

            <!-- AFFICHAGE DES RÉSULTATS -->
            <?php if ($sessions->isEmpty()): ?>
                <div style="text-align: center; color: #9e9e9e; padding: 5rem 0; border: 0.1rem dashed #dcdcdc; background:#fff; border-radius:0.6rem;">
                    <i class="fa-solid fa-folder-open" style="font-size: 4rem; margin-bottom: 1rem; color: #cfd8dc;"></i>
                    <p style="margin:0;">Aucune session ne correspond à vos critères de recherche.</p>
                </div>
            <?php else: ?>
                
                <!-- VUE DESKTOP (Tableau classique épuré) -->
                <div class="table-responsive desktop-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Date Ouverture</th>
                                <th>Agence & Caissier</th>
                                <th>Fonds Init.</th>
                                <th>Attendu</th>
                                <th>Réel Constaté</th>
                                <th>Écart (Erreur)</th>
                                <th style="text-align: center;">Statut</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sessions as $session): ?>
                                <tr>
                                    <td>
                                        <strong><?= $session->opening_date ? $session->opening_date->format('d/m/Y H:i') : 'N/A' ?></strong>
                                        <div style="font-size:1.1rem; color:#757575;">Fin : <?= $session->closing_date ? $session->closing_date->format('d/m/Y H:i') : '--:--' ?></div>
                                    </td>
                                    <td>
                                        <span style="font-weight:600; color:#455a64;"><?= h($session->agency->name ?? 'Agence') ?></span>
                                        <div style="font-size:1.2rem; color:#757575;"><i class="fa-solid fa-user" style="font-size:1rem;"></i> <?= h($session->user->first_name . ' ' . $session->user->last_name) ?></div>
                                    </td>
                                    <td><?= number_format((float)$session->opening_balance, 2, ',', ' ') ?> F</td>
                                    <td><?= $session->status === 2 ? number_format((float)$session->expected_balance, 2, ',', ' ') . ' F' : '<span style="color:#9e9e9e; font-size:1.1rem;">En cours...</span>' ?></td>
                                    <td><?= $session->status === 2 ? number_format((float)$session->closing_balance, 2, ',', ' ') . ' F' : '--' ?></td>
                                    <td>
                                        <?php if ($session->status === 2): ?>
                                            <?php $err = (float)$session->cash_error; ?>
                                            <span style="font-weight:bold; color: <?= $err === 0.0 ? '#2e7d32' : ($err > 0 ? '#0288d1' : '#d32f2f') ?>;">
                                                <?= ($err > 0 ? '+' : '') . number_format($err, 2, ',', ' ') ?> F
                                            </span>
                                        <?php else: ?>
                                            --
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="fin-badge <?= $session->status === 1 ? 'badge-open' : 'badge-closed' ?>">
                                            <?= $session->status === 1 ? 'OUVERTE' : 'CLÔTURÉE' ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right; white-space:nowrap;">
                                        <?php if ($session->status === 1): ?>
                                            <?= $this->Html->link('<i class="fa-solid fa-eye"></i>', ['action' => 'view', $session->uuid], ['class' => ' button', 'style' => 'background:#d32f2f; border-color:#d32f2f; padding: 0 1rem; font-size:1.1rem; height:2.8rem; line-height:2.8rem;', 'escape' => false, 'title' => __('Clôturer')]) ?>
                                            <?= $this->Html->link('<i class="fa-solid fa-lock"></i>', ['action' => 'close', $session->uuid], ['class' => 'button', 'style' => 'background:#d32f2f; border-color:#d32f2f; padding: 0 1rem; font-size:1.1rem; height:2.8rem; line-height:2.8rem;', 'escape' => false, 'title' => __('Clôturer')]) ?>

                                        <?php else: ?>
                                            <?php if ($isManager): ?>
                                                <!-- <?= $this->Form->postLink(
                                                    '<i class="fa-solid fa-trash"></i>',
                                                    ['action' => 'delete', $session->uuid],
                                                    [
                                                        'confirm' => __('Êtes-vous sûr de vouloir supprimer cette session ? (Une désactivation ou une purge sera appliquée selon son historique comptable).'),
                                                        'escape' => false,
                                                        'style' => 'color:#d32f2f; margin-left:1rem; font-size:1.4rem;'
                                                    ]
                                                ) ?> -->
                                            <span style="color:#b0bec5; font-size:1.2rem;"><i class="fa-solid fa-check-double"></i> Archivée</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- VUE MOBILE (Liste verticale sous forme de cartes tactiles) -->
                <div class="mobile-cards">
                    <?php foreach ($sessions as $session): ?>
                        <div class="session-card">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                <div>
                                    <span style="font-size:1.1rem; color:#757575; text-transform:uppercase; font-weight:700;"><?= h($session->agency->name ?? 'Agence') ?></span>
                                    <div style="font-weight:bold; font-size:1.5rem; color:#212121;"><?= h($session->user->first_name . ' ' . $session->user->last_name) ?></div>
                                </div>
                                <span class="fin-badge <?= $session->status === 1 ? 'badge-open' : 'badge-closed' ?>">
                                    <?= $session->status === 1 ? 'OUVERTE' : 'CLÔTURÉE' ?>
                                </span>
                            </div>
                            
                            <div style="font-size: 1.3rem; color:#616161; background:#f8f9fa; padding:1rem; border-radius:0.4rem; margin-bottom:1rem;">
                                <div><i class="fa-solid fa-arrow-right-to-bracket" style="width:1.8rem; color:#2e7d32;"></i> Début : <strong><?= $session->opening_date ? $session->opening_date->format('d/m/Y H:i') : 'N/A' ?></strong></div>
                                <?php if ($session->status === 2): ?>
                                    <div><i class="fa-solid fa-arrow-right-from-bracket" style="width:1.8rem; color:#757575;"></i> Fin : <strong><?= $session->closing_date ? $session->closing_date->format('d/m/Y H:i') : 'N/A' ?></strong></div>
                                <?php endif; ?>
                            </div>

                            <div style="display:flex; justify-content:space-between; font-size:1.3rem; border-bottom:0.1rem solid #f5f5f5; padding-bottom:0.5rem; margin-bottom:0.5rem;">
                                <span style="color:#757575;">Fond Initial :</span>
                                <strong><?= number_format((float)$session->opening_balance, 2, ',', ' ') ?> F</strong>
                            </div>

                            <?php if ($session->status === 2): ?>
                                <div style="display:flex; justify-content:space-between; font-size:1.3rem; border-bottom:0.1rem solid #f5f5f5; padding-bottom:0.5rem; margin-bottom:0.5rem;">
                                    <span style="color:#757575;">Réel Saisi :</span>
                                    <strong><?= number_format((float)$session->closing_balance, 2, ',', ' ') ?> F</strong>
                                </div>
                                <div style="display:flex; justify-content:space-between; font-size:1.3rem; margin-bottom:1rem;">
                                    <span style="color:#757575;">Écart constaté :</span>
                                    <?php $err = (float)$session->cash_error; ?>
                                    <strong style="color: <?= $err === 0.0 ? '#2e7d32' : ($err > 0 ? '#0288d1' : '#d32f2f') ?>;">
                                        <?= ($err > 0 ? '+' : '') . number_format($err, 2, ',', ' ') ?> F
                                    </strong>
                                </div>
                            <?php endif; ?>

                            <?php if ($session->status === 1): ?>
                                <div style="margin-top: 1.5rem;">
                                    <?= $this->Html->link('<i class="fa-solid fa-lock"></i> Clôturer le service', ['action' => 'close', $session->uuid], ['class' => 'button', 'style' => 'background:#d32f2f; border-color:#d32f2f; width:100%; text-align:center; display:block; height:3.8rem; line-height:3.8rem;', 'escape' => false]) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- PAGINATION STANDARD CAKEPHP -->
                <div class="paginator" style="margin-top: 2rem; text-align:center;">
                    <ul class="pagination" style="display:inline-flex; list-style:none; padding:0; gap:0.5rem;">
                        <?= $this->Paginator->first('<<') ?>
                        <?= $this->Paginator->prev('<') ?>
                        <?= $this->Paginator->numbers() ?>
                        <?= $this->Paginator->next('>') ?>
                        <?= $this->Paginator->last('>>') ?>
                    </ul>
                    <p style="font-size:1.2rem; color:#757575;"><?= $this->Paginator->counter(__('Page {{page}} sur {{pages}}, affichage de {{current}} lignes sur {{count}} au total')) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Design global & Responsive */
    .filter-box {
        background: #f8f9fa;
        border: 0.1rem solid #e0e0e0;
        border-radius: 0.6rem;
        padding: 2rem 2rem 0.5rem 2rem;
        margin-bottom: 2.5rem;
    }
    .filter-box form { margin-bottom: 0; }
    .grid-filters {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(18rem, 1fr));
        gap: 1.5rem;
    }
    .scope-tabs {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        border-bottom: 0.1rem solid #eceff1;
        padding-bottom: 1rem;
    }
    .tab-item {
        padding: 0.8rem 1.6rem;
        border-radius: 0.4rem;
        font-weight: 600;
        text-decoration: none;
        color: #607d8b;
        font-size: 1.4rem;
    }
    .tab-item.active {
        background-color: #607d8b;
        color: #ffffff !important;
    }
    
    /* Affichage Mobile vs Desktop */
    .mobile-cards { display: none; }
    .desktop-table { display: table; width: 100%; }

    .session-card {
        background: #fff;
        border: 0.1rem solid #e0e0e0;
        border-radius: 0.6rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 0.2rem 0.4rem rgba(0,0,0,0.02);
    }

    .fin-badge {
        display: inline-block;
        padding: 0.2rem 0.8rem;
        border-radius: 0.4rem;
        font-size: 1.1rem;
        font-weight: 700;
    }
    .badge-open { background: #e8f5e9; color: #2e7d32; }
    .badge-closed { background: #f5f5f5; color: #616161; }

    @media (max-width: 768px) {
        .desktop-table { display: none; }
        .mobile-cards { display: block; }
        .grid-filters { grid-template-columns: 1fr; }
        .filter-box { padding: 1.5rem 1.5rem 0 1.5rem; }
    }
</style>