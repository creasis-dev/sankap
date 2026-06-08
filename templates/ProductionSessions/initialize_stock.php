<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductionSession $session
 * @var \App\Model\Entity\Ingredient[] $ingredients
 */
?>

<div class="row">
    <?= $this->element('Production/sidebar') ?>

    <div class="column column-80">
        <div class="content" style="padding: 20px;">
            
            <div class="header-section" style="margin-bottom: 30px;">
                <h2 style="color: #2c3e50; font-weight: 700;">
                    <i class="fas fa-boxes"></i> <?= __('Inventaire Initial de Session') ?>
                </h2>
                <p style="color: #7f8c8d;">
                    <?= __('Agence :') ?> <strong><?= h($session->agency->name) ?></strong> | 
                    <?= __('Session du :') ?> <strong><?= $session->start_time->format('d/m/Y') ?></strong>
                </p>
                <div style="background: #e8f4fd; padding: 10px 15px; border-radius: 6px; border-left: 4px solid #3498db; display: inline-block;">
                    <small style="color: #2980b9;">
                        <i class="fas fa-info-circle"></i> 
                        <?= __('Saisissez le nombre de sacs/packs complets ET/OU le surplus en vrac pour chaque ingrédient.') ?>
                    </small>
                </div>
            </div>

            <div class="card shadow-sm" style="background: white; border-radius: 12px; border: 1px solid #eee; overflow: hidden;">
                <?= $this->Form->create(null) ?>
                
                <table class="inventory-table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa; border-bottom: 2px solid #eee;">
                            <th style="padding: 15px; text-align: left; color: #7f8c8d; font-size: 0.8rem; text-transform: uppercase;">
                                <?= __('Ingrédient') ?>
                            </th>
                            <th style="padding: 15px; text-align: center; color: #7f8c8d; font-size: 0.8rem; text-transform: uppercase; width: 180px;">
                                <i class="fas fa-layer-group"></i> <?= __('Nb de Packs / Sacs') ?>
                            </th>
                            <th style="padding: 15px; text-align: center; color: #7f8c8d; font-size: 0.8rem; text-transform: uppercase; width: 180px;">
                                <i class="fas fa-plus-circle"></i> <?= __('Surplus / Vrac') ?>
                            </th>
                            <th style="padding: 15px; text-align: right; background: #fdfdfd; color: #16a085; font-size: 0.8rem; text-transform: uppercase; width: 180px;">
                                <?= __('Total de Départ') ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ingredients as $ingredient): ?>
                        <tr class="ingredient-row" data-packaging="<?= $ingredient->packaging ?>" style="border-bottom: 1px solid #f4f4f4;">
                            <td style="padding: 15px;">
                                <div style="font-weight: 700; color: #2c3e50; font-size: 1.05rem;"><?= h($ingredient->name) ?></div>
                                <small style="color: #95a5a6;">
                                    <?= __('Conditionnement :') ?> <strong><?= $this->Number->format($ingredient->packaging) ?> <?= h($ingredient->unit) ?></strong> / pack
                                </small>
                            </td>
                            <td style="padding: 15px; text-align: center;">
                                <?= $this->Form->control("stocks.{$ingredient->id}.pack_quantity", [
                                    'type' => 'number',
                                    'step' => '0.1',
                                    'label' => false,
                                    'placeholder' => '0',
                                    'class' => 'input-pack',
                                    'style' => 'text-align:center; border-left: 4px solid #3498db; font-weight: bold;'
                                ]) ?>
                            </td>
                            <td style="padding: 15px; text-align: center;">
                                <?= $this->Form->control("stocks.{$ingredient->id}.extra_quantity", [
                                    'type' => 'number',
                                    'step' => '0.01',
                                    'label' => false,
                                    'placeholder' => '0.00',
                                    'class' => 'input-extra',
                                    'style' => 'text-align:center; border-left: 4px solid #e67e22; font-weight: bold;'
                                ]) ?>
                            </td>
                            <td style="padding: 15px; text-align: right; background: #fdfdfd; font-weight: 800; font-size: 1.1rem; color: #16a085;">
                                <span class="total-display">0.00</span> 
                                <small style="font-weight: 400; color: #7f8c8d;"><?= h($ingredient->unit) ?></small>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="padding: 25px; background: #fcfcfc; display: flex; justify-content: space-between; align-items: center;">
                    <?= $this->Html->link(
                        __('Annuler'), 
                        ['action' => 'manage', $session->uuid], 
                        ['class' => 'button button-outline', 'style' => 'border-color: #bdc3c7; color: #7f8c8d;']
                    ) ?>
                    
                    <?= $this->Form->button(__('Valider l\'inventaire et Ouvrir la Production'), [
                        'class' => 'button',
                        'style' => 'background: #16a085; border: none; padding: 12px 40px; box-shadow: 0 4px 10px rgba(22, 160, 133, 0.3);'
                    ]) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('.ingredient-row');

    rows.forEach(row => {
        const packInput = row.querySelector('.input-pack');
        const extraInput = row.querySelector('.input-extra');
        const totalDisplay = row.querySelector('.total-display');
        const packaging = parseFloat(row.dataset.packaging) || 0;

        const updateLineTotal = () => {
            const packs = parseFloat(packInput.value) || 0;
            const extra = parseFloat(extraInput.value) || 0;
            
            // Calcul : (Nb Sacs * Poids d'un sac) + Surplus
            const total = (packs * packaging) + extra;
            
            totalDisplay.innerText = total.toLocaleString('fr-FR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            // Feedback visuel si valeur > 0
            if (total > 0) {
                totalDisplay.parentElement.style.background = "#f0fdf4"; // Vert très clair
            } else {
                totalDisplay.parentElement.style.background = "#fdfdfd";
            }
        };

        packInput.addEventListener('input', updateLineTotal);
        extraInput.addEventListener('input', updateLineTotal);
        
        // Lancer une fois au chargement
        updateLineTotal();
    });
});
</script>

<style>
    /* Optimisation pour les petits écrans */
    @media (max-width: 768px) {
        .inventory-table thead { display: none; }
        .inventory-table tr { display: block; margin-bottom: 20px; border: 1px solid #eee; border-radius: 8px; }
        .inventory-table td { display: block; text-align: left !important; width: 100% !important; padding: 10px 15px; }
        .inventory-table td:before { content: attr(data-label); font-weight: bold; display: block; margin-bottom: 5px; font-size: 0.7rem; color: #95a5a6; text-transform: uppercase; }
    }

    .input-pack:focus, .input-extra:focus {
        background: #f0f9ff !important;
        outline: none;
        border-color: #3498db !important;
        box-shadow: 0 0 5px rgba(52, 152, 219, 0.2);
    }
    
    .shadow-sm { box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    
    button:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 12px rgba(22, 160, 133, 0.4) !important;
        transition: 0.2s;
    }
</style>