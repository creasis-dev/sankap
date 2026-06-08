<?php /** @var \App\View\AppView $this */ ?>

<style>
    .pending-container { max-width: 800px; margin: 0 auto; padding: 10px; font-family: system-ui, -apple-system, sans-serif; }
    
    /* Badges de direction raffinés */
    .badge-direction { display: inline-block; padding: 5px 10px; font-size: 0.75rem; font-weight: bold; border-radius: 4px; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
    .badge-inbound { background-color: #e3f2fd; color: #0d47a1; } 
    .badge-outbound { background-color: #fff3e0; color: #e65100; } 
    .badge-broadcast { background-color: #e0f2f1; color: #004d40; } 
    .badge-global { background-color: #f3e5f5; color: #4a148c; } 
    
    /* Cartes modernes */
    .transfer-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .transfer-card-meta { font-size: 0.8rem; color: #64748b; border-top: 1px solid #f1f5f9; padding-top: 10px; margin-top: 12px; }
    
    /* Preview des produits */
    .item-list-preview { background: #f8fafc; border-radius: 6px; padding: 12px; margin: 12px 0; border: 1px solid #e2e8f0; }
    .item-list-preview ul { margin: 0; padding-left: 20px; font-size: 0.95rem; color: #334155; }
    .item-list-preview li { margin-bottom: 4px; }
    
    /* Grille de boutons d'action adaptative */
    .card-actions-grid { display: grid; grid-template-columns: 1fr; gap: 10px; margin-top: 15px; border-top: 1px dashed #e2e8f0; padding-top: 15px; }
    
    @media (min-width: 576px) {
        .card-actions-grid { grid-template-columns: auto auto; justify-content: end; }
        .btn-mobile-full { width: auto; margin: 0 !important; }
    }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="pending-container">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="margin: 0; font-weight: 700;">⏳ Demandes en Attente</h2>
                <?= $this->Html->link('🔙 Dashboard', ['controller' => 'ingredients', 'action' => 'dashboard'], ['class' => 'button button-outline button-small', 'style' => 'margin:0;']) ?>
            </div>

            <?php if ($pendingTransfers->isEmpty()): ?>
                <div class="transfer-card" style="text-align: center; color: #64748b; padding: 40px 20px; font-style: italic;">
                    📭 Aucune demande de transfert en attente pour le moment.
                </div>
            <?php endif; ?>

            <?php foreach ($pendingTransfers as $transfer): ?>
                <?php 
                    $isInbound = ($transfer->destination_agency_id === $userAgencyId);
                    $isOutbound = ($transfer->source_agency_id === $userAgencyId);
                    $isBroadcast = ($transfer->source_agency_id === null);
                    $isOwnerView = ($userRole === 'owner' || empty($userAgencyId));
                ?>
                
                <div class="transfer-card" style="border-left: 4px solid <?= $isOwnerView ? '#9c27b0' : ($isBroadcast ? '#009688' : ($isInbound ? 'var(--primary-color)' : 'var(--warning-color)')) ?>;">
                    
                    <div>
                        <?php if ($isOwnerView): ?>
                            <span class="badge-direction badge-global">🏢 VUE CENTRALE (OWNER)</span>
                        <?php elseif ($isBroadcast && !$isInbound): ?>
                            <span class="badge-direction badge-broadcast">📢 APPEL D'OFFRES RÉSEAU</span>
                        <?php elseif ($isInbound): ?>
                            <span class="badge-direction badge-inbound">📥 DEMANDE ÉMISE (Votre agence va recevoir)</span>
                        <?php else: ?>
                            <span class="badge-direction badge-outbound">📤 DEMANDE REÇUE (Votre agence doit fournir)</span>
                        <?php endif; ?>
                    </div>

                    <div style="font-size: 1.05rem; font-weight: bold; margin-bottom: 6px;">
                        🏭 Expéditeur : 
                        <span style="color:#334155; font-weight: 500;">
                            <?= $transfer->source_agency ? h($transfer->source_agency->name) : '📢 Demande ouverte (À pourvoir)' ?>
                        </span>
                    </div>
                    <div style="font-size: 1.05rem; font-weight: bold; margin-bottom: 15px;">
                        🏁 Destinataire : 
                        <span style="color:#334155; font-weight: 500;"><?= h($transfer->destination_agency->name) ?></span>
                    </div>

                    <div class="item-list-preview">
                        <strong style="font-size: 0.8rem; color: #475569; text-transform: uppercase; letter-spacing: 0.5px;">📦 Produits demandés :</strong>
                        <ul style="margin-top: 8px;">
                            <?php foreach ($transfer->ingredient_transfer_items as $item): ?>
                                <li>
                                    <strong><?= $this->Number->format($item->quantity) ?></strong> 
                                    <?= h($item->ingredient->unit ?? 'unité(s)') ?> — <span style="font-weight: 500; color: #0f172a;"><?= h($item->ingredient->name) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <?php if (!empty($transfer->notes)): ?>
                        <div style="font-size: 0.85rem; background: #f8fafc; padding: 10px; border-left: 3px solid #cbd5e1; color: #334155; font-style: italic; border-radius: 0 4px 4px 0;">
                            💬 "<?= h($transfer->notes) ?>"
                        </div>
                    <?php endif; ?>

                    <div class="transfer-card-meta">
                        📅 Émise le <?= h($transfer->created->format('d/m/Y à H:i')) ?> | Réf: <code style="font-size: 0.8rem; color:#0f172a;">#<?= substr($transfer->id, 0, 8) ?></code>
                    </div>

                    <div class="card-actions-grid">
                        
                        <?php if ($isOwnerView): ?>
                            <?= $this->Form->postLink('❌ Annuler d\'office', ['action' => 'cancelRequest', $transfer->id], [
                                'confirm' => __('Êtes-vous sûr de vouloir annuler ce transfert d\'office ?'),
                                'class' => 'button button-outline btn-mobile-full', 'style' => 'color: var(--danger-color); border-color: var(--danger-color);'
                            ]) ?>
                        
                        <?php else: ?>
                            
                            <?php if ($isInbound): ?>
                                <?= $this->Form->postLink('❌ Annuler ma demande', ['action' => 'cancelRequest', $transfer->id], [
                                    'confirm' => __('Voulez-vous vraiment retirer votre demande de stock ?'),
                                    'class' => 'button button-outline btn-mobile-full', 'style' => 'color: var(--danger-color); border-color: var(--danger-color);'
                                ]) ?>
                                <span style="color: #64748b; font-size: 0.9rem; display: flex; align-items: center; font-style: italic; padding: 0 10px;">
                                    ⏳ En attente de prise en charge...
                                </span>
                            <?php endif; ?>

                            <?php if ($isBroadcast && !$isInbound): ?>
                                <?= $this->Form->postLink('🙋‍♂️ Fournir ces produits', ['action' => 'acceptBroadcast', $transfer->id], [
                                    'confirm' => __('Acceptez-vous de lier votre agence à cette demande pour honorer la livraison ?'),
                                    'class' => 'button'
                                ]) ?>
                            <?php endif; ?>

                            <?php if ($isOutbound && !$isBroadcast): ?>
                                <?= $this->Form->postLink('🤝 Accepter & Préparer', ['action' => 'replyToRequest', $transfer->id], [
                                    'class' => 'button btn-mobile-full', 'style' => 'background-color: var(--success-color); border-color: var(--success-color);'
                                ]) ?>
                            <?php endif; ?>

                        <?php endif; ?>

                    </div>
                </div>
            <?php endforeach; ?>
            
        </div>
    </div>
</div>