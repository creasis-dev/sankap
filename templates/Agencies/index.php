<?php
/** @var \App\View\AppView $this @var \App\Model\Entity\Agency[] $agencies */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="agencies index content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2><i class="fas fa-store"></i> <?= __('Tableau de Bord des Agences') ?></h2>
                
                <div class="action-buttons">
                    <?= $this->Html->link(
                        __('Création Rapide'), 
                        ['action' => 'add', $companyUuid], 
                        ['class' => 'button button-outline', 'title' => 'Ajouter juste les infos de base']
                    ) ?>
                    
                    <?= $this->Html->link(
                        __('Initialiser Agence & Staff'), 
                        ['action' => 'init', $companyUuid], 
                        ['class' => 'button', 'style' => 'background-color: #2c3e50; border-color: #2c3e50;']
                    ) ?>
                </div>
            </div>

            <div class="agency-grid">
                <?php foreach ($agencies as $agency): ?>
                <div class="agency-card <?= $agency->status === 'active' ? '' : 'inactive' ?>">
                    <div class="card-header">
                        <span class="status-indicator"></span>
                        <h3><?= h($agency->name) ?></h3>
                        <span class="agency-code"><?= h($agency->code) ?></span>
                    </div>
                    
                    <div class="card-body">
                        <div class="stat-item">
                            <span class="label">Produits assignés</span>
                            <span class="value"><?= $agency->products_count ?></span>
                        </div>
                        <div class="stat-item">
                            <span class="label">Localisation</span>
                            <span class="value"><?= h($agency->city) ?></span>
                        </div>
                        <div class="stat-item">
                            <span class="label">Personnel</span>
                            <span class="value"><?= __('{0} agents', count($agency->users ?? [])) ?> </span>
                        </div>
                    </div>

                    <div class="card-footer">
                        <?= $this->Html->link(__('Gérer l\'agence'), ['action' => 'view', $agency->uuid], ['class' => 'button button-outline full-width']) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .agency-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .agency-card {
        background: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .agency-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .card-header h3 { margin: 0; color: #333; font-size: 1.2rem; }
    .agency-code { color: #888; font-size: 0.8rem; text-transform: uppercase; }
    .card-body { margin: 20px 0; }
    .stat-item { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.9rem; }
    .stat-item .label { color: #666; }
    .stat-item .value { font-weight: bold; color: #2c3e50; }
    .full-width { width: 100%; text-align: center; }
    .status-indicator { 
        width: 10px; height: 10px; border-radius: 50%; 
        display: inline-block; background: #4caf50; margin-right: 5px;
    }
    .inactive .status-indicator { background: #f44336; }
</style>