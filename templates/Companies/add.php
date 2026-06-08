<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Company $company
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Liste des entreprises'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="companies form content">
            <?= $this->Form->create($company) ?>
            <fieldset>
                <legend><?= __('Ajout d\'une nouvelle entreprise') ?></legend>
                <div class="row">
                    <div class="column">
                        <?php 
                            echo $this->Form->control('last_name', [
                                'label' => __('Nom du propriétaire'),
                                'placeholder' => __('Ex: BOUTCHOUANG'),
                                'type' => 'text',
                                'required' => true
                            ]);
                            echo $this->Form->control('first_name', [
                                'label' => __('Prénom du propriétaire'),
                                'placeholder' => __('Ex: Armand'),
                                'type' => 'text'
                            ]);
                            echo $this->Form->control('username', [
                                'label' => __('Nom d\'utilisateur'),
                                'placeholder' => __('Ex: armand'),
                                'type' => 'text',
                                'required' => true
                            ]);
                            echo $this->Form->control('email', [
                                'label' => __('Votre adresse email'),
                                'placeholder' => __('Ex: armand@app.snk'),
                                'type' => 'email',
                                'required' => true
                            ]);
                            echo $this->Form->control('owner_phone', [
                                'label' => __('Votre numero de téléphone'),
                                'placeholder' => __('Ex: 695582778'),
                                'type' => 'text',
                                'required' => false
                            ]);
                            echo $this->Form->control('password', [
                                'label' => __('Votre mot de passe'),
                                'placeholder' => __('******'),
                                'type' => 'password',
                                'required' => true
                            ]);
                            echo $this->Form->control('confirm_password', [
                                'label' => __('Veuillez confirmer svp'),
                                'placeholder' => __('******'),
                                'type' => 'password',
                                'required' => true
                            ]);
                        ?>
                    </div>
                    <div class="column">
                        <?php
                            echo $this->Form->control('name', [
                                'label' => __('Nom de l\'entreprise'),
                                'required' => true,
                            ]);
                            echo $this->Form->control('rccm', [
                                'label' => __('Régistre dde commerce'),
                                'required' => true,
                            ]);
                            echo $this->Form->control('nui', [
                                'label' => __('Numéro d\'identification'),
                                'required' => true,
                            ]);
                            echo $this->Form->control('sector', [
                                'label' => __('Secteur d\'activité'),
                                'required' => true,
                            ]);
                            echo $this->Form->control('legal_form', [
                                'label' => __('Forme juridique'),
                                'required' => true,
                            ]);
                            echo $this->Form->control('headquarters', [
                                'label' => __('Adresse du siège'),
                                'required' => true,
                            ]);
                        ?>
                    </div>
                </div>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
