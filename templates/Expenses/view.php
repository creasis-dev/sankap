<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Expense $expense
 */
?>
<style type="text/css">
    .view-card { background: #fff; border: 1px solid #d8dee4; border-radius: 12px; padding: 20px; margin-top: 10px; }
    .data-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f0f3f6; font-size: 0.95rem; }
    .data-row:last-child { border-bottom: none; }
    .data-label { font-weight: 600; color: #57606a; }
    .data-value { color: #24292f; text-align: right; }
    .amount-large { font-size: 1.5rem; font-weight: 800; color: #605ca8; }
    .description-block { background: #f6f8fa; padding: 12px; border-radius: 6px; margin-top: 8px; font-size: 0.9rem; color: #24292f; line-height: 1.5; }
    .btn-back { background: #fff; border: 1px solid #d0d7de; color: #24292f; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 0.88rem; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }
</style>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="mobile-index-container">
            
            <div class="header-block">
                <h1 class="main-title"><i class="fa fa-info-circle"></i> <?= __('Détails du flux') ?></h1>
                <?= $this->Html->link('<i class="fa fa-arrow-left"></i> ' . __('Retour'), ['action' => 'index'], ['class' => 'btn-back', 'escape' => false]) ?>
            </div>

            <div class="view-card">
                <div style="text-align: center; padding-bottom: 16px; border-bottom: 2px dashed #f0f3f6;">
                    <div class="amount-large"><?= $this->Number->format($expense->amount) ?> <span style="font-size: 1rem;">FCFA</span></div>
                    <span class="status-pill status-<?= $expense->status ?>" style="display: inline-block; margin-top: 6px;">
                        <?= h(str_replace('_', ' ', $expense->status)) ?>
                    </span>
                </div>

                <div class="data-row">
                    <span class="data-label"><?= __('Catégorie') ?></span>
                    <span class="data-value" style="font-weight: 600;"><?= h($expense->expense_category->name ?? __('Non classé')) ?></span>
                </div>
                <div class="data-row">
                    <span class="data-label"><?= __('Initié par') ?></span>
                    <span class="data-value"><?= h($expense->user->username ?? __('Inconnu')) ?></span>
                </div>
                <div class="data-row">
                    <span class="data-label"><?= __('Structure / Agence') ?></span>
                    <span class="data-value"><?= $expense->agency ? h($expense->agency->name) : '<strong>' . __('SIÈGE') . '</strong>' ?></span>
                </div>
                <div class="data-row">
                    <span class="data-label"><?= __('Date de création') ?></span>
                    <span class="data-value"><?= $expense->created_at ? $expense->created_at->format('d/m/Y à H:i') : '' ?></span>
                </div>
                <div class="data-row">
                    <span class="data-label"><?= __('Dernière mise à jour') ?></span>
                    <span class="data-value"><?= $expense->modified_at ? $expense->modified_at->format('d/m/Y à H:i') : __('Jamais modifié') ?></span>
                </div>

                <div style="margin-top: 16px;">
                    <span class="data-label" style="display: block; margin-bottom: 4px;"><?= __('Motif de la dépense') ?></span>
                    <div class="description-block">
                        <?= !empty($expense->description) ? nl2br(h($expense->description)) : '<em>' . __('Aucune description fournie.') . '</em>' ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
    </div>
</div>