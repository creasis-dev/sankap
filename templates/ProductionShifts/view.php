<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionShift $productionShift
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="production-shifts view content">
            
            <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div>
                    <h2 style="margin:0;"><i class="fas fa-industry text-primary"></i> <?= h($productionShift->name) ?></h2>
                    <p style="margin:0; color: #666;"><i class="fas fa-map-marker-alt"></i> <?= h($productionShift->agency->name) ?></p>
                </div>
                <div>
                    <?= $this->Html->link(__('<i class="fas fa-edit"></i> Modifier'), ['action' => 'edit', $productionShift->uuid], ['escape' => false, 'class' => 'button']) ?>
                    <?= $this->Html->link(__('Retour'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
                </div>
            </div>

            <div class="row" style="margin-bottom: 30px;">
                <div class="column">
                    <div class="kpi-card" style="background: #f1f8e9; border-top: 4px solid #4caf50; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <small style="text-transform: uppercase; color: #4caf50; font-weight: bold;">Production Réelle</small>
                        <div style="font-size: 1.8rem; font-weight: bold; color: #2e7d32;">
                            <?= number_format($prodStats->total_produced ?? 0, 0, '.', ' ') ?> <small>unités</small>
                        </div>
                        <small style="color: #666;"><?= $prodStats->session_count ?? 0 ?> sessions de travail</small>
                    </div>
                </div>

                <div class="column">
                    <div class="kpi-card" style="background: #e3f2fd; border-top: 4px solid #2196f3; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <small style="text-transform: uppercase; color: #2196f3; font-weight: bold;">Ventes (Caisse)</small>
                        <div style="font-size: 1.8rem; font-weight: bold; color: #1565c0;">
                            <?= $this->Number->format($salesStats->total_sales ?? 0) ?> <small>FCFA</small>
                        </div>
                        <small style="color: #666;"><?= $salesStats->order_count ?? 0 ?> commandes passées</small>
                    </div>
                </div>

                <div class="column">
                    <div class="kpi-card" style="background: #fff3e0; border-top: 4px solid #ff9800; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <small style="text-transform: uppercase; color: #ff9800; font-weight: bold;">Productivité</small>
                        <div style="font-size: 1.8rem; font-weight: bold; color: #e65100;">
                            <?php 
                                $avg = ($prodStats->total_produced > 0) ? ($salesStats->total_sales / $prodStats->total_produced) : 0;
                                echo number_format($avg, 0, '.', ' ');
                            ?>
                        </div>
                        <small style="color: #666;">FCFA / unité produite</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="column column-33">
                    <div class="card" style="border: 1px solid #ddd; border-radius: 8px; background: white;">
                        <div style="padding: 15px; border-bottom: 1px solid #eee; background: #f8f9fa; font-weight: bold;">
                            <i class="fas fa-clock"></i> Horaires
                        </div>
                        <div style="padding: 20px; text-align: center;">
                            <div style="font-size: 2.2rem; font-weight: bold; color: #34495e;">
                                <?= $productionShift->start_hour->format('H:i') ?>
                                <span style="color: #ccc;">-</span>
                                <?= $productionShift->end_hour->format('H:i') ?>
                            </div>
                            <p class="text-muted">Tranche de rotation</p>
                            <hr>
                            <div style="text-align: left; font-size: 0.9rem;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="column column-66">
                    <div class="card" style="border: 1px solid #ddd; border-radius: 8px; background: white;">
                        <div style="padding: 15px; border-bottom: 1px solid #eee; background: #f8f9fa; font-weight: bold; display: flex; justify-content: space-between;">
                            <span><i class="fas fa-list"></i> Sessions Récentes</span>
                            <?= $this->Html->link('Voir tout', ['controller' => 'ProductionSessions', 'action' => 'index'], ['style' => 'font-size: 0.8rem;']) ?>
                        </div>
                        <div class="table-responsive">
                            <table class="table" style="margin-bottom: 0;">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Ouvrier</th>
                                        <th class="text-right">Produit</th>
                                        <th class="text-right">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentSessions as $session): ?>
                                    <tr>
                                        <td><?= h($session->start_time->format('d/m/Y H:i')) ?></td>
                                        <td><?= h($session->user->username) ?></td>
                                        <td class="text-right font-weight-bold"><?= number_format($session->total_quantity) ?></td>
                                        <td class="text-right">
                                            <span class="badge" style="background: <?= $session->closed_at ? '#95a5a6' : '#2ecc71' ?>; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 0.7rem;">
                                                <?= $session->closed_at ? 'Clôturé' : 'En cours' ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if ($recentSessions->isEmpty()): ?>
                                        <tr><td colspan="4" class="text-center" style="padding: 20px; color: #999;">Aucune session enregistrée.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>