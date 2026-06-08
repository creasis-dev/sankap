<?php /** @var \App\View\AppView $this */ ?>
<style>
    .review-container { max-width: 800px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    .status-banner { padding: 15px; border-radius: 8px; font-weight: bold; margin-bottom: 20px; text-align: center; }
    .status-draft { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
    .status-completed { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    
    .review-list { display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; }
    .review-card { background: #fff; padding: 15px; border-radius: 8px; border: 1px solid #ddd; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .review-card.has-loss { border-left: 5px solid #ff4a4a; background: #fffdfd; }
    .review-card.has-gain { border-left: 5px solid #4caf50; background: #fdfdfd; }
    .review-card.perfect { border-left: 5px solid #2196f3; }

    .qty-row { display: flex; justify-content: space-between; font-size: 0.9rem; margin-top: 8px; padding-top: 8px; border-top: 1px dashed #eee; }
    .discrepancy-badge { font-weight: bold; padding: 2px 8px; border-radius: 4px; }
    .disc-loss { background: #ffebee; color: #c62828; }
    .disc-gain { background: #e8f5e9; color: #2e7d32; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>
    
    <div class="column column-80">
        <div class="review-container">
            <h2>Détail de l'Inventaire du <?= h($ingredientInventory->inventory_date->nice()) ?></h2>
            <p>Réalisé par : <strong><?= h($ingredientInventory->user->last_name) ?></strong></p>

            <div class="status-banner status-<?= h($ingredientInventory->status) ?>">
                Statut actuel : <?= strtoupper(h($ingredientInventory->status)) ?>
            </div>

            <div class="review-list">
                <?php foreach ($ingredientInventory->ingredient_inventory_items as $item): ?>
                    <?php 
                        // Calcul de l'écart : Réel - Théorique
                        $discrepancy = $item->actual_quantity - $item->theoretical_quantity;
                        $cardClass = 'perfect';
                        if ($discrepancy < 0) $cardClass = 'has-loss';
                        if ($discrepancy > 0) $cardClass = 'has-gain';
                    ?>
                    <div class="review-card <?= $cardClass ?>">
                        <div style="display: flex; justify-content: space-between; font-weight: bold;">
                            <span><?= h($item->ingredient->name) ?></span>
                            <?php if ($discrepancy != 0): ?>
                                <span class="discrepancy-badge <?= $discrepancy < 0 ? 'disc-loss' : 'disc-gain' ?>">
                                    <?= $discrepancy > 0 ? '+' : '' ?><?= $this->Number->format($discrepancy) ?>
                                </span>
                            <?php else: ?>
                                <span style="color: #2196f3; font-size: 0.85rem;">✅ Strictement conforme</span>
                            <?php endif; ?>
                        </div>

                        <div class="qty-row">
                            <div>Attendu : <strong><?= $this->Number->format($item->theoretical_quantity) ?></strong></div>
                            <div>Compté : <strong style="color: #333;"><?= $this->Number->format($item->actual_quantity) ?></strong></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($ingredientInventory->notes): ?>
                <div style="background: #f5f5f5; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                    <strong>📝 Notes de terrain :</strong>
                    <p style="margin: 5px 0 0 0; font-style: italic; color: #555;"><?= h($ingredientInventory->notes) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($ingredientInventory->status === 'draft'): ?>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?= $this->Form->postLink(
                        '🔒 Valider et Ajuster les Stocks Réels',
                        ['action' => 'validateInventory', $ingredientInventory->uuid],
                        ['confirm' => __('Êtes-vous sûr ? Cette action écrasera définitivement le stock actuel de l\'agence par ces valeurs comptées.'), 'class' => 'button', 'style' => 'width:100%; text-align:center; background:#4caf50; border-color:#4caf50;']
                    ) ?>
                    <?= $this->Html->link('Modifier la saisie', ['action' => 'edit', $ingredientInventory->uuid], ['class' => 'button button-outline', 'style' => 'text-align:center;']) ?>
                </div>
            <?php else: ?>
                <?= $this->Html->link('🔙 Retour au Tableau de Bord', ['controller' => 'Ingredients', 'action' => 'dashboard'], ['class' => 'button button-outline', 'style' => 'width:100%; text-align:center;']) ?>
            <?php endif; ?>
        </div>
    </div>
</div>