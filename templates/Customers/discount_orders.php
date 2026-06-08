<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
 * @var iterable<\App\Model\Entity\Order> $orders
 */

// On injecte le CSS amélioré directement dans le bloc "css" de CakePHP
$this->Html->scriptBlock('', ['block' => true]); // Optionnel : pour la gestion des assets
?>

<?php $this->append('css'); ?>
<style>
    /* --- AMÉLIORATION DU CSS DE BASE DE CAKEPHP --- */
    
    /* Conteneur principal dans l'esprit CakePHP */
    .discount-orders-container {
        margin-top: 2rem;
    }

    /* Amélioration de la structure des cartes */
    .custom-card {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        margin-bottom: 2rem;
        overflow: hidden;
    }

    .custom-card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .custom-card-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: #2d3748;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .custom-card-body {
        padding: 0; /* Permet à la table de toucher les bords sur les côtés si besoin */
    }

    /* Tableaux CakePHP modernisés */
    .table-responsive {
        display: block;
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table.custom-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    table.custom-table th {
        background-color: #f1f5f9;
        color: #475569;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 1rem 1.5rem;
        border-bottom: 2px solid #cbd5e1;
        text-align: left;
    }

    table.custom-table td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.9rem;
        vertical-align: middle;
    }

    table.custom-table tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Badges de Statuts Modernes (sans Bootstrap) */
    .custom-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 9999px;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }
    .badge-primary { background-color: #e0f2fe; color: #0369a1; } /* Nouveau / Bleu */
    .badge-info { background-color: #e0e7ff; color: #4338ca; }    /* Confirmé / Indigo */
    .badge-success { background-color: #dcfce7; color: #15803d; } /* Complété / Vert */
    .badge-warning { background-color: #fef3c7; color: #b45309; } /* Partiel / Orange */
    .badge-danger { background-color: #fee2e2; color: #b91c1c; }  /* Alerte / Rouge */

    /* Typographies spécifiques pour l'argent */
    .text-amount-brut {
        font-weight: 500;
        color: #64748b;
    }
    .text-amount-discount {
        font-weight: 600;
        color: #16a34a; /* Vert CakePHP moderne */
        background-color: #f0fdf4;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        display: inline-block;
    }
    .text-amount-due {
        font-weight: 600;
    }
    .text-amount-due.has-debt {
        color: #dc2626; /* Rouge alerte */
    }

    /* Message si vide */
    .empty-state {
        padding: 3rem 2rem;
        text-align: center;
        color: #94a3b8;
    }
    .empty-state i {
        font-size: 2rem;
        margin-bottom: 1rem;
        display: block;
    }

    /* Style du bouton Retour aligné sur le thème CakePHP (Milligram modifié) */
    .btn-cake-secondary {
        background-color: transparent;
        border: 1px solid #d1d5db;
        color: #4b5563;
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
        font-weight: 500;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
    }
    .btn-cake-secondary:hover {
        background-color: #f9fafb;
        border-color: #9ca3af;
        color: #111827;
    }
</style>
<?php $this->end(); ?>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="discount-orders-container content">
            <div class="custom-card">
                <div class="custom-card-header">
                    <h3 class="custom-card-title">
                        <span style="color: #16a34a;">%</span> 
                        <?= __('Commandes avec ristournes pour : {0} {1}', h($customer->first_name), h($customer->last_name)) ?>
                    </h3>
                    <div>
                        <?= $this->Html->link(
                            __('← Retour'), 
                            ['action' => 'discount'], 
                            ['escape' => false, 'class' => 'btn-cake-secondary']
                        ) ?>
                    </div>
                </div>
                
                <div class="custom-card-body">
                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th><?= __('N° Commande') ?></th>
                                    <th><?= __('Agence') ?></th>
                                    <th><?= __('Date') ?></th>
                                    <th><?= __('Montant Brut') ?></th>
                                    <th><?= __('Ristourne') ?></th>
                                    <th><?= __('Reste à Payer') ?></th>
                                    <th><?= __('Statut') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($orders->isEmpty()): ?>
                                    <tr>
                                        <td colspan="7" class="padding-0">
                                            <div class="empty-state">
                                                <span>ℹ</span> <br>
                                                <?= __('Aucune commande avec ristourne pour ce client.') ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><strong><?= h($order->order_number) ?></strong></td>
                                            <td><?= $order->hasValue('agency') ? h($order->agency->name) : '-' ?></td>
                                            <td><?= $order->created ? $order->created->format('d/m/Y H:i') : '-' ?></td>
                                            <td class="text-amount-brut"><?= number_format((float)$order->total_amount, 2, ',', ' ') ?> FCFA</td>
                                            <td>
                                                <span class="text-amount-discount">
                                                    - <?= number_format((float)$order->total_discount_value, 2, ',', ' ') ?> FCFA
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-amount-due <?= $order->amount_due > 0 ? 'has-debt' : '' ?>">
                                                    <?= number_format((float)$order->amount_due, 2, ',', ' ') ?> FCFA
                                                </span>
                                            </td>
                                            <td>
                                                <?php 
                                                    $badgeClass = 'badge-primary';
                                                    $statusText = __('Inconnu');
                                                    switch($order->status) {
                                                        case 1: $badgeClass = 'badge-primary'; $statusText = __('Nouveau'); break;
                                                        case 3: $badgeClass = 'badge-info'; $statusText = __('Confirmé'); break;
                                                        case 5: $badgeClass = 'badge-success'; $statusText = __('Livré complet'); break;
                                                        case 6: $badgeClass = 'badge-warning'; $statusText = __('Payé partiel'); break;
                                                        case 7: $badgeClass = 'badge-success'; $statusText = __('Payé complet'); break;
                                                        case 0: $badgeClass = 'badge-danger'; $statusText = __('Annulé'); break;
                                                    }
                                                ?>
                                                <span class="custom-badge <?= $badgeClass ?>"><?= $statusText ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>