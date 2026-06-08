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
        <div class="products view content">
            
            <div class="dashboard-header" style="display:flex; justify-content: space-between; align-items: center;">
                <h2><?= h($product->name) ?> <small>[<?= h($product->code) ?>]</small></h2>
                <div>
                    <?= $this->Html->link(__('Assigner à des Agences'), ['controller' => 'AgenciesProducts', 'action' => 'add', $product->uuid], ['class' => 'button']) ?>
                    <?php if ($isOwner): ?>
                        <?= $this->Html->link(__('Editer'), ['action' => 'edit', $product->uuid], ['class' => 'button button-outline']) ?>
                    <?php endif ?>
                </div>
            </div>

            <div class="row" style="margin-top: 20px;">
                <div class="column" style="text-align: center; border: 1px solid #ddd; padding: 15px; margin: 5px;">
                    <strong>Points de vente</strong>
                    <h3 style="color: #607d8b;"><?= $product->sales_points_count ?></h3>
                </div>
                <div class="column" style="text-align: center; border: 1px solid #ddd; padding: 15px; margin: 5px;">
                    <strong>Prix Moyen</strong>
                    <h3 style="color: #4caf50;"><?= $this->Number->format($product->average_price) ?> FCFA</h3>
                </div>
                <div class="column" style="text-align: center; border: 1px solid #ddd; padding: 15px; margin: 5px;">
                    <strong>Ristourne Moyenne</strong>
                    <h3 style="color: #ff9800;"><?= $this->Number->format($product->average_discount) ?> FCFA</h3>
                </div>
                <div class="column" style="text-align: center; border: 1px solid #ddd; padding: 15px; margin: 5px;">
                    <strong>Statut</strong>
                    <h3><?= $product->status == 'active' ? '✅' : '❌' ?></h3>
                </div>
            </div>

            <hr>

            <div class="related" style="margin-top: 30px;">
                <div style="display: flex; justify-content: space-between;">
                    <h4><?= __('Distribution par Agence') ?></h4>
                </div>
                <?php if (!empty($product->agencies_products)) : ?>
                <div class="table-responsive">
                    <table class="table-dashboard">
                        <thead>
                            <tr>
                                <th><?= __('Agence') ?></th>
                                <th><?= __('Prix de Vente') ?></th>
                                <th><?= __('Poids (g)') ?></th>
                                <th><?= __('Ristourne') ?></th>
                                <th><?= __('Production') ?></th>
                                <th class="actions"><?= __('Actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($product->agencies_products as $ap) : ?>
                            <tr>
                                <td><strong><?= h($ap->agency->name) ?></strong></td>
                                <td><?= $this->Number->format($ap->price) ?> FCFA</td>
                                <td><?= h($ap->mass_grams) ?> g</td>
                                <td><?= $this->Number->format($ap->discount_value) ?> FCFA</td>
                                <td><?= $ap->to_be_produced ? '✅ Oui' : '➖ Non' ?></td>
                                <td class="actions">
                                    <?php if ($isOwner): ?>
                                        <?= $this->Html->link(__('Ajuster Prix'), ['controller' => 'AgenciesProducts', 'action' => 'edit', $ap->uuid]) ?>
                                    <?php endif ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else : ?>
                    <p class="text-center">Ce produit n'est encore assigné à aucune agence.</p>
                <?php endif; ?>
            </div>

            <div class="related">
                <h4><?= __('Ingrédients utilisés en Production') ?></h4>
                <?php if (!empty($product->productions)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Date Production</th>
                                <th>Ingrédients utilisés</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($product->productions as $production): ?>
                            <tr>
                                <td><?= h($production->created) ?></td>
                                <td>
                                    <?php if (!empty($production->ingredients)): ?>
                                        <?php foreach ($production->ingredients as $ingredient): ?>
                                            <span class="badge">
                                                <?= h($ingredient->name) ?> 
                                                (<?= $ingredient->_joinData->quantity ?? 'N/A' ?>)
                                            </span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Aucune donnée de production (et donc d'ingrédients) pour ce produit.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .table-dashboard th { background: #f1f1f1; color: #333; }
    .button-outline { border: 1px solid #d1d1d1; color: #607d8b; background: transparent; }
    .dashboard-header h2 small { color: #999; font-size: 0.6em; }
</style>