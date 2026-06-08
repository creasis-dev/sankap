<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DeliveryNote $deliveryNote
 * @var \App\Model\Entity\Order $order
 * @var \Cake\Collection\CollectionInterface|string[] $pendingOrders
 */
?>
<div class="row">
    <?= $this->element('Deliveries/sidebar') ?>
    
    <div class="column column-80 main-content">
        <div class="bl-add-container">
            <!-- En-tête de page -->
            <header class="bl-header shadow-sm">
                <div class="header-content">
                    <div class="title-area">
                        <div class="icon-circle">
                            <i class="fas fa-truck-loading"></i>
                        </div>
                        <div>
                            <h1>Nouveau Bordereau de Livraison</h1>
                            <p class="text-muted">Enregistrement des sorties de stock par agence</p>
                        </div>
                    </div>
                    <?= $this->Html->link('<i class="fas fa-list"></i> Voir tous les BL', ['action' => 'index'], ['escape' => false, 'class' => 'btn-outline']) ?>
                </div>
            </header>

            <?= $this->Form->create($deliveryNote, ['id' => 'mainPointingForm']) ?>

            <!-- SECTION 1 : SÉLECTION DE LA COMMANDE -->
            <div class="selection-card shadow-sm">
                <div class="card-body">
                    <label class="form-label"><i class="fas fa-search"></i> Rechercher une commande à livrer</label>
                    <?= $this->Form->control('order_uuid', [
                        'type' => 'select',
                        'options' => $pendingOrders,
                        'empty' => 'Saisissez le N° de commande ou le nom du client...',
                        'label' => false,
                        'id' => 'order-selector',
                        'class' => 'searchable-select',
                        'default' => $order ? $order->uuid : null
                    ]) ?>
                    <div class="selection-info">
                        <small><i class="fas fa-info-circle"></i> Seules les commandes en attente de votre agence sont visibles.</small>
                    </div>
                </div>
            </div>

            <!-- SECTION 2 : ZONE DE POINTAGE DYNAMIQUE -->
            <div id="pointing-area" style="<?= $order ? '' : 'display:none;' ?>">
                
                <div class="pointing-card shadow-sm">
                    <div class="card-header-blue">
                        <span><i class="fas fa-box-open"></i> Articles à charger</span>
                        <span id="loader" style="display:none;"><i class="fas fa-spinner fa-spin"></i> Chargement...</span>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="pointing-table">
                            <thead>
                                <tr>
                                    <th>Désignation Article</th>
                                    <th class="text-center">Qté Commandée</th>
                                    <th class="text-center">Reste à livrer</th>
                                    <th class="text-center" width="180">Quantité chargée</th>
                                </tr>
                            </thead>
                            <tbody id="items-results">
                                <?php if ($order): ?>
                                    <!-- On réutilise l'élément AJAX pour éviter la duplication de code -->
                                    <?= $this->element('../DeliveryNotes/get_order_items', ['order' => $order]) ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- SECTION 3 : INFOS DE LIVRAISON & VALIDATION -->
                <div class="footer-card shadow-sm">
                    <div class="footer-grid">
                        <div class="input-group">
                            <label>Nom du Réceptionnaire / Chauffeur</label>
                            <?= $this->Form->control('received_by', [
                                'label' => false,
                                'placeholder' => 'Ex: M. Diallo (Chauffeur)',
                                'class' => 'form-input',
                                'required' => true
                            ]) ?>
                        </div>
                        <div class="input-group">
                            <label>Date de sortie</label>
                            <?= $this->Form->control('delivery_date', [
                                'label' => false,
                                'type' => 'datetime-local', // Utilisation du type natif pour mobile/browser
                                // On utilise la date de 'created' de la commande si elle existe, sinon la date actuelle
                                'value' => $order ? $order->created->format('Y-m-d\TH:i') : date('Y-m-d\TH:i'),
                                'class' => 'form-input',
                                'required' => true
                            ]) ?>
                        </div>
                    </div>
                    
                    <div class="validation-area">
                        <button type="submit" class="btn-validate">
                            <span class="btn-label"><i class="fas fa-check-double"></i> Valider et Générer le BL</span>
                            <span class="btn-subtext">Le stock sera automatiquement déduit après validation</span>
                        </button>
                    </div>
                </div>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<!-- INCLUSION DES SCRIPTS (SlimSelect & Logique AJAX) -->
