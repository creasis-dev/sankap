
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="customers form content">
            <?= $this->Form->create($customer) ?>
            <fieldset>
                <legend><?= __('Nouveau Client Agence') ?></legend>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> <?= __('Le client sera automatiquement rattaché à votre point de vente.') ?>
                </div>
                <?= $this->Form->control('last_name', ['label' => 'Nom Complet']) ?>
                <?= $this->Form->control('phone', ['label' => 'Téléphone']) ?>
                <?= $this->Form->control('address', ['label' => 'Adresse (Optionnel)']) ?>
                <?= $this->Form->control('discount_enabled', ['label' => __('Accorder les ristournes')]) ?>
            </fieldset>
            <?= $this->Form->button(__('Créer le Client'), ['class' => 'button']) ?>
            <?= $this->Html->link(__('Annuler'), ['action' => 'restricted'], ['class' => 'button button-outline']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>