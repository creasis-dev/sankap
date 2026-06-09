<?php /** @var \App\View\AppView $this */ ?>

<style>
    .order-container { max-width: 1000px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    .card-order { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.01); }
    .section-title { font-size: 0.95rem; font-weight: 700; color: #0f172a; text-transform: uppercase; margin-bottom: 20px; padding-bottom: 5px; border-bottom: 2px solid #f1f5f9; }
    
    .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-bottom: 15px; }
    .input-box { margin-bottom: 15px; }
    .input-box label { font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 5px; display: block; }
    .input-box input, .input-box select, .input-box textarea { width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; }
    
    .items-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .items-table th { background: #0f172a; color: white; padding: 10px; font-size: 0.85rem; text-align: left; }
    .items-table td { padding: 10px 5px; border-bottom: 1px solid #e2e8f0; }
    
    .btn-danger { background: #ef4444; border-color: #ef4444; color: white; padding: 6px 12px; font-size: 0.8rem; border-radius: 4px; cursor: pointer; border: none; }
    .btn-danger:hover { background: #dc2626; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="order-container">

            <div style="margin-bottom: 20px;">
                <h2 style="margin:0; font-weight: 700;">✏️ Modifier le Bon de Commande : <?= h($supplyOrder->order_number) ?></h2>
                <span style="color:#64748b; font-size:0.88rem;">Ajustement des quantités, prix ou statuts financiers de la commande</span>
            </div>

            <div class="card-order">
                <?= $this->Form->create($supplyOrder) ?>

                <div class="section-title">📄 Entête & Conditions</div>
                <div class="grid-3">
                    <div class="input-box">
                        <label>Numéro de Commande (Bloqué)</label>
                        <?= $this->Form->control('order_number', ['label' => false, 'readonly' => true, 'style' => 'background:#f1f5f9; font-weight:700; color:#0f172a;']) ?>
                    </div>
                    <div class="input-box">
                        <label>Changer de Fournisseur *</label>
                        <?= $this->Form->control('supplier_id', ['label' => false, 'options' => $suppliers, 'required' => true]) ?>
                    </div>
                    <div class="input-box">
                        <label>Agence Destinataire *</label>
                        <?= $this->Form->control('agency_id', ['label' => false, 'options' => $agencies, 'required' => true]) ?>
                    </div>
                </div>

                <div class="grid-3">
                    <div class="input-box">
                        <label>Numéro de Facture Fournisseur</label>
                        <?= $this->Form->control('invoice_number', ['label' => false]) ?>
                    </div>
                    <div class="input-box">
                        <label>Remise Accordée (F CFA)</label>
                        <?= $this->Form->control('discount_value', ['label' => false, 'type' => 'number', 'min' => '0']) ?>
                    </div>
                    <div class="input-box">
                        <label>Acompte / Montant déjà versé (F CFA)</label>
                        <?= $this->Form->control('amount_paid', ['label' => false, 'type' => 'number', 'min' => '0']) ?>
                    </div>
                </div>

                <div class="section-title" style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center;">
                    <span>📦 Nomenclature des Ingrédients</span>
                    <button type="button" id="add-item-btn" class="button button-outline" style="margin:0; padding: 4px 12px; font-size: 0.8rem;">➕ Ajouter un ingrédient</button>
                </div>

                <table class="items-table" id="items-table-root">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Ingrédient</th>
                            <th style="width: 25%;">Prix Unitaire d'Achat</th>
                            <th style="width: 20%;">Quantité Commandée</th>
                            <th style="width: 5%; text-align: center;"></th>
                        </tr>
                    </thead>
                    <tbody id="items-tbody">
                        <?php foreach ($supplyOrder->supply_order_items as $key => $item): ?>
                            <tr class="item-row">
                                <?= $this->Form->control("supply_order_items.{$key}.id", ['type' => 'hidden']) ?>
                                
                                <?= $this->Form->control("supply_order_items.{$key}._delete", ['type' => 'hidden', 'value' => '0', 'class' => 'delete-flag']) ?>
                                
                                <td>
                                    <?= $this->Form->control("supply_order_items.{$key}.ingredient_id", [
                                        'label' => false, 'type' => 'select', 'options' => $ingredients, 'required' => true, 'class' => 'ingredient-select'
                                    ]) ?>
                                </td>
                                <td>
                                    <?= $this->Form->control("supply_order_items.{$key}.unit_price", [
                                        'label' => false, 'type' => 'number', 'required' => true, 'min' => '1', 'class' => 'price-input'
                                    ]) ?>
                                </td>
                                <td>
                                    <?= $this->Form->control("supply_order_items.{$key}.quantity_ordered", [
                                        'label' => false, 'type' => 'number', 'required' => true, 'step' => '0.01', 'min' => '0.01', 'class' => 'qty-input'
                                    ]) ?>
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-danger remove-item-btn">✕</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="input-box" style="margin-top: 20px;">
                    <label>Notes & Instructions logistiques</label>
                    <?= $this->Form->control('notes', ['label' => false, 'type' => 'textarea', 'rows' => 2]) ?>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px; padding-top: 15px; border-top: 1px solid #e2e8f0;">
                    <?= $this->Html->link('Annuler', ['action' => 'activeOrders'], ['class' => 'button button-outline', 'style' => 'margin:0;']) ?>
                    <?= $this->Form->button('💾 Mettre à jour la Commande', ['class' => 'button', 'style' => 'margin:0; background-color: #0f172a; border-color: #0f172a;']) ?>
                </div>

                <?= $this->Form->end() ?>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tbody = document.getElementById('items-tbody');
        const addBtn = document.getElementById('add-item-btn');
        
        // Initialise l'index global basé sur le nombre de lignes initiales
        let rowIndex = document.querySelectorAll('.item-row').length;

        // Fonction pour lier l'action de suppression sur une ligne
        function bindRemoveEvent(row) {
            const btn = row.querySelector('.remove-item-btn');
            btn.addEventListener('click', function () {
                const deleteFlag = row.querySelector('.delete-flag');
                
                if (deleteFlag) {
                    // Cas 1 : L'article existe en BDD, on lève le drapeau _delete à 1 et masque la ligne
                    deleteFlag.value = '1';
                    row.style.display = 'none';
                    
                    // On retire le paramètre 'required' des inputs masqués pour ne pas bloquer la soumission HTML5
                    row.querySelectorAll('.ingredient-select, .price-input, .qty-input').forEach(input => {
                        input.removeAttribute('required');
                    });
                } else {
                    // Cas 2 : C'est une nouvelle ligne ajoutée à la main non sauvegardée, on la détruit directement
                    row.remove();
                }
                checkMinimumLines();
            });
        }

        // Sécurité visuelle : Empêcher de cacher la seule ligne restante
        function checkMinimumLines() {
            const visibleRows = Array.from(document.querySelectorAll('.item-row')).filter(row => row.style.display !== 'none');
            visibleRows.forEach(row => {
                const btn = row.querySelector('.remove-item-btn');
                if (visibleRows.length === 1) {
                    btn.style.visibility = 'hidden';
                } else {
                    btn.style.visibility = 'visible';
                }
            });
        }

        // Attacher l'écouteur de suppression aux lignes générées au chargement initial
        document.querySelectorAll('.item-row').forEach(row => {
            bindRemoveEvent(row);
        });
        checkMinimumLines();

        // Événement d'ajout d'une nouvelle ligne d'ingrédient
        addBtn.addEventListener('click', function () {
            // On prend le premier modèle de ligne existant pour le cloner
            const firstRow = document.querySelector('.item-row');
            if (!firstRow) return;

            const newRow = firstRow.cloneNode(true);

            // Nettoyage impératif des éléments d'identification CakePHP de l'ancienne ligne
            const hiddenId = newRow.querySelector('input[name*="[id]"]');
            if (hiddenId) hiddenId.remove();
            
            const hiddenDelete = newRow.querySelector('.delete-flag');
            if (hiddenDelete) hiddenDelete.remove();

            // S'assurer que la nouvelle ligne soit visible (au cas où le modèle copié était masqué)
            newRow.style.display = '';

            // Mise à jour des attributs "name" et "id" avec le nouvel index
            const inputs = newRow.querySelectorAll('select, input');
            inputs.forEach(input => {
                input.value = ''; 
                input.setAttribute('required', 'required'); // Remettre le requis obligatoire
                
                const nameAttr = input.getAttribute('name');
                if (nameAttr) {
                    input.setAttribute('name', nameAttr.replace(/\[\d+\]/g, `[${rowIndex}]`));
                }
                const idAttr = input.getAttribute('id');
                if (idAttr) {
                    input.setAttribute('id', idAttr.replace(/-\d+-/g, `-${rowIndex}-`));
                }
            });

            // Lier l'événement de suppression à la nouvelle ligne et l'insérer
            bindRemoveEvent(newRow);
            tbody.appendChild(newRow);
            
            rowIndex++;
            checkMinimumLines();
        });
    });
</script>