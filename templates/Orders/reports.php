<?php
/**
 * @var \App\View\AppView $this
 * @var iterable $orders
 * @var array $stats
 */
    $this->assign('title', 'Rapport d\'Activité');
    $session = $this->request->getSession();
    $role = $session->read('Config.role');
    $agencyId = $session->read('Config.agency_id');
    $companyId = $session->read('Config.company_id');
    
    // Helpers de droits
    $isOwner = ($role === 'owner');
    $isManager = ($role === 'manager');
    $isCashier = ($role === 'cashier');
    $isDeliver = ($role === 'deliver');
?>

        <div class="orders index content">
            <div class="d-print-none" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem;">
                <div>
                    <h2 style="margin: 0;"><?= __('Rapport des Ventes') ?></h2>
                    <p style="color: #606c76; margin: 0; font-size: 0.9rem;">Synthèse globale des performances</p>
                </div>
                <div class="actions">
                    <a class="button button-outline" href="<?= $this->url->build(['controller' => 'Orders', 'action' => 'index']) ?>"><?= __('Retour') ?></a>
                    <button onclick="window.print()" class="button button-outline">
                        <i class="fa fa-print"></i> Imprimer le rapport
                    </button>
                </div>
            </div>

            <!-- GRILLE DE STATS (Simple & Pro) -->
            <div class="row" style="margin-bottom: 2rem; display: flex; gap: 20px;">
                <div class="column" style="border: 1px solid #d1d1d1; border-radius: 8px; padding: 1.5rem; background: #fff;">
                    <small style="text-transform: uppercase; letter-spacing: 1px; color: #606c76;">Commandes</small>
                    <h3 style="margin: 0.5rem 0 0 0; color: #9b4dca;"><?= number_format($stats['count']) ?></h3>
                </div>
                <div class="column" style="border: 1px solid #d1d1d1; border-radius: 8px; padding: 1.5rem; background: #fff;">
                    <small style="text-transform: uppercase; letter-spacing: 1px; color: #606c76;">CA Brut</small>
                    <h3 style="margin: 0.5rem 0 0 0;"><?= number_format($stats['total_brut'], 0, '.', ' ') ?> <small style="font-size: 0.6em;">XAF</small></h3>
                </div>
                <div class="column" style="border: 1px solid #d1d1d1; border-radius: 8px; padding: 1.5rem; background: #fff;">
                    <small style="text-transform: uppercase; letter-spacing: 1px; color: #606c76;">Net Perçu</small>
                    <h3 style="margin: 0.5rem 0 0 0; color: #2e7d32;"><?= number_format($stats['total_net'], 0, '.', ' ') ?> <small style="font-size: 0.6em;">XAF</small></h3>
                </div>
            </div>

            <!-- FILTRES (Style CakePHP Natif) -->
            <div class="card d-print-none" style="background: #f4f5f7; padding: 20px; border-radius: 8px; margin-bottom: 2rem;">
                <?= $this->Form->create(null, ['type' => 'get', 'style' => 'margin:0;']) ?>
                <div class="row">
                    <div class="column"><?= $this->Form->control('date_debut', ['label' => 'Du', 'type' => 'date']) ?></div>
                    <div class="column"><?= $this->Form->control('date_fin', ['label' => 'Au', 'type' => 'date']) ?></div>
                    <div class="column"><?= $this->Form->control('agency_id', ['label' => 'Agence', 'options' => $agencies]) ?></div>
                </div>
                <div class="row">
                    <div class="column"><?= $this->Form->control('customer_id', ['label' => 'Client', 'options' => $customers, 'empty' => 'Tous']) ?></div>
                    <div class="column"><?= $this->Form->control('product_id', ['label' => 'Produit', 'options' => $products, 'empty' => 'Tous']) ?></div>
                    <div class="column"><?= $this->Form->control('status', ['label' => 'Statut', 'options' => $statuses, 'empty' => 'Tous']) ?></div>
                </div>
                <div class="row">
                    <div class="column" style="display: flex; align-items: flex-end; gap: 10px;">
                        <button type="submit" class="button" style="margin-bottom: 0; width: 100%;">Filtrer</button>
                        <?= $this->Html->link('Reset', ['action' => 'report'], ['class' => 'button button-clear']) ?>
                    </div>
                </div>
                <?= $this->Form->end() ?>
            </div>

            <!-- TABLEAU DE DONNÉES (Sans Pagination) -->
            <div class="table-responsive">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="border-bottom: 2px solid #9b4dca;"><?= __('Référence & Date') ?></th>
                            <th style="border-bottom: 2px solid #9b4dca;"><?= __('Client') ?></th>
                            <?php if ($userAgencyId === null): ?>
                                <th style="border-bottom: 2px solid #9b4dca;"><?= __('Agence') ?></th>
                            <?php endif; ?>
                            <th class="text-right" style="border-bottom: 2px solid #9b4dca; text-align: right;"><?= __('Montant Net') ?></th>
                            <th class="text-center" style="border-bottom: 2px solid #9b4dca; text-align: center;"><?= __('Statut') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>
                                <strong><?= h($order->order_number) ?></strong><br>
                                <small style="color: #606c76;"><?= $order->created->format('d/m/Y H:i') ?></small>
                            </td>
                            <td><?= h($order->customer->last_name) ?></td>
                            <?php if ($userAgencyId === null): ?>
                                <td><?= h($order->agency->name ?? '-') ?></td>
                            <?php endif; ?>
                            <td style="text-align: right; font-weight: bold;">
                                <?= number_format($order->total_amount - $order->total_discount_value, 0, '.', ' ') ?>
                            </td>
                            <td style="text-align: center;">
                                <?php
                                $statusStyles = [
                                    5 => 'background: #e8f5e9; color: #2e7d32;', // Succès
                                    0 => 'background: #ffebee; color: #c62828;', // Danger
                                    'default' => 'background: #e3f2fd; color: #1565c0;' // Info
                                ];
                                $style = $statusStyles[$order->status] ?? $statusStyles['default'];
                                ?>
                                <span style="padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; <?= $style ?>">
                                    <?= $statuses[$order->status] ?? 'Inconnu' ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <?php if (count($orders) > 0): ?>
                    <tfoot>
                        <tr style="background: #f4f5f7; font-weight: bold;">
                            <td colspan="<?= ($userAgencyId === null) ? 3 : 2 ?>"><?= __('TOTAUX GÉNÉRAUX') ?></td>
                            <td style="text-align: right; font-size: 1.1rem; color: #9b4dca;">
                                <?= number_format($stats['total_net'], 0, '.', ' ') ?> XAF
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>


<style>
    @media print {
        .d-print-none { display: none !important; }
        .content { border: none !important; padding: 0 !important; }
        table { font-size: 12px; }
        tfoot { display: table-footer-group; }
    }
    .text-right { text-align: right; }
    .text-center { text-align: center; }
    table tr:hover { background: #fafafa; }
</style>