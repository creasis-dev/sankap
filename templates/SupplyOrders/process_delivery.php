<?php /** @var \App\View\AppView $this */ ?>

<style>
    .process-container { max-width: 900px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    .card-process { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.01); }
    
    .info-bar { display: flex; justify-content: space-between; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 20px; }
    .title-bc { font-size: 1.3rem; font-weight: 800; color: #0f172a; margin:0; }
    
    .form-group { margin-bottom: 15px; }
    .form-group label { font-weight: 700; font-size: 0.85rem; color: #475569; display: block; margin-bottom: 5px; }
    .form-control-input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; }
    
    .table-vague { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .table-vague th { background: #0f172a; color: white; padding: 10px; font-size: 0.82rem; text-transform: uppercase; text-align: left; }
    .table-vague td { padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-size: 0.9rem; }
    
    .input-reception-qty { width: 130px; padding: 8px; border: 2px solid #3b82f6; border-radius: 6px; text-align: center; font-weight: 700; font-size: 1rem; color: #1e3a8a; }
    .badge-reliquat { background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 4px; font-weight: 600; font-size: 0.82rem; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="process-container">

            <div class="card-process">
                <?= $this->Form->create(null) ?>

                <div class="info-bar">
                    <div>
                        <span style="color: #64748b; font-size: 0.78rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Réception sur quai</span>
                        <h3 class="title-bc">Traitement du Bon de Commande <?= h($supplyOrder->order_number) ?></h3>
                        <span style="font-size: 0.85rem; color: #334155;">🏬 Fournisseur : <strong><?= h($supplyOrder->supplier->name) ?></strong> | 📍 Destination : <strong><?= h($supplyOrder->agency->name) ?></strong></span>
                    </div>
                    <div style="text-align: right;">
                        <span style="background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase;">
                            📦 Mode : Entrée de Vague
                        </span>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; background: #f8fafc; padding: 15px; border-radius: 6px; margin-bottom: 25px; border: 1px solid #e2e8f0;">
                    <div class="form-group">
                        <label>N° BON DE LIVRAISON (BL) *</label>
                        <input type="text" name="delivery_note_number" class="form-control-input" placeholder="Ex: BL-10042" required style="border-color: #a5b4fc;">
                    </div>
                    <div class="form-group">
                        <label>OBSERVATIONS / CONTRÔLE QUALITÉ À L'ARRIVÉE</label>
                        <input type="text" name="notes" class="form-control-input" placeholder="Ex: RAS / sacs en bon état / manque 2 cartons à livrer plus tard...">
                    </div>
                </div>

                <h4 style="margin:0 0 10px 0; font-size:0.88rem; color:#475569; text-transform: uppercase; font-weight: 700;">📋 Émargement quantitatif des marchandises reçues</h4>
                
                <table class="table-vague">
                    <thead>
                        <tr>
                            <th>Désignation de l'ingrédient</th>
                            <th style="text-align: right;">Qté Commandée</th>
                            <th style="text-align: right;">Déjà Reçue(s)</th>
                            <th style="text-align: right;">Reliquat Attendu</th>
                            <th style="text-align: center; width: 160px; background: #2563eb;">Décharger ce jour</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($supplyOrder->supply_order_items as $item): ?>
                            <?php 
                                $qtyPast = $alreadyReceived[$item->ingredient_id] ?? 0.00;
                                $reliquat = (float)$item->quantity_ordered - $qtyPast;
                            ?>
                            <tr>
                                <td>
                                    <strong style="color: #0f172a; font-size: 0.95rem;"><?= h($item->ingredient->name) ?></strong>
                                    <span style="color:#64748b; font-size: 0.78rem; display:block;">Unité de mesure : <?= h($item->ingredient->unit ?? 'Unité') ?></span>
                                </td>

                                <td style="text-align: right; font-weight: 500; color: #475569;">
                                    <?= number_format($item->quantity_ordered, 2) ?>
                                </td>

                                <td style="text-align: right; font-weight: 600; color: #16a34a;">
                                    <?= $qtyPast > 0 ? number_format($qtyPast, 2) : '-' ?>
                                </td>

                                <td style="text-align: right;">
                                    <span class="badge-reliquat">
                                        <?= number_format($reliquat, 2) ?>
                                    </span>
                                </td>

                                <td style="text-align: center; background: #eff6ff;">
                                    <input type="number" 
                                           name="quantites_recues[<?= $item->ingredient_id ?>]" 
                                           value="<?= $reliquat ?>" 
                                           max="<?= $reliquat ?>" 
                                           min="0" 
                                           step="0.01" 
                                           class="input-reception-qty">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                    <span style="font-size: 0.8rem; color: #64748b; max-width: 50%;">
                        ⚠️ <em>En validant, les lignes de détails du bon de livraison seront créées et le stock informatique de l'agence sera incrémenté instantanément.</em>
                    </span>
                    <div style="display: flex; gap: 10px;">
                        <?= $this->Html->link('Annuler', ['action' => 'activeOrders'], ['class' => 'button button-outline', 'style' => 'margin:0;']) ?>
                        <?= $this->Form->button('✔️ Confirmer le déchargement', ['class' => 'button', 'style' => 'margin:0; background: #16a34a; border-color: #16a34a;']) ?>
                    </div>
                </div>

                <?= $this->Form->end() ?>
            </div>

        </div>
    </div>
</div>