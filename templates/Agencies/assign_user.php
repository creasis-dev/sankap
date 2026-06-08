<?php /** @var \App\View\AppView $this */ ?>
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="content">
            <h2>Assigner un personnel à : <?= h($agency->name) ?></h2>

            <?= $this->Form->create(null) ?>
            
            <fieldset>
                <div class="row">
                    <div class="column">
                        <?= $this->Form->control('role_in_agency', [
                            'options' => ['deliver' => __('Vendeur'), 'producer' => __('Boulanger'), 'cashier' => __('Caissier')],
                            'label' => __('Rôle dans cette agence'),
                            'required' => true
                        ]) ?>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="column">
                        <label>Type d'assignation :</label>
                        <input type="radio" name="user_mode" value="existing" checked id="modeExisting"> 
                        <label for="modeExisting" style="display:inline;">Utilisateur existant</label>
                        
                        <input type="radio" name="user_mode" value="new" id="modeNew" style="margin-left:20px;"> 
                        <label for="modeNew" style="display:inline;">Nouveau compte</label>
                    </div>
                </div>

                <div id="sectionExisting" style="margin-top:20px;">
                    <h4>Sélectionner dans la liste</h4>
                    <?= $this->Form->control('user_id', [
                        'options' => $existingUsers, 
                        'empty' => '-- Choisir un utilisateur --',
                        'label' => 'Utilisateurs de la compagnie'
                    ]) ?>
                </div>

                <div id="sectionNew" style="display:none; margin-top:20px; background:#f4f7f6; padding:20px; border-radius:8px;">
                    <h4>Créer un nouveau profil</h4>
                    <div class="row">
                        <div class="column"><?= $this->Form->control('new_user.first_name', ['label' => 'Prénom']) ?></div>
                        <div class="column"><?= $this->Form->control('new_user.last_name', ['label' => 'Nom']) ?></div>
                    </div>
                    <?= $this->Form->control('new_user.username', ['label' => 'Nom d\'utilisateur']) ?>
                    <?= $this->Form->control('new_user.email', ['label' => 'Email']) ?>
                    <div class="row">
                        <div class="column"><?= $this->Form->control('new_user.password', ['type' => 'password', 'label' => 'Mot de passe']) ?></div>
                        <div class="column"><?= $this->Form->control('new_user.confirm_password', ['type' => 'password', 'label' => 'Confirmer']) ?></div>
                    </div>
                </div>
            </fieldset>

            <div style="margin-top:20px;">
                <?= $this->Form->button(__('Valider l\'assignation'), ['class' => 'button']) ?>
                <?= $this->Html->link(__('Annuler'), ['action' => 'view', $agency->uuid], ['class' => 'button button-outline']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[name="user_mode"]').forEach(radio => {
    radio.addEventListener('change', function() {
        if(this.value === 'existing') {
            document.getElementById('sectionExisting').style.display = 'block';
            document.getElementById('sectionNew').style.display = 'none';
            // On vide les champs new_user pour ne pas envoyer de données parasites
        } else {
            document.getElementById('sectionExisting').style.display = 'none';
            document.getElementById('sectionNew').style.display = 'block';
        }
    });
});
</script>