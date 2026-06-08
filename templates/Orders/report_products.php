<?php
/**
 * @var \App\View\AppView $this
 * @var iterable $results
 */
$this->assign('title', 'Rapport Global Produits');
?>

<div class="orders index content">
    <div class="d-print-none" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem;">
        <div>
            <h2><?= __('Performance Produits') ?></h2>
            <p style="color: #606c76;">Analyse des volumes de ventes et livraisons</p>
        </div>
        <button onclick="window.print()" class="button button-outline">Exporter</button>
    </div>

            <!-- FILTRES (Style CakePHP Natif) -->
            <div class="card d-print-none" style="background: #f4f5f7; padding: 20px; border-radius: 8px; margin-bottom: 2rem;">
                <?= $this->Form->create(null, ['type' => 'get', 'style' => 'margin:0;']) ?>
                <div class="row">
                    <div class="column"><?= $this->Form->control('date_debut', ['label' => 'Du', 'type' => 'date']) ?></div>
                    <div class="column"><?= $this->Form->control('date_fin', ['label' => 'Au', 'type' => 'date']) ?></div>
                    <div class="column"><?= $this->Form->control('agency_id', ['label' => 'Agence', 'options' => $agencies]) ?></div>
                    <div class="column"><?= $this->Form->control('customer_id', ['label' => 'Client', 'options' => $customers, 'empty' => 'Tous']) ?></div>
                </div>
                <div class="row">
                    <div class="column"><?= $this->Form->control('user_id', ['label' => 'Agent', 'options' => $users, 'empty' => 'Tous']) ?></div>
                    <div class="column"><?= $this->Form->control('product_id', ['label' => 'Produit', 'options' => $products, 'empty' => 'Tous']) ?></div>
                    <div class="column"><?= $this->Form->control('status', ['label' => 'Statut', 'options' => $statuses, 'empty' => 'Tous']) ?></div>

                    <div class="column" style="display: flex; align-items: flex-end; gap: 10px;">
                        <button type="submit" class="button" style="margin-bottom: 0; width: 100%;">Filtrer</button>
                        <?= $this->Html->link('Reset', ['action' => 'report'], ['class' => 'button button-clear']) ?>
                    </div>
                </div>
                <?= $this->Form->end() ?>
            </div>

    <!-- TABLEAU DES PRODUITS -->
    <table>
        <thead>
            <tr style="border-bottom: 2px solid #9b4dca;">
                <th>Désignation du Produit</th>
                <th style="text-align: center;">Qté Commandée</th>
                <th style="text-align: center;">Qté Livrée</th>
                <th style="text-align: center;">Reliquat</th>
                <th style="text-align: right;">Chiffre d'Affaires</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $item): 
                $reliquat = $item->total_qty - $item->total_delivered;
            ?>
            <tr>
                <td style="font-weight: bold;"><?= h($item->p_name) ?></td>
                <td style="text-align: center;"><?= number_format($item->total_qty, 2) ?></td>
                <td style="text-align: center; color: #2e7d32;"><?= number_format($item->total_delivered, 2) ?></td>
                <td style="text-align: center; color: <?= $reliquat > 0 ? '#d32f2f' : '#606c76' ?>;">
                    <?= number_format($reliquat, 2) ?>
                </td>
                <td style="text-align: right; font-weight: bold;">
                    <?= number_format($item->total_revenue, 0, '.', ' ') ?> <small>XAF</small>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>   
</div>