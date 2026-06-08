<?php /** @var \App\View\AppView $this @var \App\Model\Entity\User[] $users */ ?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="users index content">
            
            <div class="dashboard-header-banner" style="background: #34495e; color: white; padding: 25px; border-radius: 12px; margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h2 style="margin:0; color:white;"><i class="fas fa-users-cog"></i> <?= __('Gestion du Personnel') ?></h2>
                        <p style="margin:5px 0 0 0; opacity: 0.8;"><?= __('Pilotez vos équipes siège et agences') ?></p>
                    </div>
                    <?= $this->Html->link(__('<i class="fas fa-user-plus"></i> Recruter'), ['action' => 'add'], ['escape' => false, 'class' => 'button']) ?>
                </div>
            </div>

            <div class="row" style="margin-bottom: 25px;">
                <div class="column">
                    <div class="kpi-card" style="border-top: 4px solid #3498db; background:white; padding:15px; text-align:center; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <small>Effectif Total</small>
                        <div style="font-size: 1.5rem; font-weight:bold;"><?= $stats['total'] ?></div>
                    </div>
                </div>
                <div class="column">
                    <div class="kpi-card" style="border-top: 4px solid #9b59b6; background:white; padding:15px; text-align:center; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <small>Staff Siège</small>
                        <div style="font-size: 1.5rem; font-weight:bold;"><?= $stats['hq'] ?></div>
                    </div>
                </div>
                <div class="column">
                    <div class="kpi-card" style="border-top: 4px solid #2ecc71; background:white; padding:15px; text-align:center; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <small>Staff Agences</small>
                        <div style="font-size: 1.5rem; font-weight:bold;"><?= $stats['agencies'] ?></div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Collaborateur</th>
                            <th>Rôle / Titre</th>
                            <th>Affectation</th>
                            <th>Statut</th>
                            <th class="actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td>
                                <strong><?= h($user->first_name . ' ' . $user->last_name) ?></strong><br>
                                <small class="text-muted"><?= h($user->email) ?></small>
                            </td>
                            <td><span class="badge-role"><?= h($user->role) ?></span></td>
                            <td>
                                <?php if ($user->hasValue('agency')): ?>
                                    <i class="fas fa-store" title="Agence"></i> <?= h($user->agency->name) ?>
                                <?php else: ?>
                                    <i class="fas fa-building" title="Siège"></i> <span style="color: #9b59b6;">Siège social</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status-dot <?= $user->status === 'active' ? 'online' : 'offline' ?>"></span>
                                <?= h($user->status) ?>
                            </td>
                            <td class="actions">
                                <?= $this->Html->link('<i class="fas fa-eye"></i>', ['action' => 'view', $user->uuid], ['escape' => false, 'class' => 'btn-sm']) ?>
                                <?= $this->Html->link('<i class="fas fa-user-edit"></i>', ['action' => 'edit', $user->uuid], ['escape' => false, 'class' => 'btn-sm']) ?>
                                <?= $this->Form->postLink('<i class="fas fa-user-slash"></i>', ['action' => 'delete', $user->uuid], [
                                    'confirm' => __('Voulez-vous vraiment désactiver {0} ?', $user->first_name),
                                    'escape' => false, 
                                    'class' => 'btn-sm text-danger'
                                ]) ?>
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
    .table-custom { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
    .table-custom tr { background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.03); }
    .table-custom td { padding: 15px; vertical-align: middle; }
    .badge-role { background: #e8f4fd; color: #2980b9; padding: 4px 10px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; }
    .status-dot { height: 10px; width: 10px; border-radius: 50%; display: inline-block; margin-right: 5px; }
    .online { background-color: #2ecc71; }
    .offline { background-color: #e74c3c; }
    .btn-sm { padding: 5px 10px; color: #7f8c8d; transition: 0.2s; }
    .btn-sm:hover { color: #3498db; }
</style>