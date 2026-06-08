<?php /** @var \App\View\AppView $this */ ?>

<style>
    .my-pending-container { 
        max-width: 800px; 
        margin: 0 auto; 
        padding: 10px; 
        font-family: system-ui, -apple-system, sans-serif; 
    }
    .badge-status { 
        display: inline-block; 
        padding: 4px 8px; 
        font-size: 0.75rem; 
        font-weight: 700; 
        border-radius: 4px; 
        margin-bottom: 12px;
        text-transform: uppercase;
    }
    .badge-waiting { background-color: #fff3e0; color: #e65100; }
    .badge-broadcast { background-color: #e0f2f1; color: #004d40; }
    
    .item-list-box { 
        background: #f8fafc; 
        border-radius: 6px; 
        padding: 12px; 
        margin: 12px 0; 
        border: 1px solid #e2e8f0; 
    }
    .item-list-box ul { margin: 0; padding-left: 20px; font-size: 0.95rem; color: #334155; }
    .item-list-box li { margin-bottom: 4px; }
    
    .meta-footer { 
        font-size: 0.8rem; 
        color: #64748b; 
        border-top: 1px solid #e2e8f0; 
        padding-top: 8px; 
        margin-top: 15px; 
    }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="my-pending-container">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0;">📤 Mes Demandes Émises</h2>
                <?= $this->Html->link('🔙 Dashboard', ['controller' => 'ingredients', 'action' => 'dashboard'], ['class' => 'button button-outline button-small', 'style' => 'margin:0;']) ?>
            </div>

            <?php if ($pendingTransfers->isEmpty()): ?>
                <div class="mobile-card" style="text-align: center; color: #64748b; padding: 40px 20px; font-style: italic; background: #ffffff;">
                    📭 Vous n'avez aucune demande de stock en attente actuellement.
                </div>
            <?php endif; ?>

            <?php foreach ($pendingTransfers as $transfer): ?>
                <div class="mobile-card" style="border-left: 4px solid var(--warning-color, #ff9800); background: #ffffff; padding: 16px; margin-bottom: 16px;">
                    
                    <div>
                        <?php if ($transfer->source_agency_id === null): ?>
                            <span class="badge-status badge-broadcast">📢 Demande Ouverte (Réseau)</span>
                        <?php else: ?>
                            <span class="badge-status badge-waiting">⏳ En attente de validation</span>
                        <?php endif; ?>
                    </div>

                    <div style="font-size: 1.05rem; font-weight: bold; margin-bottom: 6px;">
                        🏭 Agence Ciblée : 
                        <span style="color:#0f172a; font-weight: 500;">
                            <?= $transfer->source_agency ? h($transfer->source_agency->name) : 'Toutes (Le premier manager qui répond)' ?>
                        </span>
                    </div>
                    
                    <div style="font-size: 0.9rem; color: #475569; margin-bottom: 15px;">
                        🏢 Agence Réceptrice : <span style="font-weight: 600; color: #0f172a;"><?= h($transfer->destination_agency->name) ?> (Vous)</span>
                    </div>

                    <div class="item-list-box">
                        <strong style="font-size: 0.8rem; color: #475569; text-transform: uppercase; letter-spacing: 0.5px;">📦 Ingrédients demandés :</strong>
                        <ul style="margin-top: 8px;">
                            <?php foreach ($transfer->ingredient_transfer_items as $item): ?>
                                <li>
                                    <strong><?= $this->Number->format($item->quantity) ?></strong> 
                                    <?= h($item->ingredient->unit ?? 'unité(s)') ?> — <span style="color: #0f172a; font-weight: 500;"><?= h($item->ingredient->name) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <?php if (!empty($transfer->notes)): ?>
                        <div style="font-size: 0.85rem; background: #f8fafc; padding: 10px; border-left: 3px solid #cbd5e1; color: #334155; font-style: italic; margin-top: 12px; border-radius: 0 4px 4px 0;">
                            💬 "<?= h($transfer->notes) ?>"
                        </div>
                    <?php endif; ?>

                    <div class="meta-footer">
                        📅 Émise le <?= h($transfer->created->format('d/m/Y à H:i')) ?> | Réf: <code style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 0.8rem; color: #0f172a;">#<?= substr($transfer->id, 0, 8) ?></code>
                    </div>

                </div>
            <?php endforeach; ?>
            
        </div>
    </div>
</div>