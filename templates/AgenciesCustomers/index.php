<?php 
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\AgenciesCustomer> $agenciesCustomers
 */

    $session = $this->request->getSession();
    $role = $session->read('Config.role');
    
    // Helpers de droits identiques à votre flux commercial
    $isOwner = ($role === 'owner');
    $isManager = ($role === 'manager');
?>

<div class="row">
    <?= $this->element('Orders/sidebar') ?>
    
    <div class="column column-80 main-content">
        <div class="orders index content">
            
            <div class="header-section">
                <div class="header-titles">
                    <h1><?= __('Portefeuille Ristournes') ?></h1>
                    <p class="sub-text">
                        <i class="fas fa-percentage"></i> 
                        <?= $isOwner ? __('Vue Consolidée (Toutes Agences)') : __('Situation Financière Agence') ?>
                    </p>
                </div>
                <div class="header-actions">
                    </div>
            </div>

            <div class="data-card">
                <div class="card-header">
                    <div class="search-container">
                        <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => 'query']) ?>
                        <div style="display: flex; gap: 5px;">
                            <?= $this->Form->control('q', [
                                'label' => false,
                                'placeholder' => __('Rechercher un client...'),
                                'templates' => ['inputContainer' => '{{content}}'],
                                'value' => $this->request->getQuery('q')
                            ]) ?>
                            <?= $this->Form->button('<i class="fas fa-search"></i>', ['escapeTitle' => false, 'class' => 'button']) ?>
                            <?php if ($this->request->getQuery('q')): ?>
                                <?= $this->Html->link('<i class="fas fa-times"></i>', ['action' => 'index'], ['escape' => false, 'class' => 'button button-outline']) ?>
                            <?php endif; ?>
                        </div>
                        <?= $this->Form->end() ?>
                    </div>
                </div>
                
                <table class="responsive-table">
                    <thead>
                        <tr>
                            <th><?= __('Client') ?></th>
                            <?php if ($isOwner): ?>
                                <th><?= __('Agence affectée') ?></th>
                            <?php endif; ?>
                            <th class="text-right"><?= __('Volume d\'achat Brut') ?></th>
                            <th class="text-right" style="color: var(--success);"><?= __('Ristournes cumulées') ?></th>
                            <th class="text-right" style="color: var(--danger);"><?= __('Reste à Payer') ?></th>
                            <th class="text-right"><?= __('Statut') ?></th>
                            <th class="text-right"><?= __('Actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($agenciesCustomers)): ?>
                            <tr>
                                <td colspan="<?= $isOwner ? 7 : 6 ?>" class="text-center text-muted" style="padding: 20px;">
                                    <?= __('Aucune donnée financière enregistrée.') ?>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($agenciesCustomers as $ac): ?>
                        <tr>
                            <td data-label="Client">
                                <div class="client-info">
                                    <strong class="client-name"><?= h($ac->customer->last_name) ?> <?= h($ac->customer->first_name) ?></strong>
                                    <span class="time-small"><i class="fas fa-phone-alt"></i> <?= h($ac->customer->phone ?? __('Pas de téléphone')) ?></span>
                                </div>
                            </td>
                            
                            <?php if ($isOwner): ?>
                                <td data-label="Agence">
                                    <span class="agency-tag"><?= h($ac->agency->name) ?></span>
                                </td>
                            <?php endif; ?>
                            
                            <td data-label="Brut" class="text-right font-weight-bold">
                                <span class="amount"><?= number_format($ac->total_amount, 0, '.', ' ') ?> F</span>
                            </td>
                            
                            <td data-label="Ristournes" class="text-right font-weight-bold">
                                <span class="amount" style="color: var(--success);"><?= number_format($ac->discount_value, 0, '.', ' ') ?> F</span>
                            </td>
                            
                            <td data-label="Reste à payer" class="text-right font-weight-bold">
                                <span class="amount" style="color: var(--danger);"><?= number_format($ac->amount_due, 0, '.', ' ') ?> F</span>
                            </td>
                            
                            <td data-label="Statut" class="text-right">
                                <?php if ($ac->status === 1): ?>
                                    <span class="badge delivered"><?= __('Actif') ?></span>
                                <?php elseif ($ac->status === 0): ?>
                                    <span class="badge pending"><?= __('Suspendu') ?></span>
                                <?php else: ?>
                                    <span class="badge" style="background: #eee; color: #666;"><?= __('Supprimé') ?></span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="actions text-right">
                                <?= $this->Html->link('<i class="fas fa-eye"></i>', 
                                    ['controller' => 'Customers', 'action' => 'viewDiscounts', $ac->customer->uuid], 
                                    [
                                        'escape' => false, 
                                        'title' => __('Voir l\'historique détaillé'),
                                        'class' => 'act-btn view'
                                    ]) 
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --bg-body: #f4f7f6;
        --card-bg: #ffffff;
        --primary: #2c3e50;
        --accent: #1976d2;
        --success: #27ae60;
        --danger: #e74c3c;
        --text-main: #1a2a3a;
        --text-muted: #7f8c8d;
    }

    .orders.index.content { background: var(--bg-body); padding: 20px; border-radius: 15px; }
    .header-section { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
    .header-titles h1 { font-weight: 800; color: var(--text-main); margin: 0; font-size: 1.8rem; }
    .sub-text { color: var(--text-muted); font-size: 0.9rem; margin-top: 5px; }
    
    .data-card { background: var(--card-bg); border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); overflow: hidden; }
    .card-header { padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f0f0f0; flex-wrap: wrap; gap: 10px; }
    .search-container input { padding: 8px 15px; border-radius: 20px; border: 1px solid #eee; width: 250px; }

    .responsive-table { width: 100%; border-collapse: collapse; }
    .responsive-table th { background: #fcfcfc; padding: 15px; text-align: left; color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase; border-bottom: 2px solid #f8f9fa; }
    .responsive-table td { padding: 15px; border-bottom: 1px solid #f8f9fa; vertical-align: middle; }

    .agency-tag { font-size: 0.65rem; background: #ebf5fb; color: #2980b9; padding: 2px 6px; border-radius: 4px; font-weight: bold; display: inline-block; margin-top: 3px; }
    .time-small { display: block; font-size: 0.75rem; color: var(--text-muted); }
    .amount { font-weight: 800; font-size: 1rem; color: var(--primary); }

    .badge { padding: 5px 12px; border-radius: 15px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
    .badge.delivered { background: #e8f5e9; color: #2e7d32; }
    .badge.pending { background: #fff3e0; color: #ef6c00; }

    .act-btn { margin-left: 8px; font-size: 1.1rem; color: #bdc3c7; transition: 0.3s; }
    .act-btn.view:hover { color: var(--accent); }

    @media (max-width: 768px) {
        .main-content { width: 100% !important; padding: 10px !important; }
        .search-container { width: 100%; }
        .search-container input { width: 100%; }

        .responsive-table thead { display: none; }
        .responsive-table tbody tr { 
            display: block; margin: 15px; border: 1px solid #eee; 
            border-radius: 12px; padding: 10px; position: relative; 
            background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }
        .responsive-table td { 
            display: flex; justify-content: space-between; align-items: center; 
            border: none; padding: 8px 5px; text-align: right; 
        }
        .responsive-table td::before { 
            content: attr(data-label); font-weight: 700; color: var(--text-muted); 
            font-size: 0.7rem; text-transform: uppercase; 
        }
        .responsive-table td:first-child { background: #f8f9fa; border-radius: 8px; margin-bottom: 10px; }
        .responsive-table td.actions { justify-content: center; border-top: 1px solid #f0f0f0; margin-top: 10px; padding-top: 15px; }
        .act-btn { font-size: 1.5rem; margin: 0 15px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="q"]');
    if (searchInput && searchInput.value.length > 0) {
        searchInput.focus();
        const val = searchInput.value;
        searchInput.value = '';
        searchInput.value = val;
    }

    let timeout = null;
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                if (this.value.length >= 2 || this.value.length === 0) {
                    this.closest('form').submit();
                }
            }, 600);
        });
    }
});
</script>