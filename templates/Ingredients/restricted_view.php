<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="view-container" style="padding: 20px;">
    
            <nav style="margin-bottom: 20px;">
                <?= $this->Html->link(__('← Retour au catalogue'), ['action' => 'restricted'], ['style' => 'color: #16a085; text-decoration: none; font-weight: bold;']) ?>
            </nav>

            <div class="row">
                <div class="column column-33">
                    <div class="card" style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                        <h3 style="color: #2c3e50; margin-top: 0;"><?= h($ingredient->name) ?></h3>
                        <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
                        
                        <div class="info-block" style="margin-bottom: 20px;">
                            <small style="color: #7f8c8d; text-transform: uppercase; font-weight: bold; font-size: 0.7rem;"><?= __('Conditionnement standard') ?></small>
                            <p style="font-size: 1.2rem; font-weight: bold; margin: 5px 0;">
                                <i class="fas fa-box-open" style="color: #16a085;"></i> 
                                <?= $this->Number->format($ingredient->packaging) ?> <?= h($ingredient->unit) ?>
                            </p>
                        </div>

                        <div class="info-block" style="margin-bottom: 20px;">
                            <small style="color: #7f8c8d; text-transform: uppercase; font-weight: bold; font-size: 0.7rem;"><?= __('Type d\'unité') ?></small>
                            <p style="font-weight: 500; margin: 5px 0;"><?= h($ingredient->unit) ?></p>
                        </div>

                        <?php if($ingredient->note): ?>
                        <div style="background: #fff9f0; padding: 15px; border-radius: 8px; border-left: 4px solid #f39c12;">
                            <small style="color: #d35400; font-weight: bold;"><?= __('Consignes d\'utilisation :') ?></small>
                            <p style="font-size: 0.9rem; margin-top: 5px; font-style: italic;"><?= h($ingredient->note) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column column-66">
                    <div class="card" style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                        <h4 style="margin-top: 0; color: #16a085;"><i class="fas fa-history"></i> <?= __('Dernières utilisations sur mon agence') ?></h4>
                        
                        <?php if (!empty($ingredient->productions_ingredients)): ?>
                        <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                            <thead>
                                <tr style="text-align: left; border-bottom: 2px solid #f4f7f6; color: #7f8c8d; font-size: 0.85rem;">
                                    <th style="padding: 10px;"><?= __('Date de production') ?></th>
                                    <th style="padding: 10px;"><?= __('Session') ?></th>
                                    <th style="padding: 10px; text-align: right;"><?= __('Quantité consommée') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ingredient->productions_ingredients as $pIng): ?>
                                <tr style="border-bottom: 1px solid #f9f9f9;">
                                    <td style="padding: 12px; font-weight: 500;">
                                        <?= $pIng->production->start_time->format('d/m/Y H:i') ?>
                                    </td>
                                    <td style="padding: 12px;">
                                        <span style="font-family: monospace; background: #eee; padding: 2px 6px; border-radius: 4px; font-size: 0.8rem;">
                                            #<?= strtoupper(substr($pIng->production->uuid, 0, 8)) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 12px; text-align: right; font-weight: bold; color: #2c3e50;">
                                        <?= $this->Number->format($pIng->used_quantity) ?> <?= h($ingredient->unit) ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px; color: #bdc3c7;">
                                <i class="fas fa-layer-group" style="font-size: 3rem; margin-bottom: 15px; display: block; opacity: 0.3;"></i>
                                <p><?= __('Aucune consommation enregistrée pour cette agence.') ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>