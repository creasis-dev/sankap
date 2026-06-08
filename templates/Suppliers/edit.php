<?php /** @var \App\View\AppView $this */ ?>

<style>
    .form-container { max-width: 850px; margin: 0 auto; padding: 10px; font-family: system-ui, sans-serif; }
    .card-form { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
    .form-section-title { font-size: 0.95rem; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 20px; padding-bottom: 6px; border-bottom: 2px solid #f1f5f9; }
    .form-grid-2 { display: grid; grid-template-columns: 1fr; gap: 15px; }
    @media (min-width: 600px) { .form-grid-2 { grid-template-columns: 1fr 1fr; } }
    .input-wrapper { margin-bottom: 18px; }
    .input-wrapper label { font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px; display: block; }
    .input-wrapper input, .input-wrapper select, .input-wrapper textarea { width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; background-color: #fff; }
    .actions-bar { display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px; padding-top: 15px; border-top: 1px solid #e2e8f0; }
</style>

<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>

    <div class="column column-80">
        <div class="form-container">

            <div style="margin-bottom: 20px;">
                <h2 style="margin:0; font-weight: 700;">✏️ Mettre à jour : <?= h($supplier->name) ?></h2>
                <span style="color:#64748b; font-size:0.88rem;">Modification via Token UUID sécurisé</span>
            </div>

            <div class="card-form">
                <?= $this->Form->create($supplier) ?>

                <div class="form-section-title">⚙️ Statut & Contrôle opérationnel</div>
                <div class="form-grid-2">
                    <div class="input-wrapper">
                        <label>État du compte fournisseur *</label>
                        <?= $this->Form->control('status', [
                            'label' => false, 
                            'type' => 'select',
                            'options' => [
                                'active' => 'Actif (Autorisé pour les commandes)',
                                'suspended' => 'Suspendu (Bloqué temporairement)',
                                'inactive' => 'Inactif (Compte fermé)'
                            ],
                            'required' => true
                        ]) ?>
                    </div>
                    <div style="align-self: center; font-size: 0.82rem; color: #64748b; background: #f8fafc; padding: 10px; border-radius: 6px; border: 1px dashed #cbd5e1;">
                        Code UUID de sécurité : <br><code style="font-size:0.75rem; color:#0f172a;"><?= h($supplier->uuid) ?></code>
                    </div>
                </div>

                <div class="form-section-title" style="margin-top: 15px;">🏢 Informations Institutionnelles</div>
                <div class="form-grid-2">
                    <div class="input-wrapper">
                        <label>Raison Sociale *</label>
                        <?= $this->Form->control('name', ['label' => false, 'required' => true]) ?>
                    </div>
                    <div class="input-wrapper">
                        <label>Nom Commercial</label>
                        <?= $this->Form->control('trade_name', ['label' => false]) ?>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="input-wrapper">
                        <label>Numéro Unique d'Identification (NUI)</label>
                        <?= $this->Form->control('nui', ['label' => false]) ?>
                    </div>
                    <div class="input-wrapper">
                        <label>Registre du Commerce (RCCM)</label>
                        <?= $this->Form->control('rccm', ['label' => false]) ?>
                    </div>
                </div>

                <div class="form-section-title" style="margin-top: 15px;">📞 Interlocuteur & Localisation</div>
                <div class="form-grid-2">
                    <div class="input-wrapper">
                        <label>Nom du Contact Principal</label>
                        <?= $this->Form->control('contact_name', ['label' => false]) ?>
                    </div>
                    <div class="input-wrapper">
                        <label>Téléphone Professionnel</label>
                        <?= $this->Form->control('phone', ['label' => false]) ?>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="input-wrapper">
                        <label>Adresse Électronique (Email)</label>
                        <?= $this->Form->control('email', ['label' => false, 'type' => 'email']) ?>
                    </div>
                    <div class="input-wrapper">
                        <label>Ville</label>
                        <?= $this->Form->control('city', ['label' => false]) ?>
                    </div>
                </div>

                <div class="input-wrapper">
                    <label>Adresse Physique Complète</label>
                    <?= $this->Form->control('address', ['label' => false, 'rows' => '2', 'type' => 'textarea']) ?>
                </div>

                <div class="actions-bar">
                    <?= $this->Html->link('Annuler', ['action' => 'index'], ['class' => 'button button-outline', 'style' => 'margin:0;']) ?>
                    <?= $this->Form->button('💾 Enregistrer', ['class' => 'button', 'style' => 'margin:0; background-color: #0f172a; border-color: #0f172a;']) ?>
                </div>

                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>