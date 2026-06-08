<?php /** @var \App\View\AppView $this */ ?>

<style>
    .form-container { max-width: 850px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    .card-form { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
    
    .form-section-title { font-size: 0.95rem; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 20px; padding-bottom: 6px; border-bottom: 2px solid #f1f5f9; }
    
    /* Structure Flex/Grid pour alignement pro */
    .form-grid-2 { display: grid; grid-template-columns: 1fr; gap: 15px; }
    @media (min-width: 600px) { .form-grid-2 { grid-template-columns: 1fr 1fr; } }
    
    .input-wrapper { margin-bottom: 18px; }
    .input-wrapper label { font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px; display: block; }
    .input-wrapper input, .input-wrapper select, .input-wrapper textarea { width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; background-color: #fff; }
    .input-wrapper input:focus, .input-wrapper select:focus { border-color: #3b82f6; outline: none; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15); }
    
    .actions-bar { display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px; padding-top: 15px; border-top: 1px solid #e2e8f0; }
</style>

<div class="row">
    <!-- Sidebar de l'application -->
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="form-container">

            <!-- EN-TÊTE -->
            <div style="margin-bottom: 20px;">
                <h2 style="margin:0; font-weight: 700;">🤝 Référencer un Nouveau Fournisseur</h2>
                <span style="color:#64748b; font-size:0.88rem;">Ajouter un tiers extérieur pour les approvisionnements de matières premières</span>
            </div>

            <!-- CARD BLANCHE DU FORMULAIRE -->
            <div class="card-form">
                <?= $this->Form->create($supplier) ?>

                <!-- SECTION 1 : IDENTITÉ DE L'ENTREPRISE -->
                <div class="form-section-title">🏢 Informations Institutionnelles</div>
                
                <div class="form-grid-2">
                    <div class="input-wrapper">
                        <label>Raison Sociale / Nom Officiel *</label>
                        <?= $this->Form->control('name', ['label' => false, 'required' => true, 'placeholder' => 'Ex: SABC, Maison des Épices SARL...']) ?>
                    </div>
                    <div class="input-wrapper">
                        <label>Nom Commercial (Optionnel)</label>
                        <?= $this->Form->control('trade_name', ['label' => false, 'placeholder' => 'Ex: Épices du Noun']) ?>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="input-wrapper">
                        <label>Numéro Unique d'Identification (NUI / Numéro Fiscal)</label>
                        <?= $this->Form->control('nui', ['label' => false, 'placeholder' => 'Ex: M012345678901X']) ?>
                    </div>
                    <div class="input-wrapper">
                        <label>Registre du Commerce (RCCM)</label>
                        <?= $this->Form->control('rccm', ['label' => false, 'placeholder' => 'Ex: RC/YAO/2026/B/1234']) ?>
                    </div>
                </div>


                <!-- SECTION 2 : COORDONNÉES & CONTACT PRINCIPAL -->
                <div class="form-section-title" style="margin-top: 15px;">📞 Interlocuteur & Localisation</div>
                
                <div class="form-grid-2">
                    <div class="input-wrapper">
                        <label>Nom du Contact Principal</label>
                        <?= $this->Form->control('contact_name', ['label' => false, 'placeholder' => 'Ex: M. Jean Dupont']) ?>
                    </div>
                    <div class="input-wrapper">
                        <label>Téléphone Professionnel</label>
                        <?= $this->Form->control('phone', ['label' => false, 'placeholder' => 'Ex: +237 6XX XX XX XX']) ?>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="input-wrapper">
                        <label>Adresse Électronique (Email)</label>
                        <?= $this->Form->control('email', ['label' => false, 'type' => 'email', 'placeholder' => 'Ex: achats@fournisseur.cm']) ?>
                    </div>
                    <div class="input-wrapper">
                        <label>Ville</label>
                        <?= $this->Form->control('city', ['label' => false, 'placeholder' => 'Ex: Douala, Yaoundé, Bafoussam...']) ?>
                    </div>
                </div>

                <div class="input-wrapper">
                    <label>Adresse Physique Complète & Repères</label>
                    <?= $this->Form->control('address', ['label' => false, 'rows' => '2', 'type' => 'textarea', 'placeholder' => 'Ex: Rue 1450, Face Boulangerie du Centre']) ?>
                </div>

                <!-- BARRE D'ACTIONS -->
                <div class="actions-bar">
                    <?= $this->Html->link('Annuler', ['action' => 'index'], ['class' => 'button button-outline', 'style' => 'margin:0;']) ?>
                    <?= $this->Form->button('💾 Enregistrer le Partenaire', ['class' => 'button', 'style' => 'margin:0; background-color: #0f172a; border-color: #0f172a;']) ?>
                </div>

                <?= $this->Form->end() ?>
            </div>

        </div>
    </div>
</div>