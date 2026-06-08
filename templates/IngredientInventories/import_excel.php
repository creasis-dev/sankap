<?php /** @var \App\View\AppView $this */ ?>
<style>
    .import-container { max-width: 600px; margin: 0 auto; padding: 15px; font-family: system-ui, sans-serif; }
    .import-header { margin-bottom: 20px; }
    
    /* Blocs d'action */
    .step-card { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); margin-bottom: 20px; }
    .step-card h3 { margin-top: 0; font-size: 1.1rem; color: #333; display: flex; align-items: center; gap: 8px; }
    
    .btn-download { display: inline-flex; align-items: center; justify-content: center; gap: 8px; background-color: #2196f3; color: white !important; padding: 12px 16px; border-radius: 6px; text-decoration: none; font-weight: bold; width: 100%; text-align: center; box-sizing: border-box; }
    .btn-download:active { background-color: #0b7dda; }

    /* Zone d'upload stylisée */
    .file-dropzone { border: 2px dashed #ccc; padding: 20px; text-align: center; border-radius: 6px; background: #fcfcfc; cursor: pointer; position: relative; margin-bottom: 15px; }
    .file-dropzone:active, .file-dropzone:focus-within { border-color: #4caf50; background: #f8fff8; }
    .file-input-hidden { position: absolute; left: 0; top: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }

    .btn-import { width: 100%; padding: 14px; font-size: 1.1rem; font-weight: bold; border-radius: 8px; background-color: #4caf50; border-color: #4caf50; }
</style>
<div class="row">
    <?= $this->element('Ingredients/sidebar') ?>
    
    <div class="column column-80">
        <div class="import-container">
            <div class="import-header">
                <h2>📥 Initialisation des Stocks</h2>
                <?= $this->Html->link('⬅️ Annuler', ['controller' => 'Ingredients', 'action' => 'dashboard'], ['class' => 'button button-outline button-small']) ?>
            </div>

            <div class="step-card">
                <h3>1. Télécharger le gabarit d'agence</h3>
                <p style="font-size: 0.9rem; color: #666; margin-bottom: 15px;">
                    Récupérez la liste officielle de vos ingrédients au format CSV. Ouvrez-la dans Excel ou Google Sheets, renseignez la colonne <strong>QUANTITE_REELLE</strong> pour chaque produit, puis sauvegardez.
                </p>
                <?= $this->Html->link('⬇️ Télécharger le modèle (.csv)', ['action' => 'downloadTemplate'], ['class' => 'btn-download']) ?>
            </div>

            <div class="step-card">
                <h3>2. Téléverser le fichier rempli</h3>
                
                <?= $this->Form->create(null, ['type' => 'file']) ?>
                
                <div class="file-dropzone" id="dropzone">
                    <span style="font-size: 2rem;">📄</span>
                    <p style="margin: 5px 0; font-weight: bold; font-size: 0.95rem;" id="file-label">Cliquez ici pour choisir le fichier</p>
                    <span style="font-size: 0.8rem; color: #888;">Prend en charge les formats .csv, .xlsx, .xls</span>
                    
                    <?= $this->Form->control('excel_file', [
                        'type' => 'file',
                        'label' => false,
                        'required' => true,
                        'class' => 'file-input-hidden',
                        'id' => 'excel-file-input',
                        'accept' => '.csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel'
                    ]) ?>
                </div>

                <?= $this->Form->button(__('🚀 Lancer l\'importation'), ['class' => 'button btn-import']) ?>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('excel-file-input').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : "Cliquez ici pour choisir le fichier";
        document.getElementById('file-label').textContent = fileName;
        document.getElementById('dropzone').style.borderColor = "#4caf50";
    });
</script>