<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="customers view content">
            <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <div>
                    <h2 class="m-0" style="color: #2c3e50;"><i class="fas fa-user-tie"></i> <?= h($customer->name) ?></h2>
                    <div style="margin-top: 5px;">
                        <!-- <span class="badge" style="background:#3498db; color:#fff; padding: 5px 10px;">ID: <?= h($customer->uuid) ?></span> -->
                        <?php if ($totalDebt->sum > 0): ?>
                            <span class="badge" style="background:#e74c3c; color:#fff; padding: 5px 10px;"><i class="fas fa-exclamation-triangle"></i> En Dette</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="actions">
                    <?= $this->Html->link(__('<i class="fas fa-edit"></i> Modifier'), ['action' => 'edit', $customer->uuid], ['escape' => false, 'class' => 'button']) ?>
                    <?= $this->Html->link(__('Retour'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
                </div>
            </div>

            <div class="row">
                <div class="column column-33">
                    <div class="card shadow-sm" style="background:#fff; border:1px solid #ddd; border-radius:12px; padding:20px; margin-bottom:20px;">
                        <h4 style="color: #34495e; border-bottom:2px solid #f1f1f1; padding-bottom:10px;"><i class="fas fa-id-card"></i> Fiche Contact</h4>
                        <div style="margin-top: 15px;">
                            <p><strong><i class="fas fa-phone text-primary"></i></strong> <?= h($customer->phone) ?: '<em>Non renseigné</em>' ?></p>
                            <p><strong><i class="fas fa-envelope text-primary"></i></strong> <?= h($customer->email) ?: '<em>Non renseigné</em>' ?></p>
                            <p><strong><i class="fas fa-map-marker-alt text-primary"></i></strong> <?= h($customer->address) ?: '<em>Non renseigné</em>' ?></p>
                        </div>
                    </div>

                    <div class="card shadow-sm" style="background:#fff; border:1px solid #ddd; border-radius:12px; padding:20px;">
                        <h4 style="color: #34495e; border-bottom:2px solid #f1f1f1; padding-bottom:10px;"><i class="fas fa-store-alt"></i> Situation par Agence</h4>
                        <div style="margin-top: 15px;">
                            <?php foreach ($customer->agencies_customers as $ac): ?>
                                <div style="margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                    <div style="font-weight: bold; color: #2c3e50;"><?= h($ac->agency->name) ?></div>
                                    <div style="display: flex; justify-content: space-between; font-size: 0.9rem; margin-top: 5px;">
                                        <span>Dette :</span>
                                        <span class="<?= $ac->amount_due > 0 ? 'text-danger font-weight-bold' : 'text-success' ?>">
                                            <?= number_format($ac->amount_due, 0, '.', ' ') ?> F
                                        </span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; font-size: 0.8rem; color: #7f8c8d;">
                                        <span>Ristournes :</span>
                                        <span><?= number_format($ac->discount_value, 0, '.', ' ') ?> F</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="column column-66">
                    <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:15px; margin-bottom:20px;">
                        <div style="background:#2c3e50; color:#fff; padding:20px; border-radius:12px; text-align: center;">
                            <small style="opacity: 0.8; text-transform: uppercase;">Volume d'affaires</small>
                            <div style="font-size:1.5rem; font-weight:bold; margin-top:5px;"><?= number_format($stats->total_spent ?? 0, 0, '.', ' ') ?> <small>F</small></div>
                        </div>
                        <div style="background:#e74c3c; color:#fff; padding:20px; border-radius:12px; text-align: center;">
                            <small style="opacity: 0.8; text-transform: uppercase;">Dette Globale</small>
                            <div style="font-size:1.5rem; font-weight:bold; margin-top:5px;"><?= number_format($totalDebt->sum ?? 0, 0, '.', ' ') ?> <small>F</small></div>
                        </div>
                        <div style="background:#f1f1f1; color:#2c3e50; padding:20px; border-radius:12px; border:1px solid #ddd; text-align: center;">
                            <small style="opacity: 0.8; text-transform: uppercase;">Commandes</small>
                            <div style="font-size:1.5rem; font-weight:bold; margin-top:5px;"><?= $stats->order_count ?? 0 ?></div>
                        </div>
                    </div>

                    <div class="card shadow-sm" style="background:#fff; border:1px solid #ddd; border-radius:12px; margin-bottom:20px; overflow: hidden;">
                        <div style="padding:15px 20px; border-bottom:1px solid #eee; background: #fcfcfc; font-weight:bold; color: #2c3e50;">
                            <i class="fas fa-trophy text-warning"></i> Top 5 Produits (Fréquence d'achat)
                        </div>
                        <div style="padding:15px 20px;">
                            <?php if (!$topProducts->isEmpty()): ?>
                                <?php foreach ($topProducts as $item): ?>
                                    <div style="display:flex; justify-content:space-between; align-items:center; padding: 10px 0; border-bottom: 1px solid #f9f9f9;">
                                        <span style="font-weight: 500;"><?= h($item->product->name) ?></span>
                                        <span class="badge" style="background: #ebf5fb; color: #2980b9; border-radius: 20px;">
                                            <?= number_format($item->total_qty, 0, '.', ' ') ?> unités
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted text-center"><?= __('Aucune commande enregistrée.') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card shadow-sm" style="background:#fff; border:1px solid #ddd; border-radius:12px; overflow: hidden;">
                        <div style="padding:15px 20px; border-bottom:1px solid #eee; background: #fcfcfc; font-weight:bold; color: #2c3e50;">
                            <i class="fas fa-history"></i> Flux des 10 Dernières Commandes
                        </div>
                        <div style="overflow-x: auto;">
                            <table class="table" style="margin: 0;">
                                <thead style="background: #f8f9fa;">
                                    <tr>
                                        <th style="padding-left: 20px;">Date</th>
                                        <th>Référence</th>
                                        <th class="text-right">Montant</th>
                                        <th class="text-center">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td style="padding-left: 20px;"><?= $order->created->format('d/m/Y') ?></td>
                                        <td><strong><?= $this->Html->link('#' . $order->order_number, ['controller' => 'Orders', 'action' => 'view', $order->uuid]) ?></strong></td>
                                        <td class="text-right font-weight-bold" style="color: #2c3e50;">
                                            <?= number_format($order->total_amount, 0, '.', ' ') ?> F
                                        </td>
                                        <td class="text-center">
                                            <span class="badge" style="background:#2ecc71; color:#fff; font-size:0.7rem;">TERMINÉE</span>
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
</div>

<style>
    .text-danger { color: #e74c3c; }
    .text-success { color: #27ae60; }
    .font-weight-bold { font-weight: bold; }
    .card { transition: transform 0.2s; }
    .table td { vertical-align: middle; }
</style>