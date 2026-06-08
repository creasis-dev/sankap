<?php
/**
 * @var \App\Model\Entity\Payment $payment
 * @var \App\Model\Entity\Order $order
 * @var array $paymentMethods
 * @var array $user
 */
?>

<style>
    .manager-container { max-width: 540px; margin: 0 auto; background: #f7fafc; min-height: 100vh; padding-bottom: 5rem; font-family: system-ui, -apple-system, sans-serif; }
    .manager-alert-bar { background: #feebc8; border-bottom: 2px solid #f6ad55; color: #c05621; padding: 0.75rem 1rem; font-size: 0.85rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem; }
    .back-header { background: #ffffff; padding: 1rem; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 1rem; }
    .back-link { color: #4a5568; text-decoration: none; font-size: 1.2rem; padding: 0.5rem 0; }
    
    .info-panel { background: #ffffff; margin: 1rem; padding: 1rem; border-radius: 0.75rem; border: 1px solid #e2e8f0; }
    .form-card { background: #ffffff; margin: 1rem; padding: 1.25rem; border-radius: 0.75rem; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    
    .form-group { margin-bottom: 1.25rem; }
    .form-group label { display: block; font-weight: 700; color: #2d3748; margin-bottom: 0.4rem; font-size: 0.9rem; }
    .touch-input { width: 100%; height: 3rem; border-radius: 0.5rem; border: 1px solid #cbd5e0; padding: 0 0.8rem; font-size: 1rem; background-color: #fff; box-sizing: border-box; }
    .touch-input:focus { border-color: #dd6b20; outline: none; box-shadow: 0 0 0 3px rgba(221, 107, 32, 0.15); }
    
    .btn-submit-manager { background: #dd6b20; color: white; border: none; border-radius: 0.5rem; height: 3.5rem; width: 100%; font-weight: 800; display: flex; align-items: center; justify-content: center; gap: 0.5rem; font-size: 1.05rem; cursor: pointer; margin-top: 1.5rem; }
    .btn-submit-manager:active { background: #c05621; transform: scale(0.98); }
    
    .badge-manager { background: #c05621; color: white; padding: 0.2rem 0.5rem; border-radius: 0.25rem; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 800; }
</style>

<div class="row">
    <?= $this->element('sidebar') ?>

    <div class="column column-80">
        <div class="manager-container">
            
            <div class="manager-alert-bar">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Espace Sécurisé : Rôle Actuel [<?= strtoupper(h($user['role'])) ?>]</span>
                <span class="badge-manager">Manager</span>
            </div>

            <div class="back-header">
                <a href="<?= $this->Url->build(['controller' => 'Customers', 'action' => 'pendingOrders']) ?>" class="back-link">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h1 style="margin: 0; font-size: 1.2rem; font-weight: 800; color: #1a202c;">Paiement Antidaté</h1>
            </div>

            <div class="info-panel">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                    <div>
                        <small style="color: #a0aec0; font-weight: 700; font-size: 0.75rem;">COMMANDE N° <?= h($order->code) ?></small>
                        <h3 style="margin: 0.1rem 0; font-size: 1.1rem; font-weight: 700; color: #2d3748;">
                            <?= h($order->customer->last_name . ' ' . $order->customer->first_name) ?>
                        </h3>
                        <small style="color: #718096;"><i class="fa-solid fa-building"></i> Agence : <?= h($order->agency->name) ?></small>
                    </div>
                    <div style="text-align: right;">
                        <small style="font-size: 0.7rem; color: #a0aec0; text-transform: uppercase; font-weight: 600;">Reste net dû</small>
                        <div style="color: #e53e3e; font-size: 1.3rem; font-weight: 800;"><?= number_format((float)$order->amount_due, 0, ',', ' ') ?> F</div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <?= $this->Form->create($payment) ?>
                    
                    <div class="form-group">
                        <label for="date-paid">📅 Date d'encaissement effective (Antidate)</label>
                        <?= $this->Form->control('date_paid', [
                            'type' => 'date',
                            'label' => false,
                            'required' => true,
                            'class' => 'touch-input',
                            'max' => date('Y-m-d'), // Empêche de choisir une date dans le futur
                            'value' => date('Y-m-d') // Par défaut au jour J
                        ]) ?>
                    </div>

                    <div class="form-group">
                        <label for="amount">💰 Montant versé (en Francs CFA)</label>
                        <?= $this->Form->control('amount', [
                            'type' => 'number',
                            'label' => false,
                            'required' => true,
                            'min' => 1,
                            'max' => $order->amount_due, // Sécurité UI : on ne peut pas encaisser plus que le reste dû
                            'placeholder' => 'Ex: ' . $order->amount_due,
                            'class' => 'touch-input'
                        ]) ?>
                    </div>

                     <!-- CHAMP MODE DE PAIEMENT DYNAMIQUE -->
                    <div class="form-group">
                        <label for="payment-method-id">💳 Mode de règlement</label>
                        <?= $this->Form->control('payment_method_id', [ // Changé en payment_method_id pour correspondre à votre FK
                            'type' => 'select',
                            'options' => $paymentMethods,
                            'empty' => '👉 Choisir le mode de paiement...',
                            'label' => false,
                            'required' => true,
                            'class' => 'touch-input'
                        ]) ?>
                    </div>

                    <div class="form-group">
                        <label for="reference">🔍 N° de Pièce / Réf. Transaction (Optionnel)</label>
                        <?= $this->Form->control('reference', [
                            'type' => 'text',
                            'label' => false,
                            'placeholder' => 'Ex: Id Orange Money, N° chèque...',
                            'class' => 'touch-input'
                        ]) ?>
                    </div>

                    <button type="submit" class="btn-submit-manager">
                        <i class="fa-solid fa-check-double"></i> Confirmer l'encaissement
                    </button>

                <?= $this->Form->end() ?>
            </div>

        </div>
    </div>
</div>