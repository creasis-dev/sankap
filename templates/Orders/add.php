<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="orders form content" style="background: #f9f9f9; padding: 20px; border-radius: 10px;">
            
            <?= $this->Form->create($order, ['id' => 'order-form']) ?>
            
            <div class="dashboard-header" style="margin-bottom: 25px; border-bottom: 3px solid #2c3e50; padding-bottom: 10px;">
                <h2 class="m-0"><i class="fas fa-cash-register"></i> <?= __('Super-Saisie Administration') ?></h2>
            </div>

            <div class="row">
                <div class="column column-25">
                    <?= $this->Form->control('agency_id', [
                        'label' => '1. Agence de vente', 
                        'options' => $agencies, 
                        'empty' => '-- Choisir Agence --',
                        'id' => 'agency-selector',
                        'required' => true
                    ]) ?>
                </div>
                <div class="column column-25">
                    <?= $this->Form->control('production_shift_id', [
                        'label' => '2. Production Shift', 
                        'options' => [], 
                        'empty' => '-- Agence requise --',
                        'id' => 'shift-selector',
                        'required' => true
                    ]) ?>
                </div>
                <div class="column column-50">
                    <label>3. Client (Recherche globale entreprise)</label>
                    <?= $this->Form->control('customer_id', [
                        'label' => false, 
                        'options' => $customers, 
                        'empty' => 'Sélectionnez un client...',
                        'id' => 'customer-search',
                        'style' => 'width:100%'
                    ]) ?>
                </div>
            </div>

            <div class="card shadow-sm" style="background:#fff; margin-top:20px; border-radius:8px; border:1px solid #ddd;">
                <table class="table-clean" style="width:100%; border-collapse: collapse;">
                    <thead style="background:#2c3e50; color:#fff;">
                        <tr>
                            <th style="padding:10px;" width="30%">Produit</th>
                            <th width="12%">Prix Unitaire</th>
                            <th width="10%">Qté</th>
                            <th width="12%">Ristourne (U)</th>
                            <th width="15%">Total Rist.</th>
                            <th width="15%">Sous-total Net</th>
                            <th width="6%"></th>
                        </tr>
                    </thead>
                    <tbody id="items-container">
                        </tbody>
                </table>
                <div style="padding:15px; background:#f1f1f1;">
                    <button type="button" class="button button-outline" id="add-item-btn">
                        <i class="fas fa-plus-circle"></i> Ajouter un article
                    </button>
                </div>
            </div>

            <div class="row" style="margin-top:30px; background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #ddd;">
                <div class="column column-40">
                    <div style="color: #e74c3c; font-weight: bold;">
                        <input type="hidden" name="total_discount_value" id="total-discount-global-c" value="0">
                        Ristourne Totale : <span id="total-discount-global">0</span> F
                    </div>
                </div>
                <div class="column column-60 text-right">
                    <input type="hidden" name="total_amount" id="grand-total-c" value="0">
                    <h2 style="margin:0; color: #2c3e50;">NET À PAYER : <span id="grand-total">0</span> FCFA</h2>
                    <div style="margin-top:15px;">
                        <?= $this->Form->button(__('Valider la vente et générer facture'), ['class' => 'button', 'style' => 'background:#27ae60; border:none; padding:10px 30px; font-size:1.1rem; cursor:pointer;']) ?>
                    </div>
                </div>
            </div>
            
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const agencySelector = document.getElementById('agency-selector');
    const shiftSelector = document.getElementById('shift-selector');
    const itemsContainer = document.getElementById('items-container');
    const addBtn = document.getElementById('add-item-btn');
    
    let currentAgencyProducts = []; 

    // --- 1. INITIALISATION SELECT2 ---
    $('#customer-search').select2({ placeholder: "Rechercher par nom ou téléphone..." });

    // --- 2. GESTION AGENCE (AJAX) ---
    agencySelector.addEventListener('change', function() {
        const agencyId = this.value;
        if (!agencyId) return;

        fetch(`<?= $this->Url->build(['action' => 'getAgencyData']) ?>/${agencyId}`)
            .then(response => response.json())
            .then(data => {
                // Maj Shifts
                shiftSelector.innerHTML = '<option value="">-- Choisir Shift --</option>';
                Object.entries(data.shifts).forEach(([id, label]) => {
                    shiftSelector.innerHTML += `<option value="${id}">${label}</option>`;
                });
                // Stockage produits
                currentAgencyProducts = data.products;
                itemsContainer.innerHTML = '';
                updateGrandTotals();
            });
    });

    // --- 3. AJOUT DE LIGNE ---
    addBtn.addEventListener('click', function() {
        if (!agencySelector.value) { alert("Sélectionnez d'abord une agence."); return; }

        const index = itemsContainer.querySelectorAll('.item-row').length;
        const row = document.createElement('tr');
        row.className = 'item-row';
        row.style.borderBottom = "1px solid #eee";
        
        let productOptions = currentAgencyProducts.map(p => 
            `<option value="${p.id}" data-discount="${p.discount}" data-price="${p.price}">${p.name} (p: ${p.weight}g)</option>`
        ).join('');

        row.innerHTML = `
            <td style="padding:10px;">
                <select name="order_items[${index}][product_id]" class="product-select" required style="width:100%">
                    <option value="">Produit...</option>
                    ${productOptions}
                </select>
            </td>
            <td><input type="number" name="order_items[${index}][unit_price]" class="price-input" value="0"></td>
            <td><input type="number" name="order_items[${index}][quantity]" class="qty-input" value="1" min="1"></td>
            <td>
                <input type="number" name="order_items[${index}][discount_value]" class="disc-input" value="0">
                <input type="hidden" name="order_items[${index}][discount_value]" class="total-disc-display" value="0">
            </td>
            <td><input type="text" class="total-disc-display" readonly value="0" style="background:#fff0f0; color:#c0392b;"></td>
            <td>
                <input type="text" name="order_items[${index}][subtotal]" class="subtotal-display" readonly value="0" style="background:#f4f4f4; font-weight:bold;">
                <input type="hidden" name="order_items[${index}][subtotal]" class="subtotal-display" value="0">
            </td>
            <td class="text-center"><button type="button" class="remove-row" style="color:red; background:none; border:none; cursor:pointer; font-size:1.3rem;">&times;</button></td>
        `;

        itemsContainer.appendChild(row);
        bindRowEvents(row);
    });

    // --- 4. CALCULS DYNAMIQUES ---
    function bindRowEvents(row) {
        const sel = row.querySelector('.product-select');
        const pIn = row.querySelector('.price-input');
        const qIn = row.querySelector('.qty-input');
        const dIn = row.querySelector('.disc-input');
        const dDisp = row.querySelector('.total-disc-display');
        const sDisp = row.querySelector('.subtotal-display');

        const calculate = () => {
            const p = parseFloat(pIn.value || 0);
            const q = parseFloat(qIn.value || 0);
            const du = parseFloat(dIn.value || 0);

            const totalRist = du * q;
            const subNet = (p * q);

            dDisp.value = totalRist.toLocaleString();
            sDisp.value = subNet.toLocaleString();
            updateGrandTotals();
        };

        sel.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            pIn.value = opt.dataset.price || 0;
            dIn.value = opt.dataset.discount || 0;
            calculate();
        });

        [pIn, qIn, dIn].forEach(i => i.addEventListener('input', calculate));
        row.querySelector('.remove-row').addEventListener('click', () => { row.remove(); updateGrandTotals(); });
    }

    function updateGrandTotals() {
        let totalNet = 0;
        let totalDisc = 0;

        document.querySelectorAll('.item-row').forEach(r => {
            const p = parseFloat(r.querySelector('.price-input').value || 0);
            const q = parseFloat(r.querySelector('.qty-input').value || 0);
            const du = parseFloat(r.querySelector('.disc-input').value || 0);
            
            totalDisc += (du * q);
            totalNet += (p * q);
        });

        document.getElementById('grand-total').textContent = totalNet.toLocaleString();
        document.getElementById('total-discount-global').textContent = totalDisc.toLocaleString();
        document.getElementById('grand-total-c').value = totalNet;
        document.getElementById('total-discount-global-c').value = totalDisc;
    }
});
</script>

<style>
    .table-clean td { padding: 5px; }
    .table-clean input { margin-bottom: 0; padding: 5px; height: 35px; }
    .select2-container .select2-selection--single { height: 38px !important; border: 1px solid #d1d1d1 !important; }
    .select2-selection__rendered { line-height: 38px !important; }
</style>