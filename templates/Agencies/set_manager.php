<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="content">
            <div class="dashboard-header">
                <h2><i class="fas fa-user-shield"></i> Définir le Manager de l'agence</h2>
                <p>Agence : <strong><?= h($agency->name) ?></strong></p>
            </div>

            <?= $this->Form->create(null) ?>
            <div class="selection-box">
                <div class="row">
                    <div class="column">
                        <label class="radio-card">
                            <input type="radio" name="manager_mode" value="existing" checked onclick="toggleManagerMode('existing')">
                            <div class="card-content">
                                <strong>Utilisateur Existant</strong>
                                <p>Promouvoir un employé actuel au rang de manager.</p>
                            </div>
                        </label>
                    </div>
                    <div class="column">
                        <label class="radio-card">
                            <input type="radio" name="manager_mode" value="new" onclick="toggleManagerMode('new')">
                            <div class="card-content">
                                <strong>Nouveau Recrutement</strong>
                                <p>Créer un compte pour un nouveau responsable.</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div id="form-existing" class="mt-20">
                <?= $this->Form->control('manager_id', [
                    'options' => $existingUsers,
                    'empty' => 'Sélectionner le futur manager...',
                    'label' => 'Choisir parmi le personnel de la compagnie'
                ]) ?>
            </div>

            <div id="form-new" style="display:none;" class="mt-20 bg-light p-20">
                <h4>Informations du nouveau Manager</h4>
                <div class="row">
                    <div class="column"><?= $this->Form->control('new_manager.first_name', ['label' => 'Prénom']) ?></div>
                    <div class="column"><?= $this->Form->control('new_manager.last_name', ['label' => 'Nom']) ?></div>
                </div>
                <?= $this->Form->control('new_manager.email', ['label' => 'Email Professionnel']) ?>
                <?= $this->Form->control('new_manager.username', ['label' => 'Nom d\'utilisateur']) ?>
                <div class="row">
                    <div class="column"><?= $this->Form->control('new_manager.password', ['type' => 'password', 'label' => 'Mot de passe']) ?></div>
                    <div class="column"><?= $this->Form->control('new_manager.confirm_password', ['type' => 'password', 'label' => 'Confirmer']) ?></div>
                </div>
            </div>

            <div class="mt-20">
                <?= $this->Form->button(__('Confirmer la nomination'), ['class' => 'button']) ?>
                <?= $this->Html->link(__('Annuler'), ['action' => 'view', $agency->uuid], ['class' => 'button button-outline']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<script>
function toggleManagerMode(mode) {
    document.getElementById('form-existing').style.display = (mode === 'existing') ? 'block' : 'none';
    document.getElementById('form-new').style.display = (mode === 'new') ? 'block' : 'none';
}
</script>

<style>
    .radio-card { cursor: pointer; display: block; border: 2px solid #eee; padding: 15px; border-radius: 8px; transition: 0.3s; }
    .radio-card input { margin-right: 10px; }
    .radio-card:hover { border-color: #3498db; }
    input[type="radio"]:checked + .card-content { color: #3498db; }
    .bg-light { background: #f9f9f9; border-radius: 8px; }
    .mt-20 { margin-top: 20px; }
    .p-20 { padding: 20px; }
</style>