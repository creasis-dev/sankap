<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="row">
    <?= $this->element('Orders/sidebar') ?>
    <div class="column column-80">
        <div class="orders form content" style="background: #f4f7f6; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            
            <?= $this->Form->create($order, ['id' => 'order-edit-form']) ?>
            
            <!-- HEADER -->
            <div class="dashboard-header" style="margin-bottom: 25px; border-bottom: 4px solid #2c3e50; padding-bottom: 15px; display: flex; justify-content: space-between; align-items: center;">
                <h3 class="m-0" style="color: #2c3e50;">
                    <i class="fas fa-edit"></i> <?= __('Ajustement Détails Commande') ?><br>
                    <span style="color: #2980b9;">#<?= h($order->order_number) ?></span>
                </h3>
                <div class="status-badge" style="background: #2c3e50; color: #fff; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">
                    Client : <?= h($order->customer->last_name) ?> <?= h($order->customer->first_name) ?>
                </div>
            </div>

            <!-- INFOS FIXES -->
            <div class="row" style="background: #fff; padding: 15px; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 20px;">
                <div class="column column-33">
                    <label style="font-weight: bold; color: #7f8c8d;">Agence :</label>
                    <div style="font-size: 1.1rem; color: #2c3e50;"><?= h($order->agency->name) ?></div>
                </div>
                <div class="column column-33">
                    <label style="font-weight: bold; color: #7f8c8d;">Shift de production :</label>
                    <div style="font-size: 1.1rem; color: #2c3e50;"><?= h($order->production_shift->name ?? 'N/A') ?></div>
                </div>
                <div class="column column-33">
                    <label style="font-weight: bold; color: #7f8c8d;">Date Enregistrement :</label>
                    <div style="font-size: 1.1rem; color: #2c3e50;"><?= $order->created->format('d/m/Y H:i') ?></div>
                </div>
            </div>

            <!-- TABLEAU DES ARTICLES -->
            <div class="card shadow-sm" style="background:#fff; border-radius:8px; border:1px solid #ddd; overflow: hidden;">
                <table class="table-clean" style="width:100%; border-collapse: collapse;">
                    <thead style="background:#2c3e50; color:#fff;">
                        <tr>
                            <th style="padding:12px;" width="30%">Produit</th>
                            <th width="12%" class="text-center">Prix Unitaire</th>
                            <th width="15%" class="text-center">Quantité Commandée</th>
                            <th width="13%" class="text-center">Déjà Livré</th>
                            <th width="12%" class="text-center">Ristourne (U)</th>
                            <th width="15%" class="text-right" style="padding-right: 20px;">Sous-total Net</th>
                            <th width="3%"></th>
                        </tr>
                    </thead>
                    <tbody id="items-container">
                        <?php foreach ($order->order_items as $i => $item): ?>
                        <?php 
                            // Calcul du total déjà livré pour cet item
                            $deliveredQty = 0;
                            if (!empty($item->delivery_note_items)) {
                                foreach ($item->delivery_note_items as $dnItem) {
                                    $deliveredQty += $dnItem->quantity_delivered;
                                }
                            }
                        ?>
                        <tr class="item-row" style="border-bottom: 1px solid #eee;">
                            <td style="padding:15px;">
                                <div style="font-weight: bold; color: #2c3e50;"><?= h($item->product->name) ?></div>
                                <?php if ($item->initial_quantity > 0): ?>
                                    <small style="color: #e67e22;">Initialement : <?= $item->initial_quantity ?></small>
                                <?php endif; ?>
                                <?= $this->Form->hidden("order_items.$i.id") ?>
                                <?= $this->Form->hidden("order_items.$i.product_id") ?>
                                <?= $this->Form->hidden("order_items.$i.initial_quantity") ?>
                            </td>
                            <td>
                                <?= $this->Form->hidden("order_items.$i.unit_price", ['class' => 'price-input', 'value' => $item->unit_price]) ?>
                                <input type="text" class="display-price" style="text-align:center; background: #f9f9f9;" disabled value="<?= number_format($item->unit_price) ?> F">
                            </td>
                            <td>
                                <?= $this->Form->control("order_items.$i.quantity", [
                                    'label' => false,
                                    'class' => 'qty-input',
                                    'style' => 'text-align:center; font-weight: bold; border-color: ' . ($deliveredQty > 0 ? "#e67e22" : "#3498db"),
                                    'min' => $deliveredQty,
                                    'step' => 1,
                                    'data-delivered' => $deliveredQty
                                ]) ?>
                            </td>
                            <td class="text-center">
                                <span class="badge" style="background: <?= $deliveredQty > 0 ? '#fef9e7' : '#f4f6f7' ?>; color: <?= $deliveredQty > 0 ? '#d4ac0d' : '#95a5a6' ?>; padding: 5px 10px; border-radius: 4px; font-weight: bold;">
                                    <?= $deliveredQty ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                    $unitDisc = ($item->quantity > 0) ? ($item->discount_value / $item->quantity) : 0;
                                ?>
                                <input type="hidden" name="order_items[<?= $i ?>][discount_value_unit]" class="disc-input-unit" value="<?= $unitDisc ?>">
                                <input type="hidden" name="order_items[<?= $i ?>][discount_value]" class="discount-output">
                                <input type="number" class="display-disc" style='text-align:center; color: #e74c3c; background: #f9f9f9;' value="<?= $unitDisc ?>" disabled>
                                <!-- Le contrôleur recalculera le discount_value total basé sur la nouvelle quantité -->
                            </td>
                            <td class="text-right" style="padding-right: 20px;">
                                <input type="text" class="subtotal-display" readonly value="0" style="background:none; border:none; text-align:right; font-weight:bold; color:#2c3e50; font-size: 1.1rem;">
                            </td>
                            <td class="text-center">
                                <?php if ($deliveredQty <= 0): ?>
                                    <button type="button" class="remove-row" style="color:#e74c3c; background:none; border:none; cursor:pointer; font-size:1.3rem;">&times;</button>
                                <?php else: ?>
                                    <i class="fas fa-lock" title="Livraison en cours" style="color: #bdc3c7;"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- FOOTER DES CALCULS -->
            <div class="row" style="margin-top:30px; background: #fff; padding: 25px; border-radius: 8px; border: 1px solid #ddd; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <div class="column column-40">
                    <div style="background: #fdf2f2; padding: 15px; border-radius: 6px; border-left: 5px solid #e74c3c;">
                        <span style="color: #7f8c8d; text-transform: uppercase; font-size: 0.8rem; font-weight: bold;">Ristourne Totale</span><br>
                        <span style="color: #e74c3c; font-size: 1.5rem; font-weight: bold;" id="total-discount-global">0</span> <span style="color: #e74c3c;">FCFA</span>
                    </div>
                </div>
                <div class="column column-60 text-right">
                    <div style="margin-bottom: 10px;">
                        <span style="color: #7f8c8d;">Montant déjà payé :</span> 
                        <span style="font-weight: bold; color: #27ae60; font-size: 1.2rem;"><?= number_format($order->amount_paid ?? 0) ?> FCFA</span>
                    </div>
                    
                    <h2 style="margin:0; color: #2c3e50; letter-spacing: -1px;">TOTAL NET : <span id="grand-total" style="color: #2980b9;">0</span> FCFA</h2>
                    
                    <div style="margin-top:20px;">
                        <?= $this->Html->link(__('Annuler'), ['action' => 'view', $order->uuid], ['class' => 'button button-outline', 'style' => 'margin-right: 10px;']) ?>
                        <?= $this->Form->button(__('Mettre à jour la commande'), [
                            'class' => 'button', 
                            'style' => 'background:#27ae60; border:none; padding:12px 40px; font-size:1.1rem; border-radius: 5px;'
                        ]) ?>
                    </div>
                </div>
            </div>
            
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const itemsContainer = document.getElementById('items-container');

    function calculateRow(row) {
        const p = parseFloat(row.querySelector('.price-input').value || 0);
        const q = parseFloat(row.querySelector('.qty-input').value || 0);
        const dUnit = parseFloat(row.querySelector('.disc-input-unit').value || 0);
        const delivered = parseFloat(row.querySelector('.qty-input').dataset.delivered || 0);

        // Alerte visuelle si on tente de descendre sous le livré
        if (q < delivered) {
            row.querySelector('.qty-input').value = delivered;
            alert("Impossible de réduire en dessous de la quantité déjà livrée (" + delivered + ")");
            return calculateRow(row);
        }

        const subNet = p * q;
        const subDisc = q * dUnit;
        row.querySelector('.subtotal-display').value = subNet.toLocaleString('fr-FR');
        row.querySelector('.discount-output').value = subDisc;
        updateGrandTotals();
    }

    function updateGrandTotals() {
        let grandTotal = 0;
        let totalDisc = 0;

        document.querySelectorAll('.item-row').forEach(r => {
            const p = parseFloat(r.querySelector('.price-input').value || 0);
            const q = parseFloat(r.querySelector('.qty-input').value || 0);
            const dUnit = parseFloat(r.querySelector('.disc-input-unit').value || 0);
            
            totalDisc += (dUnit * q);
            grandTotal += (p * q);
        });

        document.getElementById('grand-total').textContent = grandTotal.toLocaleString('fr-FR');
        document.getElementById('total-discount-global').textContent = Math.round(totalDisc).toLocaleString('fr-FR');
    }

    function bindEvents(row) {
        const qtyInput = row.querySelector('.qty-input');
        qtyInput.addEventListener('input', () => calculateRow(row));

        const removeBtn = row.querySelector('.remove-row');
        if (removeBtn) {
            removeBtn.addEventListener('click', () => {
                if(confirm('Supprimer cet article ?')) {
                    row.remove();
                    updateGrandTotals();
                }
            });
        }
    }

    // Initialisation
    document.querySelectorAll('.item-row').forEach(row => {
        bindEvents(row);
        calculateRow(row);
    });
});
</script>

<style>
    .table-clean input { margin-bottom: 0; padding: 8px; height: 40px; border-radius: 4px; border: 1px solid #ddd; }
    .table-clean input:focus { border-color: #2980b9; outline: none; background: #fff !important; }
    .item-row:hover { background: #fdfdfd; }
    .button-outline { color: #7f8c8d; border-color: #7f8c8d; background: transparent; }
    .button-outline:hover { color: #2c3e50; border-color: #2c3e50; background: #eee; }
    .qty-input { width: 80px; }
    .display-price, .display-disc { width: 100px; border: none !important; }
    .badge { font-size: 0.85rem; }
</style>