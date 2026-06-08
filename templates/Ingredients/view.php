<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="ingredients view content">
            
            <div class="profile-header" style="background: #16a085; color: white; padding: 25px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div>
                    <h2 style="margin: 0; color: white; font-size: 2rem;"><?= h($ingredient->name) ?></h2>
                    <div style="margin-top: 5px;">
                        <span class="badge-unit"><?= h($ingredient->unit) ?></span>
                        <span class="badge-pack"><?= __('Pack: ') . $this->Number->format($ingredient->packaging) ?> <?= h($ingredient->unit) ?></span>
                    </div>
                </div>
                <div class="actions">
                    <?= $this->Html->link(__('<i class="fas fa-edit"></i> Modifier'), ['action' => 'edit', $ingredient->uuid], ['escape' => false, 'class' => 'button', 'style' => 'background: #f39c12; border: none;']) ?>
                    <?= $this->Html->link(__('<i class="fas fa-arrow-left"></i> Retour'), ['action' => 'index'], ['escape' => false, 'class' => 'button button-outline', 'style' => 'color: white; border-color: white;']) ?>
                </div>
            </div>

            <div class="row">
                <div class="column column-40">
                    <div class="card-info shadow">
                        <h4><i class="fas fa-cog"></i> <?= __('Configuration') ?></h4>
                        <table class="table-view">
                            <tr>
                                <th><?= __('Statut') ?></th>
                                <td>
                                    <span class="status-pill <?= h($ingredient->status) ?>">
                                        <?= strtoupper(h($ingredient->status)) ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th><?= __('Usage') ?></th>
                                <td><?= $ingredient->is_mandatory ? '<span class="badge-mandatory">OBLIGATOIRE</span>' : '<span class="badge-optional">FACULTATIF</span>' ?></td>
                            </tr>
                            <tr>
                                <th><?= __('Conditionnement') ?></th>
                                <td><strong><?= $this->Number->format($ingredient->packaging) ?></strong> <?= h($ingredient->unit) ?> / unité d'achat</td>
                            </tr>
                        </table>
                        
                        <h4 style="margin-top: 25px;"><i class="fas fa-store"></i> <?= __('Déploiement Agences') ?></h4>
                        <div class="agency-list">
                            <?php if (!empty($ingredient->agencies)) : ?>
                                <?php foreach ($ingredient->agencies as $agency) : ?>
                                    <span class="agency-tag"><?= h($agency->name) ?></span>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <p class="text-muted small"><?= __('Aucune agence affectée.') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="column column-60">
                    <div class="card-info shadow">
                        <h4><i class="fas fa-sticky-note"></i> <?= __('Note d\'usage & Description') ?></h4>
                        <div class="note-box">
                            <?= $ingredient->note ? $this->Text->autoParagraph(h($ingredient->note)) : __('Aucune instruction spécifique enregistrée pour cet ingrédient.') ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="related-sections" style="margin-top: 30px;">
                <div class="row">
                    <div class="column column-40">
                        <div class="related-card shadow">
                            <h4><i class="fas fa-book-open"></i> <?= __('Recettes Utilisatrices') ?></h4>
                            <?php if (!empty($ingredient->recipes)) : ?>
                                <table class="table-mini">
                                    <?php foreach ($ingredient->recipes as $recipe) : ?>
                                    <tr>
                                        <td><strong><?= h($recipe->name) ?></strong><br><small><?= h($recipe->code) ?></small></td>
                                        <td class="text-right">
                                            <?= $this->Html->link('<i class="fas fa-eye"></i>', ['controller' => 'Recipes', 'action' => 'view', $recipe->uuid], ['escape' => false, 'class' => 'btn-small']) ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </table>
                            <?php else: ?>
                                <p class="empty-msg"><?= __('Non utilisé en recette.') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="column column-60">
                        <div class="related-card shadow">
                            <h4><i class="fas fa-history"></i> <?= __('Consommations Réelles (10 dernières)') ?></h4>
                            <?php if (!empty($ingredient->productions_ingredients)) : ?>
                                <table class="table-mini">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Production</th>
                                            <th class="text-right">Qté utilisée</th>
                                        </tr>
                                    </thead>
                                    <?php foreach ($ingredient->productions_ingredients as $pIng) : ?>
                                    <tr>
                                        <td><?= $pIng->production->start_time->format('d/m/y H:i') ?></td>
                                        <td><?= h(substr($pIng->production->uuid, 0, 8)) ?>...</td>
                                        <td class="text-right"><strong><?= $this->Number->format($pIng->used_quantity) ?> <?= h($ingredient->unit) ?></strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </table>
                            <?php else: ?>
                                <p class="empty-msg"><?= __('Aucune consommation enregistrée.') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .shadow { box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    .card-info { background: white; padding: 25px; border-radius: 12px; border: 1px solid #eee; height: 100%; }
    .card-info h4, .related-card h4 { color: #16a085; border-bottom: 2px solid #f4f7f6; padding-bottom: 10px; margin-bottom: 15px; font-weight: bold; }
    
    .table-view th { color: #7f8c8d; font-weight: normal; padding: 12px 0; border-bottom: 1px solid #f9f9f9; text-align: left; }
    .table-view td { font-weight: bold; padding: 12px 0; border-bottom: 1px solid #f9f9f9; text-align: right; }
    
    .badge-unit { background: rgba(255,255,255,0.2); padding: 5px 12px; border-radius: 4px; font-weight: bold; margin-right: 8px; }
    .badge-pack { background: #f39c12; color: white; padding: 5px 12px; border-radius: 4px; font-weight: bold; }
    
    .status-pill.active { background: #2ecc71; color: white; padding: 3px 10px; border-radius: 50px; font-size: 0.7rem; }
    .badge-mandatory { background: #e67e22; color: white; padding: 3px 10px; border-radius: 4px; font-size: 0.7rem; }
    .badge-optional { background: #95a5a6; color: white; padding: 3px 10px; border-radius: 4px; font-size: 0.7rem; }

    .agency-list { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
    .agency-tag { background: #ebf5fb; color: #2980b9; border: 1px solid #d4e6f1; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }

    .note-box { font-style: italic; color: #34495e; background: #fdfefe; border-left: 4px solid #16a085; padding: 15px; border-radius: 0 8px 8px 0; }

    .related-card { background: white; padding: 20px; border-radius: 12px; border: 1px solid #eee; }
    .table-mini { width: 100%; border-collapse: collapse; }
    .table-mini td, .table-mini th { padding: 10px 5px; border-bottom: 1px solid #f1f1f1; font-size: 0.85rem; }
    .empty-msg { text-align: center; color: #bdc3c7; padding: 20px; font-style: italic; }
    .btn-small { color: #16a085; transition: 0.2s; }
    .btn-small:hover { color: #1abc9c; transform: scale(1.2); }
</style>