<link href="https://cdn.jsdelivr.net/npm/slim-select@latest/dist/slimselect.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/slim-select@latest/dist/slimselect.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Initialisation du Select filtrable
    const select = new SlimSelect({
        select: '#order-selector',
        settings: {
            placeholderText: 'Rechercher une commande...',
            allowDeselect: true
        }
    });

    const selector = document.getElementById('order-selector');
    const area = document.getElementById('pointing-area');
    const tbody = document.getElementById('items-results');
    const loader = document.getElementById('loader');

    // 2. Gestion du changement de commande (AJAX)
    selector.addEventListener('change', function() {
        const uuid = this.value;
        
        if (!uuid) {
            area.style.display = 'none';
            return;
        }

        // Affichage du loader
        loader.style.display = 'inline-block';
        area.style.opacity = '0.6';

        fetch(`<?= $this->Url->build(['action' => 'getOrderItems']) ?>/${uuid}`)
            .then(response => {
                if (!response.ok) throw new Error('Erreur réseau');
                return response.text();
            })
            .then(html => {
                tbody.innerHTML = html;
                area.style.display = 'block';
                area.style.opacity = '1';
                loader.style.display = 'none';
                
                // Animation fluide
                area.classList.add('fade-in');

                // 1. Récupération des données depuis les champs cachés injectés
                const hiddenCustomer = document.getElementById('order-customer-name');
                const hiddenDate = document.getElementById('order-created-date');
                
                // 2. Récupération des champs de destination
                const receivedByInput = document.querySelector('input[name="received_by"]');
                const deliveryDateInput = document.querySelector('input[name="delivery_date"]');

                // 3. Mise à jour automatique du nom du client
                if (hiddenCustomer && receivedByInput) {
                    receivedByInput.value = hiddenCustomer.value;
                }

                if (hiddenDate && deliveryDateInput) {
                    deliveryDateInput.value = hiddenDate.value;
                }
            })
            .catch(err => {
                alert("Erreur lors de la récupération des articles. Veuillez réessayer.");
                loader.style.display = 'none';
                area.style.opacity = '1';
            });
    });
});
</script>

<style>
/* --- Styles spécifiques à l'interface de pointage --- */
.bl-add-container { max-width: 1100px; margin: 20px auto; padding: 0 15px; font-family: 'Inter', sans-serif; }

.bl-header { background: white; padding: 25px; border-radius: 12px; margin-bottom: 25px; border-left: 5px solid #2563eb; }
.header-content { display: flex; justify-content: space-between; align-items: center; }
.title-area { display: flex; align-items: center; gap: 15px; }
.icon-circle { background: #eff6ff; color: #2563eb; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }

.selection-card { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; }
.form-label { display: block; margin-bottom: 10px; font-weight: 600; color: #1e293b; }

.pointing-card { background: white; border-radius: 12px; overflow: hidden; margin-bottom: 20px; }
.card-header-blue { background: #1e293b; color: white; padding: 15px 20px; display: flex; justify-content: space-between; font-weight: 600; }

.pointing-table { width: 100%; border-collapse: collapse; }
.pointing-table th { background: #f8fafc; padding: 12px 20px; text-align: left; font-size: 0.8rem; color: #64748b; text-transform: uppercase; }
.pointing-table td { padding: 15px 20px; border-bottom: 1px solid #f1f5f9; }

.qty-input { width: 100px; padding: 8px; border: 2px solid #cbd5e1; border-radius: 6px; text-align: center; font-weight: bold; transition: 0.3s; }
.qty-input:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }

.footer-card { background: white; padding: 30px; border-radius: 12px; }
.footer-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
.form-input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 5px; }

.btn-validate { width: 100%; background: #059669; color: white; border: none; padding: 20px; border-radius: 12px; cursor: pointer; transition: 0.3s; display: flex; flex-direction: column; align-items: center; }
.btn-validate:hover { background: #047857; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
.btn-subtext { font-size: 0.75rem; opacity: 0.8; margin-top: 5px; font-weight: normal; }

.fade-in { animation: fadeIn 0.4s ease-in; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

.badge-qty { padding: 4px 8px; border-radius: 4px; font-weight: 600; font-size: 0.85rem; }
.badge-qty.orange { background: #fff7ed; color: #c2410c; }
</style>