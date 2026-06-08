<?php /** @var \App\View\AppView $this */ ?>

<style>
    /* Intégration harmonieuse avec le système de grille CakePHP / Milligram */
    .transfer-main-content {
        background: #ffffff;
        border: 1px solid var(--border-color, #e3e6f0);
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    
    /* Titre et actions alignés */
    .transfer-header-block {
        display: flex; 
        flex-direction: column; 
        gap: 10px; 
        margin-bottom: 25px;
    }
    
    /* Cartes produits plus compactes et esthétiques */
    .product-request-card {
        background: #fafafa;
        border: 1px solid #e2e8f0;
        border-left: 4px solid var(--success-color, #4caf50);
        border-radius: 6px;
        padding: 15px;
        margin-bottom: 15px;
        transition: transform 0.2s;
    }
    
    .product-request-card:focus-within {
        transform: scale(1.01);
        border-color: #cbd5e1;
    }

    .delete-row-container {
        text-align: right;
        margin-top: 10px;
        padding-top: 5px;
        border-top: 1px dashed #e2e8f0;
    }

    @media (min-width: 768px) {
        .transfer-header-block {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }
        .product-inputs-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 15px;
        }
        .product-inputs-grid .form-group {
            margin-bottom: 0;
        }
    }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>
    
    <div class="column column-80">
        <div class="transfer-container transfer-main-content">
            
            <div class="transfer-header-block">
                <h2 style="margin: 0;">📝 Créer une Demande de Stock</h2>
                <?= $this->Html->link('❌ Annuler', ['controller' => 'Ingredients', 'action' => 'dashboard'], ['class' => 'button button-outline button-small', 'style' => 'margin: 0; width: auto;']) ?>
            </div>

            <?= $this->Form->create($ingredientTransfer) ?>

            <div class="mobile-card" style="background: #f1f5f9; border-left: 4px solid var(--primary-color, #2196f3); margin-bottom: 20px; padding: 15px; border-radius: 6px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="color: #475569; margin-bottom: 2px;">🏢 Agence Demandeuse (Vous) :</label>
                    <div style="font-size: 1.1rem; font-weight: bold; color: #0f172a;">
                        <?= h($this->request->getAttribute('identity')->get('agency_name') ?? 'Votre Agence') ?>
                    </div>
                </div>
            </div>

            <div class="mobile-card" style="margin-bottom: 25px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label>📝 Note / Commentaire urgent :</label>
                    <?= $this->Form->control('notes', [
                        'type' => 'textarea', 
                        'rows' => 2, 
                        'label' => false, 
                        'placeholder' => 'Ex: Rupture imminente sur le pain burger pour ce soir...'
                    ]) ?>
                </div>
            </div>

            <h3 style="border-bottom: 2px solid #f1f5f9; padding-bottom: 8px; margin-bottom: 15px;">🌾 Ingrédients demandés</h3>
            
            <div id="dynamic-items-list">
                <?php foreach ($ingredientTransfer->ingredient_transfer_items as $index => $item): ?>
                    <div class="product-request-card item-product-row">
                        <div class="product-inputs-grid">
                            <div class="form-group">
                                <label>Produit :</label>
                                <?= $this->Form->control("ingredient_transfer_items.{$index}.ingredient_id", [
                                    'options' => $ingredients,
                                    'empty' => '-- Choisir un ingrédient --',
                                    'label' => false,
                                    'required' => true,
                                    'class' => 'js-select-ingredient'
                                ]) ?>
                            </div>

                            <div class="form-group">
                                <label>Quantité souhaitée :</label>
                                <?= $this->Form->number("ingredient_transfer_items.{$index}.quantity", [
                                    'step' => '0.01',
                                    'min' => '0.01',
                                    'label' => false,
                                    'required' => true,
                                    'placeholder' => '0.00',
                                    'class' => 'js-input-qty'
                                ]) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="button" id="btn-add-product" class="button button-outline" style="width: 100%; margin-bottom: 25px; background: #ffffff; border-style: dashed;">
                ➕ Ajouter un autre produit à cette demande
            </button>

            <?= $this->Form->button(__('🚀 Publier la Demande de Transfert'), [
                'class' => 'button', 
                'style' => 'background-color: var(--success-color, #4caf50); border-color: var(--success-color, #4caf50); width: 100%;'
            ]) ?>
            
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowIndex = <?= count($ingredientTransfer->ingredient_transfer_items) ?>;
    const listContainer = document.getElementById('dynamic-items-list');
    const btnAdd = document.getElementById('btn-add-product');

    btnAdd.addEventListener('click', function () {
        // 1. Sélection et clonage de la ligne originale
        const masterRow = document.querySelector('.item-product-row');
        const clonedRow = masterRow.cloneNode(true);

        // Nettoyage de sécurité : si la ligne originale avait déjà un bouton supprimer injecté, on le retire du clone
        const existingDelete = clonedRow.querySelector('.delete-row-container');
        if (existingDelete) {
            existingDelete.remove();
        }

        // 2. Réindexation des champs pour l'ORM de CakePHP 5
        clonedRow.querySelectorAll('select, input').forEach(function (element) {
            element.value = ''; // Réinitialisation de la valeur copiée
            
            const currentName = element.getAttribute('name');
            if (currentName) {
                const newName = currentName.replace(/\[\d+\]/, '[' + rowIndex + ']');
                element.setAttribute('name', newName);
                element.setAttribute('id', newName.replace(/[^a-zA-Z0-9]/g, '-'));
            }
        });

        // 3. Création propre du bouton de suppression individuel
        const deleteContainer = document.createElement('div');
        deleteContainer.classList.add('delete-row-container');
        deleteContainer.innerHTML = '<span style="color: var(--danger-color, #f44336); font-weight: bold; font-size: 0.9rem; cursor: pointer;">🗑️ Retirer ce produit</span>';
        
        deleteContainer.querySelector('span').addEventListener('click', function () {
            clonedRow.remove();
        });
        
        clonedRow.appendChild(deleteContainer);

        // 4. Injection dans le DOM
        listContainer.appendChild(clonedRow);
        rowIndex++;
    });
});
</script>