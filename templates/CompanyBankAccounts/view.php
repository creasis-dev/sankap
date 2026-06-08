<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\CompanyBankAccount> $accounts
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="view-profile-container" style="max-width: 600px;">
            <div class="page-header-actions">
                <div class="header-title-block">
                    <nav class="breadcrumb-nav"><?= $this->Html->link('Comptes', ['action' => 'index']) ?> &bull; Fiche</nav>
                    <h1 class="page-main-title"><?= h($account->bank->name) ?></h1>
                </div>
                <div class="header-cta-block">
                    <?= $this->Html->link('<i class="fa-solid fa-pencil"></i> Modifier', ['action' => 'edit', $account->uuid], ['escape' => false, 'class' => 'button button-outline']) ?>
                </div>
            </div>

            <div class="inner-info-card">
                <h3 class="section-micro-title">Informations du compte</h3>
                
                <div class="data-property-row">
                    <span class="prop-label">Position du Solde</span>
                    <p class="prop-value" style="font-size: 1.6rem; color: #605ca8; font-weight: 700;">
                        <?= $this->Number->format($account->balance) ?> <span style="font-size:1rem; font-weight:500; color:#64748b;"><?= h($account->currency_long) ?></span>
                    </p>
                </div>

                <div class="sub-items-stacked-list">
                    <div class="stacked-item-row">
                        <span class="item-title"><span class="prop-label">Intitulé</span></span>
                        <span class="prop-value" style="font-weight: 600;"><?= h($account->account_holder_name) ?></span>
                    </div>
                    <div class="stacked-item-row">
                        <span class="item-title"><span class="prop-label">Numéro Masqué</span></span>
                        <span class="prop-value" style="font-family: monospace; font-size: 1rem; font-weight: bold; color: #0f172a;"><?= h($account->account_number_masked) ?></span>
                    </div>
                    <?php if ($account->branch_code): ?>
                        <div class="stacked-item-row">
                            <span class="item-title"><span class="prop-label">Code Guichet</span></span>
                            <span class="prop-value" style="font-family: monospace;"><?= h($account->branch_code) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="stacked-item-row">
                        <span class="item-title"><span class="prop-label">Rôle</span></span>
                        <span class="prop-value">
                            <?= $account->is_primary ? 'Compte Principal' : 'Compte Secondaire' ?>
                        </span>
                    </div>
                </div>
                
                <div style="margin-top: 20px; text-align: center;">
                    <?= $this->Html->link('Retour à la liste', ['action' => 'index'], ['class' => 'button button-clear', 'style' => 'width: 100%;']) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style type="text/css">
    /* --- AMÉLIORATIONS DU DESIGN COMPACT ET PROFESSIONNEL --- */
    .categories-index-container, .form-page-container, .view-profile-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 10px;
    }

    /* Header Adaptatif */
    .page-header-actions {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 16px;
        margin-bottom: 24px;
        gap: 12px;
    }
    .breadcrumb-nav { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #64748b; margin-bottom: 4px; }
    .breadcrumb-nav a { color: #64748b; text-decoration: none; }
    .page-main-title { font-size: 1.6rem; font-weight: 700; color: #1e293b; margin: 0; line-height: 1.2; }
    .page-subtitle { font-size: 0.9rem; color: #64748b; margin: 4px 0 0 0; }

    /* Customisation Boutons harmonisés avec CakePHP */
    .btn-custom-primary { background-color: #605ca8 !important; border-color: #605ca8 !important; color: #fff !important; }
    .btn-custom-primary:hover { background-color: #494580 !important; border-color: #494580 !important; }

    /* Liste Accordéon Structurée */
    .categories-tree-wrapper { display: flex; flex-direction: column; gap: 10px; }
    .accordion-category-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); transition: box-shadow 0.2s; }
    .accordion-category-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

    .category-row-header { padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; }
    .meta-info-left { display: flex; align-items: center; gap: 14px; }
    .status-indicator-icon { width: 36px; height: 36px; background: #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #605ca8; font-size: 0.95rem; }
    .node-name { display: block; font-weight: 600; color: #0f172a; font-size: 0.95rem; }
    .node-description-hint { display: block; font-size: 0.78rem; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 250px; margin-top: 2px; }

    .meta-info-right { display: flex; align-items: center; gap: 16px; }
    .badge-pill-counter { font-size: 0.75rem; background: #f8fafc; border: 1px solid #e2e8f0; padding: 4px 10px; border-radius: 30px; color: #475569; font-weight: 500; }
    .action-trigger-group { display: flex; gap: 8px; }
    .action-link-icon { padding: 6px; color: #64748b; border-radius: 4px; font-size: 0.9rem; transition: background 0.15s; }
    .action-link-icon:hover { background: #f1f5f9; color: #0f172a; }
    .action-link-icon.text-edit:hover { color: #eab308; }
    .btn-toggle-drawer { background: none; border: none; padding: 6px; cursor: pointer; color: #94a3b8; }
    .animate-arrow { transition: transform 0.2s ease; }
    .animate-arrow.is-active { transform: rotate(180deg); color: #0f172a; }

    /* Tiroir sous-catégories */
    .category-row-drawer { background: #fafafa; border-top: 1px solid #f1f5f9; border-radius: 0 0 8px 8px; }
    .drawer-inner-content { padding: 16px 20px; }
    .subcategories-flex-grid { display: grid; grid-template-columns: 1fr; gap: 8px; }
    .subcategory-item-pill { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center; }
    .sub-pill-left { display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: #334155; }
    .icon-redirect { color: #cbd5e1; font-size: 0.75rem; transform: rotate(90deg); }
    .sub-pill-actions a { color: #94a3b8; font-size: 0.8rem; padding: 4px; }
    .sub-pill-actions a:hover { color: #1e293b; }
    .drawer-empty-text { font-size: 0.8rem; color: #94a3b8; font-style: italic; }

    /* Formulaire épuré */
    .form-card-box { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px; }
    .form-fieldset-clean { border: none; padding: 0; margin: 0; }
    .form-legend-hidden { display: none; }
    .form-row-group { margin-bottom: 18px; }
    .form-input-label { font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 6px; display: block; }
    .custom-text-input, .custom-select-input, .custom-textarea { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; padding: 8px 12px; transition: border-color 0.15s; }
    .custom-text-input:focus, .custom-select-input:focus, .custom-textarea:focus { border-color: #605ca8; outline: none; box-shadow: 0 0 0 1px #605ca8; }
    .input-context-tip { font-size: 0.75rem; color: #94a3b8; display: block; margin-top: 4px; }
    .form-footer-action-bar { display: flex; justify-content: flex-end; gap: 12px; margin-top: 28px; border-top: 1px solid #e2e8f0; padding-top: 16px; }
    .required-mark { color: #ef4444; }

    /* Profil de détail */
    .view-split-layout { display: flex; flex-direction: column; gap: 20px; }
    .inner-info-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; height: 100%; }
    .section-micro-title { font-size: 0.95rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #475569; margin-bottom: 16px; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px; }
    .data-property-row { margin-bottom: 16px; }
    .prop-label { display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; font-weight: 600; }
    .prop-value { display: block; font-size: 0.9rem; color: #1e293b; font-weight: 500; margin-top: 2px; }
    .text-description-block { background: #f8fafc; padding: 12px; border-radius: 6px; border: 1px solid #e2e8f0; font-size: 0.85rem; line-height: 1.5; color: #475569; }
    .inline-split { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

    .section-title-flex { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px; margin-bottom: 16px; }
    .section-title-flex .section-micro-title { border: none; margin: 0; padding: 0; }
    .numeric-indicator-badge { background: #605ca8; color: #fff; font-size: 0.75rem; padding: 2px 8px; border-radius: 10px; font-weight: 600; }
    .sub-items-stacked-list { display: flex; flex-direction: column; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden; }
    .stacked-item-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: #ffffff; border-bottom: 1px solid #e2e8f0; font-size: 0.88rem; }
    .stacked-item-row:last-child { border-bottom: none; }
    .stacked-item-row i { color: #cbd5e1; font-size: 0.75rem; margin-right: 4px; }
    .minimal-edit-btn { color: #94a3b8; font-size: 0.8rem; }
    .minimal-edit-btn:hover { color: #605ca8; }
    .empty-sub-illustration { text-align: center; padding: 32px; color: #94a3b8; }
    .empty-sub-illustration i { font-size: 2rem; margin-bottom: 8px; color: #cbd5e1; }

    /* empty index state */
    .empty-state-card { text-align: center; padding: 48px; background: #fff; border: 1px dashed #cbd5e1; border-radius: 8px; color: #64748b; }
    .empty-state-card i { font-size: 2.5rem; color: #cbd5e1; margin-bottom: 12px; display: block; }

    /* --- RESPONSIVE DESKTOP ADAPTATION (Ecrans > 768px) --- */
    @media (min-width: 768px) {
        .categories-index-container, .form-page-container, .view-profile-container { padding: 24px; max-width: 1200px; }
        .page-header-actions { flex-direction: row; align-items: center; padding-bottom: 20px; }
        .page-main-title { font-size: 2rem; }
        
        .node-description-hint { max-width: 500px; }
        .subcategories-flex-grid { grid-template-columns: 1fr 1fr; gap: 12px; } /* Sous-catégories sur deux colonnes sur Bureau */
        
        .view-split-layout { display: grid; grid-template-columns: 1fr 1.2fr; gap: 24px; items: start; }
    }
</style>