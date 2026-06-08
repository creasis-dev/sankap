<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Credit> $credits
 * @var array $agencies
 * @var bool $isManager
 */
?>

<?php $this->append('css'); ?>
<style>
    /* ==========================================================================
       FONCTIONNEMENT MOBILE-FIRST (Styles de base pour smartphones)
       ========================================================================== */
    .credits-container { margin-top: 1rem; padding: 0 0.5rem; }
    
    .custom-card {
        background: #ffffff; border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        border: 1px solid #e2e8f0; margin-bottom: 1.5rem; overflow: hidden;
    }
    
    .custom-card-header {
        background: #f8fafc; border-bottom: 1px solid #e2e8f0;
        padding: 1rem; display: flex; flex-direction: column; gap: 0.5rem;
    }
    
    .custom-card-title { font-size: 1.15rem; font-weight: 600; color: #2d3748; margin: 0; }
    .custom-card-title small { font-size: 0.85rem; margin-top: 0.25rem; }
    
    /* Zone de filtrage empilée sur mobile */
    .filter-zone {
        background: #f1f5f9; padding: 1rem; border-bottom: 1px solid #e2e8f0;
    }
    .filter-form { display: flex; flex-direction: column; gap: 0.75rem; margin: 0; width: 100%; }
    .filter-form label { font-weight: 600; font-size: 0.9rem; margin: 0; }
    .filter-input { padding: 0.5rem; border-radius: 6px; border: 1px solid #cbd5e1; width: 100%; background: #fff; font-size: 0.95rem; }
    .filter-actions { display: flex; align-items: center; gap: 1rem; width: 100%; }
    .btn-filter { background: #3182ce; color: #fff; border: none; padding: 0.5rem 1.25rem; border-radius: 6px; font-weight: 500; cursor: pointer; flex: 1; text-align: center; }
    .btn-filter:hover { background: #2b6cb0; }
    .btn-reset { color: #4a5568; text-decoration: none; font-size: 0.9rem; white-space: nowrap; }

    /* Transformation du tableau en grille de "Cards" sur Mobile */
    .table-responsive { display: block; width: 100%; }
    
    table.custom-table { width: 100%; border-collapse: collapse; margin: 0; }
    /* On cache complètement les en-têtes de colonnes réels sur mobile */
    table.custom-table designers, table.custom-table thead { display: none; }
    
    table.custom-table tbody tr {
        display: block; background: #ffffff; border-bottom: 3px solid #cbd5e1;
        padding: 0.75rem 1rem; margin-bottom: 0.5rem;
    }
    
    table.custom-table td {
        display: flex; justify-content: space-between; align-items: center;
        padding: 0.5rem 0; border-bottom: 1px dashed #e2e8f0;
        text-align: right; font-size: 0.9rem; color: #334155;
    }
    
    table.custom-table td:last-child { border-bottom: none; }
    
    /* Injection des titres via le data-label */
    table.custom-table td::before {
        content: attr(data-label); font-weight: 700; color: #475569;
        text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;
        text-align: left; padding-right: 0.5rem;
    }

    /* Ajustements graphiques spécifiques */
    .amount-positive { font-weight: 600; color: #2b6cb0; background: #ebf8ff; padding: 0.15rem 0.4rem; border-radius: 4px; }
    .balance-text { font-weight: 500; color: #4a5568; }
    .note-text { max-width: 100%; word-break: break-word; display: inline-block; }

    /* Badges */
    .custom-badge { display: inline-flex; align-items: center; padding: 0.2rem 0.6rem; font-size: 0.7rem; font-weight: 600; border-radius: 9999px; text-transform: uppercase; }
    .type-1 { background-color: #feebc8; color: #c05621; }
    .type-2 { background-color: #edf2f7; color: #4a5568; }
    .type-3 { background-color: #fed7d7; color: #9b2c2c; }
    .type-4 { background-color: #e2e8f0; color: #1a202c; }
    .type-5 { background-color: #dcfce7; color: #15803d; }
    .empty-state { padding: 2rem 1rem; text-align: center; color: #94a3b8; }

    /* Pagination Mobile */
    .paginator { margin: 1.5rem 0; padding: 0 0.5rem; text-align: center; }
    .pagination { display: flex; justify-content: center; flex-wrap: wrap; gap: 0.25rem; padding: 0; list-style: none; }
    .pagination li { display: inline; }
    .pagination a { padding: 0.4rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 4px; color: #3182ce; text-decoration: none; font-size: 0.85rem; }
    .pagination .active a { background: #3182ce; color: #fff; border-color: #3182ce; }
    .paginator p { font-size: 0.8rem; color: #718096; margin-top: 0.75rem; }

    /* ==========================================================================
       AFFICHAGE BUREAU (Écrans supérieurs à 768px)
       ========================================================================== */
    @media (min-width: 768px) {
        .credits-container { margin-top: 2rem; padding: 0; }
        .custom-card-header { padding: 1.5rem 2rem; flex-direction: row; justify-content: space-between; align-content: center; }
        .custom-card-title { font-size: 1.3rem; }
        
        /* Réalignement du filtre sur une seule ligne */
        .filter-zone { padding: 1rem 2rem; }
        .filter-form { flex-direction: row; align-items: center; gap: 1rem; }
        .filter-input { width: auto; min-width: 250px; }
        .filter-actions { width: auto; }
        .btn-filter { flex: none; }

        /* Restauration du comportement natif du tableau HTML */
        table.custom-table { display: table; }
        table.custom-table thead { display: table-header-group; }
        table.custom-table tbody tr { display: table-row; background: transparent; border-bottom: none; margin-bottom: 0; }
        table.custom-table td { display: table-cell; text-align: left; padding: 1rem 1.5rem; border-bottom: 1px solid #e2e8f0; font-size: 0.9rem; }
        
        table.custom-table th {
            display: table-cell; background-color: #f8fafc; color: #475569; font-weight: 700;
            text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;
            padding: 1rem 1.5rem; border-bottom: 2px solid #cbd5e1; text-align: left;
        }
        
        /* On retire les labels mobiles devenus inutiles */
        table.custom-table td::before { display: none; }
    }
</style>
<?php $this->end(); ?>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="credits-container content">
            <div class="custom-card">
                <div class="custom-card-header">
                    <h3 class="custom-card-title">
                        📊 <?= __('Historique des Avoirs (Credits)') ?>
                        <?php if ($isManager): ?>
                            <small style="color: #718096; display: block;">
                                (Périmètre restreint à votre agence)
                            </small>
                        <?php endif; ?>
                    </h3>
                </div>

                <?php if (!$isManager): ?>
                    <div class="filter-zone">
                        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'filter-form']) ?>
                            <label for="agency-id"><?= __('Filtrer par Agence :') ?></label>
                            <?= $this->Form->control('agency_id', [
                                'type' => 'select',
                                'options' => $agencies,
                                'empty' => __('Toutes les agences'),
                                'label' => false,
                                'class' => 'filter-input',
                                'value' => $this->request->getQuery('agency_id')
                            ]) ?>
                            <div class="filter-actions">
                                <button type="submit" class="btn-filter"><?= __('Filtrer') ?></button>
                                <?php if ($this->request->getQuery('agency_id')): ?>
                                    <?= $this->Html->link(__('Effacer'), ['action' => 'index'], ['class' => 'btn-reset']) ?>
                                <?php endif; ?>
                            </div>
                        <?= $this->Form->end() ?>
                    </div>
                <?php endif; ?>

                <div class="custom-card-body">
                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th><?= __('Date') ?></th>
                                    <th><?= __('Client') ?></th>
                                    <?php if (!$isManager): ?>
                                        <th><?= __('Agence') ?></th>
                                    <?php endif; ?>
                                    <th><?= __('Type') ?></th>
                                    <th><?= __('Avant') ?></th>
                                    <th><?= __('Mouvement') ?></th>
                                    <th><?= __('Après') ?></th>
                                    <th><?= __('Note') ?></th>
                                    <th><?= __('Auteur') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($credits) || count($credits) === 0): ?>
                                    <tr>
                                        <td colspan="<?= !$isManager ? 9 : 8 ?>" style="text-align: center; width: 100%;">
                                            <div class="empty-state">
                                                ℹ <?= __('Aucun mouvement d\'avoir trouvé.') ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($credits as $credit): ?>
                                        <tr>
                                            <td data-label="<?= __('Date') ?>"><?= $credit->created ? $credit->created->format('d/m/Y H:i') : '-' ?></td>
                                            <td data-label="<?= __('Client') ?>">
                                                <strong><?= h($credit->customer->first_name) ?> <?= h($credit->customer->last_name) ?></strong>
                                            </td>
                                            <?php if (!$isManager): ?>
                                                <td data-label="<?= __('Agence') ?>"><span class="badge badge-light"><?= $credit->hasValue('agency') ? h($credit->agency->name) : '-' ?></span></td>
                                            <?php endif; ?>
                                            <td data-label="<?= __('Type') ?>">
                                                <?php
                                                    $typeText = __('Inconnu');
                                                    switch($credit->type) {
                                                        case 1: $typeText = __('Alimentation (Reliquat)'); break;
                                                        case 2: $typeText = __('Consommation (Achat)'); break;
                                                        case 3: $typeText = __('Ajustement Manuel'); break;
                                                        case 4: $typeText = __('Restitution Espèces'); break;
                                                        case 5: $typeText = __('Conversion Ristourne'); break;
                                                    }
                                                ?>
                                                <span class="custom-badge type-<?= $credit->type ?>"><?= $typeText ?></span>
                                            </td>
                                            <td data-label="<?= __('Avant') ?>" class="balance-text"><?= number_format((float)$credit->balance_before, 2, ',', ' ') ?> F</td>
                                            <td data-label="<?= __('Mouvement') ?>">
                                                <span class="amount-positive">
                                                    + <?= number_format((float)$credit->amount, 2, ',', ' ') ?> F
                                                </span>
                                            </td>
                                            <td data-label="<?= __('Après') ?>" class="balance-text" style="font-weight: 700; color: #1a202c;">
                                                <?= number_format((float)$credit->balance_after, 2, ',', ' ') ?> F
                                            </td>
                                            <td data-label="<?= __('Note') ?>"><span class="note-text"><small class="text-muted"><?= h($credit->note) ?></small></span></td>
                                            <td data-label="<?= __('Auteur') ?>">
                                                <small><?= $credit->hasValue('user') ? h($credit->user->username ?? $credit->user->id) : '-' ?></small>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="paginator">
                <ul class="pagination">
                    <?= $this->Paginator->first('<<') ?>
                    <?= $this->Paginator->prev('<') ?>
                    <?= $this->Paginator->numbers() ?>
                    <?= $this->Paginator->next('>') ?>
                    <?= $this->Paginator->last('>>') ?>
                </ul>
                <p><?= $this->Paginator->counter(__('Page {{page}} sur {{pages}}, {{current}} ligne(s) sur {{count}}')) ?></p>
            </div>
        </div>
    </div>
</div>