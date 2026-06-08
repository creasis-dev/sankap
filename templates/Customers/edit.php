<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="customers form content">
            <?= $this->Form->create($customer) ?>
            <div class="dashboard-header" style="display:flex; justify-content:space-between; margin-bottom:20px;">
                <h3><i class="fas fa-user-edit"></i> <?= __('Modifier le Client (Global)') ?></h3>
                <div><?= $this->Html->link(__('Annuler'), ['action' => 'index'], ['class' => 'button button-outline']) ?></div>
            </div>

            <fieldset style="border:1px solid #eee; padding:20px; border-radius:8px;">
                <legend><?= __('Informations Générales') ?></legend>
                <div class="row">
                    <div class="column"><?= $this->Form->control('last_name', ['label' => 'Nom complet']) ?></div>
                    <div class="column"><?= $this->Form->control('phone', ['label' => 'Téléphone']) ?></div>
                    <div class="column">
                        <?= $this->Form->control('discount_enabled', [
                                                            'type' => 'checkbox',
                                                            'label' => __('Peut recevoir des ristournes'),
                                                            'required' => false,
                                                            'val' => $customer->discount_enabled
                                                        ]) ?>
                    </div>
                </div>
                <?= $this->Form->control('email', ['label' => 'Email']) ?>
                <?= $this->Form->control('address', ['label' => 'Adresse', 'type' => 'textarea', 'rows' => 2]) ?>
            </fieldset>

            <fieldset style="margin-top:20px; border:1px solid #e3f2fd; background:#f9fcff; padding:20px; border-radius:8px;">
                <legend style="color:#1976d2; font-weight:bold;"><?= __('Accès Agences') ?></legend>
                <p style="font-size:0.8rem; color:#666;">Cochez les agences où ce client est autorisé à effectuer des achats.</p>
                <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:10px;">
                    <?= $this->Form->control('agencies._ids', [
                        'type' => 'select',
                        'multiple' => 'checkbox',
                        'options' => $agencies,
                        'label' => false
                    ]) ?>
                </div>
            </fieldset>

            <?= $this->Form->button(__('Enregistrer les modifications'), ['class' => 'button', 'style' => 'margin-top:20px;']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>