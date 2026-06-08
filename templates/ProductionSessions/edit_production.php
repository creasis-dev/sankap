<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Production $production
 * @var array $ingredients
 * @var array $fullProducts
 */
?>
<div class="row">
    <?= $this->element('Production/sidebar') ?>

    <div class="column column-80">
        <div class="manage-wrapper">
            <div class="dashboard-header">
                <div>
                    <h2 style="margin:0;"><i class="fas fa-tools"></i> <?= __('Ajustement de la Fournée') ?></h2>
                    <p class="text-muted">Débutée le <?= $production->start_time->format('d/m à H:i') ?></p>
                </div>
                <div>
                    <?= $this->Html->link(__('Retour au tableau'), ['action' => 'manage', $production->production_session->uuid], ['class' => 'btn-back']) ?>
                </div>
            </div>

            <?= $this->Form->create($production) ?>

            <div class="row">
                <div class="column column-45">
                    <div class="content-card">
                        <div class="card-header-orange">
                            <i class="fas fa-mortar-pestle"></i> <?= __('Ingrédients (Entrées)') ?>
                        </div>
                        <div class="card-padding">
                            <table class="table-dynamic" id="ingredients-table">
                                <thead>
                                    <tr>
                                        <th>Ingrédient</th>
                                        <th width="120">Quantité</th>
                                        <th width="40"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($production->productions_ingredients)): ?>
                                        <?php foreach ($production->productions_ingredients as $key => $pIng): ?>
                                            <tr>
                                                <td>
                                                    <?= $this->Form->hidden("productions_ingredients.{$key}.id") ?>
                                                    <?php if (!empty($pIng->ingredient_id) && isset($ingredients[$pIng->ingredient_id])): ?>
                                                        <span class="static-name"><?= h($ingredients[$pIng->ingredient_id]) ?></span>
                                                        <?= $this->Form->hidden("productions_ingredients.{$key}.ingredient_id") ?>
                                                    <?php else: ?>
                                                        <?= $this->Form->control("productions_ingredients.{$key}.ingredient_id", [
                                                            'options' => $ingredients, 'label' => false, 'class' => 'input-select', 'empty' => '-- Choisir --'
                                                        ]) ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?= $this->Form->control("productions_ingredients.{$key}.used_quantity", [
                                                        'label' => false, 'class' => 'input-qty', 'type' => 'number', 'step' => '0.001'
                                                    ]) ?>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn-del" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            <button type="button" class="btn-add-line" onclick="addRow('ingredients-table', 'ingredient-template')">
                                <i class="fas fa-plus"></i> <?= __('Ajouter un ingrédient') ?>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="column column-55">
                    <div class="content-card">
                        <div class="card-header-green">
                            <i class="fas fa-bread-slice"></i> <?= __('Produits (Sorties)') ?>
                        </div>
                        <div class="card-padding">
                            <table class="table-dynamic" id="products-table">
                                <thead>
                                    <tr>
                                        <th><?= __('Produit fini') ?></th>
                                        <th width="160"><?= __('Nombre & Totaux') ?></th>
                                        <th width="40"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($production->productions_products as $key => $pProd): ?>
                                        <?php 
                                            $aProd = !empty($pProd->product->agencies_products) ? $pProd->product->agencies_products[0] : null;
                                            $uPrice = $aProd ? $aProd->price : 0;
                                            $uWeight = $aProd ? $aProd->mass_grams : 0;
                                        ?>
                                        <tr class="product-row">
                                            <td>
                                                <?= $this->Form->hidden("productions_products.{$key}.id") ?>
                                                <?= $this->Form->hidden("productions_products.{$key}.product_id", ['value' => $pProd->product_id]) ?>
                                                <span class="static-name"><?= h($pProd->product->name) ?></span>
                                            </td>
                                            <td>
                                                <?= $this->Form->hidden("productions_products.{$key}.unit_price", ['value' => $uPrice, 'class' => 'unit-price']) ?>
                                                <?= $this->Form->hidden("productions_products.{$key}.unit_weight", ['value' => $uWeight, 'class' => 'unit-weight']) ?>
                                                <?= $this->Form->hidden("productions_products.{$key}.total_price", ['class' => 'total-price']) ?>
                                                <?= $this->Form->hidden("productions_products.{$key}.total_weight", ['class' => 'total-weight']) ?>

                                                <?= $this->Form->control("productions_products.{$key}.quantity", [
                                                    'label' => false, 
                                                    'class' => 'input-qty product-quantity', 
                                                    'type' => 'number',
                                                    'default' => $pProd->quantity
                                                ]) ?>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn-del" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <button type="button" class="btn-add-line" onclick="addRow('products-table', 'product-template')">
                                <i class="fas fa-plus"></i> <?= __('Ajouter un produit') ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-actions" style="display: flex; gap: 10px; margin-top: 30px;">
                <button type="submit" class="btn-save-main" style="flex: 2;">
                    <i class="fas fa-check-circle"></i> <?= __('Enregistrer les modifications') ?>
                </button>

                <?php if (!empty($production->productions_products)): ?>
                    <button type="button" class="btn-finish" onclick="openFinishModal()" style="flex: 1; background: #27ae60; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">
                        <i class="fas fa-flag-checkered"></i> <?= __('Terminer la production') ?>
                    </button>
                <?php endif; ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<div id="finishModal" class="custom-modal" style="display:none;">
    <div class="modal-content">
        <h3><i class="fas fa-info-circle"></i> Clôture de la production</h3>
        <p>Veuillez confirmer la <strong>quantité totale de farine</strong> utilisée (en kg) :</p>
        
        <?= $this->Form->create(null, ['url' => ['action' => 'finish', $production->uuid]]) ?>
            <input type="number" name="final_flour_quantity" step="0.01" class="input-qty" placeholder="Ex: 25.5" required style="width: 100%; font-size: 1.5rem; margin: 15px 0;">
            
            <div style="display:flex; gap:10px;">
                <button type="button" class="btn-back" onclick="closeFinishModal()" style="flex:1;"><?= __('Annuler') ?></button>
                <button type="submit" class="btn-save-main" style="flex:1; background:#27ae60;"><?= __('Confirmer & Terminer') ?></button>
            </div>
        <?= $this->Form->end() ?>
    </div>
