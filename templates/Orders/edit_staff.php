<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 * @var array $agencyProducts Liste des produits : [['id' => 1, 'name' => 'Nom', 'price' => 500], ...]
 */

$userRole = $this->request->getAttribute('identity')->role;
$allowedRoles = ['manager', 'producer', 'cashier'];

if (!in_array($userRole, $allowedRoles)) {
    echo "<div class='alert alert-danger'>Accès non autorisé.</div>";
    return;
}
?>

<!-- Chargement des styles -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

<style>
    .table-clean input { margin-bottom: 0; padding: 8px; height: 40px; border-radius: 4px; border: 1px solid #ddd; width: 100%; }
    .table-clean input:focus { border-color: #2980b9; outline: none; background: #fff !important; }
    .item-row:hover { background: #fdfdfd; }
    .qty-input { width: 90px !important; text-align: center; font-weight: bold; border-color: #3498db !important; }
    .display-price, .display-disc { width: 110px !important; border: none !important; text-align: center; background: #f9f9f9; cursor: not-allowed; }
    .subtotal-display { background: none !important; border: none !important; text-align: right; font-weight: bold; color: #2c3e50; font-size: 1.1rem; width: 130px !important; }
    .remove-row { color: #e74c3c; background: none; border: none; cursor: pointer; font-size: 1.5rem; padding: 0 10px; }
    .remove-row:hover { color: #c0392b; transform: scale(1.2); }
    .badge { background: #f4f6f7; color: #95a5a6; padding: 5px 10px; border-radius: 4px; font-weight: bold; display: inline-block; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .select2-container .select2-selection--single { height: 40px !important; line-height: 40px !important; border: 1px solid #ddd; }
</style>

<div class="row">
    <?= $this->element('Orders/sidebar') ?>
    <div class="column column-80">
        <div class="orders form content" style="background: #f4f7f6; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            
            <?= $this->Form->create($order, ['id' => 'order-edit-form']) ?>
            
            <!-- HEADER SECTION -->
            <div class="dashboard-header" style="margin-bottom: 25px; border-bottom: 4px solid #2c3e50; padding-bottom: 15px; display: flex; justify-content: space-between; align-items: center;">
                <h3 class="m-0" style="color: #2c3e50;">
                    <i class="fas fa-edit"></i> <?= __('Ajustement Commande') ?><br>
                    <span style="color: #2980b9;">#<?= h($order->order_number) ?></span>
                </h3>
                <div style="text-align: right;">
                    <div class="status-badge" style="background: #2c3e50; color: #fff; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; margin-bottom: 10px;">
                        <i class="fas fa-user"></i> <?= h($order->customer->last_name . ' ' . $order->customer->first_name) ?>
                    </div>
                    <button type="button" id="add-product-btn" class="button" style="background: #3498db; border: none; font-size: 0.8rem;">
                        <i class="fas fa-plus"></i> AJOUTER UN PRODUIT
                    </button>
                </div>
            </div>

            <!-- INFOS GÉNÉRALES -->
            <div class="row" style="background: #fff; padding: 15px; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 20px;">
                <div class="column column-33">
                    <?= $this->Form->control('agency_id', ['label' => __('Agence'), 'options' => $agencies, 'disabled' => true]) ?>
                </div>
                <div class="column column-33">
                    <?= $this->Form->control('production_shift_id', ['label' => __('Horaire de Production'), 'options' => $shifts]) ?>
                </div>
                <div class="column column-33">
                    <?= $this->Form->control('created', ['label' => __('Date de la commande')]) ?>
                </div>
            </div>

            <!-- TABLEAU DES ARTICLES -->
            <div class="card shadow-sm" style="background:#fff; border-radius:8px; border:1px solid #ddd; overflow: hidden;">
                <table class="table-clean" style="width:100%; border-collapse: collapse;">
                    <thead style="background:#2c3e50; color:#fff;">
                        <tr>
                            <th style="padding:12px;" width="30%">Produit</th>
                            <th width="12%" class="text-center">Prix Unitaire</th>
                            <th width="15%" class="text-center">Quantité</th>
                            <th width="10%" class="text-center">Livré</th>
                            <th width="12%" class="text-center">Ristourne (U)</th>
                            <th width="18%" class="text-right" style="padding-right: 20px;">Sous-total Net</th>
                            <th width="3%"></th>
                        </tr>
                    </thead>
                    <tbody id="items-container">
                        <?php foreach ($order->order_items as $i => $item): ?>
                        <?php 
                            $deliveredQty = 0;
                            if (!empty($item->delivery_note_items)) {
                                foreach ($item->delivery_note_items as $dnItem) { $deliveredQty += $dnItem->quantity_delivered; }
                            }
                            $unitDisc = ($item->quantity > 0) ? ($item->discount_value / $item->quantity) : 0;
                        ?>
                        <tr class="item-row" style="border-bottom: 1px solid #eee;">
                            <td style="padding:15px;">
                                <div style="font-weight: bold; color: #2c3e50;"><?= h($item->product->name) ?></div>
                                <?= $this->Form->hidden("order_items.$i.id") ?>
                                <?= $this->Form->hidden("order_items.$i.product_id", ['class' => 'product-id']) ?>
                            </td>
                            <td>
                                <?= $this->Form->hidden("order_items.$i.unit_price", ['class' => 'price-input', 'value' => $item->unit_price]) ?>
                                <input type="text" class="display-price" disabled value="<?= number_format($item->unit_price) ?> F">
                            </td>
                            <td>
                                <?= $this->Form->control("order_items.$i.quantity", [
                                    'label' => false, 'class' => 'qty-input', 'min' => $deliveredQty, 'data-delivered' => $deliveredQty
                                ]) ?>
                            </td>
                            <td class="text-center">
                                <span class="badge"><?= $deliveredQty ?></span>
                            </td>
                            <td>
                                <input type="hidden" name="order_items[<?= $i ?>][discount_value_unit]" class="disc-input-unit" value="<?= $unitDisc ?>">
                                <input type="hidden" name="order_items[<?= $i ?>][discount_value]" class="discount-output">
                                <input type="number" class="display-disc" value="<?= $unitDisc ?>" disabled>
                            </td>
                            <td class="text-right" style="padding-right: 20px;">
                                <input type="text" class="subtotal-display" readonly value="0">
                            </td>
                            <td class="text-center">
                                <?php if ($deliveredQty <= 0): ?>
                                    <button type="button" class="remove-row" title="Supprimer">&times;</button>
                                <?php else: ?>
                                    <i class="fas fa-lock" style="color: #bdc3c7;" title="Article déjà partiellement livré"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- FOOTER RÉCAPITULATIF -->
            <div class="row" style="margin-top:30px; background: #fff; padding: 25px; border-radius: 8px; border: 1px solid #ddd;">
                <div class="column column-40">
                    <div style="background: #fdf2f2; padding: 15px; border-radius: 6px; border-left: 5px solid #e74c3c;">
                        <span style="color: #7f8c8d; text-transform: uppercase; font-size: 0.8rem; font-weight: bold;">Ristourne Totale</span><br>
                        <span style="color: #e74c3c; font-size: 1.5rem; font-weight: bold;" id="total-discount-global">0</span> <span style="color: #e74c3c;">FCFA</span>
                    </div>
                </div>
                <div class="column column-60 text-right">
                    <h2 style="margin:0; color: #2c3e50;">TOTAL NET : <span id="grand-total" style="color: #2980b9;">0</span> FCFA</h2>
                    <input type="hidden" name="total_amount" id="hidden-total-amount">
                    <div style="margin-top:20px;">
                        <?= $this->Html->link(__('Annuler'), ['action' => 'view', $order->uuid], ['class' => 'button button-outline']) ?>
                        <?= $this->Form->button(__('Enregistrer les modifications'), ['id' => 'submit-btn', 'class' => 'button', 'style' => 'background:#27ae60; border:none;']) ?>
                    </div>
                </div>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
jQuery(function($) {
    const productsData = <?= json_encode($agencyProducts) ?>;

    function calculateRow(row) {
        const $row = $(row);
        const p = parseFloat($row.find('.price-input').val() || 0);
        const q = parseFloat($row.find('.qty-input').val() || 0);
        const dUnit = parseFloat($row.find('.disc-input-unit').val() || 0);
        const delivered = parseFloat($row.find('.qty-input').data('delivered') || 0);

        if (q < delivered) {
            alert("La quantité ne peut pas être inférieure à la quantité déjà livrée (" + delivered + ")");
            $row.find('.qty-input').val(delivered);
            return calculateRow(row);
        }

        const subNet = p * q;
        const subDisc = q * dUnit;
        
        $row.find('.subtotal-display').val(subNet.toLocaleString('fr-FR'));
        $row.find('.discount-output').val(subDisc);
        updateGrandTotals();
    }

    function updateGrandTotals() {
        let grandTotal = 0;
        let totalDisc = 0;
        
        $('.item-row').each(function() {
            const p = parseFloat($(this).find('.price-input').val() || 0);
            const q = parseFloat($(this).find('.qty-input').val() || 0);
            const dUnit = parseFloat($(this).find('.disc-input-unit').val() || 0);
            totalDisc += (dUnit * q);
            grandTotal += (p * q);
        });

        $('#grand-total').text(grandTotal.toLocaleString('fr-FR'));
        $('#total-discount-global').text(Math.round(totalDisc).toLocaleString('fr-FR'));
        $('#hidden-total-amount').val(grandTotal);
    }

    function bindEvents(row) {
        const $row = $(row);
        
        // Sélection auto du texte au clic
        $row.find('.qty-input').on('focus', function() {
            $(this).select();
        }).on('input', function() {
            calculateRow(row);
        });

        $row.find('.remove-row').on('click', function() {
            if(confirm('Supprimer cet article de la commande ?')) {
                $row.fadeOut(300, function() { $(this).remove(); updateGrandTotals(); });
            }
        });
    }

    // Ajouter une ligne
    $('#add-product-btn').on('click', function() {
        const index = $('.item-row').length;
        let options = '<option value="">-- Choisir un produit --</option>';
        
        $.each(productsData, function(i, p) {
            options += `<option value="${p.id}" data-price="${p.price}">${p.name}</option>`;
        });

        const newRowHtml = `
            <tr class="item-row" style="border-bottom: 1px solid #eee;">
                <td style="padding:15px;">
                    <select name="order_items[${index}][product_id]" class="product-select" required>
                        ${options}
                    </select>
                </td>
                <td>
                    <input type="hidden" name="order_items[${index}][unit_price]" class="price-input" value="0">
                    <input type="text" class="display-price" disabled value="0 F">
                </td>
                <td>
                    <input type="number" name="order_items[${index}][quantity]" class="qty-input" value="1" min="1" data-delivered="0">
                </td>
                <td class="text-center"><span class="badge">0</span></td>
                <td>
                    <input type="hidden" name="order_items[${index}][discount_value_unit]" class="disc-input-unit" value="0">
                    <input type="hidden" name="order_items[${index}][discount_value]" class="discount-output" value="0">
                    <input type="number" class="display-disc" value="0" disabled>
                </td>
                <td class="text-right" style="padding-right: 20px;">
                    <input type="text" class="subtotal-display" readonly value="0">
                </td>
                <td class="text-center"><button type="button" class="remove-row">&times;</button></td>
            </tr>`;

        const $newRow = $(newRowHtml);
        $('#items-container').append($newRow);
        
        // Init Select2
        const $sel = $newRow.find('.product-select').select2({ width: '100%' });
        
        $sel.on('change', function() {
            const $opt = $(this).find(':selected');
            const price = $opt.data('price') || 0;
            $newRow.find('.price-input').val(price);
            $newRow.find('.display-price').val(parseFloat(price).toLocaleString() + ' F');
            calculateRow($newRow[0]);
        });

        bindEvents($newRow[0]);
    });

    // Init au chargement
    $('.item-row').each(function() {
        bindEvents(this);
        calculateRow(this);
    });
});
</script>