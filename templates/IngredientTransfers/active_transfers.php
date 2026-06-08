<?php /** @var \App\View\AppView $this */ ?>

<style>
    .active-transfers-container { max-width: 800px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    
    /* Badges de statuts */
    .badge-status { display: inline-block; padding: 5px 10px; font-size: 0.75rem; font-weight: bold; border-radius: 4px; margin-bottom: 12px; text-transform: uppercase; }
    .status-approved { background-color: #e0f7fa; color: #006064; border: 1px solid #b2ebf2; } /* Validé / En prépa */
    .status-transit { background-color: #fff8e1; color: #ff6f00; border: 1px solid #ffe082; }  /* Sur la route */
    
    .transfer-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .item-box { background: #f8fafc; border-radius: 6px; padding: 12px; margin: 12px 0; border: 1px solid #e2e8f0; }
    .item-box ul { margin: 0; padding-left: 20px; font-size: 0.95rem; color: #334155; }
    .card-footer { font-size: 0.8rem; color: #64748b; border-top: 1px solid #f1f5f9; padding-top: 10px; margin-top: 12px; }
    .action-zone { margin-top: 15px; padding-top: 12px; border-top: 1px dashed #e2e8f0; text-align: right; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="active-transfers-container">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="margin: 0; font-weight: 700;">🚚 Transferts en Cours</h2>
                <?= $this->Html->link('🔙 Dashboard', ['controller' => 'Ingredients', 'action' => 'dashboard'], ['class' => 'button button-outline button-small', 'style' => 'margin:0;']) ?>
            </div>

            <?php if ($activeTransfers->isEmpty()): ?>
                <div class="transfer-card" style="text-align: center; color: #64748b; padding: 40px 20px; font-style: italic; border-left: 4px solid #cbd5e1;">
                    📦 Aucun transfert logistique n'est actif ou en cours de route pour le moment.
                </div>
            <?php endif; ?>

            <?php foreach ($activeTransfers as $transfer): ?>
                <?php 
                    $isSource = ($transfer->source_agency_id === $userAgencyId);
                    $isDestination = ($transfer->destination_agency_id === $userAgencyId);
                    $isOwner = ($userRole === 'owner' || empty($userAgencyId));
                ?>
                
                <div class="transfer-card" style="border-left: 4px solid <?= $transfer->status === 'approved' ? '#00bcd4' : '#ff9800' ?>;">
                    
                    <div>
                        <?php if ($transfer->status === 'approved'): ?>
                            <span class="badge-status status-approved">🛠️ En cours de préparation</span>
                        <?php else: ?>
                            <span class="badge-status status-transit">🚚 Marchandise en transit</span>
                        <?php endif; ?>
                    </div>

                    <div style="font-size: 1rem; font-weight: bold; margin-bottom: 6px;">
                        📤 Expéditeur (Source) : <span style="color:#334155; font-weight: 500;"><?= h($transfer->source_agency->name) ?></span>
                    </div>
                    <div style="font-size: 1rem; font-weight: bold; margin-bottom: 15px;">
                        📥 Destinataire (Cible) : <span style="color:#334155; font-weight: 500;"><?= h($transfer->destination_agency->name) ?></span>
                    </div>

                    <div class="item-box">
                        <strong style="font-size: 0.8rem; color: #475569; text-transform: uppercase;">📦 Détail du lot :</strong>
                        <ul style="margin-top: 6px;">
                            <?php foreach ($transfer->ingredient_transfer_items as $item): ?>
                                <li>
                                    <strong><?= $this->Number->format($item->quantity) ?></strong> 
                                    <?= h($item->ingredient->unit ?? 'unité(s)') ?> — <?= h($item->ingredient->name) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <?php if (!empty($transfer->notes)): ?>
                        <div style="font-size: 0.85rem; color: #475569; font-style: italic; background: #f1f5f9; padding: 8px; border-radius: 4px;">
                            💬 "<?= h($transfer->notes) ?>"
                        </div>
                    <?php endif; ?>

                    <div class="card-footer">
                        🔄 Dernière mise à jour le <?= h($transfer->modified->format('d/m/Y à H:i')) ?> | Code: <code>#<?= substr($transfer->id, 0, 8) ?></code>
                    </div>

                    <div class="action-zone">
                        <?= $this->Form->create(null, ['url' => ['action' => 'activeTransfers']]) ?>
                        <?= $this->Form->hidden('transfer_id', ['value' => $transfer->id]) ?>

                        <?php if ($transfer->status === 'approved' && ($isSource || $isOwner)): ?>
                            <?= $this->Form->hidden('next_status', ['value' => 'in_transit']) ?>
                            <?= $this->Form->button('🚀 Expédier (Mettre en route)', [
                                'class' => 'button', 
                                'style' => 'background-color: #ff9800; border-color: #ff9800; margin: 0; width: 100%;'
                            ]) ?>

                        <?php elseif ($transfer->status === 'in_transit' && ($isDestination || $isOwner)): ?>
                            <?= $this->Form->hidden('next_status', ['value' => 'delivered']) ?>
                            <?= $this->Form->button('✅ Confirmer la Réception (Clôturer)', [
                                'class' => 'button', 
                                'style' => 'background-color: #4caf50; border-color: #4caf50; margin: 0; width: 100%;',
                                'confirm' => __('Confirmez-vous avoir reçu l\'intégralité des produits sur votre site ? Cela mettra à jour vos stocks.')
                            ]) ?>

                        <?php else: ?>
                            <span style="font-size: 0.9rem; color: #64748b; font-style: italic;">
                                <?php if ($transfer->status === 'approved'): ?>
                                    ⏳ En attente de préparation et d'expédition par l'agence source...
                                <?php else: ?>
                                    ⏳ Le colis circule. En attente de réception par l'agence cible...
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>

                        <?= $this->Form->end() ?>
                    </div>

                </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>