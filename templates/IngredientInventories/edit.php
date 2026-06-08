<?php /** @var \App\View\AppView $this */ ?>
<style>
    .inventory-container { max-width: 800px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    .inv-header { margin-bottom: 20px; }
    
    .inv-setup-card { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #eee; }
    .inv-setup-card label { font-weight: bold; margin-bottom: 5px; display: block; font-size: 0.9rem; }
    .input-datepicker { padding: 10px !important; font-size: 1rem !important; border-radius: 6px !important; border: 1px solid #ccc !important; width: 100%; max-width: 300px; }

    .inventory-cards { display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px; }
    .item-card { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); display: flex; flex-direction: column; gap: 10px; }
    .item-info { display: flex; justify-content: space-between; align-items: flex-start; }
    .item-name { font-weight: bold; font-size: 1.1rem; color: #333; }
    .item-unit { font-size: 0.85rem; color: #777; background: #eee; padding: 2px 6px; border-radius: 4px; }
    
    .item-input-group { display: flex; align-items: center; justify-content: space-between; background: #f5f7fb; padding: 10px; border-radius: 6px; }
    .theo-qty { font-size: 0.85rem; color: #555; }
    .input-wrapper { display: flex; align-items: center; gap: 5px; }
    
    .input-actual { width: 100px !important; text-align: center; font-size: 1.1rem !important; font-weight: bold; padding: 8px !important; margin: 0 !important; border-radius: 6px !important; border: 1px solid #ccc !important; background: #fff !important; }
    .input-actual:focus { border-color: #2196f3 !important; box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.2); outline: none; }
    
    .btn-submit { width: 100%; padding: 14px; font-size: 1.1rem; font-weight: bold; border-radius: 8px; text-align: center; margin-top: 10px; background-color: #2196f3; border-color: #2196f3; }
    
    @media (min-width: 768px) {
        .item-card { flex-direction: row; justify-content: space-between; align-items: center; }
        .item-input-group { flex: 1; max-width: 400px; margin-left: 20px; }
    }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>
    
    <div class="column column-80">
        <div class="inventory-container">
            <div class="inv-header">
                <h2>✏️ Modifier l'Inventaire du #<?= h($ingredientInventory->inventory_date->nice()) ?></h2>
                <?= $this->Html->link('❌ Annuler', ['action' => 'view', $ingredientInventory->uuid], ['class' => 'button button-outline button-small']) ?>
            </div>

            <?= $this->Form->create($ingredientInventory) ?>
            
            <div class="inv-setup-card">
                <div class="form-group">
                    <label for="inventory-date">📅 Date et heure ajustées du contrôle :</label>
                    <?= $this->Form->control('inventory_date', [
                        'type' => 'datetime-local',
                        'value' => $ingredientInventory->inventory_date,
                        'label' => false,
                        'required' => true,
                        'class' => 'input-datepicker'
                    ]) ?>
                </div>
            </div>

            <div class="inventory-cards">
                <?php foreach ($ingredientInventory->ingredient_inventory_items as $index => $item): ?>
                    <div class="item-card">
                        <div class="item-info">
                            <div>
                                <div class="item-name"><?= h($item->ingredient->name) ?></div>
                                <div style="font-size: 0.8rem; color: #666;">Réf #<?= $item->ingredient_id ?></div>
                            </div>
                            <span class="item-unit"><?= h($item->ingredient->unit) ?></span>
                        </div>

                        <?= $this->Form->hidden("ingredient_inventory_items.{$index}.id") ?>
                        <?= $this->Form->hidden("ingredient_inventory_items.{$index}.ingredient_id") ?>
                        <?= $this->Form->hidden("ingredient_inventory_items.{$index}.agency_id") ?>
                        <?= $this->Form->hidden("ingredient_inventory_items.{$index}.theoretical_quantity") ?>

                        <div class="item-input-group">
                            <div class="theo-qty">
                                Théorique attendu : <br><strong><?= $this->Number->format($item->theoretical_quantity) ?></strong>
                            </div>
                            <div class="input-wrapper">
                                <?= $this->Form->number("ingredient_inventory_items.{$index}.actual_quantity", [
                                    'step' => '0.01',
                                    'min' => '0',
                                    'required' => true,
                                    'class' => 'input-actual js-input-actual'
                                ]) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="margin-bottom: 20px;">
                <?= $this->Form->control('notes', ['type' => 'textarea', 'label' => '📝 Remarques / Observations', 'rows' => 2]) ?>
            </div>

            <?= $this->Form->button(__('💾 Enregistrer les modifications'), ['class' => 'button btn-submit']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>  
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputFields = document.querySelectorAll('.js-input-actual');
        inputFields.forEach(function(input) {
            input.addEventListener('focus', function() {
                setTimeout(() => {
                    this.select();
                }, 0);
            });
        });
    });
</script>