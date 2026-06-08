<!-- templates/Users/login.php -->
<div class="users form content">
    <?= $this->Flash->render() ?>
    <h3><?= __('Formulaire d\inscription') ?> </h3>
    <?= $this->Form->create() ?>
    <fieldset>
        <legend><?= __('Les champs avec le symboles (*) sont obligatoires') ?></legend>
        <?= $this->Form->control('first_name', [
                            'required' => false,
                            'label' => __('Prénoms')
                          ]) ?>
        <?= $this->Form->control('last_name', [
                            'required' => true,
                            'label' => __('Noms*')
                          ]) ?>
        <?= $this->Form->control('username', [
                            'required' => true,
                            'label' => __('Nom d\'utilisateur*')
                          ]) ?>
        <?= $this->Form->control('email', [
                            'required' => true,
                            'label' => __('adresse email*')
                          ]) ?>
        <?= $this->Form->control('password', [
                            'required' => true,
                            'label' => __('Mot de passe*')
                          ]) ?>
        <?= $this->Form->control('confirm_password', [
                            'required' => true,
                            'label' => __('Confirmez votre mot de passe*')
                          ]) ?>
    </fieldset>
    <?= $this->Form->button(__('S\'inscrire')); ?>
    <?= $this->Form->end() ?>

    <?= $this->Html->link(__('Se connecter'), ['action' => 'login']) ?>
</div>