<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 * @var \Cake\Collection\CollectionInterface|string[] $agencies
 * @var \Cake\Collection\CollectionInterface|string[] $ingredients
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="recipes form content">
            <div class="dashboard-header-banner" style="background: #2980b9; color: white; padding: 20px; border-radius: 12px; margin-bottom: 25px;">
                <h2 style="margin:0; color:white;"><i class="fas fa-mortar-pestle"></i> <?= __('Modifier la Fiche Technique') ?></h2>
                <p style="margin:5px 0 0 0; opacity: 0.8;"><?= h($recipe->name) ?> (<?= h($recipe->code) ?>)</p>
            </div>

            <?= $this->Form->create($recipe) ?>
            
            <fieldset style="background: #f8f9fa; border: 1px solid #dee2e6; padding: 20px; border-radius: 8px;">
                <legend style="font-weight: bold; padding: 0 10px; color: #2980b9;"><?= __('Informations Générales') ?></legend>
                <div class="row">
                    <div class="column"><?= $this->Form->control('name', ['label' => 'Nom de la recette']) ?></div>
                    <div class="column"><?= $this->Form->control('code', ['label' => 'Code Interne']) ?></div>
                </div>
                <div class="row">
                    <div class="column">
                        <?= $this->Form->control('agency_id', [
                            'options' => $agencies, 
                            'empty' => '-- Recette globale (Siège) --',
                            'label' => 'Affectation Agence'
                        ]) ?>
                    </div>
                    <div class="column">
                        <?= $this->Form->control('status', [
                            'options' => ['active' => 'Actif', 'inactive' => 'Inactif'],
                            'label' => 'Statut'
                        ]) ?>
                    </div>
                </div>
                <?= $this->Form->control('note', ['type' => 'textarea', 'label' => 'Instructions ou Notes']) ?>
            </fieldset>

            <fieldset style="margin-top: 30px; border: 1px solid #dee2e6; padding: 20px; border-radius: 8px;">
                <legend style="font-weight: bold; padding: 0 10px; color: #16a085;"><?= __('Composition : Ingrédients & Quantités') ?></legend>
                
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th width="60%"><?= __('Ingrédient') ?></th>
                            <th width="30%"><?= __('Quantité (Kg/L/U)') ?></th>
                            <th width="10%"><?= __('Action') ?></th>
                        </tr>
                    </thead>
                    <tbody id="ingredients-container">
                        <?php if (!empty($recipe->recipes_ingredients)): ?>
                            <?php foreach ($recipe->recipes_ingredients as $key => $ri): ?>
                                <tr class="ingredient-row">
                                    <td>
                                        <?= $this->Form->hidden("recipes_ingredients.$key.id") ?>
                                        <?= $this->Form->control("recipes_ingredients.$key.ingredient_id", [
                                            'type' => 'select',        // FORCE le type select
                                            'options' => $ingredients, // Utilise le tableau [id => nom]
                                            'label' => false,
                                            'class' => 'form-control select-ing',
                                            'val' => $ri->ingredient_id, // Définit la valeur sélectionnée
                                            'empty' => '-- Choisir l\'ingrédient --'
                                        ]) ?>
                                    </td>
                                    <td>
                                        <?= $this->Form->control("recipes_ingredients.$key.standard_quantity", [
                                            'label' => false,
                                            'type' => 'number',
                                            'step' => '0.001',
                                            'placeholder' => '0.000',
                                            'class' => 'form-control'
                                        ]) ?>
                                    </td>
                                    <td>
                                        <button type="button" class="remove-row btn-delete" style="padding: 5px 10px;">&times;</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div style="margin-top: 15px;">
                    <button type="button" id="add-ingredient" class="button button-outline" style="border-color: #16a085; color: #16a085;">
                        <i class="fas fa-plus"></i> Ajouter un ingrédient
                    </button>
                </div>
            </fieldset>

            <div style="margin-top: 30px; text-align: right;">
                <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
                <?= $this->Form->button(__('Enregistrer la Fiche Technique'), ['class' => 'button', 'style' => 'background:#2980b9; border:none;']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
    .table-custom { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
    .table-custom th { background: #f4f7f6; padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; }
    .table-custom td { padding: 10px; border-bottom: 1px solid #eee; }
    .btn-delete { background: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
    .btn-delete:hover { background: #c0392b; }
    .form-control { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
    legend { font-size: 1.2rem; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('ingredients-container');
    const addButton = document.getElementById('add-ingredient');
    
    // On initialise le compteur avec le nombre de lignes existantes
    let rowId = <?= !empty($recipe->recipes_ingredients) ? count($recipe->recipes_ingredients) : 0 ?>;

    // Fonction pour ajouter une ligne
    addButton.addEventListener('click', function() {
        const row = `
            <tr class="ingredient-row animate-in">
                <td>
                    <select name="recipes_ingredients[${rowId}][ingredient_id]" class="form-control select-ing" required>
                        <option value="">-- Sélectionner l'ingrédient --</option>
                        <?php foreach($ingredients as $id => $name): ?>
                            <option value="<?= $id ?>"><?= h($name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>
                    <input type="number" name="recipes_ingredients[${rowId}][standard_quantity]" 
                           step="0.001" class="form-control" placeholder="0.000" required>
                </td>
                <td>
                    <button type="button" class="remove-row btn-delete" style="padding: 5px 10px;">&times;</button>
                </td>
            </tr>
        `;
        container.insertAdjacentHTML('beforeend', row);
        rowId++;
    });

    // Fonction pour supprimer une ligne (gestion déléguée)
    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            const row = e.target.closest('tr');
            // Si c'est une ligne existante (avec un ID masqué), on peut ajouter une logique de confirmation si besoin
            row.remove();
        }
    });
});
</script>