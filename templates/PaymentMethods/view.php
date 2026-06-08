<?php
/** @var \App\View\AppView $this @var \App\Model\Entity\PaymentMethod $paymentMethod */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="payment-methods view content">
            
            <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2><i class="fas <?= $this->getIconForMethod($paymentMethod->name) ?>"></i> <?= h($paymentMethod->name) ?></h2>
                <div>
                    <?= $this->Html->link(__('Modifier'), ['action' => 'edit', $paymentMethod->id], ['class' => 'button']) ?>
                    <?= $this->Html->link(__('Retour'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
                </div>
            </div>

            <div class="kpi-row" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;">
                <div class="kpi-card" style="background: #f1f8e9; border-left: 5px solid #8bc34a; padding: 20px; border-radius: 8px;">
                    <small><?= __('Volume Total Encaissé') ?></small>
                    <div style="font-size: 1.8rem; font-weight: bold; color: #33691e;">
                        <?= $this->Number->format($stats['total_ever']) ?> <small>FCFA</small>
                    </div>
                </div>
                <div class="kpi-card" style="background: #e1f5fe; border-left: 5px solid #03a9f4; padding: 20px; border-radius: 8px;">
                    <small><?= __('Nombre de Transactions') ?></small>
                    <div style="font-size: 1.8rem; font-weight: bold; color: #01579b;">
                        <?= $stats['transaction_count'] ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="column column-40">
                    <div class="card" style="border: 1px solid #ddd; border-radius: 8px; background: #fff;">
                        <div style="padding: 15px; border-bottom: 1px solid #eee; font-weight: bold; background: #f8f9fa;">
                            <?= __('Paramètres de Configuration') ?>
                        </div>
                        <div style="padding: 20px;">
                            <table class="vertical-table">
                                <tr>
                                    <th><?= __('Statut') ?></th>
                                    <td><?= $paymentMethod->status ? '<span class="badge-success">Actif</span>' : '<span class="badge-danger">Inactif</span>' ?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Référence ID') ?></th>
                                    <td><?= $paymentMethod->requires_reference ? '✅ Obligatoire' : '❌ Non requise' ?></td>
                                </tr>
                                <tr>
                                    <th><?= __('Créé le') ?></th>
                                    <td><?= h($paymentMethod->created->format('d/m/Y H:i')) ?></td>
                                </tr>
                            </table>
                            <div style="margin-top: 20px;">
                                <strong><?= __('Note / Instructions :') ?></strong>
                                <p style="color: #666; font-style: italic; margin-top: 10px;">
                                    <?= h($paymentMethod->note) ?: __('Aucune instruction.') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="column column-60">
                    <div class="card" style="border: 1px solid #ddd; border-radius: 8px; background: #fff;">
                        <div style="padding: 15px; border-bottom: 1px solid #eee; font-weight: bold; background: #f8f9fa;">
                            <?= __('10 Dernières Transactions') ?>
                        </div>
                        <div class="table-responsive" style="padding: 0;">
                            <table class="table" style="margin-bottom: 0;">
                                <thead>
                                    <tr style="font-size: 0.85rem;">
                                        <th>Date</th>
                                        <th>Commande</th>
                                        <th>Caissier</th>
                                        <th class="text-right">Montant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentPayments as $payment): ?>
                                    <tr style="font-size: 0.9rem;">
                                        <td><?= h($payment->created->format('d/m/y H:i')) ?></td>
                                        <td><?= $this->Html->link('#' . $payment->order->id, ['controller' => 'Orders', 'action' => 'view', $payment->order->id]) ?></td>
                                        <td><?= h($payment->user->username) ?></td>
                                        <td class="text-right font-weight-bold"><?= $this->Number->format($payment->amount) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if ($recentPayments->isEmpty()): ?>
                                    <tr>
                                        <td colspan="4" class="text-center" style="padding: 20px; color: #999;">Aucun paiement enregistré pour le moment.</td>
                                    </tr>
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

<style>
    .badge-success { background: #4caf50; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; }
    .badge-danger { background: #f44336; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; }
    .vertical-table th { width: 40%; text-align: left; font-size: 0.9rem; color: #777; padding: 8px 0; }
    .vertical-table td { font-weight: bold; font-size: 0.9rem; padding: 8px 0; }
</style>