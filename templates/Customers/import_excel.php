<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="customers form content">
            <?= $this->Form->create(null, ['type' => 'file', 'class' => 'import-form']) ?>
            <div class="dashboard-header" style="display:flex; justify-content:space-between; margin-bottom:20px;">
                <h3><i class="fas fa-user-edit"></i> <?= __('Importation clients') ?></h3>
                <div><?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'button button-outline']) ?></div>
            </div>

            <fieldset style="border:1px solid #eee; padding:20px; border-radius:8px;">
                <legend><?= __('Informations Générales') ?></legend>
                
                        <div class="form-group">
                            <label>Agence de destination</label>
                            <?= $this->Form->control('target_agency_id', [
                                'options' => $agencies,
                                'label' => false,
                                'class' => 'main-input',
                            ]) ?>
                        </div>

                        <div class="form-group">
                            <label>Fichier Excel (.xlsx)</label>
                            <?= $this->Form->control('upload_file', [
                                'type' => 'file',
                                'label' => false,
                                'class' => 'main-input'
                            ]) ?>
                        </div>

                        <div class="info-alert">
                            <i class="fa-solid fa-circle-info"></i>
                            Format : A: Prénom | B: NOM (Obligatoire) | C: Téléphone (Obligatoire) | D: Montant dû | E: Adresse
                        </div>

                        <div style="margin-top: 20px;">
                            <button type="submit" class="btn-save">
                                <i class="fa-solid fa-upload"></i> LANCER L'IMPORTATION
                            </button>
                        </div>
            </fieldset>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
        <div class="app-shell">
            <header class="glass-header">
                <h1>Importation Clients</h1>
            </header>

            <div class="modern-card">
                <div class="card-content">
                        

                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>


<style>
.info-alert {
    background: #eef2ff;
    padding: 15px;
    border-radius: 10px;
    font-size: 0.85rem;
    color: #4361ee;
    margin-top: 15px;
    border: 1px dashed #4361ee;
}
.form-group { margin-bottom: 20px; }
.form-group label { display: block; font-weight: 700; margin-bottom: 8px; font-size: 0.9rem; }
</style>