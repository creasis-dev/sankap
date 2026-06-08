<?php
/** * @var \App\View\AppView $this 
 * @var \App\Model\Entity\Product[] $products 
 * @var array $stats
 * @var bool $isContextAgency
 */

    $session = $this->request->getSession();
    $role = $session->read('Config.role');
    
    $isOwner = ($role === 'owner');
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="recipes view content">
            
            <div class="recipe-header" style="background: #2c3e50; color: white; padding: 30px; border-radius: 12px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 style="margin: 0; color: white; font-size: 2rem;"><?= h($recipe->name) ?></h1>
                    <span style="background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 4px; font-family: monospace;">
                        CODE: <?= h($recipe->code) ?>
                    </span>
                </div>
                <div class="actions">
                    <?php if ($isOwner): ?>
                        <?= $this->Html->link(__('<i class="fas fa-edit"></i> Modifier'), ['action' => 'edit', $recipe->uuid], ['escape' => false, 'class' => 'button button-outline', 'style' => 'color: white; border-color: white;']) ?>
                    <?php endif ?>
                </div>
            </div>

            <div class="row">
                <div class="column column-40">
                    <div class="card" style="background: #fdfdfd; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px;">
                        <h4 style="margin-top: 0; color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">
                            <i class="fas fa-info-circle"></i> Propriétés
                        </h4>
                        <table class="table-clean">
                            <tr>
                                <th><?= __('Statut') ?></th>
                                <td><span class="badge <?= h($recipe->status) ?>"><?= ucfirst(h($recipe->status)) ?></span></td>
                            </tr>
                            <tr>
                                <th><?= __('Agence') ?></th>
                                <td><i class="fas fa-building"></i> <?= $recipe->has('agency') ? h($recipe->agency->name) : 'Toute la compagnie' ?></td>
                            </tr>
                            <tr>
                                <th><?= __('Créée le') ?></th>
                                <td><?= h($recipe->created->format('d/m/Y H:i')) ?></td>
                            </tr>
                        </table>
                        
                        <div style="margin-top: 20px;">
                            <label><strong><?= __('Notes de préparation') ?></strong></label>
                            <div style="font-style: italic; color: #7f8c8d; font-size: 0.9rem; margin-top: 10px;">
                                <?= $recipe->note ? $this->Text->autoParagraph(h($recipe->note)) : __('Aucune instruction particulière.') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="column column-60">
                    <div class="card" style="background: white; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                        <h4 style="margin-top: 0; color: #2c3e50; border-bottom: 2px solid #16a085; padding-bottom: 10px;">
                            <i class="fas fa-list-ul"></i> <?= __('Fiche Technique (Ingrédients)') ?>
                        </h4>
                        
                        <?php if (!empty($recipe->ingredients)) : ?>
                        <table class="table-custom">
                            <thead>
                                <tr style="background: #f9f9f9;">
                                    <th><?= __('Ingrédient') ?></th>
                                    <th class="text-right"><?= __('Quantité') ?></th>
                                    <th><?= __('Unité') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recipe->ingredients as $ingredient) : ?>
                                <tr>
                                    <td style="font-weight: bold; color: #2c3e50;"><?= h($ingredient->name) ?></td>
                                    <td class="text-right" style="font-family: 'Courier New', Courier, monospace; font-weight: bold; color: #e67e22;">
                                        <?php 
                                            // On vérifie si la donnée est dans quantity ou standard_quantity selon ton save
                                            $qty = $ingredient->_joinData->quantity ?? $ingredient->_joinData->standard_quantity;
                                            echo $this->Number->format($qty, ['precision' => 3]);
                                        ?>
                                    </td>
                                    <td style="color: #95a5a6; font-size: 0.85rem;"><?= h($ingredient->unit) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else : ?>
                        <div style="text-align: center; padding: 40px; color: #bdc3c7;">
                            <i class="fas fa-box-open fa-3x"></i>
                            <p style="margin-top: 10px;"><?= __('Aucun ingrédient défini.') ?></p>
                            <?= $this->Html->link(__('Ajouter des ingrédients'), ['action' => 'edit', $recipe->uuid], ['class' => 'button button-small']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table-clean th { text-align: left; padding: 8px 0; color: #7f8c8d; font-weight: normal; font-size: 0.9rem; }
    .table-clean td { text-align: right; padding: 8px 0; font-weight: bold; }
    .table-custom { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .table-custom td, .table-custom th { padding: 12px; border-bottom: 1px solid #f1f1f1; }
    .badge { padding: 3px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
    .badge.active { background: #e8faf0; color: #2ecc71; }
    .badge.inactive { background: #fdf2f2; color: #e74c3c; }
    .text-right { text-align: right; }
</style>