</div>
<script type="text/template" id="ingredient-template">
    <tr>
        <td>
            <select name="productions_ingredients[{index}][ingredient_id]" class="input-select">
                <option value=""><?= __('Choisir...') ?></option>
                <?php foreach ($ingredients as $id => $name): ?>
                    <option value="<?= $id ?>"><?= h($name) ?></option>
                <?php endforeach; ?>
            </select>
        </td>
        <td><input type="number" name="productions_ingredients[{index}][used_quantity]" class="input-qty" step="0.001"></td>
        <td class="text-center"><button type="button" class="btn-del" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
    </tr>
</script>

<script type="text/template" id="product-template">
    <tr class="product-row">
        <td>
            <select name="productions_products[{index}][product_id]" class="input-select product-selector">
                <option value="" data-price="0" data-weight="0"><?= __('Choisir...') ?></option>
                <?php foreach ($fullProducts as $p): ?>
                    <?php 
                        // On récupère le prix de la première agence trouvée
                        $aProd = !empty($p->agencies_products) ? $p->agencies_products[0] : null;
                    ?>
                    <option value="<?= $p->id ?>" 
                            data-price="<?= $aProd ? $aProd->price : 0 ?>" 
                            data-weight="<?= $aProd ? $aProd->mass_grams : 0 ?>">
                        <?= h($p->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td>
            <input type="hidden" name="productions_products[{index}][unit_price]" class="unit-price" value="0">
            <input type="hidden" name="productions_products[{index}][unit_weight]" class="unit-weight" value="0">
            <input type="hidden" name="productions_products[{index}][total_weight]" class="total-weight" value="0">
            <input type="hidden" name="productions_products[{index}][total_price]" class="total-price" value="0">
            
            <input type="number" name="productions_products[{index}][quantity]" class="input-qty product-quantity" placeholder="0" min="0">
            
        </td>
        <td class="text-center">
            <button type="button" class="btn-del" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button>
        </td>
    </tr>
</script>

<script>
    function openFinishModal() {
        document.getElementById('finishModal').style.display = 'flex';
    }

    function closeFinishModal() {
        document.getElementById('finishModal').style.display = 'none';
    }

    let rowIndex = 100;

    function addRow(tableId, templateId) {
        const tableBody = document.querySelector('#' + tableId + ' tbody');
        const template = document.getElementById(templateId).innerHTML;
        const newRow = template.replace(/{index}/g, rowIndex);
        tableBody.insertAdjacentHTML('beforeend', newRow);
        rowIndex++;
    }

    document.addEventListener('DOMContentLoaded', function() {
        /**
         * FONCTION DE CALCUL
         */
        function calculateRowTotals(row) {
            const qtyInput = row.querySelector('.product-quantity');
            if (!qtyInput) return;

            const qty = parseFloat(qtyInput.value) || 0;
            const uPrice = parseFloat(row.querySelector('.unit-price').value) || 0;
            const uWeight = parseFloat(row.querySelector('.unit-weight').value) || 0;

            const totalPrice = (qty * uPrice).toFixed(2);
            const totalWeight = (qty * uWeight).toFixed(2);

            // Mise à jour des inputs pour le serveur
            row.querySelector('.total-price').value = totalPrice;
            row.querySelector('.total-weight').value = totalWeight;

            // Mise à jour des badges visuels
            const badgePrice = row.querySelector('.badge-total-price');
            const badgeWeight = row.querySelector('.badge-total-weight');
            if(badgePrice) badgePrice.innerText = totalPrice;
            if(badgeWeight) badgeWeight.innerText = totalWeight;
        }

        /**
         * ÉCOUTEUR : Changement de produit (Nouvelle ligne)
         */
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('product-selector')) {
                const row = e.target.closest('.product-row');
                const selected = e.target.options[e.target.selectedIndex];
                
                // On met à jour les unités depuis les data-attributes
                row.querySelector('.unit-price').value = selected.dataset.price || 0;
                row.querySelector('.unit-weight').value = selected.dataset.weight || 0;
                
                calculateRowTotals(row);
            }
        });

        /**
         * ÉCOUTEUR : Saisie de quantité
         */
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('product-quantity')) {
                const row = e.target.closest('.product-row');
                calculateRowTotals(row);
            }
        });

        // Calcul initial pour toutes les lignes déjà présentes
        document.querySelectorAll('.product-row').forEach(row => calculateRowTotals(row));
    });
