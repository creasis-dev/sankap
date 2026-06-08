<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Agency $agency
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    
    <div class="column column-80">
        <div class="agencies view content">
            <div class="dashboard-header-banner">
                <div class="header-main">
                    <h1 style="color:white;"><i class="fas fa-store"></i> <?= h($agency->name) ?> <span class="badge"><?= h($agency->code) ?></span></h1>
                    <p><?= h($agency->address) ?> | <?= h($agency->city) ?></p>
                </div>
                <div class="header-actions">
                    <?= $this->Html->link(__('<i class="fas fa-edit"></i> Modifier Agence'), ['action' => 'edit', $agency->uuid], ['escape' => false, 'class' => 'button button-outline']) ?>
                </div>
            </div>

            <div class="kpi-container" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin: 20px 0;">
                <div class="kpi-card">
                    <small>Balance</small>
                    <div class="value"><?= $this->Number->format($agency->balance) ?> <small>FCFA</small></div>
                </div>
                <div class="kpi-card">
                    <small>Cash en main</small>
                    <div class="value"><?= $this->Number->format($agency->cash_on_hand) ?></div>
                </div>
                <div class="kpi-card highlight">
                    <small>Dettes Clients</small>
                    <div class="value text-danger"><?= $this->Number->format($agency->total_receivables) ?></div>
                </div>
                <div class="kpi-card">
                    <small>Staff Actif</small>
                    <div class="value"><?= count($agency->users ?? []) ?></div>
                </div>
            </div>

            <div class="row">
                <div class="column column-60">
                    
                    <div class="content-section">
                        <div class="section-header">
                            <h3><i class="fas fa-user-tie"></i> <?= __('Gestion du Management') ?></h3>
                            <?php if ($agency->hasValue('manager')): ?>
                                <?= $this->Html->link(__('Changer le Manager'), ['controller' => 'Agencies', 'action' => 'setManager', $agency->uuid], ['class' => 'button button-clear']) ?>
                            <?php else: ?>
                                <?= $this->Html->link(__('Assigner un Manager'), ['controller' => 'Agencies', 'action' => 'setManager', $agency->uuid], ['class' => 'button button-clear']) ?>
                            <?php endif; ?>
                        </div>
                        <div class="manager-box">
                            <?php if ($agency->hasValue('manager')): ?>
                                <strong><?= h($agency->manager->first_name . ' ' . $agency->manager->last_name) ?></strong><br>
                                <small><i class="fas fa-phone"></i> <?= h($agency->manager_phone ?: 'Non renseigné') ?></small> | 
                                <small><i class="fas fa-envelope"></i> <?= h($agency->manager_email) ?></small>
                            <?php else: ?>
                                <p class="text-warning"><i class="fas fa-exclamation-triangle"></i> Aucun manager assigné à cette agence.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="content-section" style="margin-top: 20px;">
                        <div class="section-header">
                            <h3><i class="fas fa-cash-register"></i> <?= __('Caisses de l\'agence') ?></h3>
                            <?= $this->Html->link(__('Nouvelle Caisse'), ['controller' => 'Tills', 'action' => 'add', $agency->uuid], ['class' => 'button button-small']) ?>
                        </div>
                        <?php if (!empty($agency->tills)): ?>
                            <table class="table-compact">
                                <thead>
                                    <tr>
                                        <th>Caisse</th>
                                        <th>Type</th>
                                        <th class="text-right">Solde Actuel</th>
                                        <th class="text-center">Session</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($agency->tills as $till): ?>
                                    <tr>
                                        <td>
                                            <strong><?= h($till->name) ?></strong>
                                            <?php if ($till->is_main): ?>
                                                <span class="main-till-badge" title="Caisse principale de l'agence"><i class="fas fa-star"></i> Principale</span>
                                            <?php endif; ?>
                                            <br><small class="text-muted"><?= h($till->code) ?></small>
                                        </td>
                                        <td>
                                            <?php 
                                                $icon = 'fa-money-bill-wave';
                                                if ($till->type === 'mobile') $icon = 'fa-mobile-alt';
                                                if ($till->type === 'virtual') $icon = 'fa-laptop';
                                            ?>
                                            <span class="till-type-label"><i class="fas <?= $icon ?>"></i> <?= h($till->type) ?></span>
                                        </td>
                                        <td class="text-right font-weight-bold">
                                            <?= $this->Number->format($till->net_balance) ?> <small>F</small>
                                        </td>
                                        <td class="text-center">
                                            <?= $till->is_open ? '<span class="status-open">Ouverte</span>' : '<span class="status-closed">Fermée</span>' ?>
                                        </td>
                                        <td>
                                            <?= $this->Html->link(__('Gérer'), ['controller' => 'Tills', 'action' => 'view', $till->uuid], ['class' => 'link-small-action']) ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-muted"><i class="fas fa-info-circle"></i> Aucune caisse configurée pour cette agence.</p>
                        <?php endif; ?>
                    </div>
                    <div class="content-section" style="margin-top: 20px;">
                        <div class="section-header">
                            <h3><i class="fas fa-users"></i> <?= __('Équipe de l\'agence') ?></h3>
                            <?= $this->Html->link('Ajouter', ['action' => 'assignUser', $agency->uuid], ['class' => 'button button-small']) ?>
                        </div>
                        <table class="table-compact">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Rôle</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($agency->users as $user): ?>
                                <tr>
                                    <td><?= h($user->first_name . ' ' . $user->last_name) ?></td>
                                    <td><span class="role-badge"><?= h($user->role) ?></span></td>
                                    <td><?= $user->connection_status ? '<span class="online">●</span>' : '●' ?></td>
                                    <td><?= $this->Html->link(__('Voir'), ['controller' => 'Users', 'action' => 'view', $user->uuid]) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="column column-40">
                    <div class="content-section side-panel">
                        <h4><i class="fas fa-bolt"></i> <?= __('Actions Rapides') ?></h4>
                        <?= $this->Html->link(__('<i class="fas fa-cash-register"></i> Créer une caisse'), ['controller' => 'Tills', 'action' => 'add', $agency->uuid], ['escape' => false, 'class' => 'button side-button button-outline']) ?>
                    </div>

                    <div class="content-section" style="margin-top: 20px;">
                        <h4><i class="fas fa-info-circle"></i> <?= __('Détails techniques') ?></h4>
                        <ul class="info-list">
                            <li><strong>Devise:</strong> <?= h($agency->currency) ?></li>
                            <li><strong>Statut:</strong> <?= h($agency->status) ?></li>
                            <li><strong>Créée le:</strong> <?= h($agency->created->format('d/m/Y')) ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="related-section" style="margin-top: 30px;">
                <h3><i class="fas fa-bread-slice"></i> Produits actifs dans cette agence</h3>
                <?php if (!empty($agency->products)): ?>
                    <div class="product-grid">
                        <?php foreach ($agency->products as $product): ?>
                            <div class="product-mini-card">
                                <strong><?= h($product->name) ?></strong>
                                <span><?= h($product->code) ?></span>
                                <?= $this->Html->link(__('Détails'), ['controller' => 'Products', 'action' => 'view', $product->uuid], ['class' => 'link-small']) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>Aucun produit assigné.</p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<style>
    .dashboard-header-banner { background: #2c3e50; color: white; padding: 30px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; }
    .kpi-card { background: white; padding: 15px; border-radius: 8px; border: 1px solid #ddd; text-align: center; }
    .kpi-card .value { font-size: 1.4rem; font-weight: bold; color: #3498db; }
    .kpi-card.highlight .value { color: #e74c3c; }
    .content-section { background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #eee; }
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid #f0f0f0; padding-bottom: 10px; }
    .manager-box { background: #f8f9fa; padding: 15px; border-left: 4px solid #3498db; }
    .side-button { width: 100%; text-align: left; margin-bottom: 10px; }
    .table-compact { width: 100%; font-size: 0.9rem; border-collapse: collapse; }
    .table-compact th, .table-compact td { padding: 8px; border-bottom: 1px solid #eee; text-align: left; }
    .text-right { text-align: right !important; }
    .text-center { text-align: center !important; }
    .font-weight-bold { font-weight: bold; }
    .online { color: #2ecc71; font-weight: bold; }
    .role-badge { background: #e1f5fe; color: #0288d1; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem; text-transform: uppercase; }
    
    /* Styles spécifiques ajoutés pour les Caisses */
    .main-till-badge { background: #fff3e0; color: #e65100; font-size: 0.7rem; padding: 1px 6px; border-radius: 4px; border: 1px solid #ffe0b2; margin-left: 5px; font-weight: normal; }
    .till-type-label { font-size: 0.8rem; color: #555; text-transform: capitalize; }
    .status-open { background: #e8f5e9; color: #2e7d32; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
    .status-closed { background: #ffeffee; color: #c62828; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; }
    .link-small-action { font-weight: bold; color: #3498db; font-size: 0.85rem; }
    
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; }
    .product-mini-card { border: 1px solid #eee; padding: 10px; border-radius: 5px; text-align: center; display: flex; flex-direction: column; }
    .link-small { font-size: 0.8rem; margin-top: 5px; }
</style>