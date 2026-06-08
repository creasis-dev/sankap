
<div class="row">
    <?= $this->element('Deliveries/sidebar') ?>
    
    <div class="column column-80 main-content">
        <div class="delivery-container">
            <?= $this->Form->create($deliveryNote) ?>
            
            <!-- HEADER FIXE -->
            <div class="mobile-header">
                <div class="header-main">
                    <h3 class="text-orange"><i class="fas fa-clipboard-check"></i> BL : <?= h($order->order_number) ?></h3>
                    <span class="client-badge"><?= h($order->customer->last_name) ?></span>
                </div>
            </div>

            <div class="content-body">
                <!-- INFOS LOGISTIQUES -->
                <div class="info-card">
                    <div class="input-field">
                        <label>RÉCEPTIONNAIRE / CHAUFFEUR</label>
                        <?= $this->Form->control('received_by', [
                            'label' => false, 
                            'required' => true, 
                            'value' => h($order->customer->last_name),
                            'class' => 'form-input-pro'
                        ]) ?>
                    </div>
                    <div class="input-field" style="margin-top:10px;">
                        <label>NOTES D'EXPÉDITION</label>
                        <?= $this->Form->control('notes', [
                            'label' => false, 
                            'rows' => 1, 
                            'placeholder' => 'Plaque, état colis...',
                            'class' => 'form-input-pro'
                        ]) ?>
                    </div>
                </div>

                <!-- LISTE DE POINTAGE -->
                <div class="items-list">
                    <?php foreach ($order->order_items as $item): ?>
                    <?php 
                        // $alreadyDelivered = array_sum(array_column($item->delivery_note_items ?? [], 'quantity_delivered'));
                        // $remaining = $item->quantity - $alreadyDelivered;
                        $remaining = $item->quantity - $item->quantity_delivered;
                    ?>
                    <div class="product-card">
                        <div class="product-info">
                            <span class="product-name"><?= h($item->product->name) ?></span>
                        </div>
                        
                        <div class="stats-row">
                            <div class="stat">
                                <span class="stat-label">Cmd</span>
                                <span class="stat-val"><?= $item->quantity ?></span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Déjà Livré</span>
                                <span class="stat-val text-orange"><?= $item->quantity_delivered ?></span>
                            </div>
                            <div class="stat highlight">
                                <span class="stat-label">À LIVRER</span>
                                <input type="number" 
                                       name="items[<?= $item->id ?>][quantity]" 
                                       class="qty-input-pro" 
                                       value="<?= $remaining ?>" 
                                       max="<?= $remaining ?>" 
                                       min="0"
                                       inputmode="decimal"
                                       data-max="<?= $remaining ?>">
                            </div>
                            <div class="stat">
                                <span class="stat-label">Reste</span>
                                <span class="remaining-after val-bold">0</span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- ACTIONS FIXES EN BAS -->
            <div class="bottom-actions">
                <?= $this->Html->link('ANNULER', ['controller' => 'Orders', 'action' => 'pointer'], ['class' => 'btn-cancel']) ?>
                <?= $this->Form->button(__('VALIDER & IMPRIMER'), ['class' => 'btn-validate']) ?>
            </div>
            
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
:root {
    --pro-dark: #1e293b;
    --pro-green: #10b981;
    --pro-border: #e2e8f0;
    --pro-bg: #f8fafc;
}

body { background: var(--pro-bg); font-family: sans-serif; }

.mobile-header {
    background: var(--pro-dark);
    color: white;
    padding: 15px;
    position: sticky;
    top: 0;
    z-index: 100;
}
.header-main { display: flex; justify-content: space-between; align-items: center; }
.client-badge { background: rgba(255,255,255,0.2); padding: 5px 12px; border-radius: 20px; font-weight: bold; font-size: 0.8rem; }

.content-body { padding: 15px; padding-bottom: 100px; }

.info-card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    border: 1px solid var(--pro-border);
    margin-bottom: 20px;
}
.form-input-pro {
    width: 100%;
    border: 2px solid var(--pro-border);
    border-radius: 8px;
    padding: 12px;
    font-weight: 600;
    font-size: 1rem;
}
label { font-size: 0.7rem; font-weight: 800; color: #64748b; margin-bottom: 4px; display: block; }

/* CARTES PRODUITS */
.product-card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    border: 1px solid var(--pro-border);
    border-left: 5px solid var(--pro-green);
    margin-bottom: 12px;
}
.product-name { font-weight: 800; font-size: 1rem; color: var(--pro-dark); display: block; margin-bottom: 12px; }

.stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; text-align: center; }
.stat { display: flex; flex-direction: column; align-items: center; justify-content: center; background: #f1f5f9; border-radius: 8px; padding: 5px; }
.stat-label { font-size: 0.6rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; }
.stat-val { font-weight: 700; font-size: 0.9rem; }
.text-orange { color: #f59e0b; }

.highlight { background: #ecfdf5; border: 1.5px solid var(--pro-green); }
.qty-input-pro {
    width: 100%;
    background: transparent;
    border: none;
    text-align: center;
    font-weight: 900;
    font-size: 1.2rem;
    color: var(--pro-green);
    outline: none;
}

.val-bold { font-weight: 900; color: var(--pro-dark); }

/* BOUTONS FIXES */
.bottom-actions {
    position: fixed;
    bottom: 0; left: 0; right: 0;
    background: white;
    padding: 15px;
    display: flex;
    gap: 10px;
    box-shadow: 0 -5px 15px rgba(0,0,0,0.1);
}
.btn-validate { flex: 2; background: var(--pro-green); color: white; border: none; border-radius: 10px; font-weight: 800; padding: 15px; }
.btn-cancel { flex: 1; background: #f1f5f9; color: #64748b; border-radius: 10px; text-align: center; padding: 15px; text-decoration: none; font-weight: 700; font-size: 0.9rem; }

@media (max-width: 400px) {
    .stats-row { grid-template-columns: repeat(2, 1fr); }
}
</style>

<script>
document.querySelectorAll('.qty-input-pro').forEach(input => {
    // EFFACEMENT / SÉLECTION AU CLIC
    input.addEventListener('click', function() {
        this.select(); // Sélectionne tout : si on tape, ça efface. Si on clique par erreur, on garde la valeur.
    });

    input.addEventListener('input', function() {
        let max = parseInt(this.dataset.max) || 0;
        let val = parseInt(this.value) || 0;
        
        if (val > max) {
            alert("Max possible : " + max);
            this.value = max;
            val = max;
        }
        
        let card = this.closest('.product-card');
        let remainingSpan = card.querySelector('.remaining-after');
        let diff = max - val;
        
        remainingSpan.textContent = diff;
        
        // Couleur dynamique du reste
        remainingSpan.style.color = (diff > 0) ? "#ef4444" : "#10b981";
    });

    // Trigger initial
    input.dispatchEvent(new Event('input'));
});
</script>