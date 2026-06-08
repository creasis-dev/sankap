<?php
/**
 * Élément Modale de Paiement Universelle - Version Avancée (Avoirs & Remboursements)
 * @var array $paymentMethods Liste des modes de paiement issus de la BDD
 */
?>

<style>
    .custom-modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; display: none; align-items: flex-end; justify-content: center; }
    .custom-modal-content { background: #ffffff; width: 100%; max-width: 520px; border-top-left-radius: 1rem; border-top-right-radius: 1rem; padding: 1.5rem; max-height: 95vh; overflow-y: auto; box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
    
    .modal-input-group { margin-bottom: 1rem; }
    .modal-input-group label { display: block; font-weight: 700; color: #2d3748; margin-bottom: 0.3rem; font-size: 0.85rem; }
    .modal-touch-input { width: 100%; height: 2.8rem; border-radius: 0.5rem; border: 1px solid #cbd5e0; padding: 0 0.8rem; font-size: 0.95rem; background-color: #fff; box-sizing: border-box; }
    .modal-touch-input:focus { border-color: #3182ce; outline: none; }
    
    .modal-checkbox-group { display: flex; align-items: center; gap: 0.5rem; background: #ebf8ff; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #bee3f8; margin-top: 0.5rem; }
    .modal-checkbox-group label { margin: 0; color: #2b6cb0; font-weight: 600; font-size: 0.85rem; cursor: pointer; }
    .modal-checkbox-group input { width: 1.2rem; height: 1.2rem; cursor: pointer; }

    .btn-modal-submit { background: #3182ce; color: white; border: none; border-radius: 0.5rem; height: 3.2rem; width: 100%; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 0.5rem; font-size: 1rem; cursor: pointer; margin-top: 1.5rem; }
    
    @media (min-width: 768px) {
        .custom-modal-overlay { align-items: center; }
        .custom-modal-content { border-radius: 0.75rem; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
    }
</style>

<div class="custom-modal-overlay" id="paymentModalOverlay" onclick="closePaymentModal(event)">
    <div class="custom-modal-content" onclick="event.stopPropagation()">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
            <h3 style="margin:0; font-size:1.2rem; font-weight:800; color:#1a202c;" id="modalTitle">Encaisser Règlement</h3>
            <button onclick="hidePaymentModal()" style="background:none; border:none; font-size:1.5rem; color:#a0aec0; cursor:pointer;">&times;</button>
        </div>

        <?= $this->Form->create(null, ['url' => ['controller' => 'Payments', 'action' => 'processModalPayment']]) ?>
            
            <!-- Contextes cachés -->
            <input type="hidden" name="customer_id" id="modalCustomerId">
            <input type="hidden" name="order_id" id="modalOrderId">
            <input type="hidden" id="modalCustomerCreditBalance" value="0">
            <input type="hidden" id="modalInitialAmountDue" value="0">

            <!-- 1. DATE ET HEURE DU PAIEMENT (Modifiable, défaut "Maintenant") -->
            <div class="modal-input-group">
                <label>📅 Date et Heure de paiement</label>
                <input type="datetime-local" name="date_paid" id="modalDatePaid" class="modal-touch-input" required>
            </div>

            <!-- 2. MODE DE PAIEMENT -->
            <!-- <div class="modal-input-group">
                <label>💳 Mode de règlement</label>
                <select name="payment_method_id" id="modalPaymentMethod" class="modal-touch-input" required onchange="handlePaymentMethodChange()">
                    <option value="">👉 Sélectionner...</option>
                    <?php foreach ($paymentMethods as $id => $name): ?>
                        <option value="<?= $id ?>" data-is-credit="<?= str_contains(strtolower($name), 'avoir') ? '1' : '0' ?>">
                            <?= h($name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small id="creditNotice" style="display:none; color:#2f855a; font-weight:600; margin-top:0.2rem;"></small>
            </div> -->
            <!-- 2. MODE DE PAIEMENT -->
            <div class="modal-input-group">
                <label>💳 Mode de règlement</label>
                <select name="payment_method_id" id="modalPaymentMethod" class="modal-touch-input" required onchange="handlePaymentMethodChange()">
                    <option value="">👉 Sélectionner...</option>
                    
                    <?php if (!empty($paymentMethods)): ?>
                        <?php foreach ($paymentMethods as $id => $name): ?>
                            <option value="<?= h($id) ?>" data-is-credit="<?= str_contains(strtolower($name), 'avoir') ? '1' : '0' ?>">
                                <?= h($name) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>⚠️ Aucun mode de paiement trouvé</option>
                    <?php endif; ?>

                </select>
                <small id="creditNotice" style="display:none; color:#2f855a; font-weight:600; margin-top:0.2rem;"></small>
            </div>

            <!-- 3. MONTANT PERÇU & MONTANT À PAYER -->
            <div style="display: flex; gap: 0.75rem;">
                <div class="modal-input-group" style="flex: 1;">
                    <label>💰 Montant perçu</label>
                    <!-- Clic sélectionne tout pour saisie propre -->
                    <input type="number" name="amount_tendered" id="modalAmountReceived" class="modal-touch-input" required min="0" oninput="calculateRefund()" onclick="this.select()">
                </div>
                <div class="modal-input-group" style="flex: 1;">
                    <label>📉 Montant à payer</label>
                    <!-- Clic sélectionne tout pour saisie propre -->
                    <input type="number" name="amount" id="modalAmount" class="modal-touch-input" required min="0" oninput="calculateRefund()" onclick="this.select()">
                </div>
            </div>

            <!-- 4. MONTANT À REMBOURSER & OPTION DE CONVERSION -->
            <div class="modal-input-group" id="modalRefundGroup" style="display: none; background: #f7fafc; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #e2e8f0;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 700; font-size: 0.85rem; color: #4a5568;">💸 Montant à rembourser :</span>
                    <span id="modalRefundDisplay" style="font-size: 1.1rem; font-weight: 800; color: #2b6cb0;">0 F</span>
                    <input type="hidden" name="amount_refunded" id="modalAmountRefunded" value="0">
                </div>

                <!-- Case à cocher : Transformer en avoir -->
                <div class="modal-checkbox-group" id="convertToCreditWrapper" style="display: none;">
                    <input type="checkbox" name="convert_to_credit" id="modalConvertToCredit" value="1">
                    <label for="modalConvertToCredit">🔄 Transformer ce remboursement en avoir pour le client</label>
                </div>
            </div>

            <!-- 5. CHAMP RÉFÉRENCE CONDITIONNEL -->
            <div class="modal-input-group" id="modalReferenceGroup" style="display: none;">
                <label>🔍 Référence de transaction</label>
                <input type="text" name="reference" id="modalReference" class="modal-touch-input" placeholder="N° chèque, Id Mobile Money...">
            </div>

            <button type="submit" class="btn-modal-submit">
                <i class="fa-solid fa-floppy-disk"></i> Valider l'encaissement
            </button>
        <?= $this->Form->end() ?>
    </div>
</div>

<script>
    function initCurrentDateTime() {
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        document.getElementById('modalDatePaid').value = now.toISOString().slice(0, 16);
    }

    function openPaymentModal(config) {
        document.getElementById('modalCustomerId').value = config.customerId || '';
        document.getElementById('modalOrderId').value = config.orderId || '';
        
        const amountDue = parseFloat(config.amountDue) || 0;
        const creditBalance = parseFloat(config.creditBalance) || 0;

        document.getElementById('modalInitialAmountDue').value = amountDue;
        document.getElementById('modalCustomerCreditBalance').value = creditBalance;
        
        document.getElementById('modalTitle').innerText = config.orderId ? `Encaisser Commande (${config.orderCode})` : "Encaisser Client (Acompte / Dette)";
        
        // Configuration initiale par défaut
        document.getElementById('modalAmountReceived').value = amountDue;
        document.getElementById('modalAmount').value = amountDue;
        
        document.getElementById('modalPaymentMethod').value = "";
        document.getElementById('modalReferenceGroup').style.display = "none";
        document.getElementById('creditNotice').style.display = "none";
        document.getElementById('modalConvertToCredit').checked = false;
        
        initCurrentDateTime();
        calculateRefund();

        document.getElementById('paymentModalOverlay').style.display = "flex";
    }

    function hidePaymentModal() {
        document.getElementById('paymentModalOverlay').style.display = "none";
    }

    function closePaymentModal(e) {
        if(e.target.id === 'paymentModalOverlay') hidePaymentModal();
    }

    /**
     * Calcule automatiquement le montant à rembourser
     */
    function calculateRefund() {
        const received = parseFloat(document.getElementById('modalAmountReceived').value) || 0;
        const toPay = parseFloat(document.getElementById('modalAmount').value) || 0;
        
        const refund = Math.max(0, received - toPay);
        
        document.getElementById('modalAmountRefunded').value = refund;
        document.getElementById('modalRefundDisplay').innerText = `${refund.toLocaleString()} F`;
        
        const select = document.getElementById('modalPaymentMethod');
        const selectedOption = select.options[select.selectedIndex];
        const isCredit = selectedOption ? selectedOption.getAttribute('data-is-credit') === '1' : false;

        // On n'affiche la section remboursement que s'il y a un reliquat positif
        if (refund > 0) {
            document.getElementById('modalRefundGroup').style.display = "block";
            // Si le mode choisi est "Avoir", on ne propose pas de créer un nouvel avoir sur le rendu
            document.getElementById('convertToCreditWrapper').style.display = isCredit ? "none" : "flex";
        } else {
            document.getElementById('modalRefundGroup').style.display = "none";
            document.getElementById('convertToCreditWrapper').style.display = "none";
            document.getElementById('modalConvertToCredit').checked = false;
        }
    }

    /**
     * Gestionnaire des règles métiers de sélection du mode de paiement
     */
    function handlePaymentMethodChange() {
        const select = document.getElementById('modalPaymentMethod');
        const selectedOption = select.options[select.selectedIndex];
        
        const isCredit = selectedOption ? selectedOption.getAttribute('data-is-credit') === '1' : false;
        
        const creditBalance = parseFloat(document.getElementById('modalCustomerCreditBalance').value) || 0;
        const amountDue = parseFloat(document.getElementById('modalInitialAmountDue').value) || 0;
        
        const inputReceived = document.getElementById('modalAmountReceived');
        const inputAmount = document.getElementById('modalAmount');
        const notice = document.getElementById('creditNotice');
        const refGroup = document.getElementById('modalReferenceGroup');

        if (isCredit) {
            // RÈGLE : Montant perçu = montant des avoirs de ce client
            inputReceived.value = creditBalance;
            notice.innerText = `Avoir disponible actuel : ${creditBalance.toLocaleString()} F`;
            notice.style.display = "block";

            // RÈGLE : Si l'avoir est inférieur au restant à régler, sa valeur est égale à l'avoir du client
            if (creditBalance < amountDue) {
                inputAmount.value = creditBalance;
            } else {
                inputAmount.value = amountDue;
            }
            
            refGroup.style.display = "none";
        } else {
            // Standard hors Avoirs
            inputReceived.value = amountDue;
            inputAmount.value = amountDue;
            notice.style.display = "none";
            
            const text = selectedOption ? selectedOption.text.toLowerCase() : '';
            if (text.includes('chèque') || text.includes('om') || text.includes('momo') || text.includes('money') || text.includes('virement') || text.includes('📱') || text.includes('✍️')) {
                refGroup.style.display = "block";
            } else {
                refGroup.style.display = "none";
            }
        }
        
        // Recalcul immédiat du remboursement suite au changement de mode
        calculateRefund();
    }
</script>