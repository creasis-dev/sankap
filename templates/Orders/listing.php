<div class="row">
    <?= $this->element('Orders/sidebar') ?>
    <div class="column column-80 main-content">    
        <div class="report-container">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h3 class="mb-0"><i class="fas fa-file-invoice"></i> Listing des commandes par agence</h3>
                </div>
                <div class="card-body">
                    <?= $this->Form->create(null) ?>
                    <div class="row">
                        <div class="column">
                            <?= $this->Form->control('agency_id', [
                                'label' => 'Agence', 
                                'options' => $agencies,
                                'id' => 'agency-select'
                            ]) ?>
                        </div>
                        <div class="column">
                            <?= $this->Form->control('start_date', [
                                                'type' => 'datetime-local',
                                                'label' => 'Depuis le',
                                                'value' => $defaultStart, // Injection de la date -24h
                                                'class' => 'form-input', 
                                                'label' => 'Date début'
                                            ]) ?>
                        </div>
                        <div class="column">
                            <?= $this->Form->control('end_date', [
                                                'type' => 'datetime-local',
                                                'label' => 'Depuis le',
                                                'value' => $defaultEnd, // Injection de la date -24h
                                                'class' => 'form-input', 
                                                'label' => 'Date fin'
                                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="column">
                            <?= $this->Form->control('product_id', [
                                'label' => 'Produit spécifique', 
                                'options' => $products, 
                                'empty' => '-- Tous les produits --'
                            ]) ?>
                        </div>
                        <div class="column">
                            <?= $this->Form->control('customer_id', [
                                'label' => 'Client spécifique', 
                                'options' => $customers, 
                                'empty' => '-- Tous les clients --'
                            ]) ?>
                        </div>
                        <div class="column"><?= $this->Form->control('status', ['label' => 'Statut', 'options' => $statuses, 'empty' => 'Tous']) ?></div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-download"></i> Rechercher et Télécharger le PDF
                        </button>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .report-container { padding: 20px; max-width: 1000px; margin: auto; }
    .card { border-radius: 15px; overflow: hidden; border: none; }
    .btn-success { background-color: #27ae60; border: none; padding: 15px 40px; font-weight: bold; border-radius: 50px; }
</style>