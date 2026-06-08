<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="agency-container" style="padding: 20px; background: #f4f7f6;">
            <div class="header-section" style="margin-bottom: 30px;">
                <h2 style="color: #2c3e50;"><i class="fas fa-boxes"></i> <?= __('Catalogue Ingrédients de mon Agence') ?></h2>
                <p class="text-muted"><?= __('Consultez ici les matières premières disponibles pour vos productions.') ?></p>
            </div>

            <div class="ingredients-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
                <?php foreach ($ingredients as $ingredient): ?>
                    <div class="ingredient-card" style="background: white; border-radius: 12px; border: 1px solid #e1e8e7; overflow: hidden; transition: 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                        
                        <div style="padding: 15px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: bold; color: #16a085; font-size: 1.1rem;"><?= h($ingredient->name) ?></span>
                            <?php if($ingredient->is_mandatory): ?>
                                <span title="Obligatoire" style="color: #e67e22;"><i class="fas fa-star"></i></span>
                            <?php endif; ?>
                        </div>

                        <div style="padding: 20px;">
                            <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                                <div style="flex: 1; background: #f8f9fa; padding: 10px; border-radius: 8px; text-align: center;">
                                    <small style="display: block; color: #7f8c8d; text-transform: uppercase; font-size: 0.7rem;"><?= __('Conditionnement') ?></small>
                                    <span style="font-size: 1.2rem; font-weight: 800; color: #2c3e50;">
                                        <?= $this->Number->format($ingredient->packaging) ?> 
                                        <small><?= h($ingredient->unit) ?></small>
                                    </span>
                                </div>
                                <div style="flex: 1; background: #f8f9fa; padding: 10px; border-radius: 8px; text-align: center;">
                                    <small style="display: block; color: #7f8c8d; text-transform: uppercase; font-size: 0.7rem;"><?= __('Unité de base') ?></small>
                                    <span style="font-size: 1.2rem; font-weight: 800; color: #2c3e50;"><?= h($ingredient->unit) ?></span>
                                </div>
                            </div>

                            <div class="note-container" style="background: #fff9f0; padding: 10px; border-radius: 6px; border-left: 3px solid #f39c12; min-height: 60px;">
                                <small style="color: #d35400; font-weight: bold; display: block; margin-bottom: 4px;"><i class="fas fa-sticky-note"></i> <?= __('Notes Chef d\'agence :') ?></small>
                                <p style="font-size: 0.85rem; margin: 0; color: #7f8c8d; font-style: italic;">
                                    <?= $ingredient->note ? h($ingredient->note) : __('Aucune consigne particulière.') ?>
                                </p>
                            </div>
                        </div>

                        <div style="padding: 15px; background: #fafafa; text-align: right;">
                            <?= $this->Html->link(__('<i class="fas fa-history"></i> Historique'), ['action' => 'restricted_view', $ingredient->uuid], ['escape' => false, 'style' => 'font-size: 0.8rem; color: #3498db; text-decoration: none; font-weight: bold;']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>


<style>
    .ingredient-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.08);
        border-color: #16a085;
    }
    
    /* Responsive adjustment */
    @media (max-width: 768px) {
        .ingredients-grid {
            grid-template-columns: 1fr;
        }
    }
</style>