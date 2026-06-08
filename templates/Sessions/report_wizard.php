<div class="row">
    <?= $this->element('Finance/sidebar') ?>

    <div class="column column-80">
        <div class="wizard-container" style="max-width: 950px; margin: 40px auto; font-family: sans-serif; padding: 25px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;">
            
            <h2 style="color: #0f172a; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 25px; font-size: 20px;">
                ⚙️ Assistant de Configuration des Rapports Financiers
            </h2>

            <?= $this->Form->create(null, ['type' => 'post']) ?>
            
            <div style="display: flex; gap: 15px; margin-bottom: 18px;">
                <!-- TYPE DE RAPPORT -->
                <div style="flex: 1;">
                    <label style="font-weight: bold; display:block; margin-bottom: 6px; font-size: 13px;">1. Type de flux :</label>
                    <?= $this->Form->control('report_type', [
                        'type' => 'select',
                        'options' => ['payments' => 'Encaissements (Entrées)', 'expenses' => 'Dépenses (Sorties)'],
                        'id' => 'report-type-selector',
                        'label' => false,
                        'style' => 'width:100%; padding:9px; border-radius:5px; border:1px solid #cbd5e1;'
                    ]) ?>
                </div>

                <!-- SÉLECTEUR AGENCE -->
                <div style="flex: 1;">
                    <label style="font-weight: bold; display:block; margin-bottom: 6px; font-size: 13px;">2. Périmètre (Agence) :</label>
                    <?= $this->Form->control('agency_id', [
                        'type' => 'select',
                        'options' => $agencies,
                        'id' => 'agency-selector',
                        'empty' => $hasFullAccess ? '--- Toutes les agences ---' : false,
                        'label' => false,
                        'style' => 'width:100%; padding:9px; border-radius:5px; border:1px solid #cbd5e1;'
                    ]) ?>
                </div>

                <!-- SÉLECTEUR AGENT DEPENDANT DE L'AGENCE -->
                <div style="flex: 1;">
                    <label style="font-weight: bold; display:block; margin-bottom: 6px; font-size: 13px;">3. Filtrer par Agent / Caissier :</label>
                    <?= $this->Form->control('user_id', [
                        'type' => 'select',
                        'options' => $agents,
                        'id' => 'agent-selector',
                        'empty' => '--- Tous les agents ---',
                        'label' => false,
                        'style' => 'width:100%; padding:9px; border-radius:5px; border:1px solid #cbd5e1;'
                    ]) ?>
                </div>
            </div>

            <!-- PÉRIODE -->
            <div style="display: flex; gap: 15px; margin-bottom: 18px;">
                <div style="flex: 1;">
                    <label style="font-weight: bold; display:block; margin-bottom: 6px; font-size: 13px;">Date de début :</label>
                    <?= $this->Form->control('start_date', ['type' => 'date', 'label' => false, 'style' => 'width:94%; padding:9px; border-radius:5px; border:1px solid #cbd5e1;']) ?>
                </div>
                <div style="flex: 1;">
                    <label style="font-weight: bold; display:block; margin-bottom: 6px; font-size: 13px;">Date de fin :</label>
                    <?= $this->Form->control('end_date', ['type' => 'date', 'label' => false, 'style' => 'width:94%; padding:9px; border-radius:5px; border:1px solid #cbd5e1;']) ?>
                </div>
            </div>

            <!-- OPTIONS ENCAISSEMENTS -->
            <div id="payment-options" style="background: #f0fdf4; padding: 18px; border-radius: 6px; margin-bottom: 18px; border-left: 4px solid #16a34a;">
                <div style="display: flex; gap: 15px;">
                    <div style="flex: 1;">
                        <label style="font-size: 12px; font-weight: bold;">Compte Client :</label>
                        <?= $this->Form->control('customer_id', ['type' => 'select', 'options' => $customers, 'empty' => 'Tous les clients', 'label' => false, 'style' => 'width:100%; padding:8px; margin-top:5px; border:1px solid #cbd5e1; background:#fff;']) ?>
                    </div>
                    <div style="flex: 1;">
                        <label style="font-size: 12px; font-weight: bold;">Mode de règlement :</label>
                        <?= $this->Form->control('payment_method_id', ['type' => 'select', 'options' => $paymentMethods, 'empty' => 'Tous les modes', 'label' => false, 'style' => 'width:100%; padding:8px; margin-top:5px; border:1px solid #cbd5e1; background:#fff;']) ?>
                    </div>
                </div>
            </div>

            <!-- OPTIONS DÉPENSES -->
            <div id="expense-options" style="background: #fef2f2; padding: 18px; border-radius: 6px; margin-bottom: 18px; border-left: 4px solid #dc2626; display: none;">
                <div style="width: 50%;">
                    <label style="font-size: 12px; font-weight: bold;">Catégorie de dépense :</label>
                    <?= $this->Form->control('expense_category_id', ['type' => 'select', 'options' => $expenseCategories, 'empty' => 'Toutes les catégories', 'label' => false, 'style' => 'width:100%; padding:8px; margin-top:5px; border:1px solid #cbd5e1; background:#fff;']) ?>
                </div>
            </div>

            <!-- CONSOLIDATION -->
            <div style="background: #f8fafc; padding: 18px; border-radius: 6px; margin-bottom: 30px; border: 1px dashed #cbd5e1;">
                <label style="font-weight: bold; display:block; margin-bottom: 6px; font-size: 13px;">📊 Grouper les données du PDF par :</label>
                <?= $this->Form->control('group_by', [
                    'type' => 'select',
                    'options' => [
                        'agency' => 'Par Agences géographiques',
                        'date' => 'Par Date (Chronologique)',
                        'agent' => 'Par Agent / Caissier',
                        'client' => 'Par Comptes Clients (Encaissements)',
                        'payment_method' => 'Par Mode de Règlement (Encaissements)',
                        'category' => 'Par Nature de Charge (Dépenses)'
                    ],
                    'label' => false,
                    'style' => 'width:100%; padding:10px; font-weight: bold; color: #2563eb; border: 1px solid #3b82f6; border-radius:5px; background:#fff;'
                ]) ?>
            </div>

            <button type="submit" style="background: #0f172a; color:#fff; border:none; padding:14px; font-weight:bold; font-size:14px; border-radius:5px; width:100%; cursor:pointer;">
                🖨️ Extraire les données & Générer le PDF
            </button>

            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Commutation de l'affichage Encaissements / Dépenses
    const typeSelector = document.getElementById('report-type-selector');
    const paymentBox = document.getElementById('payment-options');
    const expenseBox = document.getElementById('expense-options');

    typeSelector.addEventListener('change', function () {
        if (this.value === 'payments') {
            paymentBox.style.display = 'block';
            expenseBox.style.display = 'none';
        } else {
            paymentBox.style.display = 'none';
            expenseBox.style.display = 'block';
        }
    });

    // 2. LOGIQUE AJAX : Rechargement des Agents en fonction de l'agence choisie
    const agencySelector = document.getElementById('agency-selector');
    const agentSelector = document.getElementById('agent-selector');

    if (agencySelector) {
        agencySelector.addEventListener('change', function () {
            const agencyId = this.value;

            // Appel AJAX vers la même URL en mode GET
            fetch(`?get_agents_by_agency=1&agency_id=${agencyId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                // Vider la liste actuelle des agents
                agentSelector.innerHTML = '<option value="">--- Tous les agents ---</option>';
                
                // Remplir avec les nouveaux agents de l'agence sélectionnée
                data.forEach(agent => {
                    const option = document.createElement('option');
                    option.value = agent.id;
                    option.textContent = agent.name;
                    agentSelector.appendChild(option);
                });
            })
            .catch(error => console.error('Erreur lors de la récupération des agents:', error));
        });
    }
});
</script>