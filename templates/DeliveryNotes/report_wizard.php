<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DeliveryNote $deliveryNote
 * @var string[]|\Cake\Collection\CollectionInterface $orders
 * @var string[]|\Cake\Collection\CollectionInterface $customers
 */

$session = $this->request->getSession();
$role = $session->read('Config.role');
$isOwner = ($role === 'owner');
?>
<div class="row">
    <?= $this->element('Deliveries/sidebar') ?>

    <div class="column column-80">
        <div class="deliveryNotes form content">
            <!-- Header avec dégradé moderne -->
            <div class="card-header bg-dark text-white p-4 mb-4 rounded-top">
                <h3 class="mb-0">📊 Assistant de Rapport Logistique</h3>
                <p class="mb-0 small text-light-50">Générez des analyses précises sur vos flux de livraison.</p>
            </div>
            <?= $this->Form->create(null, ['url' => ['action' => 'generatePdfReport'], 'id' => 'reportForm']) ?>
                <h5 class="text-primary border-bottom pb-2">1. Format du Rapport</h5>
                <!-- TYPE DE RAPPORT -->
                <div class="row">
                    <div class="column">
                        <?= $this->Form->radio('report_type', [
                                    ['value' => 'detailed', 'text' => ' Rapport Détaillé (Ligne par ligne)', 'checked' => true],
                                    ['value' => 'global', 'text' => ' Rapport Global (Synthèse & Totaux)']
                                ], ['label' => ['class' => 'radio-label']]) ?>
                    </div>
                    <div class="column column-50">
                        <?= $this->Form->radio('output_format', [
                                    ['value' => 'pdf', 'text' => ' Télécharger le PDF', 'checked' => true],
                                    ['value' => 'print', 'text' => ' Ouvrir pour Impression Directe']
                                ], ['label' => ['class' => 'radio-label']]) ?>
                    </div>
                </div>
                <!-- Dans ton formulaire, juste après la section 1 (Format du Rapport) -->
                <div id="grouping-section" style="display: none; margin-top: 20px;">
                    <h5 class="text-primary border-bottom pb-2">1b. Options de Groupement</h5>
                    <div class="row">
                        <div class="column">
                            <p class="small text-muted">Sélectionnez la dimension principale de l'analyse :</p>
                            <?= $this->Form->radio('group_by', [
                                ['value' => 'product_id', 'text' => ' Produits (Volume par article)', 'checked' => true],
                                ['value' => 'user_id', 'text' => ' Utilisateurs (Performance Livreur)'],
                                ['value' => 'customer_id', 'text' => ' Clients (Volume par client)'],
                                ['value' => 'delivery_date', 'text' => ' Date (Évolution quotidienne)'],
                            ], ['label' => ['class' => 'radio-label']]) ?>

                            <?php if ($isOwner): // Affiché uniquement si l'utilisateur est le boss ?>
                                <?= $this->Form->radio('group_by', [
                                    ['value' => 'agency_id', 'text' => ' Agence (Comparaison inter-agences)']
                                ], ['label' => ['class' => 'radio-label']]) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <!-- PÉRIODE -->
                <h5 class="text-primary border-bottom pb-2">2. Période d'Analyse</h5>
                <div class="row">
                    <div class="column">
                        <?= $this->Form->control('start_date', ['type' => 'date', 'label' => 'Du', 'value' => date('Y-m-01')]) ?>
                    </div>
                    <div class="column">
                        <?= $this->Form->control('end_date', ['type' => 'date', 'label' => 'Au', 'value' => date('Y-m-d')]) ?>
                    </div>
                </div>
                <!-- FILTRES DYNAMIQUES -->
                <h5 class="text-primary border-bottom pb-2">3. Paramètres de Filtrage</h5>
                <div class="row">
                    <div class="column">
                        <?= $this->Form->control('agency_id', [
                                        'options' => $agencies, 
                                        'id' => 'agency-selector',
                                        'label' => 'Sélectionner une Agence'
                                    ]) ?>
                    </div>
                    <div class="column">
                        <?= $this->Form->control('customer_id', ['options' => $customers, 'empty' => 'Tous les clients']) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="column">
                        <?= $this->Form->control('user_id', [
                                    'options' => $users, 
                                    'empty' => 'Tous les utilisateurs', 
                                    'id' => 'user-selector',
                                    'label' => 'Livreur / Préparateur'
                                ]) ?>
                    </div>
                    <div class="column">
                        <?= $this->Form->control('product_id', [
                                    'options' => $products, 
                                    'empty' => 'Tous les produits',
                                    'id' => 'product-selector'
                                ]) ?>
                    </div>
                </div>
                <div class="row"></div>
                <div class="row"></div>

                <!-- ACTIONS -->
                <div class="text-right mt-4 p-3 border-top">
                    <?= $this->Html->link(__('Annuler'), ['action' => 'deliveryList'], ['class' => 'button button-outline']) ?>
                    <button type="submit" class="button btn-modern">
                        <i class="fas fa-check-circle"></i> Valider et Générer le document
                    </button>
                </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>


<!-- JAVASCRIPT POUR LE FILTRAGE DYNAMIQUE -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const agencySelector = document.getElementById('agency-selector');
    const reportTypeRadios = document.querySelectorAll('input[name="report_type"]');
    const groupingSection = document.getElementById('grouping-section');
    
    if(agencySelector) {
        agencySelector.addEventListener('change', function() {
            const agencyId = this.value;
            
            // Appel AJAX pour récupérer les utilisateurs et produits de l'agence
            fetch(`<?= $this->Url->build(['action' => 'getAgencyData']) ?>/${agencyId}`)
                .then(response => response.json())
                .then(data => {
                    updateSelect('user-selector', data.users, 'Tous les utilisateurs');
                    updateSelect('product-selector', data.products, 'Tous les produits');
                });
        });
    }

    function updateSelect(id, items, emptyText) {
        const select = document.getElementById(id);
        select.innerHTML = `<option value="">${emptyText}</option>`;
        Object.entries(items).forEach(([id, name]) => {
            select.options[select.options.length] = new Option(name, id);
        });
    }

    function toggleGrouping() {
        const selected = document.querySelector('input[name="report_type"]:checked').value;
        groupingSection.style.display = (selected === 'global') ? 'block' : 'none';
    }

    reportTypeRadios.forEach(radio => radio.addEventListener('change', toggleGrouping));
    toggleGrouping(); // État initial
});
</script>


<style>
    .main-content { padding: 20px; }
    .border-rounded { border-radius: 12px; overflow: hidden; border: 1px solid #eee; }
    .radio-label { display: block; margin-bottom: 10px; font-weight: normal; cursor: pointer; }
    .btn-modern { background-color: #606cbe; border-color: #606cbe; padding: 0 30px; }
    .btn-modern:hover { background-color: #4854a1; }
    .text-light-50 { color: rgba(255,255,255,0.7); }
    legend { border:none; margin-bottom: 5px; }
</style>