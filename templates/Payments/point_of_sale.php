<?php $this->assign('title', 'Encaissement - Session #' . $session->id); ?>

<div class="pos-payment-wrapper">
    <!-- BARRE LATÉRALE DE RECHERCHE -->
    <div class="pos-search-sidebar">
        <div class="user-info">
            <div class="user-avatar"><i class="fas fa-cash-register"></i></div>
            <div class="user-text">
                <strong><?= h($session->user->username) ?></strong><br>
                <small><?= h($session->agency->name) ?></small>
            </div>
        </div>

        <div class="search-controls">
            <div class="control-group">
                <label><i class="fas fa-user"></i> Filtrer par Client</label>
                <select id="customer-filter" class="form-input">
                    <option value="">-- Tous les clients --</option>
                    <?php foreach ($customers as $id => $name): ?>
                        <option value="<?= $id ?>"><?= h($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="control-group">
                <label><i class="fas fa-hashtag"></i> N° de Commande</label>
                <div class="search-group">
                    <input type="text" id="order-search" placeholder="Ex: 2024-001">
                    <button id="run-search"><i class="fas fa-search"></i></button>
                </div>
            </div>
        </div>

        <div id="results-container" class="results-list">
            <div class="empty-state">Utilisez les filtres pour trouver une commande à encaisser</div>
        </div>
    </div>

    <!-- ZONE D'ENCAISSEMENT -->
    <div class="pos-checkout-main">
        <div id="active-order-details" class="checkout-placeholder">
            <i class="fas fa-receipt"></i>
            <p>Sélectionnez une commande à gauche pour procéder au règlement</p>
        </div>

        <div id="payment-form" style="display:none;">
            <div class="order-summary-card">
                <div class="summary-header">
                    <h3 id="display-order-number">COMMANDE #---</h3>
                    <span id="display-customer-name" class="customer-tag">Client</span>
                </div>
                <div class="summary-body">
                    <div class="amount-due-box">
                        <small>MONTANT RESTANT À PAYER</small>
                        <h2 id="total-to-pay">0 F</h2>
                    </div>
                </div>
            </div>

            <div class="payment-section">
                <h4>1. Choisir le mode de règlement</h4>
                <div class="methods-grid">
                    <?php foreach ($paymentMethods as $pm): ?>
                        <div class="method-card" 
                             data-id="<?= $pm->id ?>" 
                             data-requires="<?= $pm->requires_reference ? '1' : '0' ?>"
                             onclick="selectPaymentMethod(this)">
                            <i class="fas fa-university"></i>
                            <span><?= h($pm->name) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="payment-inputs">
                    <div class="input-row">
                        <label>2. Montant Versé (F CFA)</label>
                        <input type="number" id="amount-received" class="payment-input main-input" placeholder="0">
                    </div>

                    <div class="input-row" id="reference-container" style="display:none;">
                        <label>3. Référence / N° de transaction</label>
                        <input type="text" id="payment-reference" class="payment-input" placeholder="Ex: Réf Orange Money, N° Chèque...">
                    </div>
                </div>

                <button class="confirm-btn" onclick="submitPayment()">
                    <i class="fas fa-check-circle"></i> VALIDER L'ENCAISSEMENT
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Global */
    .pos-payment-wrapper { display: flex; height: 100vh; background: #f4f7f6; overflow: hidden; font-family: 'Inter', sans-serif; }
    
    /* Sidebar */
    .pos-search-sidebar { width: 380px; background: #fff; border-right: 1px solid #e0e0e0; display: flex; flex-direction: column; padding: 20px; box-shadow: 2px 0 10px rgba(0,0,0,0.03); }
    .user-info { display: flex; align-items: center; gap: 12px; padding-bottom: 20px; border-bottom: 1px solid #f0f0f0; margin-bottom: 20px; }
    .user-avatar { width: 45px; height: 45px; background: #3498db; color: white; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 1.2rem; }
    
    .control-group { margin-bottom: 15px; }
    .control-group label { font-size: 0.75rem; font-weight: 700; color: #95a5a6; text-transform: uppercase; margin-bottom: 6px; display: block; }
    .form-input, .search-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.9rem; }
    .search-group { display: flex; }
    .search-group input { border-radius: 6px 0 0 6px; border-right: none; }
    .search-group button { background: #3498db; color: white; border: none; padding: 0 18px; border-radius: 0 6px 6px 0; cursor: pointer; }
    
    .results-list { flex: 1; overflow-y: auto; margin-top: 15px; }
    .order-card-result { background: #fff; border: 1px solid #eee; padding: 15px; border-radius: 8px; margin-bottom: 10px; cursor: pointer; transition: all 0.2s; position: relative; }
    .order-card-result:hover { border-color: #3498db; background: #fbfdff; }
    .order-card-result.active { border-color: #3498db; border-left: 4px solid #3498db; box-shadow: 0 4px 12px rgba(52,152,219,0.1); }
    .empty-state { text-align: center; color: #bdc3c7; margin-top: 40px; font-size: 0.9rem; }

    /* Main Checkout */
    .pos-checkout-main { flex: 1; padding: 40px; display: flex; justify-content: center; overflow-y: auto; }
    #payment-form { width: 100%; max-width: 650px; }
    .order-summary-card { background: #fff; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 30px; }
    .summary-header { background: #2c3e50; color: #fff; padding: 25px; display: flex; justify-content: space-between; align-items: center; }
    .customer-tag { background: rgba(255,255,255,0.15); padding: 5px 15px; border-radius: 30px; font-size: 0.8rem; font-weight: 600; }
    .amount-due-box { text-align: center; padding: 40px; }
    .amount-due-box h2 { font-size: 3.5rem; color: #e74c3c; font-weight: 800; margin: 0; letter-spacing: -1px; }
    
    .methods-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 12px; margin-top: 15px; }
    .method-card { background: #fff; border: 2px solid #f0f0f0; padding: 20px 10px; border-radius: 10px; text-align: center; cursor: pointer; transition: 0.2s; }
    .method-card i { display: block; font-size: 1.5rem; margin-bottom: 8px; color: #7f8c8d; }
    .method-card.selected { border-color: #27ae60; background: #f4fbf7; }
    .method-card.selected i { color: #27ae60; }
    
    .payment-inputs { background: #fff; padding: 25px; border-radius: 12px; margin-top: 25px; border: 1px solid #eee; }
    .input-row { margin-bottom: 20px; }
    .input-row:last-child { margin-bottom: 0; }
    .payment-input { width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 8px; font-size: 1.1rem; }
    .main-input { font-size: 2rem; font-weight: 700; text-align: right; color: #2c3e50; border-color: #3498db; }
    
    .confirm-btn { width: 100%; background: #27ae60; color: white; border: none; padding: 22px; border-radius: 10px; font-size: 1.3rem; font-weight: 700; margin-top: 30px; cursor: pointer; transition: 0.3s; }
    .confirm-btn:hover { background: #219150; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(39,174,96,0.2); }
    .checkout-placeholder { text-align: center; color: #bdc3c7; align-self: center; }
    .checkout-placeholder i { font-size: 5rem; margin-bottom: 20px; opacity: 0.3; }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let selectedOrderId = null;
    let selectedMethodId = null;

    // --- RECHERCHE ---
    const searchOrders = () => {
        const customerId = $('#customer-filter').val();
        const term = $('#order-search').val();

        $.ajax({
            url: '<?= $this->Url->build(['action' => 'searchPendingOrders']) ?>',
            data: { customer_id: customerId, term: term },
            dataType: 'json',
            beforeSend: function() {
                $('#results-container').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i></div>');
            },
            success: function(orders) {
                let html = '';
                if (orders.length > 0) {
                    orders.forEach(o => {
                        html += `
                            <div class="order-card-result" 
                                 data-id="${o.id}" 
                                 data-number="${o.order_number}" 
                                 data-amount="${o.amount_due}" 
                                 data-customer="${o.customer.last_name}">
                                <strong>#${o.order_number}</strong>
                                <div style="font-size:0.8rem; color:#7f8c8d">${o.customer.last_name}</div>
                                <div style="text-align:right; color:#e74c3c; font-weight:bold">${o.amount_due.toLocaleString()} F</div>
                            </div>
                        `;
                    });
                } else {
                    html = '<div class="empty-state">Aucune commande trouvée.</div>';
                }
                $('#results-container').html(html);
            }
        });
    };

    $('#run-search').on('click', searchOrders);
    $('#customer-filter').on('change', searchOrders);

    // --- SÉLECTION COMMANDE ---
    $(document).on('click', '.order-card-result', function() {
        $('.order-card-result').removeClass('active');
        $(this).addClass('active');

        selectedOrderId = $(this).data('id');
        const amount = $(this).data('amount');
        
        $('#display-order-number').text('COMMANDE #' + $(this).data('number'));
        $('#display-customer-name').text($(this).data('customer'));
        $('#total-to-pay').text(amount.toLocaleString() + ' F');
        $('#amount-received').val(amount);

        $('#active-order-details').hide();
        $('#payment-form').fadeIn();
    });

    // --- SÉLECTION MODE PAIEMENT ---
    window.selectPaymentMethod = function(el) {
        const $el = $(el);
        selectedMethodId = $el.data('id');
        const requiresRef = $el.data('requires') == '1';

        $('.method-card').removeClass('selected');
        $el.addClass('selected');

        if (requiresRef) {
            $('#reference-container').slideDown();
            $('#payment-reference').focus();
        } else {
            $('#reference-container').slideUp();
            $('#payment-reference').val('');
        }
    };

    // --- VALIDATION FINALE ---
    window.submitPayment = function() {
        const amount = $('#amount-received').val();
        const reference = $('#payment-reference').val();
        const isRefRequired = $('.method-card.selected').data('requires') == '1';

        if (!selectedOrderId) return alert("Choisissez une commande.");
        if (!selectedMethodId) return alert("Choisissez un mode de paiement.");
        if (isRefRequired && !reference.trim()) return alert("Veuillez saisir la référence du paiement.");

        if (confirm("Confirmer l'encaissement de " + amount + " F ?")) {
            $.ajax({
                method: 'POST',
                url: '<?= $this->Url->build(['controller' => 'Payments', 'action' => 'add']) ?>',
                data: {
                    order_id: selectedOrderId,
                    payment_method_id: selectedMethodId,
                    amount: amount,
                    reference: reference,
                    session_id: '<?= $session->id ?>'
                },
                headers: { 'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>' },
                success: function(res) {
                    if (res.success) {
                        alert("Paiement validé !");
                        location.reload();
                    } else {
                        alert("Erreur: " + res.message);
                    }
                }
            });
        }
    };
});
</script>