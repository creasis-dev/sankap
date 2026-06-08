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
                <h2 style="margin:0; color:white;"><i class="fas fa-plus-circle"></i> <?= __('Créer une Fiche Technique') ?></h2>
                <p style="margin:5px 0 0 0; opacity: 0.8;"><?= __('Définissez une nouvelle recette et ses ingrédients de base') ?></p>
            </div>

            <?= $this->Form->create($recipe) ?>
            
            <fieldset style="background: #f8f9fa; border: 1px solid #dee2e6; padding: 20px; border-radius: 8px;">
                <legend style="font-weight: bold; padding: 0 10px; color: #2980b9;"><?= __('Informations Générales') ?></legend>
                <div class="row">
                    <div class="column"><?= $this->Form->control('name', ['label' => 'Nom de la recette', 'placeholder' => 'ex: Baguette Tradition']) ?></div>
                    <div class="column"><?= $this->Form->control('code', ['label' => 'Code Interne', 'placeholder' => 'ex: REC-BAG-01']) ?></div>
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
                            'default' => 'active',
                            'label' => 'Statut initial'
                        ]) ?>
                    </div>
                </div>
                <?= $this->Form->control('note', ['type' => 'textarea', 'label' => 'Instructions de préparation', 'placeholder' => 'Température de base, temps de pétrissage, etc.']) ?>
            </fieldset>

            <fieldset style="margin-top: 30px; border: 1px solid #dee2e6; padding: 20px; border-radius: 8px;">
                <legend style="font-weight: bold; padding: 0 10px; color: #16a085;"><?= __('Composition (Ingrédients)') ?></legend>
                
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th width="60%"><?= __('Ingrédient') ?></th>
                            <th width="30%"><?= __('Quantité') ?></th>
                            <th width="10%"><?= __('Action') ?></th>
                        </tr>
                    </thead>
                    <tbody id="ingredients-container">
                        </tbody>
                </table>

                <button type="button" id="add-ingredient" class="button button-outline" style="border-color: #16a085; color: #16a085;">
                    <i class="fas fa-plus"></i> Ajouter un ingrédient
                </button>
            </fieldset>

            <div style="margin-top: 30px; text-align: right;">
                <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
                <?= $this->Form->button(__('Enregistrer la Recette'), ['class' => 'button', 'style' => 'background:#2980b9; border:none;']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
    .table-custom { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
    .table-custom th { background: #f4f7f6; padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; }
    .table-custom td { padding: 10px; border-bottom: 1px solid #eee; }
    .btn-delete { background: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; padding: 5px 10px; }
    .form-control { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('ingredients-container');
    const addButton = document.getElementById('add-ingredient');
    let rowId = 0;

    function addRow() {
        const row = `
            <tr class="ingredient-row">
                <td>
                    <select name="recipes_ingredients[${rowId}][ingredient_id]" class="form-control" required>
                        <option value="">-- Choisir --</option>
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
                    <button type="button" class="remove-row btn-delete">&times;</button>
                </td>
            </tr>
        `;
        container.insertAdjacentHTML('beforeend', row);
        rowId++;
    }

    // Ajouter une première ligne par défaut
    addRow();

    addButton.addEventListener('click', addRow);

    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            if (container.children.length > 1) {
                e.target.closest('tr').remove();
            } else {
                alert('Une recette doit contenir au moins un ingrédient.');
            }
        }
    });
});
</script>