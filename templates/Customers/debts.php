<div class="debts-dashboard" style="padding: 20px; background: #f0f2f5; min-height: 100vh;">
    
    <!-- BARRE DE RECHERCHE SOMBRE (Inspiration Espace Pointeur) -->
    <div style="background: #2c3e50; padding: 20px; border-radius: 8px; margin-bottom: 30px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
        <h2 style="color: #fff; margin: 0; font-weight: 700;">
            <i class="fas fa-hand-holding-usd" style="color: #e67e22;"></i> RECOUVREMENT & DETTES
        </h2>
        <div style="width: 450px; position: relative;">
            <?= $this->Form->create(null, ['type' => 'get', 'style' => 'margin:0']) ?>
            <input type="text" name="search" id="quick-scan" 
                   placeholder="Rechercher un client ou téléphone..." 
                   value="<?= $this->request->getQuery('search') ?>"
                   style="width: 100%; padding: 14px 25px; border-radius: 30px; border: none; font-size: 1rem; box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);">
            <button type="submit" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #7f8c8d;">
                <i class="fas fa-search"></i>
            </button>
            <?= $this->Form->end() ?>
        </div>
    </div>

    <!-- CARTES STATISTIQUES (Bordures de couleurs) -->
    <div class="row" style="margin-bottom: 30px;">
        <div class="column">
            <div class="stat-card" style="border-left: 6px solid #e74c3c;">
                <small>Total Dettes à Recouvrer</small>
                <h1><?= $this->Number->format($stats->total_debt ?? 0, ['after' => ' CFA']) ?></h1>
            </div>
        </div>
        <div class="column">
            <div class="stat-card" style="border-left: 6px solid #3498db;">
                <small>Nombre de Débiteurs</small>
                <h1><?= $stats->count ?? 0 ?></h1>
            </div>
        </div>
        <div class="column">
            <div class="stat-card" style="border-left: 6px solid #f1c40f;">
                <small>Dette Moyenne / Client</small>
                <h1><?= $this->Number->format($stats->avg_debt ?? 0, ['after' => ' CFA']) ?></h1>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- LISTE DES DÉBITEURS (Style File d'attente) -->
        <div class="column column-40">
            <div class="panel-white">
                <h3><i class="fas fa-users"></i> Liste des Débiteurs</h3>
                <div class="scroll-container">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="padding: 12px;">Client</th>
                                <th class="text-right">Reste à payer</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $c): ?>
                                <?php $isActive = (isset($selectedCustomer) && $selectedCustomer->uuid == $c->uuid); ?>
                                <tr class="customer-row <?= $isActive ? 'active-row' : '' ?>" 
                                    onclick="window.location='<?= $this->Url->build(['action' => 'debts', $c->uuid]) ?>'">
                                    <td style="padding: 15px;">
                                        <strong><?= h($c->last_name) ?></strong><br>
                                        <small class="text-muted"><?= h($c->phone) ?></small>
                                    </td>
                                    <td class="text-right" style="font-weight: bold; color: #c0392b;">
                                        <?= $this->Number->format($c->current_debt, ['after' => ' CFA']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ZONE D'ENCAISSEMENT (Style Formulaire Espace Pointeur) -->
        <div class="column column-60">
            <?php if ($selectedCustomer): ?>
                <div class="panel-white shadow-lg">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px;">
                        <div>
                            <h2 style="margin:0; color: #2c3e50;"><?= h($selectedCustomer->last_name . ' ' . $selectedCustomer->first_name) ?></h2>
                            <span style="background: #ebf5fb; color: #2980b9; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;">
                                Tél: <?= h($selectedCustomer->phone) ?>
                            </span>
                        </div>
                        <div class="text-right">
                            <small class="text-muted">Total dû</small>
                            <h2 style="margin:0; color: #e74c3c;"><?= $this->Number->format($selectedCustomer->current_debt ?? 0, ['after' => ' CFA']) ?></h2>
                        </div>
                    </div>

                    <!-- Liste des factures -->
                    <table style="width: 100%; font-size: 0.9rem; margin-bottom: 25px;">
                        <tr style="background: #f8f9fa;">
                            <th style="padding: 10px;">Commande</th>
                            <th>Date</th>
                            <th class="text-right">Montant</th>
                            <th></th>
                        </tr>
                        <?php foreach ($selectedCustomer->orders as $order): ?>
                            <tr>
                                <td style="padding: 8px; font-weight: bold;"><?= h($order->order_number) ?></td>
                                <td><?= $order->created->format('d/m/Y') ?></td>
                                <td class="text-right"><?= $this->Number->format($order->amount_due, ['after' => ' CFA']) ?></td>
                                <td>
                                    <button 
                                        type="button" 
                                        data-id="<?= $order->id ?>" 
                                        data-due="<?= $order->amount_due ?>"
                                        data-amount="<?= $order->amount_due ?>"
                                        data-number="<?= h($order->order_number) ?>"
                                        class="button button-outline btn-open-payment" 
                                    >
                                        <i class="fas fa-cash-register"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php else: ?>
                <div class="panel-white" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; min-height: 400px; color: #bdc3c7;">
                    <i class="fas fa-user-circle fa-5x"></i>
                    <p style="margin-top: 20px; font-size: 1.2rem;">Sélectionnez un client pour voir les détails</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- MODAL D'ENCAISSEMENT -->
<div id="modalPayment" class="modal-overlay">
    <div class="modal-content shadow-lg">
        <div class="modal-header">
            <h3 style="margin:0; color: #fff;"><i class="fas fa-check-circle"></i> Enregistrer un paiement</h3>
            <span class="close-modal" onclick="document.getElementById('modalPayment').style.display='none'">&times;</span>
        </div>
        
        <div class="modal-body">
            <div style="margin-bottom: 5px; padding: 5px; background: #ebf5fb; border-radius: 5px; border-left: 4px solid #3498db;">
                <small class="text-muted">Client :</small>
                <strong style="display:block; font-size: 1.1rem; color: #2c3e50;">
                    <?= h($selectedCustomer->last_name . ' ' . $selectedCustomer->first_name) ?>
                </strong>
                <small class="text-danger">Dette actuelle : <?= $this->Number->format($selectedCustomer->current_debt ?? 0, ['after' => ' CFA']) ?></small>
            </div>

            <?= $this->Form->create(null, ['url' => ['controller' => 'Payments', 'action' => 'quickAdd']]) ?>
            <?= $this->Form->hidden('customer_id', ['value' => $selectedCustomer->id]) ?>
            <!-- AJOUTER CETTE LIGNE : Champ caché pour l'ID de la commande -->
            <?= $this->Form->hidden('order_id', ['id' => 'modal-order-id']) ?>
            <div class="row">
                <div class="column">
                    <small id="selected-order-text" style="color: #2980b9; font-weight: bold; display: block; margin-bottom: 5px;"></small>
                    <label style="font-weight: bold;">Montant Encaissé (CFA)</label>
                    <?= $this->Form->control('amount', [
                        'label' => false, 
                        // 'value' => $order->amount_due, // ID ajouté
                        'id' => 'modal-amount', // ID ajouté
                        'style' => 'font-size: 1.8rem; color: #27ae60; font-weight: bold; height: 60px;',
                        'required' => true
                    ]) ?>
                </div>
            </div>

            <div class="row">
                <div class="column">
                    <label style="font-weight: bold;">Mode de Paiement</label>
                    <?= $this->Form->control('payment_method_id', [
                        'label' => false, 
                        'options' => $paymentMethods, 
                        'id' => 'payment-method-select', // ID pour le JS
                        'style' => 'height: 50px; border: 2px solid #ddd;'
                    ]) ?>
                </div>
            </div>

            <!-- On enveloppe la référence dans un div avec un ID -->
            <div id="reference-container" style="margin-top: 15px; display: none;">
                <label style="font-weight: bold;" id="reference-label">Référence / N° Transaction</label>
                <?= $this->Form->control('reference', [
                    'label' => false, 
                    'id' => 'reference-input',
                    'placeholder' => 'Ex: Mobile Money ID, N° Chèque...',
                    'style' => 'height: 45px;'
                ]) ?>
            </div>
            
            <div style="margin-top: 25px; display: flex; gap: 10px;">
                <button type="button" class="button button-outline" style="flex: 1; height: 55px;" onclick="document.getElementById('modalPayment').style.display='none'">ANNULER</button>
                <button type="submit" class="btn-encaisser" style="flex: 2; margin: 0; height: 55px;">
                    <i class="fas fa-save"></i> CONFIRMER L'ENCAISSEMENT
                </button>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
<style>
    /* Cartes Stats */
    .stat-card {
        background: #fff; padding: 20px; border-radius: 8px; 
        box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: 0.3s;
    }
    .stat-card small { color: #7f8c8d; font-weight: bold; text-transform: uppercase; display: block; margin-bottom: 5px; }
    .stat-card h1 { margin: 0; color: #2c3e50; font-size: 1.8rem; }
    .stat-card:hover { transform: translateY(-5px); }

    /* Panels White */
    .panel-white { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
    .panel-white h3 { color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-top: 0; }
    
    /* Liste Scrollable */
    .scroll-container { max-height: 600px; overflow-y: auto; }
    .customer-row { border-bottom: 1px solid #eee; cursor: pointer; transition: 0.2s; }
    .customer-row:hover { background: #f8f9fa; }
    .active-row { background: #ebf5fb !important; border-left: 4px solid #3498db !important; }

    /* Bouton Encaisser */
    .btn-encaisser {
        width: 100%; background: #27ae60; color: #fff; border: none; padding: 15px;
        border-radius: 5px; font-weight: bold; font-size: 1.1rem; cursor: pointer;
        transition: 0.3s; margin-top: 15px;
    }
    .btn-encaisser:hover { background: #1e8449; box-shadow: 0 4px 12px rgba(39, 174, 96, 0.4); }

    /* Input Focus */
    #quick-scan:focus { outline: 3px solid #e67e22; background: #fff; }

    /* Style de la fenêtre modale */
    .modal-overlay {
        display: none; 
        position: fixed; 
        z-index: 9999; 
        left: 0; top: 0; 
        width: 100%; height: 100%; 
        background-color: rgba(44, 62, 80, 0.8); /* Overlay bleu nuit transparent */
        backdrop-filter: blur(4px);

        /* AJOUTS ICI */
        overflow-y: auto; /* Active le scroll vertical sur l'overlay */
        padding: 20px 0;  /* Donne un peu d'espace en haut et en bas sur mobile */
    }

    .modal-content {
        background-color: #fff;
        margin: 5% auto; 
        width: 500px; 
        border-radius: 12px;
        overflow: hidden;
        animation: slideDown 0.3s ease-out;
        /* AJOUT ICI */
        max-height: calc(100vh - 40px); /* Empêche la modale de dépasser l'écran */
        display: flex;
        flex-direction: column;
    }

    .modal-header {
        background: #27ae60;
        padding: 5px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-body {
        padding: 30px;
        overflow-y: auto;
    }

    .close-modal {
        color: #fff;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    .close-modal:hover { color: #eee; }

    @keyframes slideDown {
        from { transform: translateY(-50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* Ajustement des colonnes dans la modale pour éviter le cumul Milligram */
    .modal-body .row { margin-bottom: 1rem; }
    #reference-container {
        animation: fadeIn 0.4s ease;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('modalPayment');
        const orderIdInput = document.getElementById('modal-order-id');
        const amountInput = document.getElementById('modal-amount');
        const orderText = document.getElementById('selected-order-text');

        // On écoute le clic sur TOUS les boutons qui ont la classe 'btn-open-payment'
        document.querySelectorAll('.btn-open-payment').forEach(button => {
            button.addEventListener('click', function() {
                // 1. Récupération des données depuis les attributs data-
                const orderId = this.getAttribute('data-id');
                const amount = this.getAttribute('data-amount');
                const orderNumber = this.getAttribute('data-number');

                // 2. Injection dans la modale
                orderIdInput.value = orderId;
                amountInput.value = amount;
                orderText.innerText = "Paiement pour la commande : " + orderNumber;

                // 3. Affichage de la modale
                modal.style.display = 'block';
            });
        });
        const methodSelect = document.getElementById('payment-method-select');
        const refContainer = document.getElementById('reference-container');
        const refLabel = document.getElementById('reference-label');
        const refInput = document.getElementById('reference-input');

        function toggleReference() {
            // Récupère le texte de l'option sélectionnée (ex: "Espèces", "Chèque", "Orange Money")
            const selectedText = methodSelect.options[methodSelect.selectedIndex].text.toLowerCase();
            
            // Logique d'affichage
            if (selectedText.includes('espèces') || selectedText.includes('cash')) {
                refContainer.style.display = 'none';
                refInput.value = ''; // Vide le champ si masqué
                refInput.required = false;
            } else {
                refContainer.style.display = 'block';
                refInput.required = true;
                
                // Personnalisation dynamique du label
                if (selectedText.includes('chèque')) {
                    refLabel.innerText = "Numéro du Chèque";
                    refInput.placeholder = "Ex: 0001234...";
                } else if (selectedText.includes('money') || selectedText.includes('transfert')) {
                    refLabel.innerText = "ID de Transaction / Réf.";
                    refInput.placeholder = "Ex: PP230501...";
                } else {
                    refLabel.innerText = "Référence / Détails";
                    refInput.placeholder = "Informations complémentaires...";
                }
            }
        }

        // Écouter les changements
        methodSelect.addEventListener('change', toggleReference);

        // Exécuter une fois au chargement (si la modale est déjà ouverte ou pré-remplie)
        toggleReference();
    });
</script>