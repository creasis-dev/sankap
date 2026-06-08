<div class="row">
    <?= $this->element('sidebar') ?>

    <div class="column column-80">
        <div class="recipes form content">
            <?= $this->Form->create($recipe) ?>
            <fieldset>
                <legend><?= __('Ajouter une Recette') ?></legend>
                <?php
                    echo $this->Form->control('agency_id', ['options' => $agencies, 'label' => 'Agence']);
                    echo $this->Form->control('name', ['label' => 'Nom de la recette']);
                    echo $this->Form->control('code', ['label' => 'Code interne']);
                    echo $this->Form->control('note', ['label' => 'Notes / Instructions']);
                ?>

                <hr>
                <h4><?= __('Ingrédients et Quantités Standards') ?></h4>
                <table class="table">
                    <thead>
                        <tr>
                            <th width="10%">Sélection</th>
                            <th>Ingrédient</th>
                            <th width="30%">Quantité Standard</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allIngredients as $id => $name): ?>
                        <?php 
                            // Est-ce que cet ingrédient fait partie de la recette ?
                            $is_checked = isset($currentIngredients[$id]);
                            $qty = $is_checked ? $currentIngredients[$id] : '';
                        ?>
                        <tr>
                            <td>
                                <?= $this->Form->checkbox("recipes_ingredients.$id.ingredient_id", [
                                    'value' => $id, 
                                    'checked' => $is_checked
                                ]) ?>
                            </td>
                            <td><?= h($name) ?></td>
                            <td>
                                <?= $this->Form->control("recipes_ingredients.$id.standard_quantity", [
                                    'label' => false,
                                    'type' => 'number',
                                    'step' => '0.001',
                                    'value' => $qty, // On affiche la quantité actuelle
                                    'placeholder' => '0.000'
                                ]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </fieldset>
            <?= $this->Form->button(__('Enregistrer la Recette'), ['class' => 'button']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>