</script>

<style>
    .manage-wrapper { background: #f4f7f6; padding: 20px; border-radius: 12px; }
    .content-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; min-height: 300px; }
    .card-padding { padding: 20px; }
    .card-header-orange { background: #e67e22; color: white; padding: 12px 20px; font-weight: bold; }
    .card-header-green { background: #27ae60; color: white; padding: 12px 20px; font-weight: bold; }
    .table-dynamic { width: 100%; border-collapse: collapse; }
    .table-dynamic th { font-size: 0.7rem; text-transform: uppercase; color: #95a5a6; padding-bottom: 10px; border-bottom: 2px solid #eee; }
    .table-dynamic td { padding: 12px 0; border-bottom: 1px solid #f8f9fa; vertical-align: middle; }
    .input-qty { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; text-align: center; font-weight: bold; }
    .input-select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
    .display-totals { font-size: 0.75rem; color: #718096; margin-top: 5px; font-weight: 500; background: #edf2f7; padding: 2px 8px; border-radius: 4px; display: inline-block; }
    .badge-total-price, .badge-total-weight { color: #2d3748; font-weight: bold; }
    .btn-add-line { width: 100%; margin-top: 15px; padding: 10px; background: #fff; border: 1px dashed #cbd5e0; color: #4a5568; cursor: pointer; border-radius: 6px; }
    .btn-add-line:hover { background: #f7fafc; border-color: #a0aec0; }
    .btn-del { color: #e53e3e; border: none; background: none; cursor: pointer; }
    .btn-save-main { background: #2c3e50; color: white; border: none; padding: 15px 40px; border-radius: 8px; font-weight: bold; cursor: pointer; width: 100%; }
    .static-name { font-weight: 600; color: #2d3748; display: block; margin-bottom: 5px; }
    .custom-modal {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.6);
        display: flex; align-items: center; justify-content: center;
        z-index: 9999;
    }
    .modal-content {
        background: white; padding: 30px; border-radius: 12px;
        width: 400px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    .btn-finish:hover { opacity: 0.9; transform: translateY(-1px); }
</style>