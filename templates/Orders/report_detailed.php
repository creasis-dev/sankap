<?php
/**
 * @var \App\View\AppView $this
 * @var iterable $results
 */
$this->assign('title', 'Rapport Détaillé par Client');
?>

<div class="orders index content">
    <div class="d-print-none" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem;">
        <div>
            <h2><?= __('Rapport Détaillé') ?></h2>
            <p style="color: #606c76;">Ventes groupées par client et par date</p>
        </div>
        <button onclick="window.print()" class="button button-outline">Imprimer</button>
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

    <!-- TABLEAU DE DONNÉES -->
    <table style="width: 100%;">
        <thead>
            <tr>
                <th>Client</th>
                <th>Date d'achat</th>
                <th style="text-align: center;">Volume (Qté)</th>
                <th style="text-align: right;">Montant Brut</th>
                <th style="text-align: right;">Ristournes</th>
                <th style="text-align: right;">Total Net</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grandTotal = 0;
            foreach ($orders as $row): 
                $net = $row->total - $row->discount;
                $grandTotal += $net;
            ?>
            <tr>
                <td><strong><?= h($row->customer_name) ?></strong> <?= h($row->customer_first) ?></td>
                <td><?= date('d/m/Y', strtotime($row->date)) ?></td>
                <td style="text-align: center;"><?= number_format($row->qty, 2) ?></td>
                <td style="text-align: right;"><?= number_format($row->total, 0, '.', ' ') ?></td>
                <td style="text-align: right; color: #d32f2f;">- <?= number_format($row->discount, 0, '.', ' ') ?></td>
                <td style="text-align: right; font-weight: bold;"><?= number_format($net, 0, '.', ' ') ?> XAF</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot style="background: #f4f5f7; font-weight: bold;">
            <tr>
                <td colspan="5" style="text-align: right;">TOTAL GÉNÉRAL NET :</td>
                <td style="text-align: right; color: #9b4dca; font-size: 1.2rem;">
                    <?= number_format($grandTotal, 0, '.', ' ') ?> XAF
                </td>
            </tr>
        </tfoot>
    </table>
</div>