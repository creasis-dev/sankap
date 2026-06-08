<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Expense $expense
 * @var \Cake\Collection\CollectionInterface|string[] $categories
 * @var \Cake\Collection\CollectionInterface|string[] $agencies
 * @var \Cake\Collection\CollectionInterface|string[] $companyBankAccounts
 * @var bool $isAgencyUser
 * @var int|null $userAgencyId
 */
?>

<style type="text/css">
    /* --- STYLE DE BASE ET CONFORTE --- */
    body {
        background-color: #f5f7fa;
        color: #36414c;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    .mobile-form-container {
        width: 100%;
        max-width: 680px;
        margin: 0 auto;
        padding: 16px;
        box-sizing: border-box;
    }

    .header-block {
        margin-bottom: 20px;
        padding: 0 4px;
    }
    
    .main-submit-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #161b22;
        margin: 0 0 4px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .main-submit-subtitle {
        font-size: 0.88rem;
        color: #627284;
        margin: 0;
        line-height: 1.4;
    }

    .context-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 50px;
        background: #eef2f6;
        color: #47586b;
        margin-top: 8px;
        border: 1px solid #d0d7de;
    }

    /* Conteneur Formulaire */
    .cake-card {
        background: #ffffff;
        border: 1px solid #d8dee4;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(140, 150, 170, 0.06);
    }

    /* Groupes de champs verticaux */
    .form-vertical-group {
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
    }
    
    .form-vertical-group:last-of-type {
        margin-bottom: 10px;
    }

    .field-label {
        font-size: 0.88rem;
        font-weight: 600;
        color: #24292f;
        margin-bottom: 6px;
    }
    
    .field-label .req {
        color: #cf222e;
        margin-left: 2px;
    }

    /* Inputs optimisés pour mobiles */
    .mobile-input {
        appearance: none;
        -webkit-appearance: none;
        width: 100%;
        height: 46px;
        padding: 10px 14px;
        font-size: 1rem;
        font-family: inherit;
        background-color: #fff;
        border: 1px solid #8c9ba5;
        border-radius: 6px;
        color: #24292f;
        box-sizing: border-box;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    
    .mobile-input:focus {
        border-color: #605ca8;
        outline: none;
        box-shadow: 0 0 0 3px rgba(96, 92, 168, 0.15);
    }

    textarea.mobile-input {
        height: auto;
        min-height: 90px;
        resize: vertical;
    }

    /* Wrapper spécifique au montant financier */
    .currency-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    
    .currency-wrapper .mobile-input {
        padding-right: 70px;
        font-weight: 700;
        color: #605ca8;
        text-align: right;
    }
    
    .currency-tag {
        position: absolute;
        right: 14px;
        font-size: 0.85rem;
        font-weight: 700;
        color: #57606a;
        pointer-events: none;
    }

    .info-note-box {
        background-color: #f6f8fa;
        border: 1px solid #d0d7de;
        border-radius: 6px;
        padding: 12px 14px;
        margin-bottom: 20px;
    }
    
    .info-note-box p {
        margin: 0;
        font-size: 0.82rem;
        color: #57606a;
        line-height: 1.4;
    }

    .mobile-switch-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px;
        background: #fff8f8;
        border: 1px dashed #cf222e;
        border-radius: 6px;
    }
    
    .switch-label-block {
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding-right: 8px;
    }

    /* Actions et Boutons */
    .actions-vertical-bar {
        margin-top: 24px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .btn-block-submit {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 48px;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 6px;
        border: 1px solid transparent;
        cursor: pointer;
        text-decoration: none;
        box-sizing: border-box;
    }
    
    .btn-cake-primary {
        background-color: #605ca8;
        color: #ffffff;
    }
    
    .btn-cake-primary:active {
        background-color: #494580;
    }
    
    .btn-cake-cancel {
        background-color: #fff;
        border-color: #d0d7de;
        color: #57606a;
    }
    
    .btn-cake-cancel:active {
        background-color: #f6f8fa;
    }

    @media (min-width: 576px) {
        .actions-vertical-bar {
            flex-direction: row-reverse;
            justify-content: flex-start;
        }
        .btn-block-submit {
            width: auto;
            padding: 0 28px;
        }
    }
</style>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    
    <div class="column column-80">
        <div class="mobile-form-container">
            
            <!-- EN-TÊTE DE LA PAGE -->
            <div class="header-block">
                <h1 class="main-submit-title">
                    <i class="fa fa-wallet" style="color: #605ca8;"></i> <?= __('Initier une Dépense') ?>
                </h1>
                <p class="main-submit-subtitle">
                    <?php if ($isAgencyUser): ?>
                        <?= __('Guichet : Enregistrement d\'un retrait d\'espèces sur la caisse locale.') ?>
                    <?php else: ?>
                        <?= __('Direction : Saisie d\'un flux global de l\'entreprise.') ?>
                    <?php endif; ?>
                </p>
                <span class="context-pill">
                    <i class="fa <?= $isAgencyUser ? 'fa-cash-register' : 'fa-building-columns' ?>"></i>
                    <?= $isAgencyUser ? __('Scénarios 1 & 2 : Mode Agence') : __('Scénarios 3 & 4 : Mode Siège') ?>
                </span>
            </div>

            <!-- CARTE DU FORMULAIRE -->
            <div class="cake-card">
                <?= $this->Form->create($expense, ['id' => 'expense-form']) ?>

                <!-- CONFIGURATEUR DE FLUX SPECIFIQUE -->
                <?php if ($isAgencyUser): ?>
                    <div class="info-note-box">
                        <p>
                            <i class="fa fa-info-circle" style="color: #605ca8; margin-right: 4px;"></i>
                            <?= __('Cette opération sera comptabilisée comme un flux ') ?> <strong>INTERNAL (CASH)</strong> <?= __('débité de votre caisse de rattachement.') ?>
                        </p>
                    </div>
                <?php else: ?>
                    <div class="form-vertical-group">
                        <label class="field-label" for="type"><?= __('Type de flux') ?><span class="req">*</span></label>
                        <?= $this->Form->control('type', [
                            'type' => 'select',
                            'options' => ['external' => __('Externe (Siège / Banques)'), 'internal' => __('Interne (Flux Agences)')],
                            'class' => 'mobile-input', 'label' => false
                        ]) ?>
                    </div>

                    <div class="form-vertical-group">
                        <label class="field-label" for="payment-mode"><?= __('Mode de règlement') ?><span class="req">*</span></label>
                        <?= $this->Form->control('payment_mode', [
                            'type' => 'select',
                            'id' => 'payment-mode',
                            'options' => ['BANK' => __('BANK (Virement / Chèque)'), 'CASH' => __('CASH (Caisse Agence)')],
                            'class' => 'mobile-input', 'label' => false
                        ]) ?>
                    </div>

                    <div class="form-vertical-group" id="bloc-bank">
                        <label class="field-label" for="company-bank-account-id"><?= __('Compte bancaire émetteur') ?><span class="req">*</span></label>
                        <?= $this->Form->control('company_bank_account_id', [
                            'options' => $companyBankAccounts, 'empty' => __('Choisir le compte d\'imputation...'),
                            'class' => 'mobile-input', 'id' => 'company-bank-account-id', 'label' => false
                        ]) ?>
                    </div>

                    <div class="form-vertical-group" id="bloc-agency" style="display: none;">
                        <label class="field-label" for="agency-id"><?= __('Agence émettrice (Débit CASH)') ?><span class="req">*</span></label>
                        <?= $this->Form->control('agency_id', [
                            'options' => $agencies, 'empty' => __('Sélectionner l\'agence source...'),
                            'class' => 'mobile-input', 'id' => 'agency-id', 'label' => false
                        ]) ?>
                    </div>

                    <div class="form-vertical-group">
                        <label class="field-label" for="planned-for"><?= __('Date d\'exécution prévue') ?></label>
                        <?= $this->Form->control('planned_for', [
                            'type' => 'datetime-local', 'class' => 'mobile-input', 'label' => false, 'empty' => true
                        ]) ?>
                    </div>

                    <div class="form-vertical-group">
                        <div class="mobile-switch-container">
                            <div class="switch-label-block">
                                <span style="font-size: 0.88rem; font-weight: 600; color: #cf222e;"><i class="fa fa-triangle-exclamation"></i> <?= __('Dépense prioritaire') ?></span>
                                <span style="font-size: 0.75rem; color: #57606a;"><?= __('Suspendre les autres demandes si le solde est bas.') ?></span>
                            </div>
                            <div>
                                <?= $this->Form->checkbox('is_priority', ['id' => 'is-priority', 'style' => 'transform: scale(1.3); margin-right: 6px;']) ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- TRONC COMMUN COMPTABLE -->
                <div class="row">
                    <div class="form-vertical-group column">
                        <label class="field-label" for="initiated-at"><?= __('Date de la dépense') ?><span class="req">*</span></label>
                        <?= $this->Form->control('initiated_at', ['label' => false, 'class' => 'mobile-input', 'required' => true]) ?>
                    </div>
                    
                    <div class="form-vertical-group column">
                        <label class="field-label" for="category-id"><?= __('Catégorie principale') ?><span class="req">*</span></label>
                        <?= $this->Form->control('category_id', [
                            'options' => $categories, 'id' => 'category-id', 'empty' => __('Sélectionner une catégorie...'),
                            'class' => 'mobile-input', 'label' => false, 'required' => true
                        ]) ?>
                    </div>
                </div>

                <div class="form-vertical-group">
                    <label class="field-label" for="subcategory-id"><?= __('Sous-catégorie comptable') ?></label>
                    <?= $this->Form->control('subcategory_id', [
                        'options' => [], 'id' => 'subcategory-id', 'empty' => __('En attente de la catégorie...'),
                        'class' => 'mobile-input', 'label' => false
                    ]) ?>
                </div>

                <div class="form-vertical-group">
                    <label class="field-label" for="amount"><?= __('Montant de la dépense') ?><span class="req">*</span></label>
                    <div class="currency-wrapper">
                        <?= $this->Form->number('amount', [
                            'class' => 'mobile-input', 'placeholder' => '0.00', 'step' => '0.01', 
                            'required' => true, 'id' => 'amount', 'label' => false
                        ]) ?>
                        <span class="currency-tag">F CFA</span>
                    </div>
                </div>

                <div class="row">
                    <div class="form-vertical-group column">
                        <label class="field-label" for="beneficiary"><?= __('Bénéficiaire') ?><span class="req">*</span></label>
                        <?= $this->Form->control('beneficiary', [
                            'class' => 'mobile-input', 
                            'required' => true, 'id' => 'beneficiary', 'label' => false
                        ]) ?>
                    </div>

                    <div class="form-vertical-group column">
                        <label class="field-label" for="id-number"><?= __('N° de Pièce justificative') ?><span class="req">*</span></label>
                        <?= $this->Form->control('id_number', [
                            'class' => 'mobile-input',
                            'required' => true, 'id' => 'id-number', 'label' => false
                        ]) ?>
                    </div>
                </div>

                <div class="form-vertical-group">
                    <label class="field-label" for="description"><?= __('Motif précis du décaissement') ?><span class="req">*</span></label>
                    <?= $this->Form->control('description', [
                        'type' => 'textarea', 'class' => 'mobile-input', 'rows' => 3,
                        'placeholder' => __('Expliquez clairement à quoi serviront ces fonds...'), 'label' => false, 'required' => true
                    ]) ?>
                </div>

                <!-- ZONE BOUTONS MOBILES -->
                <div class="actions-vertical-bar">
                    <?= $this->Form->button(__('Soumettre la demande'), ['class' => 'btn-block-submit btn-cake-primary']) ?>
                    <?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'btn-block-submit btn-cake-cancel']) ?>
                </div>

                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. GESTION DES FLUX BANQUE / AGENCE (UNIQUEMENT SIÈGE)
    const paymentMode = document.getElementById('payment-mode');
    if (paymentMode) {
        const blocAgency = document.getElementById('bloc-agency');
        const blocBank = document.getElementById('bloc-bank');
        const agencyInput = document.getElementById('agency-id');
        const bankInput = document.getElementById('company-bank-account-id');

        function toggleFields() {
            if (paymentMode.value === 'CASH') {
                blocAgency.style.display = 'flex';
                blocBank.style.display = 'none';
                agencyInput.setAttribute('required', 'required');
                bankInput.removeAttribute('required');
                bankInput.value = '';
            } else {
                blocAgency.style.display = 'none';
                blocBank.style.display = 'flex';
                bankInput.setAttribute('required', 'required');
                agencyInput.removeAttribute('required');
                agencyInput.value = '';
            }
        }

        paymentMode.addEventListener('change', toggleFields);
        toggleFields();
    }

    // 2. LOGIQUE DYNAMIQUE DES SOUS-CATÉGORIES VIA API
    const categorySelect = document.getElementById('category-id');
    const subcategorySelect = document.getElementById('subcategory-id');

    if (categorySelect && subcategorySelect) {
        categorySelect.addEventListener('change', function() {
            const categoryId = this.value;
            
            // Réinitialisation immédiate pendant le chargement
            subcategorySelect.innerHTML = '<option value=""><?= __('Chargement...') ?></option>';
            
            if (!categoryId) {
                subcategorySelect.innerHTML = '<option value=""><?= __('En attente de la catégorie...') ?></option>';
                return;
            }

            // Appel AJAX vers votre endpoint CakePHP
            fetch(`<?= $this->Url->build(['action' => 'getSubcategories']) ?>/${categoryId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' // Indique à CakePHP qu'il s'agit d'une requête AJAX
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur réseau / serveur');
                }
                return response.json();
            })
            .then(data => {
                // Vider à nouveau pour injecter les vraies options
                subcategorySelect.innerHTML = '';

                // Convertir en tableau d'entrées [id, name]
                const entries = Object.entries(data);

                if (entries.length === 0) {
                    // Cas où la catégorie n'a pas de sous-catégories en BDD
                    subcategorySelect.innerHTML = '<option value=""><?= __('Aucune sous-catégorie disponible') ?></option>';
                } else {
                    // Option par défaut si des sous-catégories existent
                    /*const defaultOption = document.createElement('option');
                    defaultOption.value = '';
                    defaultOption.textContent = '<?= __('Choisir une sous-catégorie...') ?>';
                    subcategorySelect.appendChild(defaultOption);*/

                    // Injection des sous-catégories trouvées
                    entries.forEach(([id, name]) => {
                        const option = document.createElement('option');
                        option.value = id;
                        option.textContent = name;
                        subcategorySelect.appendChild(option);
                    });
                }
            })
            .catch(error => {
                console.error('Erreur getSubcategories:', error);
                subcategorySelect.innerHTML = '<option value=""><?= __('Erreur lors du chargement des données') ?></option>';
            });
        });
    }
});
</script>