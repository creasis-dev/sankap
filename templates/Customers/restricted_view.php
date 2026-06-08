<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\AgenciesCustomer $agencyData
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="customers restricted-view content">
            
            <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; background: #fff; padding: 15px; border-radius: 10px; border: 1px solid #e0e0e0;">
                <div>
                    <h2 class="m-0" style="color: #2c3e50;"><i class="fas fa-store"></i> <?= h($agencyData->customer->name) ?></h2>
                    <small class="text-muted"><?= __('Client rattaché à votre agence') ?></small>
                </div>
                <div class="btn-group">
                    <!-- <?= $this->Html->link(__('<i class="fas fa-cash-register"></i> Encaisser Paiement'), ['controller' => 'Payments', 'action' => 'pointOfSale', '?' => ['customer_id' => $agencyData->customer_id]], ['escape' => false, 'class' => 'button', 'style' => 'background:#27ae60; border:none;']) ?> -->
                    <?= $this->Html->link(__('<i class="fas fa-shopping-cart"></i> Nouvelle commande'), ['controller' => 'Orders', 'action' => 'addStaff', '?' => ['customer_id' => $agencyData->customer_id]], ['escape' => false, 'class' => 'button']) ?>
                    <?= $this->Html->link(__('Retour'), ['action' => 'restricted'], ['class' => 'button button-outline']) ?>
                </div>
            </div>

            <div class="row">
                <div class="column column-40">
                    <div class="card shadow-sm" style="border: none; border-radius: 12px; background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
                        <div style="background: <?= $agencyData->amount_due > 0 ? '#e74c3c' : '#2c3e50' ?>; padding: 20px; color: #fff; text-align: center;">
                            <i class="fas fa-file-invoice-dollar" style="font-size: 2.5rem; margin-bottom: 10px; opacity: 0.8;"></i>
                            <div style="text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;"><?= __('Arriérés à percevoir') ?></div>
                            <div style="font-size: 2.2rem; font-weight: 800;"><?= number_format($agencyData->amount_due, 0, '.', ' ') ?> <small>FCFA</small></div>
                        </div>
                        
                        <div style="padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                <span style="color: #7f8c8d;"><i class="fas fa-percent"></i> <?= __('Ristournes cumulées') ?></span>
                                <span style="font-weight: bold; color: #2980b9; font-size: 1.1rem;"><?= number_format($agencyData->discount_value, 0, '.', ' ') ?> F</span>
                            </div>
                            
                            <div style="padding: 15px; background: #fdf2f2; border-radius: 8px; border: 1px dashed #e74c3c;">
                                <small style="display: block; color: #c0392b; font-weight: bold; margin-bottom: 5px;"><?= __('Plafond de crédit autorisé') ?></small>
                                <div style="font-weight: bold; color: #2c3e50;"><?= number_format($agencyData->debt_limit, 0, '.', ' '). ' '. $agencyData->agency->currency_long ?></div>
                                <div style="height: 6px; background: #eee; border-radius: 3px; margin-top: 8px;">
                                    <?php $percent = min(($agencyData->amount_due / $agencyData->debt_limit) * 100, 100); ?>
                                    <div style="width: <?= $percent ?>%; height: 100%; background: #e74c3c; border-radius: 3px;"></div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="contact-info">
                                <p style="margin-bottom: 8px;"><strong><i class="fas fa-phone"></i></strong> <?= h($agencyData->customer->phone) ?></p>
                                <p style="margin-bottom: 0;"><strong><i class="fas fa-map-marker-alt"></i></strong> <?= h($agencyData->customer->address) ?: __('Pas d\'adresse') ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="column column-60">
                    <div class="card shadow-sm" style="border: 1px solid #eee; border-radius: 12px; background: #fff; overflow: hidden;">
                        <div style="padding: 15px 20px; border-bottom: 1px solid #eee; background: #fcfcfc; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: bold; color: #2c3e50;"><i class="fas fa-shopping-basket"></i> <?= __('Dernières transactions ici') ?></span>
                        </div>
                        <div style="overflow-x: auto;">
                            <table class="table-modern" style="width: 100%;">
                                <thead style="background: #f8f9fa; font-size: 0.8rem; text-transform: uppercase;">
                                    <tr>
                                        <th style="padding: 12px 20px;"><?= __('Date') ?></th>
                                        <th><?= __('Opération') ?></th>
                                        <th class="text-right" style="padding-right: 20px;"><?= __('Montant') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order): ?>
                                    <tr style="border-bottom: 1px solid #f1f1f1;">
                                        <td style="padding: 12px 20px;"><?= $order->created->format('d/m/Y') ?></td>
                                        <td>
                                            <strong><?= __('Commande') ?></strong><br>
                                            <small class="text-muted">Ref: #<?= h($order->status_label) ?></small>
                                        </td>
                                        <td class="text-right font-weight-bold" style="padding-right: 20px; color: #2c3e50;">
                                            <?= number_format($order->total_amount, 0, '.', ' ') ?> F
                                        </td>
                                        <td class="actions">
                                            <?= $this->Html->link(__('<i class="fas fa-eye"></i>'), ['controller' => 'Orders', 'action' => 'view', $order->uuid], ['escape' => false, 'class' => 'btn-action btn-sm', 'title' => 'Détails']) ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if ($recentOrders->isEmpty()): ?>
                                        <tr>
                                            <td colspan="3" class="text-center" style="padding: 40px; color: #999;">
                                                <i class="fas fa-info-circle"></i> <?= __('Aucun historique pour ce client.') ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div style="padding: 15px; background: #f8f9fa; text-align: center; border-top: 1px solid #eee;">
                            <?= $this->Html->link(__('Voir tout l\'historique'), ['controller' => 'Orders', 'action' => 'index', '?' => ['customer_id' => $agencyData->customer_id]], ['style' => 'font-size: 0.8rem; font-weight: bold;']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-group .button { margin-left: 5px; }
    .table-modern td { padding: 12px 10px; vertical-align: middle; }
    .shadow-sm { box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
</style>