<div class="row">
    <?= $this->element('Production/sidebar') ?>
    
    <div class="column column-80">
        <div class="content">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px;">
                <div>
                    <?= $this->Html->link(__('← Tableau de bord'), ['action' => 'manage', $session->uuid], ['class' => 'button button-outline button-small']) ?>
                    <h2 style="margin: 10px 0 0 0;"><i class="fas fa-history"></i> <?= __('Journal des Productions') ?></h2>
                    <p class="text-muted"><?= __('Historique complet des fournées pour la session du ') ?> <strong><?= $session->start_time->format('d/m/Y') ?></strong></p>
                </div>
                <div class="text-right">
                    <span class="badge" style="background: #34495e; color: #fff; padding: 8px 15px;">
                        <?= count($session->productions) ?> <?= __('Productions enregistrées') ?>
                    </span>
                </div>
            </div>

            <?php if (empty($session->productions)): ?>
                <div class="card" style="text-align: center; padding: 50px; background: white; border: 1px dashed #ccc;">
                    <i class="fas fa-bread-slice fa-3x" style="color: #eee; margin-bottom: 15px;"></i>
                    <p><?= __('Aucune production n\'a été saisie pour le moment.') ?></p>
                </div>
            <?php else: ?>
                <?php foreach ($session->productions as $production): ?>
                    <div class="card" style="background: white; border-radius: 10px; border: 1px solid #eee; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.03); overflow: hidden;">
                        <div style="padding: 12px 20px; background: #f8f9fa; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong style="font-size: 1.1rem; color: #2c3e50;">
                                    <i class="far fa-clock"></i> <?= $production->created->format('H:i') ?>
                                </strong>
                                <span style="margin-left: 15px; color: #7f8c8d; font-size: 0.85rem;">
                                    <i class="fas fa-user"></i> <?= h($production->user->first_name) ?> <?= h($production->user->last_name) ?>
                                </span>
                                <?php if ($production->is_standard): ?>
                                    <span class="badge" style="background: #e8f5e9; color: #2e7d32; font-size: 0.7rem; margin-left: 10px;">STANDARD</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-right">
                                <span style="font-weight: bold; color: #e67e22;"><?= number_format($production->total_weight, 2) ?> kg</span>
                                <?= $this->Html->link(__('<i class="fas fa-eye"></i>'), ['controller' => 'Productions', 'action' => 'view', $production->uuid], ['escape' => false, 'style' => 'margin-left:15px; color:#3498db;', 'title' => __('Détails techniques')]) ?>
                            </div>
                        </div>

                        <div style="padding: 0;">
                            <table class="table" style="margin: 0; border: none;">
                                <thead>
                                    <tr style="background: #fff; font-size: 0.8rem; text-transform: uppercase;">
                                        <th style="padding-left: 40px; border:none;"><?= __('Produit') ?></th>
                                        <th class="text-center" style="border:none;"><?= __('Quantité') ?></th>
                                        <th class="text-right" style="border:none;"><?= __('Prix Unitaire') ?></th>
                                        <th class="text-right" style="padding-right: 40px; border:none;"><?= __('Sous-total') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($production->productions_products as $pItem): ?>
                                        <tr>
                                            <td style="padding-left: 40px; border-top: 1px solid #f9f9f9;">
                                                <i class="fas fa-caret-right" style="color: #e67e22; margin-right: 10px;"></i>
                                                <strong><?= h($pItem->product->name) ?></strong>
                                            </td>
                                            <td class="text-center" style="border-top: 1px solid #f9f9f9; font-weight: bold;">
                                                <?= number_format($pItem->quantity) ?>
                                            </td>
                                            <td class="text-right" style="border-top: 1px solid #f9f9f9; color: #7f8c8d;">
                                                <?= number_format($pItem->unit_price, 0, '.', ' ') ?> F
                                            </td>
                                            <td class="text-right" style="padding-right: 40px; border-top: 1px solid #f9f9f9; font-weight: bold;">
                                                <?= number_format($pItem->total_price, 0, '.', ' ') ?> F
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .card:hover { border-color: #3498db !important; transition: 0.3s; }
    table th { color: #95a5a6; font-weight: 600; }
</style>