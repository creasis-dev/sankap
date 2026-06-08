<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Collection\CollectionInterface $expenses
 * @var array $users
 * @var array $agencies
 * @var bool $isAgencyUser
 */

// Récupération sécurisée du rôle de l'utilisateur connecté depuis l'identité Authentication
$identity = $this->request->getAttribute('identity');
$userRole = $identity ? $identity->get('role') : null;
?>

<style type="text/css">
    /* --- PRÉFÉRENCES ET STYLE INSPIRÉ DE CAKEPHP --- */
    body {
        background-color: #f5f7fa;
        color: #36414c;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    
    .mobile-index-container {
        width: 100%;
        max-width: 680px;
        margin: 0 auto;
        padding: 16px;
        box-sizing: border-box;
    }
    
    .header-block {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .main-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #161b22;
        margin: 0;
    }
    
    .btn-add-mobile {
        background-color: #605ca8;
        color: #fff;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* Bloc des Filtres */
    .filter-card {
        background: #ffffff;
        border: 1px solid #d8dee4;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    
    .filter-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: #57606a;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .filter-grid {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .filter-field {
        display: flex;
        flex-direction: column;
    }
    
    .filter-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: #24292f;
        margin-bottom: 4px;
    }
    
    .filter-input {
        height: 40px;
        padding: 8px 12px;
        font-size: 0.95rem;
        border: 1px solid #8c9ba5;
        border-radius: 6px;
        background: #fff;
        width: 100%;
        box-sizing: border-box;
    }
    
    .filter-actions {
        display: flex;
        gap: 8px;
        margin-top: 8px;
    }
    
    .btn-filter {
        flex: 1;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.9rem;
        border-radius: 6px;
        border: 1px solid transparent;
        cursor: pointer;
        text-decoration: none;
    }
    
    .btn-filter-submit { background: #605ca8; color: #fff; }
    .btn-filter-reset { background: #fff; border-color: #d0d7de; color: #57606a; }

    /* Liste Verticale de Cartes Mobiles */
    .expense-list-stacked {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .expense-mobile-card {
        background: #ffffff;
        border: 1px solid #d8dee4;
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 2px 6px rgba(140, 150, 170, 0.04);
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .card-top-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    
    .category-badge {
        font-size: 0.8rem;
        font-weight: 600;
        color: #24292f;
        background: #f0f3f6;
        padding: 4px 10px;
        border-radius: 4px;
    }
    
    .amount-display {
        font-size: 1.15rem;
        font-weight: 700;
        color: #605ca8;
    }
    
    .card-middle-desc {
        font-size: 0.9rem;
        color: #24292f;
        line-height: 1.4;
        margin: 0;
    }
    
    .card-meta-footer {
        border-top: 1px solid #f0f3f6;
        padding-top: 8px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 0.78rem;
        color: #57606a;
    }
    
    .meta-item {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    /* Zone des Boutons d'Action au sein de la carte */
    .card-actions-footer {
        border-top: 1px dashed #e1e4e8;
        margin-top: 4px;
        padding-top: 12px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .btn-card-action {
        font-size: 0.78rem;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid transparent;
        cursor: pointer;
        box-sizing: border-box;
    }
    
    .btn-action-view { background: #f6f8fa; color: #24292f; border-color: #d0d7de; }
    .btn-action-edit { background: #fff8c5; color: #9a6700; border-color: #fcf2b7; }
    .btn-action-delete { background: #ffebe9; color: #cf222e; border-color: #ffc1c0; }
    .btn-action-execute { background: #dafbe1; color: #1a7f37; border-color: #a2f3b6; flex-grow: 1; justify-content: center; }

    /* Statuts Badges Pill */
    .status-pill {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 20px;
        text-transform: uppercase;
    }
    .status-pending_approval { background: #fff8c5; color: #9a6700; border: 1px solid #fcf2b7; }
    .status-approved { background: #ddf4ff; color: #0969da; border: 1px solid #b6e3ff; }
    .status-executed { background: #dafbe1; color: #1a7f37; border: 1px solid #c2f3cf; }
    .status-default { background: #eaeef2; color: #57606a; }

    /* Responsive Tablet & Desktop */
    @media (min-width: 576px) {
        .filter-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        .filter-field.full-w {
            grid-column: span 2;
        }
        .btn-action-execute {
            flex-grow: 0;
        }
    }
</style>

<div class="row">
    <!-- Inclusion de ton élément Sidebar Finance global -->
    <?= $this->element('Finance/sidebar') ?>
    
    <div class="column column-80">
        <div class="mobile-index-container">

            <!-- EN-TÊTE DE PAGE -->
            <div class="header-block">
                <h1 class="main-title"><i class="fa fa-list-ul" style="color: #605ca8;"></i> <?= __('Dépenses') ?></h1>
                <?= $this->Html->link('<i class="fa fa-plus"></i> ' . __('Créer'), ['action' => 'add'], ['class' => 'btn-add-mobile', 'escape' => false]) ?>
            </div>

            <!-- ZONE DE RECHERCHE ET FILTRES -->
            <div class="filter-card">
                <div class="filter-title"><i class="fa fa-filter"></i> <?= __('Filtrer les flux') ?></div>
                
                <?= $this->Form->create(null, ['type' => 'get', 'class' => 'filter-grid']) ?>
                    
                    <!-- Filtre Période -->
                    <div class="filter-field">
                        <label class="filter-label"><?= __('Du') ?></label>
                        <?= $this->Form->control('date_start', ['type' => 'date', 'value' => $this->request->getQuery('date_start'), 'class' => 'filter-input', 'label' => false]) ?>
                    </div>
                    <div class="filter-field">
                        <label class="filter-label"><?= __('Au') ?></label>
                        <?= $this->Form->control('date_end', ['type' => 'date', 'value' => $this->request->getQuery('date_end'), 'class' => 'filter-input', 'label' => false]) ?>
                    </div>

                    <!-- Filtre Utilisateur -->
                    <div class="filter-field <?= $isAgencyUser ? 'full-w' : '' ?>">
                        <label class="filter-label"><?= __('Utilisateur') ?></label>
                        <?= $this->Form->control('user_id', ['type' => 'select', 'options' => $users, 'empty' => __('Tous'), 'value' => $this->request->getQuery('user_id'), 'class' => 'filter-input', 'label' => false]) ?>
                    </div>

                    <!-- Filtre Agence : Affiché EXCLUSIVEMENT si l'utilisateur est du Siège (agency_id null) -->
                    <?php if (!$isAgencyUser): ?>
                        <div class="filter-field">
                            <label class="filter-label"><?= __('Agence émettrice') ?></label>
                            <?= $this->Form->control('agency_id', ['type' => 'select', 'options' => $agencies, 'empty' => __('Toutes les agences'), 'value' => $this->request->getQuery('agency_id'), 'class' => 'filter-input', 'label' => false]) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Boutons d'action des filtres -->
                    <div class="filter-field full-w filter-actions">
                        <?= $this->Form->button(__('Filtrer'), ['class' => 'btn-filter btn-filter-submit']) ?>
                        <?= $this->Html->link(__('Réinitialiser'), ['action' => 'index'], ['class' => 'btn-filter btn-filter-reset']) ?>
                    </div>

                <?= $this->Form->end() ?>
            </div>

            <!-- LISTE DES COMPOSANTS EN CARTES (MOBILE-FIRST) -->
            <div class="expense-list-stacked">
                <?php if ($expenses->isEmpty()): ?>
                    <div style="text-align: center; padding: 40px 16px; color: #57606a; background: #fff; border: 1px dashed #d8dee4; border-radius: 12px;">
                        <i class="fa fa-folder-open" style="font-size: 2rem; color: #8c9ba5; margin-bottom: 8px; display: block;"></i>
                        <?= __('Aucune dépense enregistrée sur cette période.') ?>
                    </div>
                <?php else: ?>
                    <?php foreach ($expenses as $expense): ?>
                        <div class="expense-mobile-card">
                            
                            <!-- Ligne Supérieure : Catégorie & Montant -->
                            <div class="card-top-row">
                                <span class="category-badge">
                                    <?= h($expense->category->name ?? __('Non classé')) ?>
                                </span>
                                <span class="amount-display">
                                    <?= $this->Number->format($expense->amount) ?> <small style="font-size: 0.7rem; font-weight: 600;">FCFA</small>
                                </span>
                            </div>

                            <!-- Corps de la carte : Description du motif -->
                            <p class="card-middle-desc"><?= h($expense->description) ?></p>

                            <!-- Ligne Métadonnées de Traçabilité -->
                            <div class="card-meta-footer">
                                <div class="meta-item">
                                    <i class="fa fa-user"></i> <?= h($expense->user->username ?? __('Inconnu')) ?>
                                </div>
                                <div class="meta-item">
                                    <i class="fa fa-calendar-alt"></i> <?= $expense->created_at ? $expense->created_at->format('d/m/Y H:i') : '' ?>
                                </div>
                                <div class="meta-item">
                                    <i class="fa fa-map-marker-alt"></i> 
                                    <?= $expense->agency ? h($expense->agency->name) : '<strong>' . __('SIÈGE') . '</strong>' ?>
                                </div>
                                <div style="margin-left: auto;">
                                    <?php 
                                        $statusClass = 'status-default';
                                        if ($expense->status === 'pending_approval') { $statusClass = 'status-pending_approval'; }
                                        elseif ($expense->status === 'approved') { $statusClass = 'status-approved'; }
                                        elseif ($expense->status === 'executed') { $statusClass = 'status-executed'; }
                                    ?>
                                    <span class="status-pill <?= $statusClass ?>">
                                        <?= h(str_replace('_', ' ', $expense->status)) ?>
                                    </span>
                                </div>
                            </div>
                            
                            <!-- BLOC D'ACTIONS CONTEXTUELLES SÉCURISÉES -->
                            <div class="card-actions-footer">
                                <?php 
                                // Règle 1 : Actions de modification, détail et suppression pour statuts 'pending_approval' ou 'approved'
                                if (in_array($expense->status, ['pending_approval', 'approved'])): 
                                ?>
                                    <?= $this->Html->link('<i class="fa fa-eye"></i> ' . __('Détails'), ['action' => 'view', $expense->uuid], ['class' => 'btn-card-action btn-action-view', 'escape' => false]) ?>
                                    
                                    <?= $this->Html->link('<i class="fa fa-pen"></i> ' . __('Modifier'), ['action' => 'edit', $expense->uuid], ['class' => 'btn-card-action btn-action-edit', 'escape' => false]) ?>
                                    
                                    <?= $this->Form->postLink('<i class="fa fa-trash"></i> ' . __('Supprimer'), ['action' => 'delete', $expense->uuid], [
                                        'confirm' => __('Êtes-vous sûr de vouloir supprimer cette demande de dépense de {0} FCFA ?', $this->Number->format($expense->amount)),
                                        'class' => 'btn-card-action btn-action-delete',
                                        'escape' => false
                                    ]) ?>
                                <?php endif; ?>

                                <?php 
                                // Règle 2 : Le bouton exécuter apparaît pour les rôles Manager ou Cashier si le flux est approuvé mais non exécuté
                                if (in_array($userRole, ['manager', 'cashier']) && $expense->status === 'approved'): 
                                ?>
                                    <?= $this->Form->postLink('<i class="fa fa-check-circle"></i> ' . __('Exécuter la dépense'), ['action' => 'execute', $expense->uuid], [
                                        'confirm' => __('Confirmez-vous le décaissement physique de {0} FCFA ? Cette action impactera instantanément le solde de la caisse.', $this->Number->format($expense->amount)),
                                        'class' => 'btn-card-action btn-action-execute',
                                        'escape' => false
                                    ]) ?>
                                <?php endif; ?>
                            </div>
                            
                        </div>
                    <?php endforeach; ?>

                    <!-- Système de Pagination épuré -->
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 4px; font-size: 0.9rem;">
                        <?= $this->Paginator->prev('← ' . __('Précédent'), ['style' => 'color: #605ca8; text-decoration: none; font-weight: 600;']) ?>
                        <span style="color: #57606a; font-size: 0.8rem;"><?= $this->Paginator->counter('{{page}} / {{pages}}') ?></span>
                        <?= $this->Paginator->next(__('Suivant') . ' →', ['style' => 'color: #605ca8; text-decoration: none; font-weight: 600;']) ?>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>