<div class="row">
    <?= $this->element('Production/sidebar') ?>
    <div class="column column-80">
        <?= $this->Form->create($production, ['id' => 'production-form']) ?>
        
        <div class="sticky-header" style="position: sticky; top: 0; z-index: 100; background: #f4f7f6; padding-bottom: 10px;">
            <div class="header-card" style="background: #2c3e50; color: white; padding: 20px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 style="margin:0; font-size: 1.2rem;"><i class="fas fa-calculator"></i> Bilan de Sortie</h2>
                    <span id="total-qty-badge" style="background: #34495e; padding: 4px 10px; border-radius: 4px; font-size: 0.8rem;">0 produits</span>
                </div>
                <div style="display: flex; gap: 40px;">
                    <div class="stat-item">
                        <small style="display:block; opacity: 0.7;">POIDS TOTAL</small>
                        <span id="total-weight-display" style="font-size: 1.6rem; font-weight: 800; color: #2ecc71;">0 <small>g</small></span>
                    </div>
                    <div class="stat-item">
                        <small style="display:block; opacity: 0.7;">VALEUR TOTALE</small>
                        <span id="total-price-display" style="font-size: 1.6rem; font-weight: 800; color: #f1c40f;">0 <small>FCFA</small></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; border: 1px dashed #bdc3c7;">
            <div class="row">
                <div class="column">
                    <?= $this->Form->control('dough_value', ['label' => 'Valeur de la pâte (f cfa)', 'type' => 'number', 'placeholder' => 'Ex: 50000', 'readonly' => true]) ?>
                </div>
                <div class="column">
                    <?= $this->Form->control('note', ['label' => 'Note / Observation', 'rows' => 1, 'placeholder' => 'Ex: Légère surcuisson...']) ?>
                </div>
            </div>
        </div>

        <div class="products-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px;">
            <?php foreach ($agencyProducts as $key => $ap): ?>
            <div class="product-card" data-weight="<?= $ap->mass_grams ?>" data-price="<?= $ap->price ?>" style="background: white; border-radius: 10px; padding: 15px; border: 2px solid #eee;">
                <div style="font-weight: bold; margin-bottom: 10px; height: 40px; overflow: hidden;"><?= h($ap->product->name) ?></div>
                
                <?= $this->Form->hidden("productions_products.{$key}.product_id", ['value' => $ap->product->id]) ?>
                
                <div style="display: flex; align-items: center; justify-content: space-between; background: #f1f2f6; border-radius: 8px; padding: 5px;">
                    <button type="button" onclick="updateQty(this, -1)" style="border:none; background:#e74c3c; color:white; width:30px; height:30px; border-radius:5px;">-</button>
                    <?= $this->Form->control("productions_products.{$key}.quantity", [
                        'type' => 'number', 'label' => false, 'value' => 0, 'class' => 'qty-input',
                        'style' => 'width:60px; text-align:center; border:none; background:transparent; font-weight:bold; font-size:1.2rem;'
                    ]) ?>
                    <button type="button" onclick="updateQty(this, 1)" style="border:none; background:#27ae60; color:white; width:30px; height:30px; border-radius:5px;">+</button>
                </div>
                <div style="margin-top: 10px; font-size: 0.75rem; color: #7f8c8d; display: flex; justify-content: space-between;">
                    <span><?= number_format($ap->selling_price, 0) ?> F</span>
                    <span class="row-subtotal" style="font-weight: bold; color: #2c3e50;">0 F</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="margin-top: 30px; text-align: right;">
            <button type="submit" class="button" style="background: #27ae60; border: none; padding: 20px 60px; font-size: 1.2rem; border-radius: 10px; box-shadow: 0 10px 20px rgba(39, 174, 96, 0.2);">
                <i class="fas fa-save"></i> CLÔTURER LA FOURNÉE
            </button>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>

<script>
function updateQty(btn, delta) {
    const input = btn.parentElement.querySelector('.qty-input');
    let val = parseInt(input.value) || 0;
    input.value = Math.max(0, val + delta);
    refreshTotals(); // Appelle la mise à jour des totaux
}

function refreshTotals() {
    let totalW = 0;
    let totalP = 0;
    let totalQ = 0;

    document.querySelectorAll('.product-card').forEach(card => {
        const qty = parseInt(card.querySelector('.qty-input').value) || 0;
        const weight = parseFloat(card.dataset.weight) || 0;
        const price = parseFloat(card.dataset.price) || 0;
        
        const subtotal = qty * price;
        card.querySelector('.row-subtotal').textContent = new Intl.NumberFormat().format(subtotal) + ' F';
        
        totalW += (qty * weight);
        totalP += subtotal;
        totalQ += qty;
    });

    document.getElementById('total-weight-display').innerHTML = totalW.toFixed(0) + ' <small>g</small>';
    document.getElementById('total-price-display').innerHTML = new Intl.NumberFormat().format(totalP) + ' <small>FCFA</small>';
    document.getElementById('dough-value').value = new totalP;
    document.getElementById('total-qty-badge').textContent = totalQ + ' produits';
}

// Initialisation au chargement
document.addEventListener('DOMContentLoaded', refreshTotals);
// Écoute aussi la saisie manuelle au clavier
document.querySelectorAll('.qty-input').forEach(i => i.addEventListener('input', refreshTotals));
</script>