<?php
/** @var \App\View\AppView $this @var \App\Model\Entity\ProductionShift[] $productionShifts */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="production-shifts index content">
            
            <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2><i class="fas fa-industry"></i> <?= __('Configuration des programmes de productions') ?></h2>
                <?= $this->Html->link(__('<i class="fas fa-plus"></i> Nouveau Shift'), ['action' => 'add'], ['escape' => false, 'class' => 'button']) ?>
            </div>

            <div class="shift-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
                <?php foreach ($productionShifts as $shift): ?>
                <div class="shift-card" style="background: #fff; border: 1px solid #ddd; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                    <div style="background: #f8f9fa; padding: 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-weight: bold; color: #2c3e50;"><i class="fas fa-map-marker-alt"></i> <?= h($shift->agency->name) ?></span>
                        <span class="badge" style="background: #e3f2fd; color: #1976d2; font-size: 0.7rem;"><!-- quelque chose ici --></span>
                    </div>
                    
                    <div style="padding: 20px; text-align: center;">
                        <h3 style="margin-bottom: 5px; color: #1a1a1a;"><?= h($shift->name) ?></h3>
                        <div class="time-range" style="font-size: 1.4rem; font-weight: bold; color: #444; margin: 15px 0;">
                            <i class="far fa-clock text-primary"></i> 
                            <?= $shift->start_hour->format('H:i') ?> 
                            <span style="color: #ccc;">➔</span> 
                            <?= $shift->end_hour->format('H:i') ?>
                        </div>
                    </div>

                    <div style="background: #fff; padding: 10px 20px; border-top: 1px dotted #eee; display: flex; justify-content: space-around;">
                        <?= $this->Html->link(__('<i class="fas fa-eye"></i> Détails'), ['action' => 'view', $shift->uuid], ['escape' => false, 'style' => 'font-size: 0.8rem; color: #3498db;']) ?>
                        <?= $this->Html->link(__('<i class="fas fa-edit"></i> Modifier'), ['action' => 'edit', $shift->uuid], ['escape' => false, 'style' => 'font-size: 0.8rem; color: #3498db;']) ?>
                        <?= $this->Form->postLink(__('<i class="fas fa-trash"></i> Supprimer'), ['action' => 'delete', $shift->uuid], ['confirm' => __('Supprimer ce shift ?'), 'escape' => false, 'style' => 'font-size: 0.8rem; color: #e74c3c;']) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if ($productionShifts->items()->isEmpty()): ?>
                <div style="text-align: center; padding: 50px; background: #f9f9f9; border-radius: 8px; border: 2px dashed #ddd; margin-top: 20px;">
                    <i class="fas fa-info-circle fa-2x" style="color: #ccc;"></i>
                    <p style="margin-top: 10px; color: #666;"><?= __('Aucun shift de production configuré pour le moment.') ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .shift-card { transition: all 0.3s ease; }
    .shift-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); border-color: #3498db; }
    .text-primary { color: #3498db; }
</style>