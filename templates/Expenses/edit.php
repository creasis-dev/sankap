<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Expense $expense
 * @var \Cake\Collection\CollectionInterface|string[] $expenseCategories
 */
?>
<style type="text/css">
    .form-card { background: #fff; border: 1px solid #d8dee4; border-radius: 12px; padding: 20px; margin-top: 10px; }
    .form-group { display: flex; flex-direction: column; margin-bottom: 16px; }
    .form-label { font-size: 0.88rem; font-weight: 600; color: #24292f; margin-bottom: 6px; }
    .input-field { height: 44px; padding: 10px 12px; font-size: 0.95rem; border: 1px solid #8c9ba5; border-radius: 6px; background: #fff; width: 100%; box-sizing: border-box; }
    .textarea-field { padding: 10px 12px; font-size: 0.95rem; border: 1px solid #8c9ba5; border-radius: 6px; background: #fff; width: 100%; box-sizing: border-box; min-height: 100px; font-family: inherit; }
    .btn-submit { background: #605ca8; color: #fff; border: none; height: 44px; font-size: 0.95rem; font-weight: 600; border-radius: 6px; width: 100%; cursor: pointer; margin-top: 8px; }
    .btn-submit:hover { background: #4e4a8a; }
</style>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="mobile-index-container">
            
            <div class="header-block">
                <h1 class="main-title"><i class="fa fa-pen"></i> <?= __('Modifier la dépense') ?></h1>
                <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'btn-back', 'style' => 'background:#f6f8fa;']) ?>
            </div>

            <div class="form-card">
                <?= $this->Form->create($expense) ?>

                <div class="row">
                    <div class="form-vertical-group column">
                        <label class="field-label" for="initiated-at"><?= __('Date de la dépense') ?><span class="req">*</span></label>
                        <?= $this->Form->control('initiated_at', ['label' => false, 'class' => 'mobile-input']) ?>
                    </div>
                    <div class="form-vertical-group column">
                        <label class="field-label" for="category-id"><?= __('Catégorie principale') ?><span class="req">*</span></label>
                        <?= $this->Form->control('category_id', [
                            'options' => $expenseCategories, 'id' => 'category-id', 'empty' => __('Sélectionner une catégorie...'),
                            'class' => 'mobile-input', 'label' => false, 'required' => true
                        ]) ?>
                    </div>
                </div>

                

                <div class="form-group">
                    <label class="form-label"><?= __('Montant (FCFA)') ?></label>
                    <?= $this->Form->control('amount', ['type' => 'number', 'class' => 'input-field', 'label' => false, 'min' => 1]) ?>
                </div>

                <div class="form-group">
                    <label class="form-label"><?= __('Motif / Description explicite') ?></label>
                    <?= $this->Form->control('description', ['type' => 'textarea', 'class' => 'textarea-field', 'label' => false, 'rows' => 4]) ?>
                </div>

                <?= $this->Form->button(__('Enregistrer les modifications'), ['class' => 'btn-submit']) ?>
                
                <?= $this->Form->end() ?>
            </div>

        </div>
    </div>
</div>