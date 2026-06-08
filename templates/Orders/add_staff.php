<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 * @var mixed $customers
 * @var mixed $shifts
 * @var array $agencyProducts
 */

$this->Html->css([
    'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css'
], ['block' => true]);

$this->Html->script([
    'https://code.jquery.com/jquery-3.6.0.min.js',
    'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js'
], ['block' => true]);
?>

<div class="pos-container">
    <?= $this->Form->create($order, ['id' => 'staff-form']) ?>
    
    <div class="pos-header">
        <div class="header-top">
            <span class="agency-tag"><i class="fas fa-store"></i> <?= h($user->agency->name) ?></span>
            <span class="user-tag"><i class="fas fa-user-circle"></i> <?= h($user->username) ?></span>
        </div>
        <div class="shift-box">
            <label><i class="fas fa-clock"></i> <?= __('Shift Actuel') ?></label>
            <?= $this->Form->control('production_shift_id', [
                'label' => false, 
                'options' => $shifts, 
                'required' => true,
                'class' => 'shift-select'
            ]) ?>
        </div>
        <div class="date-box">
            <label><i class="fas fa-calendar-alt"></i> <?= __('Date de Vente') ?></label>
            <?= $this->Form->control('created', [
                'type' => 'datetime-local',
                'label' => false,
                'required' => true,
                'class' => 'date-input',
                'value' => date('Y-m-d\TH:i') // Valeur par défaut : maintenant
            ]) ?>
        </div>
    </div>

    <div class="pos-content">
        <div class="section-card customer-mgmt">
            <div class="tab-header">
                <button type="button" class="tab-link active" data-type="existing">
                    <i class="fas fa-search"></i> <?= __('Existant') ?>
                </button>
                <button type="button" class="tab-link" data-type="new">
                    <i class="fas fa-user-plus"></i> <?= __('Nouveau') ?>
                </button>
            </div>
            
            <input type="hidden" name="customer_type" id="customer-type" value="existing">

            <div id="box-existing" class="tab-pane active">
                <?= $this->Form->control('customer_id', [
                    'label' => false,
                    'options' => $customers,
                    'empty' => '-- CLIENT COMPTANT --',
                    'class' => 'select2-field',
                    'id' => 'customer-id'
                ]) ?>
            </div>

            <div id="box-new" class="tab-pane">
                <div class="form-grid">
                    <div class="input-field">
                        <input type="text" name="new_customer_name" id="new-name" placeholder="Nom du client" disabled>
                    </div>
                    <div class="input-field">
                        <input type="tel" name="new_customer_phone" id="new-phone" placeholder="Numéro de téléphone" disabled>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-card cart-mgmt">
            <div class="cart-title-bar">
                <h3><i class="fas fa-shopping-basket"></i> <?= __('Panier') ?></h3>
                <button type="button" id="add-item-btn" class="btn-add-item">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            <div id="items-list" class="items-stack"></div>
        </div>
    </div>

    <div class="pos-footer">
        <div class="summary">
            <span class="label"><?= __('TOTAL À PAYER') ?></span>
            <div class="amount" id="display-total">0 F</div>
        </div>
        <button type="submit" class="btn-submit" id="btn-validate-form">
            <i class="fas fa-check-circle"></i> <?= __('VALIDER') ?>
        </button>
    </div>
    
    <input type="hidden" name="total_amount" id="hidden-total">
    <?= $this->Form->end() ?>
</div>

