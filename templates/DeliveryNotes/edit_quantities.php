<?php 
    $session = $this->request->getSession();
    $userRole = $session->read('Config.role');
 ?>
 <div class="row">
    <?= $this->element('Deliveries/sidebar') ?>
    
    <div class="column column-80 main-content">
        <div class="app-shell">
            <?= $this->Form->create($deliveryNote, ['id' => 'correctionForm']) ?>
            
            <!-- Header Fixe -->
            <header class="glass-header">
                <div class="header-main">
                    <?= $this->Html->link('<i class="fa-solid fa-circle-chevron-left"></i>', 
                        ['controller' => 'Orders', 'action' => 'pointer'], 
                        ['escape' => false, 'class' => 'back-icon']) 
                    ?>
                    <div class="bl-title">
                        <h1>Correction de Flux</h1>
                        <span class="bl-ref">
                            <?= h($deliveryNote->delivery_number) ?> 
                            <span class="dot">•</span> 
                            <?= h($deliveryNote->customer->last_name) ?>
                        </span>
                    </div>
                </div>
                <div class="search-container">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="pSearch" placeholder="Filtrer les produits...">
                </div>
            </header>

            <!-- Zone des cartes -->
            <main class="cards-container">
                <?php foreach ($deliveryNote->delivery_note_items as $i => $item): ?>
                    <?php 
                        $orderedQty = (float)$item->order_item->quantity;
                        $deliveredElsewhere = (float)$item->order_item->quantity_delivered;
                        $initial = (float)$item->quantity_delivered;
                        
                        // Calcul de la marge de manoeuvre totale sur la commande
                        $maxPossible = $orderedQty - ($deliveredElsewhere - $initial);
                        
                        // Logique de verrouillage
                        $isFull = ($deliveredElsewhere >= $orderedQty);
                        $isManager = ($userRole === 'manager');
                        $canDecrease = !$isFull || $isManager;
                    ?>
                    <div class="modern-card <?= $isFull ? 'status-full' : '' ?>" 
                         data-name="<?= strtolower(h($item->order_item->product->name)) ?>"
                         data-role="<?= $userRole ?>"
                         data-full="<?= $isFull ? '1' : '0' ?>">
                        
                        <div class="card-accent"></div>
                        <div class="card-content">
                            <div class="product-row">
                                <span class="product-name"><?= h($item->order_item->product->name) ?></span>
                                <div class="badge-status">Cible: <?= $orderedQty ?></div>
                            </div>

                            <div class="info-strip">
                                <span>Dans ce BL : <strong><?= $initial ?></strong></span>
                                <span>Max total : <strong><?= $maxPossible ?></strong></span>
                            </div>

                            <!-- Moteur d'ajustement -->
                            <div class="adjustment-engine">
                                <div class="toggle-group">
                                    <!-- PLUS : Toujours bloqué si déjà au max de la commande -->
                                    <input type="radio" name="adj[<?= $i ?>][type]" value="plus" id="p<?= $i ?>" 
                                        <?= $isFull ? 'disabled' : 'checked' ?> onchange="calculate(<?= $i ?>)">
                                    <label for="p<?= $i ?>" class="btn-plus <?= $isFull ? 'btn-disabled' : '' ?>">
                                        <i class="fa-solid fa-plus"></i>
                                    </label>
                                    
                                    <!-- MINUS : Bloqué pour le staff si la commande est pleine -->
                                    <input type="radio" name="adj[<?= $i ?>][type]" value="minus" id="m<?= $i ?>" 
                                        <?= !$canDecrease ? 'disabled' : '' ?> 
                                        <?= (!$isFull) ? '' : 'checked' ?> onchange="calculate(<?= $i ?>)">
                                    <label for="m<?= $i ?>" class="btn-minus <?= !$canDecrease ? 'btn-disabled' : '' ?>">
                                        <i class="fa-solid fa-minus"></i>
                                    </label>
                                </div>

                                <div class="delta-field">
                                    <input type="number" 
                                           id="val<?= $i ?>" 
                                           class="main-input" 
                                           placeholder="0" 
                                           inputmode="decimal" 
                                           <?= ($isFull && !$isManager) ? 'readonly' : '' ?>
                                           oninput="calculate(<?= $i ?>)">
                                </div>
                            </div>

                            <div class="footer-preview" id="previewRow<?= $i ?>">
                                <div class="preview-text">
                                    Nouvelle valeur : <span id="newQtyDisplay<?= $i ?>"><?= $initial ?></span>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-thumb" id="bar<?= $i ?>" 
                                         style="width: <?= ($maxPossible > 0) ? ($initial / $maxPossible * 100) : 0 ?>%">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden Fields -->
                        <?= $this->Form->hidden("delivery_note_items.$i.quantity_delivered", [
                            'value' => $initial, 
                            'id' => "hiddenQty$i", 
                            'data-initial' => $initial, 
                            'data-max' => $maxPossible
                        ]) ?>
                        <?= $this->Form->hidden("delivery_note_items.$i.id") ?>
                        
                        <div class="alert-box" id="err<?= $i ?>">
                            <i class="fa-solid fa-triangle-exclamation"></i> Action non autorisée (Limite atteinte)
                        </div>
                    </div>
                <?php endforeach; ?>
            </main>

            <!-- Dock d'action -->
            <footer class="action-dock">
                <div class="dock-content">
                    <div class="status-info">
                        <span id="mod-count">Aucun changement</span>
                    </div>
                    <button type="submit" class="btn-save" id="saveBtn" disabled>
                        <i class="fa-solid fa-cloud-arrow-up"></i> ENREGISTRER
                    </button>
                </div>
            </footer>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
