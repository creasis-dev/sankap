<?php /** @var \App\View\AppView $this */ ?>
<style>
    .stock-container { max-width: 900px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    .filter-card { background: #f8f9fa; border: 1px solid #e3e6f0; border-radius: 8px; padding: 15px; margin-bottom: 20px; }
    .filter-grid { display: grid; grid-template-columns: 1fr; gap: 10px; }
    
    /* Grille de fiches de stock */
    .stock-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 12px; margin-bottom: 30px; }
    .stock-card { background: #fff; border: 1px solid #e3e6f0; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .stock-card h4 { margin: 0 0 5px 0; font-size: 1.1rem; color: #333; }
    .stock-qty { font-size: 1.5rem; font-weight: bold; color: #4caf50; margin-top: 5px; }

    /* Timeline pour l'historique sur mobile */
    .timeline { display: flex; flex-direction: column; gap: 15px; margin-top: 15px; }
    .timeline-item { background: #fff; border-left: 4px solid #ccc; padding: 12px; border-radius: 0 8px 8px 0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border-top: 1px solid #eee; border-right: 1px solid #eee; border-bottom: 1px solid #eee; }
    .timeline-item.positive { border-left-color: #4caf50; }
    .timeline-item.negative { border-left-color: #f44336; }
    .tl-header { display: flex; justify-content: space-between; font-weight: bold; font-size: 0.95rem; }
    .tl-meta { font-size: 0.8rem; color: #777; margin: 2px 0; }

    @media (min-width: 768px) {
        .filter-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) auto; align-items: flex-end; }
        .filter-card button { margin-bottom: 0 !important; }
    }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>
    <div class="column column-80">
        <div class="stock-container">
            <h2>📦 Fiche de Stock des Ingrédients</h2>
            <?= $this->Html->link('🔙 Tableau de bord', ['controller' => 'Ingredients', 'action' => 'dashboard'], ['class' => 'button button-outline button-small', 'style' => 'margin-bottom: 15px;']) ?>

            <div class="filter-card">
                <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => 'query']) ?>
                <div class="filter-grid">
                    
                    <div class="row">
                        <?php if ($userRole === 'owner'): ?>
                            <div class="column">
                                <?= $this->Form->control('agency_id', ['options' => $agencies, 'empty' => '-- Toutes les agences --', 'label' => false, 'value' => $selectedAgencyId]) ?>
                            </div>
                        <?php endif; ?>
                        <div class="column">
                            <?= $this->Form->control('ingredient_id', ['options' => $ingredients, 'empty' => '-- Tous les ingrédients --', 'label' => false, 'value' => $selectedIngredientId]) ?>
                        </div>
                        <div class="column">
                            <?= $this->Form->button('🔍 Filtrer', ['class' => 'button', 'style' => 'width:100%;']) ?>
                        </div>
                    </div>
                </div>
                <?= $this->Form->end() ?>
            </div>

            <h3>📊 Quantités Disponibles Actuellement</h3>
            <div class="stock-grid">
                <?php foreach ($stocks as $stock): ?>
                    <div class="stock-card">
                        <?php if ($userRole === 'owner'): ?>
                            <span style="font-size: 0.75rem; color: #2196f3; font-weight: bold; display: block;"><?= h($stock->agency->name) ?></span>
                        <?php endif; ?>
                        <h4><?= h($stock->ingredient->name) ?></h4>
                        <div class="stock-qty">
                            <?= $this->Number->format($stock->quantity) ?> <span style="font-size: 0.9rem; font-weight: normal; color: #666;"><?= h($stock->ingredient->unit) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($selectedIngredientId) && !empty($selectedAgencyId)): ?>
                <h3>⏱️ Historique des Mouvements (Fiche de Traçabilité)</h3>
                <div class="timeline">
                    <?php if (empty($history)): ?>
                        <div style="text-align: center; color: #888; font-style: italic; background: #fff; padding: 20px; border-radius: 8px;">Aucun mouvement enregistré pour cet ingrédient dans cette agence.</div>
                    <?php endif; ?>

                    <?php foreach ($history as $move): ?>
                        <div class="timeline-item <?= $move['quantity'] > 0 ? 'positive' : 'negative' ?>">
                            <div class="tl-header">
                                <span><?= h($move['type']) ?></span>
                                <span style="color: <?= $move['quantity'] > 0 ? '#2e7d32' : '#c62828' ?>;">
                                    <?= $move['quantity'] > 0 ? '+' : '' ?><?= $this->Number->format($move['quantity']) ?>
                                </span>
                            </div>
                            <div class="tl-meta">
                                📅 <?= h($move['date']->format('d/m/Y H:i')) ?> | Ref: <strong><?= h($move['reference']) ?></strong>
                            </div>
                            <div style="font-size: 0.85rem; color: #444;">
                                <?= h($move['description']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php elseif (empty($selectedIngredientId) || empty($selectedAgencyId)): ?>
                <div style="background: #e3f2fd; color: #0d47a1; padding: 15px; border-radius: 8px; font-size: 0.9rem; text-align: center; border: 1px solid #bbdefb;">
                    💡 <strong>Conseil :</strong> Pour consulter l'historique pas-à-pas des entrées et sorties (Fiche Cardinal), veuillez cibler <strong>une agence et un ingrédient précis</strong> dans les filtres ci-dessus.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>