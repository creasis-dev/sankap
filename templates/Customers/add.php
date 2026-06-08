<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="customers form content">
            <?= $this->Form->create($customer) ?>
            <fieldset>
                <legend><?= __('Ajouter un Client (Global)') ?></legend>
                <div class="row">
                    <div class="column"><?= $this->Form->control('last_name', ['label' => __('Nom du Client')]) ?></div>
                    <div class="column"><?= $this->Form->control('phone', ['label' => 'Téléphone']) ?></div>
                    <div class="column"><?= $this->Form->control('discount_enabled', ['label' => __('Accorder les ristournes')]) ?></div>
                </div>
                
                <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-top: 15px;">
                    <label><strong><?= __('Assigner aux Agences :') ?></strong></label>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 10px;">
                        <?= $this->Form->control('agency_ids', [
                            'type' => 'select',
                            'multiple' => 'checkbox',
                            'options' => $agencies,
                            'label' => false
                        ]) ?>
                    </div>
                </div>
            </fieldset>
            <?= $this->Form->button(__('Enregistrer le Client'), ['class' => 'button']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>