<style>
/* ... (Tes styles restent identiques) ... */
:root { --primary: #4361ee; --secondary: #3f37c9; --success: #4cc9f0; --danger: #f72585; --bg-body: #f1f5f9; }
body { background-color: var(--bg-body); margin: 0; padding: 0; }
.pos-container { padding-bottom: 120px; }
.pos-header { background: #fff; padding: 15px; border-bottom: 2px solid #e2e8f0; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
.header-top { display: flex; justify-content: space-between; font-size: 0.75rem; font-weight: 700; color: #64748b; margin-bottom: 12px; }
.shift-select { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px; font-weight: 600; background: #f8fafc; }
.section-card { background: #fff; margin: 15px; border-radius: 15px; padding: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
.tab-header { display: flex; gap: 10px; margin-bottom: 15px; background: #f1f5f9; padding: 5px; border-radius: 12px; }
.tab-link { flex: 1; border: none; padding: 10px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; color: #64748b; background: transparent; transition: 0.3s; cursor: pointer; }
.tab-link.active { background: #fff; color: var(--primary); box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.tab-pane { display: none; }
.tab-pane.active { display: block; }
.form-grid { display: grid; gap: 10px; }
.input-field input { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; box-sizing: border-box; }
.cart-title-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
.btn-add-item { background: var(--primary); color: #fff; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer;}
.item-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; margin-bottom: 12px; position: relative; }
.item-main { display: grid; grid-template-columns: 1fr 40px; gap: 10px; margin-bottom: 10px; }
.item-details { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; border-top: 1px dashed #cbd5e1; padding-top: 10px; }
.btn-remove { background: #fee2e2; color: var(--danger); border: none; border-radius: 8px; height: 40px; cursor: pointer;}
.price-tag { font-size: 0.8rem; font-weight: 700; color: #64748b; }
.subtotal-tag { text-align: right; font-weight: 800; color: var(--primary); }
.pos-footer { position: fixed; bottom: 0; left: 0; right: 0; background: #fff; display: flex; padding: 20px; gap: 15px; box-shadow: 0 -5px 20px rgba(0,0,0,0.1); z-index: 1000; }
.summary { flex: 1; }
.summary .label { font-size: 0.7rem; font-weight: 800; color: #94a3b8; }
.summary .amount { font-size: 1.5rem; font-weight: 900; color: var(--primary); }
.btn-submit { background: var(--primary); color: #fff; border: none; padding: 0 30px; border-radius: 12px; font-weight: 800; font-size: 1rem; cursor: pointer;}
.select2-container--default .select2-selection--single { height: 45px; border-radius: 10px; border-color: #e2e8f0; }
.select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 45px; }
/* À ajouter dans ta section <style> */
.header-grid {
    display: grid;
    grid-template-columns: 1fr 1fr; /* Côte à côte par défaut */
    gap: 15px;
}

@media (max-width: 600px) {
    .header-grid {
        grid-template-columns: 1fr; /* L'un sur l'autre sur petit mobile */
    }
}

.shift-box label, .date-box label {
    display: block;
    font-size: 0.7rem;
    font-weight: 800;
    color: #94a3b8;
    margin-bottom: 5px;
    text-transform: uppercase;
}

.date-input {
    width: 100%;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 9px; /* Légèrement moins que shift pour compenser la bordure */
    font-weight: 600;
    background: #f8fafc;
    color: #1e293b;
    font-family: inherit;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const products = <?= json_encode($agencyProducts) ?>;
    const itemsList = document.getElementById('items-list');
    const totalDisplay = document.getElementById('display-total');
    const totalHidden = document.getElementById('hidden-total');
    const customerType = document.getElementById('customer-type');
    const newNameInput = document.getElementById('new-name');
    const newPhoneInput = document.getElementById('new-phone');
    const customerIdSelect = document.getElementById('customer-id');

    // 1. GESTION DES ONGLETS CLIENTS (CORRIGÉ)
    document.querySelectorAll('.tab-link').forEach(btn => {
        btn.addEventListener('click', function() {
            const type = this.dataset.type;
            document.querySelectorAll('.tab-link, .tab-pane').forEach(el => el.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('box-' + type).classList.add('active');
            customerType.value = type;
            
            if (type === 'new') {
                newNameInput.disabled = false;
                newPhoneInput.disabled = false;
                newNameInput.required = true;
                $(customerIdSelect).prop('disabled', true); // Désactive le select existant
            } else {
                newNameInput.disabled = true;
                newPhoneInput.disabled = true;
                newNameInput.required = false;
                $(customerIdSelect).prop('disabled', false);
            }
        });
    });

    // 2. FONCTION AJOUT ARTICLE
    function createRow() {
        const index = itemsList.querySelectorAll('.item-card').length;
        const div = document.createElement('div');
        div.className = 'item-card';
        
        const options = products.map(p => 
            `<option value="${p.product_id}" data-price="${p.price}">${p.product.name}</option>`
        ).join('');

        div.innerHTML = `
            <div class="item-main">
                <select name="order_items[${index}][product_id]" class="p-select" required>
                    <option value="">-- Sélectionner --</option>
                    ${options}
                </select>
                <button type="button" class="btn-remove"><i class="fas fa-trash"></i></button>
            </div>
            <div class="item-details">
                <div><span class="price-tag">Prix</span><div class="p-price-label">0 F</div></div>
                <div><input type="number" name="order_items[${index}][quantity]" class="p-qty" value="1" min="1" required></div>
            </div>
            <div class="subtotal-tag">0 F</div>
            <input type="hidden" class="h-subtotal" value="0">
            <input type="hidden" name="order_items[${index}][unit_price]" class="h-unit-price">
        `;

        itemsList.appendChild(div);
        const sel = $(div).find('.p-select').select2({ width: '100%' });
        const qty = div.querySelector('.p-qty');

        const calc = () => {
            const selected = sel.find(':selected');
            const price = parseFloat(selected.data('price') || 0);
            const q = parseFloat(qty.value || 0);
            const sub = price * q;
            div.querySelector('.p-price-label').textContent = price.toLocaleString() + ' F';
            div.querySelector('.subtotal-tag').textContent = sub.toLocaleString() + ' F';
            div.querySelector('.h-subtotal').value = sub;
            div.querySelector('.h-unit-price').value = price;
            calculateGrandTotal();
        };

        sel.on('change', calc);
        qty.addEventListener('input', calc);
        qty.addEventListener('focus', function() { this.value = ''; });
        div.querySelector('.btn-remove').onclick = () => { div.remove(); calculateGrandTotal(); };
    }

    function calculateGrandTotal() {
        let total = 0;
        document.querySelectorAll('.h-subtotal').forEach(input => { total += parseFloat(input.value || 0); });
        totalDisplay.textContent = total.toLocaleString() + ' F';
        totalHidden.value = total;
    }

    function validateCameroonPhone(phone) {
        const regex = /^(6|2)[0-9]{8}$/;
        return regex.test(phone.replace(/\s+/g, ''));
    }

    // Validation visuelle
    newPhoneInput.addEventListener('input', function() {
        const isValid = validateCameroonPhone(this.value);
        this.style.border = (this.value.length > 0) ? (isValid ? '2px solid #10b981' : '2px solid #ef4444') : '1px solid #e2e8f0';
    });

    // INTERCEPTION DE LA VALIDATION POUR SÉCURITÉ
    document.getElementById('staff-form').onsubmit = function(e) {
        if (customerType.value === 'new') {
            const phone = newPhoneInput.value;
            if (phone.length > 0 && !validateCameroonPhone(phone)) {
                alert("Le format du numéro de téléphone est incorrect (9 chiffres commençant par 6 ou 2).");
                e.preventDefault();
                return false;
            }
        }
        
        if (parseFloat(totalHidden.value) <= 0) {
            alert("Le panier est vide !");
            e.preventDefault();
            return false;
        }
    };

    document.getElementById('add-item-btn').onclick = createRow;
    $('#customer-id').select2({ width: '100%' });
    createRow();
});
</script>