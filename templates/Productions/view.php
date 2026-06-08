<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Production $production
 */
?>
<div class="row">
    <div class="column column-100">
        <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <?= $this->Html->link(__('← Retour à la session'), 
                    ['controller' => 'ProductionSessions', 'action' => 'manage', $production->production_session->uuid], 
                    ['class' => 'button button-outline button-small']) 
                ?>
                <h2 style="margin-top:10px;">
                    <i class="fas fa-bread-slice"></i> <?= __('Détails de la Fournée') ?> 
                    <small style="color: #95a5a6; font-size: 0.9rem;">#<?= h(substr($production->uuid, 0, 8)) ?></small>
                </h2>
            </div>
            <div class="text-right">
                <?php if ($production->is_standard): ?>
                    <span class="badge" style="background: #27ae60; color: white; padding: 10px 20px; border-radius: 50px;">
                        <i class="fas fa-check-circle"></i> <?= __('PRODUCTION STANDARD') ?>
                    </span>
                <?php else: ?>
                    <span class="badge" style="background: #f39c12; color: white; padding: 10px 20px; border-radius: 50px;">
                        <i class="fas fa-exclamation-triangle"></i> <?= __('PRODUCTION HORS-RECETTE') ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <div class="column column-60">
                <div class="card" style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; margin-bottom: 20px;">
                    <h4 style="border-bottom: 1px solid #f1f1f1; padding-bottom: 10px; color: #2c3e50;">
                        <i class="fas fa-box-open"></i> <?= __('Produits Fabriqués') ?>
                    </h4>
                    <table class="table">
                        <thead>
                            <tr>
                                <th><?= __('Produit') ?></th>
                                <th class="text-center"><?= __('Quantité') ?></th>
                                <th class="text-right"><?= __('Poids Unitaire') ?></th>
                                <th class="text-right"><?= __('Poids Total') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($production->productions_products as $pProd): ?>
                            <tr>
                                <td><strong><?= h($pProd->product->name) ?></strong></td>
                                <td class="text-center"><?= number_format($pProd->quantity) ?></td>
                                <td class="text-right"><?= number_format($pProd->unit_weight, 2) ?> g</td>
                                <td class="text-right" style="font-weight: bold;"><?= number_format($pProd->total_weight, 2) ?> kg</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot style="background: #f9f9f9; font-weight: bold;">
                            <tr>
                                <td colspan="3"><?= __('TOTAL SORTIE FOUR') ?></td>
                                <td class="text-right" style="color: #e67e22; font-size: 1.1rem;"><?= number_format($production->total_weight, 2) ?> kg</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="card" style="background: #fdf2e9; padding: 20px; border-radius: 10px; border-left: 5px solid #e67e22;">
                    <h5 style="margin-bottom: 10px;"><i class="fas fa-info-circle"></i> <?= __('Notes & Traçabilité') ?></h5>
                    <div class="row">
                        <div class="column">
                            <small><?= __('Ouvert par') ?></small><br>
                            <strong><?= h($production->user->first_name) ?> <?= h($production->user->last_name) ?></strong>
                        </div>
                        <div class="column">
                            <small><?= __('Heure de début') ?></small><br>
                            <strong><?= $production->start_time->format('H:i') ?></strong>
                        </div>
                        <div class="column text-right">
                            <small><?= __('Pâte engagée') ?></small><br>
                            <strong><?= number_format($production->dough_value, 2) ?> kg</strong>
                        </div>
                    </div>
                    <?php if (!empty($production->note)): ?>
                        <div style="margin-top: 15px; font-style: italic; color: #7f8c8d;">
                            "<?= h($production->note) ?>"
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="column column-40">
                <div class="card" style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; height: 100%;">
                    <h4 style="border-bottom: 1px solid #f1f1f1; padding-bottom: 10px; color: #2c3e50;">
                        <i class="fas fa-flask"></i> <?= __('Ingrédients Consommés') ?>
                    </h4>
                    
                    <?php if (empty($production->productions_ingredients)): ?>
                        <p class="text-muted text-center" style="padding: 30px;"><?= __('Aucun ingrédient rattaché.') ?></p>
                    <?php else: ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><?= __('Ingrédient') ?></th>
                                    <th class="text-right"><?= __('Qté utilisée') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($production->productions_ingredients as $pIng): ?>
                                <tr>
                                    <td><?= h($pIng->ingredient->name) ?></td>
                                    <td class="text-right">
                                        <span class="badge" style="background: #eef2f7; color: #2c3e50;">
                                            <?= number_format($pIng->used_quantity, 3) ?> <?= h($pIng->ingredient->unit) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div style="margin-top: 20px; text-align: center;">
                            <?= $this->Html->link(__('<i class="fas fa-edit"></i> Ajuster les quantités'), 
                                ['action' => 'editIngredients', $production->uuid], 
                                ['escape' => false, 'class' => 'button button-small button-outline']) 
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>