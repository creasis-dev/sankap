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
    <?= $this->element('Ingredients/sidebar') ?>
    <div class="column column-80">
        <div class="ingredients index content">
            
            <div class="dashboard-header-banner" style="background: #16a085; color: white; padding: 25px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 4px 6px rgba(22, 160, 133, 0.2);">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h2 style="margin:0; color:white;"><i class="fas fa-flask"></i> <?= __('Référentiel Ingrédients') ?></h2>
                        <p style="margin:5px 0 0 0; opacity: 0.9; font-size: 0.9rem;">
                            <?= __('Gérez vos matières premières, conditionnements et affectations par agence.') ?>
                        </p>
                    </div>
                    <?php if ($isOwner): ?>
                        <?= $this->Html->link(__('<i class="fas fa-plus"></i> Ajouter'), ['action' => 'add'], ['escape' => false, 'class' => 'button', 'style' => 'background:#fff; color:#16a085; border:none;     font-weight:bold;']) ?>
                    <?php endif ?>
                </div>
            </div>

            <div class="row" style="margin-bottom: 25px;">
                <div class="column">
                    <div class="kpi-card">
                        <small class="text-muted"><?= __('TOTAL RÉFÉRENCES') ?></small>
                        <div class="kpi-value"><?= $stats['total'] ?></div>
                    </div>
                </div>
                <div class="column">
                    <div class="kpi-card" style="border-left-color: #e67e22;">
                        <small class="text-muted"><?= __('INGRÉDIENTS OBLIGATOIRES') ?></small>
                        <div class="kpi-value" style="color: #e67e22;"><?= $stats['mandatory'] ?></div>
                    </div>
                </div>
                <div class="column">
                    <div class="kpi-card" style="border-left-color: #3498db;">
                        <small class="text-muted"><?= __('UNITÉS ACTIVES') ?></small>
                        <div class="kpi-value" style="color: #3498db;">
                            <?php 
                                // Extraction sécurisée des unités distinctes
                                $allUnits = [];
                                foreach ($ingredients as $ing) {
                                    if (!empty($ing->unit)) {
                                        $allUnits[] = $ing->unit;
                                    }
                                }
                                echo count(array_unique($allUnits));
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width: 25%;"><?= __('Désignation') ?></th>
                            <th class="text-center"><?= __('Conditionnement') ?></th>
                            <th style="width: 25%;"><?= __('Agences affectées') ?></th>
                            <th class="text-center"><?= __('Caractère') ?></th>
                            <th class="text-center"><?= __('Statut') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ingredients as $ingredient): ?>
                        <tr>
                            <td>
                                <div style="font-weight: bold; color: #2c3e50; font-size: 1.05rem;"><?= h($ingredient->name) ?></div>
                                <?php if($ingredient->note): ?>
                                    <small class="text-muted" style="display:block; line-height: 1.2; margin-top: 4px;"><?= h($ingredient->note) ?></small>
                                <?php endif; ?>
                            </td>
                            
                            <td class="text-center">
                                <div class="pack-box">
                                    <span class="pack-qty"><?= $ingredient->packaging ? number_format($ingredient->packaging, 2) : '—' ?></span>
                                    <span class="pack-unit"><?= h($ingredient->unit) ?></span>
                                </div>
                            </td>

                            <td>
                                <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                    <?php if (!empty($ingredient->agencies)): ?>
                                        <?php foreach ($ingredient->agencies as $agency): ?>
                                            <span class="agency-tag" title="<?= h($agency->name) ?>">
                                                <i class="fas fa-store"></i> <?= h($agency->name) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="badge badge-outline-danger"><?= __('Aucune agence') ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <td class="text-center">
                                <?= $ingredient->is_mandatory ? 
                                    '<span class="badge badge-mandatory"><i class="fas fa-exclamation-circle"></i> Obligatoire</span>' : 
                                    '<span class="badge badge-facultative">Facultatif</span>' 
                                ?>
                            </td>

                            <td class="text-center">
                                <span class="status-indicator <?= h($ingredient->status) ?>"></span>
                                <span style="font-size: 0.85rem; font-weight: 500;"><?= ucfirst(h($ingredient->status)) ?></span>
                            </td>

                            <td class="actions">
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <?php if ($isOwner): ?>
                                        <?= $this->Html->link('<i class="fas fa-eye"></i>', ['action' => 'view', $ingredient->uuid], ['escape' => false, 'class' => 'action-link view', 'title' => 'Détails']) ?>
                                        <?= $this->Html->link('<i class="fas fa-edit"></i>', ['action' => 'edit', $ingredient->uuid], ['escape' => false, 'class' => 'action-link edit', 'title' => 'Modifier/Affecter']) ?>
                                        <?= $this->Form->postLink('<i class="fas fa-trash"></i>', ['action' => 'delete', $ingredient->uuid], [
                                            'confirm' => __('Supprimer {0} ?', $ingredient->name),
                                            'escape' => false, 
                                            'class' => 'action-link delete',
                                            'title' => 'Archiver'
                                        ]) ?>
                                    <?php endif ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* KPI Cards */
    .kpi-card { background: white; padding: 20px; border-radius: 10px; border-left: 5px solid #16a085; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
    .kpi-value { font-size: 1.8rem; font-weight: 800; color: #2c3e50; margin-top: 5px; }

    /* Custom Table Style */
    .table-custom { width: 100%; border-spacing: 0 8px; border-collapse: separate; }
    .table-custom thead th { border: none; color: #7f8c8d; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; padding: 10px 15px; }
    .table-custom tbody tr { background: white; transition: transform 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .table-custom tbody tr:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    .table-custom td { padding: 15px; vertical-align: middle; border: none; }
    .table-custom td:first-child { border-radius: 8px 0 0 8px; }
    .table-custom td:last-child { border-radius: 0 8px 8px 0; }

    /* Tags & Badges */
    .pack-box { background: #f8f9fa; border: 1px solid #eee; border-radius: 6px; padding: 5px 10px; display: inline-block; min-width: 80px; }
    .pack-qty { display: block; font-weight: bold; color: #2c3e50; font-size: 1rem; }
    .pack-unit { font-size: 0.7rem; color: #95a5a6; text-transform: uppercase; }

    .agency-tag { background: #eef2f7; color: #34495e; padding: 3px 10px; border-radius: 15px; font-size: 0.75rem; font-weight: 500; border: 1px solid #d1d9e6; white-space: nowrap; }
    .badge { padding: 5px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; }
    .badge-mandatory { background: #fdf2e9; color: #e67e22; border: 1px solid #fadbd8; }
    .badge-facultative { background: #f5f5f5; color: #7f8c8d; }
    .badge-outline-danger { border: 1px dashed #e74c3c; color: #e74c3c; font-size: 0.7rem; }

    /* Actions & Indicators */
    .status-indicator { height: 10px; width: 10px; border-radius: 50%; display: inline-block; margin-right: 5px; }
    .status-indicator.active { background: #2ecc71; box-shadow: 0 0 5px #2ecc71; }
    .status-indicator.inactive { background: #bdc3c7; }

    .action-link { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 6px; transition: 0.2s; }
    .action-link.view { background: #ebf5fb; color: #3498db; }
    .action-link.edit { background: #e8f6f3; color: #16a085; }
    .action-link.delete { background: #fdedec; color: #e74c3c; }
    .action-link:hover { transform: scale(1.1); }
</style>