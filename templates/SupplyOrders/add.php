<?php /** @var \App\View\AppView $this */ ?>

<style>
    .order-container { max-width: 1000px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    .card-order { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.01); }
    .section-title { font-size: 0.95rem; font-weight: 700; color: #0f172a; text-transform: uppercase; margin-bottom: 20px; padding-bottom: 5px; border-bottom: 2px solid #f1f5f9; }
    
    .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-bottom: 15px; }
    .input-box { margin-bottom: 15px; }
    .input-box label { font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 5px; display: block; }
    .input-box input, .input-box select, .input-box textarea { width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; }
    
    /* Table des items */
    .items-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .items-table th { background: #0f172a; color: white; padding: 10px; font-size: 0.85rem; text-align: left; }
    .items-table td { padding: 10px 5px; border-bottom: 1px solid #e2e8f0; }
    
    .btn-danger { background: #ef4444; border-color: #ef4444; color: white; padding: 6px 12px; font-size: 0.8rem; border-radius: 4px; cursor: pointer; }
    .btn-danger:hover { background: #dc2626; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="order-container">

            <div style="margin-bottom: 20px;">
                <h2 style="margin:0; font-weight: 700;">🛒 Émettre un Bon de Commande Fournisseur</h2>
                <span style="color:#64748b; font-size:0.88rem;">Création d'un flux d'achat de matières premières extérieur</span>
            </div>

            <div class="card-order">
                <?= $this->Form->create($supplyOrder) ?>

                <div class="section-title">📄 Informations Générales</div>
                <div class="grid-3">
                    <div class="input-box">
                        <label>Numéro de Commande (Généré)</label>
                        <?= $this->Form->control('order_number', ['label' => false, 'value' => $uniqueRef, 'readonly' => true, 'style' => 'background:#f1f5f9; font-weight:700; color:#0f172a;']) ?>
                    </div>
                    <div class="input-box">
                        <label>Sélectionner le Fournisseur *</label>
                        <?= $this->Form->control('supplier_id', ['label' => false, 'options' => $suppliers, 'empty' => '--- Choisir un fournisseur ---', 'required' => true]) ?>
                    </div>
                    <div class="input-box">
                        <label>Agence Réceptionnaire (Destination) *</label>
                        <?= $this->Form->control('agency_id', ['label' => false, 'options' => $agencies, 'required' => true]) ?>
                    </div>
                </div>

                <div class="grid-3">
                    <div class="input-box">
                        <label>Numéro de Facture Fournisseur (Si déjà reçue)</label>
                        <?= $this->Form->control('invoice_number', ['label' => false, 'placeholder' => 'Ex: FV-00142']) ?>
                    </div>
                    <div class="input-box">
                        <label>Remise accordée par le Fournisseur (F CFA)</label>
                        <?= $this->Form->control('discount_value', ['label' => false, 'type' => 'number', 'value' => '0', 'min' => '0']) ?>
                    </div>
                    <div class="input-box">
                        <label>Acompte versé à la commande (Payé / F CFA)</label>
                        <?= $this->Form->control('amount_paid', ['label' => false, 'type' => 'number', 'value' => '0', 'min' => '0']) ?>
                    </div>
                </div>

                <div class="section-title" style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center;">
                    <span>📦 Matières Premières / Ingrédients commandés</span>
                    <button type="button" id="add-item-btn" class="button button-outline" style="margin:0; padding: 4px 12px; font-size: 0.8rem;">➕ Ajouter un ingrédient</button>
                </div>

                <table class="items-table" id="items-tbody">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Ingrédient</th>
                            <th style="width: 25%;">Prix Unitaire d'Achat</th>
                            <th style="width: 20%;">Quantité Commandée</th>
                            <th style="width: 5%; text-align: center;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="item-row">
                            <td>
                                <?= $this->Form->control('supply_order_items.0.ingredient_id', [
                                    'label' => false, 'type' => 'select', 'options' => $ingredients, 'empty' => '--- Sélectionner ---', 'required' => true
                                ]) ?>
                            </td>
                            <td>
                                <?= $this->Form->control('supply_order_items.0.unit_price', [
                                    'label' => false, 'type' => 'number', 'placeholder' => 'PU d\'achat', 'required' => true, 'min' => '1'
                                ]) ?>
                            </td>
                            <td>
                                <?= $this->Form->control('supply_order_items.0.quantity_ordered', [
                                    'label' => false, 'type' => 'number', 'placeholder' => 'Quantité', 'required' => true, 'step' => '0.01', 'min' => '0.01'
                                ]) ?>
                            </td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-danger remove-item-btn" style="visibility: hidden;">✕</button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="input-box" style="margin-top: 20px;">
                    <label>Notes / Instructions particulières pour la livraison</label>
                    <?= $this->Form->control('notes', ['label' => false, 'type' => 'textarea', 'rows' => 2, 'placeholder' => 'Ex: Marchandises fragiles, livraison attendue avant midi...']) ?>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px; padding-top: 15px; border-top: 1px solid #e2e8f0;">
                    <?= $this->Html->link('Annuler', ['action' => 'activeOrders'], ['class' => 'button button-outline', 'style' => 'margin:0;']) ?>
                    <?= $this->Form->button('💾 Enregistrer le Bon de Commande', ['class' => 'button', 'style' => 'margin:0; background-color: #0f172a; border-color: #0f172a;']) ?>
                </div>

                <?= $this->Form->end() ?>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tbody = document.getElementById('items-tbody').getElementsByTagName('tbody')[0];
        const addBtn = document.getElementById('add-item-btn');
        let rowIndex = 1; // Index de la prochaine ligne

        addBtn.addEventListener('click', function () {
            // Cloner la première ligne existante
            const firstRow = document.querySelector('.item-row');
            const newRow = firstRow.cloneNode(true);

            // Mettre à jour les attributs `name` et `id` pour éviter les collisions d'index de tableau
            const inputs = newRow.querySelectorAll('select, input');
            inputs.forEach(input => {
                input.value = ''; // Réinitialiser le champ vidé
                const nameAttr = input.getAttribute('name');
                if (nameAttr) {
                    // Remplace .0. par le nouvel index .X.
                    input.setAttribute('name', nameAttr.replace(/\[0\]/g, `[${rowIndex}]`));
                }
                const idAttr = input.getAttribute('id');
                if (idAttr) {
                    input.setAttribute('id', idAttr.replace(/-0-/g, `-${rowIndex}-`));
                }
            });

            // Rendre le bouton de suppression de la nouvelle ligne visible
            const removeBtn = newRow.querySelector('.remove-item-btn');
            removeBtn.style.visibility = 'visible';

            // Gérer le clic de suppression sur le nouveau bouton
            removeBtn.addEventListener('click', function () {
                newRow.remove();
            });

            // Injecter la ligne dans le tableau
            tbody.appendChild(newRow);
            rowIndex++;
        });
    });
</script>