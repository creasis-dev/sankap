<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="customers form content">
            <?= $this->Form->create($customer) ?>
            <div class="dashboard-header" style="display:flex; justify-content:space-between; margin-bottom:20px;">
                <h3><i class="fas fa-id-card"></i> <?= __('Mettre à jour le contact') ?></h3>
                <span>Client : <strong><?= h($customer->name) ?></strong></span>
            </div>

            <div class="card shadow-sm" style="padding:25px; border-radius:12px; background:#fff; border:1px solid #ddd;">
                <div class="row">
                    <div class="column"><?= $this->Form->control('name', ['label' => 'Nom / Raison Sociale']) ?></div>
                    <div class="column"><?= $this->Form->control('phone', ['label' => 'Numéro de Téléphone']) ?></div>
                    <div class="column">
                        <?= $this->Form->control('discount_enabled', [
                                                            'type' => 'checkbox',
                                                            'label' => __('Peut recevoir des ristournes'),
                                                            'required' => false,
                                                            'val' => $customer->discount_enabled
                                                        ]) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="column">
                        <?= $this->Form->control('email', ['label' => __('Adresse Email')]) ?>
                    </div>
                    <div class="column">
                        <?= $this->Form->control('debt_limit', ['label' => __('Plafond de crédit autorisé'), 'type' => 'number', 'min' => 0, 'max' => $agencyData->agency->customer_debt_limit, 'value' => $agencyData->debt_limit]) ?>
                    </div>
                </div>
                
                <?= $this->Form->control('address', ['label' => 'Adresse Physique', 'type' => 'textarea', 'rows' => 3]) ?>
                
                <div style="margin-top:20px; padding-top:20px; border-top:1px solid #eee;">
                    <?= $this->Form->button(__('Valider les changements'), ['class' => 'button']) ?>
                    <?= $this->Html->link(__('Retour'), ['action' => 'restricted'], ['class' => 'button button-outline']) ?>
                </div>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>