:root {
    --bg-color: #f4f7fa;
    --primary: #4361ee;
    --success: #2ec4b6;
    --danger: #e71d36;
    --text-main: #2b2d42;
    --glass: rgba(255, 255, 255, 0.95);
}

body { background: var(--bg-color); font-family: 'Inter', sans-serif; margin: 0; }

.glass-header { position: sticky; top: 0; z-index: 1000; background: var(--glass); backdrop-filter: blur(10px); padding: 15px; border-bottom: 1px solid rgba(0,0,0,0.05); }
.header-main { display: flex; align-items: center; gap: 15px; }
.back-icon { font-size: 1.5rem; color: var(--primary); }
.bl-title h1 { font-size: 1rem; margin: 0; }
.bl-ref { font-size: 0.8rem; color: #666; }

.search-container { margin-top: 10px; background: #eee; border-radius: 8px; padding: 5px 12px; display: flex; align-items: center; gap: 10px; }
.search-container input { border: none; background: transparent; width: 100%; outline: none; padding: 5px 0; }

.cards-container { padding-bottom: 100px; }
.modern-card { background: white; margin: 12px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); transition: 0.3s; position: relative; }
.card-accent { height: 4px; background: #eee; border-radius: 15px 15px 0 0; }
.modern-card.modified .card-accent { background: var(--primary); }
.modern-card.status-full { background: #fdfdf5; border: 1px solid #faebcc; }

.card-content { padding: 15px; }
.product-row { display: flex; justify-content: space-between; margin-bottom: 10px; }
.product-name { font-weight: 700; }
.badge-status { font-size: 0.7rem; background: #eef2ff; color: var(--primary); padding: 2px 8px; border-radius: 5px; font-weight: 700; }
.info-strip { display: flex; gap: 15px; font-size: 0.75rem; color: #888; margin-bottom: 15px; }

.adjustment-engine { display: grid; grid-template-columns: auto 1fr; gap: 10px; }
.toggle-group { display: flex; background: #f1f4f8; padding: 3px; border-radius: 10px; }
.toggle-group input { display: none; }
.toggle-group label { width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 8px; cursor: pointer; color: #ccc; }
.toggle-group input:checked + label { background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
input:checked + .btn-plus { color: var(--success); }
input:checked + .btn-minus { color: var(--danger); }
.btn-disabled { opacity: 0.2; cursor: not-allowed !important; }

.main-input { width: 100%; border: 2px solid #eee; border-radius: 10px; padding: 8px; font-size: 1.2rem; font-weight: 700; text-align: center; }
.main-input[readonly] { background: #f9f9f9; color: #ccc; }

.footer-preview { margin-top: 15px; }
.preview-text { font-size: 0.8rem; margin-bottom: 5px; }
.preview-text span { font-weight: 700; color: var(--primary); }
.progress-track { height: 4px; background: #eee; border-radius: 10px; overflow: hidden; }
.progress-thumb { height: 100%; background: var(--primary); transition: 0.3s; }

.action-dock { position: fixed; bottom: 0; width: 100%; background: var(--glass); backdrop-filter: blur(10px); padding: 15px; border-top: 1px solid #eee; }
.dock-content { display: flex; justify-content: space-between; align-items: center; max-width: 600px; margin: 0 auto; }
.btn-save { background: var(--primary); color: white; border: none; padding: 12px 25px; border-radius: 10px; font-weight: 700; cursor: pointer; }
.btn-save:disabled { background: #ccc; cursor: not-allowed; }

.alert-box { display: none; color: var(--danger); font-size: 0.7rem; font-weight: 700; margin-top: 10px; text-align: center; }
</style>

<script>
function calculate(index) {
    const card = document.querySelectorAll('.modern-card')[index];
    const inputDelta = document.getElementById('val' + index);
    const hiddenField = document.getElementById('hiddenQty' + index);
    const display = document.getElementById('newQtyDisplay' + index);
    const progressBar = document.getElementById('bar' + index);
    const errorMsg = document.getElementById('err' + index);
    
    const initial = parseFloat(hiddenField.dataset.initial);
    const maxPossible = parseFloat(hiddenField.dataset.max);
    const delta = parseFloat(inputDelta.value || 0);
    
    const typeEl = document.querySelector(`input[name="adj[${index}][type]"]:checked`);
    if(!typeEl) return;
    
    const type = typeEl.value;
    const isManager = card.dataset.role === 'manager';
    const isFull = card.dataset.full === '1';

    let finalValue = (type === 'plus') ? (initial + delta) : (initial - delta);

    // 1. Protection Zéro
    if (finalValue < 0) finalValue = 0;

    // 2. Protection "Plus" (Bloqué pour tous si plein)
    if (isFull && type === 'plus' && delta > 0) {
        finalValue = initial;
        inputDelta.value = 0;
        errorMsg.style.display = 'block';
        setTimeout(() => { errorMsg.style.display = 'none'; }, 2000);
    } 
    // 3. Protection Dépassement Capacité (Si pas encore plein)
    else if (finalValue > maxPossible) {
        errorMsg.style.display = 'block';
        card.style.boxShadow = "0 0 0 2px var(--danger)";
        document.getElementById('saveBtn').disabled = true;
        return;
    } else {
        errorMsg.style.display = 'none';
        card.style.boxShadow = "";
    }

    // Mise à jour interface
    hiddenField.value = finalValue;
    display.textContent = finalValue.toFixed(2);
    
    const percent = (maxPossible > 0) ? (finalValue / maxPossible) * 100 : 0;
    progressBar.style.width = Math.min(percent, 100) + '%';

    if (Math.abs(finalValue - initial) > 0.01) {
        card.classList.add('modified');
    } else {
        card.classList.remove('modified');
    }
    
    checkGlobalChanges();
}

function checkGlobalChanges() {
    let mods = 0;
    document.querySelectorAll('[id^="hiddenQty"]').forEach(input => {
        if (Math.abs(parseFloat(input.value) - parseFloat(input.dataset.initial)) > 0.01) mods++;
    });
    
    const hasErrors = Array.from(document.querySelectorAll('.alert-box')).some(el => el.style.display === 'block');
    const btn = document.getElementById('saveBtn');
    
    btn.disabled = (mods === 0 || hasErrors);
    document.getElementById('mod-count').innerHTML = mods > 0 ? `<strong>${mods}</strong> changement(s)` : "Aucun changement";
}

document.getElementById('pSearch').addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('.modern-card').forEach(card => {
        card.style.display = card.dataset.name.includes(term) ? 'block' : 'none';
    });
});
</script>