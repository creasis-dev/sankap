<!-- templates/Users/login.php -->
<div class="users form content">
    <?= $this->Flash->render() ?>
    <h3>Authentification</h3>
    <?= $this->Form->create() ?>
    <fieldset>
        <legend><?= __('Veuillez saisir votre adresse username et votre mot de passe') ?></legend>
        <?= $this->Form->control('username', ['required' => true]) ?>
        <?= $this->Form->control('password', ['required' => true]) ?>
    </fieldset>
    <?= $this->Form->button(__('Login')); ?>
    <?= $this->Form->end() ?>

    <?= $this->Html->link(__('s\'inscrire'), ['action' => 'register']) ?>
</div>