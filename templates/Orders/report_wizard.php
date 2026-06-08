<div class="row">
    <?= $this->element('Deliveries/sidebar') ?>
    <div class="column column-80 main-content">
        <div class="form content">
            <h2><i class="fas fa-chart-pie"></i> Assistant de Rapports Avancé</h2>
            <?= $this->Form->create(null, ['class' => 'wizard-form']) ?>
            <div class="row">
                <div class="column">
                    <?= $this->Form->control('report_type', [
                            'label' => '1. Choisir le type de rapport',
                            'id' => 'report-selector',
                            'empty' => 'Sélectionnez...',
                            'options' => [
                                'status' => 'État des Commandes',
                                'performance' => 'Performance par Agence',
                                'rotation' => 'Rotation des Produits',
                                'client' => 'Rapport Client / Portefeuille',
                                'audit' => 'Audit & Traçabilité'
                            ],
                            'required' => true
                        ]) ?>

                    <!-- SECTION 3 : OPTIONS DYNAMIQUES -->
                    <div id="dynamic-options" class="options-box">
                        
                        <!-- Specifique : État des Commandes -->
                        <div class="report-option" id="opt-status" style="display:none;">
                            <label><strong>Filtrer par Livreur :</strong></label>
                            <?= $this->Form->control('delivered_by', [
                                'label' => false, 
                                'options' => $drivers, 
                                'empty' => 'Tous les livreurs',
                                'help' => 'Concerne uniquement les commandes livrées (Statut 4)'
                            ]) ?>
                            <div class="radio-group">
                                <?= $this->Form->radio('sub_status', [
                                    'pending' => 'En attente',
                                    'partial' => 'Partielles',
                                    'completed' => 'Soldées'
                                ]) ?>
                            </div>
                        </div>

                        <!-- Specifique : Audit -->
                        <div class="report-option" id="opt-audit" style="display:none;">
                            <div class="row">
                                <div class="column">
                                    <?= $this->Form->control('user_id', ['label' => 'Créé par (Utilisateur)', 'options' => $users, 'empty' => 'Tous']) ?>
                                </div>
                                <div class="column" style="padding-top: 30px;">
                                    <?= $this->Form->checkbox('show_cancelled') ?> <label>Afficher uniquement les annulations</label>
                                </div>
                            </div>
                        </div>

                        <!-- Placeholder -->
                        <div id="placeholder-msg" class="text-center text-muted">
                            <p><i class="fas fa-info-circle"></i> Sélectionnez un type de rapport pour affiner les filtres.</p>
                        </div>
                    </div>
                </div>
                <div class="column">
                    <label><?= __('2. Période (Date de commande)') ?></label>
                    <div class="row">
                        <div class="column">
                            <?= $this->Form->control('start_date', ['type' => 'date', 'label' => false, 'placeholder' => 'Du']) ?>
                        </div>
                        <div class="column">
                            <?= $this->Form->control('end_date', ['type' => 'date', 'label' => false, 'placeholder' => 'Au']) ?>
                        </div>
                    </div>
                    <!-- SECTION 2 : FILTRES TRANSVERSAUX (Agence, Client, Produit) -->
                    <div class="row">
                        <div class="column">
                            <?= $this->Form->control('agency_id', ['label' => 'Agence', 'options' => $agencies, 'empty' => 'Toutes les agences']) ?>
                        </div>
                        <div class="column">
                            <?= $this->Form->control('customer_id', ['label' => 'Client', 'options' => $customers, 'empty' => 'Tous les clients']) ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="column">
                            <?= $this->Form->control('product_id', ['label' => 'Produit spécifique', 'options' => $products, 'empty' => 'Tous les produits']) ?>
                        </div>
                    </div>
                </div>
            </div>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
        <div class="report-wizard-container">
            

            
            <div class="wizard-card shadow">
                <!-- SECTION 1 : TYPE ET DATES -->
                <div class="row">
                    <div class="column">
                    </div>
                </div>

                <hr>

                

                <div class="text-right">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-file-pdf"></i> Générer le PDF
                    </button>
                </div>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selector = document.getElementById('report-selector');
    const placeholder = document.getElementById('placeholder-msg');
    
    selector.addEventListener('change', function() {
        document.querySelectorAll('.report-option').forEach(el => el.style.display = 'none');
        placeholder.style.display = 'block';

        const target = document.getElementById('opt-' + this.value);
        if (target) {
            target.style.display = 'block';
            placeholder.style.display = 'none';
        }
    });
});
</script>

<style>
    .wizard-card { background: #fdfdfd; border-radius: 12px; padding: 25px; border: 1px solid #e0e0e0; }
    .options-box { background: #f1f4f9; padding: 20px; border-radius: 8px; margin: 20px 0; min-height: 100px; }
    .radio-group { margin-top: 15px; display: flex; gap: 20px; }
    .btn-primary { background: #2c3e50; color: white; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
    .btn-primary:hover { background: #34495e; }
    hr { border: 0; border-top: 1px solid #eee; margin: 20px 0; }
</style>