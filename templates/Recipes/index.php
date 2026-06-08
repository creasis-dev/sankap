<?php
/** * @var \App\View\AppView $this 
 * @var \App\Model\Entity\Product[] $products 
 * @var array $stats
 * @var bool $isContextAgency
 */

    $session = $this->request->getSession();
    $role = $session->read('Config.role');
    
    $isOwner = ($role === 'owner');
?>

<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="recipes index content">
            
            <div class="dashboard-header-banner" style="background: #2980b9; color: white; padding: 25px; border-radius: 12px; margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h2 style="margin:0; color:white;"><i class="fas fa-scroll"></i> <?= __('Livre des Recettes') ?></h2>
                        <p style="margin:5px 0 0 0; opacity: 0.8;"><?= __('Gérez vos formules de fabrication et standards') ?></p>
                    </div>
                    <?php if ($isOwner): ?>
                        <?= $this->Html->link(__('<i class="fas fa-plus"></i> Nouvelle Recette'), ['action' => 'add'], ['escape' => false, 'class' => 'button', 'style' => 'background:white; color:#2980b9; border:none;']) ?>
                    <?php endif ?>
                </div>
            </div>

            <div class="row" style="margin-bottom: 25px;">
                <div class="column">
                    <div style="background:white; padding:15px; border-radius:8px; border-left:5px solid #2980b9; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <small class="text-muted">RECETTES TOTALES</small>
                        <div style="font-size: 1.5rem; font-weight: bold;"><?= $stats['total'] ?></div>
                    </div>
                </div>
                <div class="column">
                    <div style="background:white; padding:15px; border-radius:8px; border-left:5px solid #27ae60; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <small class="text-muted">RECETTES ACTIVES</small>
                        <div style="font-size: 1.5rem; font-weight: bold;"><?= $stats['active'] ?></div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th><?= __('Code') ?></th>
                            <th><?= __('Nom de la Recette') ?></th>
                            <th><?= __('Affectation') ?></th>
                            <th><?= __('Statut') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recipes as $recipe): ?>
                        <tr>
                            <td><code style="background:#ebf5fb; color:#2980b9; padding:2px 6px; border-radius:4px;"><?= h($recipe->code) ?></code></td>
                            <td><strong><?= h($recipe->name) ?></strong></td>
                            <td>
                                <i class="fas fa-building"></i> 
                                <?= $recipe->hasValue('agency') ? h($recipe->agency->name) : __('Toute la compagnie') ?>
                            </td>
                            <td>
                                <span class="badge-status <?= h($recipe->status) ?>">
                                    <?= ucfirst(h($recipe->status)) ?>
                                </span>
                            </td>
                            <td class="actions">
                                <?= $this->Html->link('<i class="fas fa-eye"></i>', ['action' => 'view', $recipe->uuid], ['escape' => false, 'title' => 'Détails']) ?>
                                <?php if ($isOwner): ?>
                                    <?= $this->Html->link('<i class="fas fa-edit"></i>', ['action' => 'edit', $recipe->uuid], ['escape' => false, 'title' => 'Modifier']) ?>
                                    <?= $this->Form->postLink('<i class="fas fa-trash"></i>', ['action' => 'delete', $recipe->uuid], [
                                        'confirm' => __('Supprimer la recette {0} ?', $recipe->name),
                                        'escape' => false,
                                        'class' => 'text-danger'
                                    ]) ?>
                                <?php endif ?>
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
    .badge-status { padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
    .badge-status.active { background: #e8faf0; color: #2ecc71; }
    .badge-status.inactive { background: #fef9e7; color: #f1c40f; }
    .badge-status.deleted { background: #fdf2f2; color: #e74c3c; }
    .table-custom tr:hover { background: #fcfcfc; }
</style>