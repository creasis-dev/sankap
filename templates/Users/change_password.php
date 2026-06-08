<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>

<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="password-wrapper">
            <div class="form-card shadow-card">
                
                <!-- EN-TÊTE -->
                <div class="form-header">
                    <div class="icon-shield">
                        <i class="fas fa-lock-open"></i>
                    </div>
                    <h1>Sécurité du compte</h1>
                    <p>Modifier votre mot de passe d'accès</p>
                </div>

                <hr class="divider">

                <!-- FORMULAIRE -->
                <?= $this->Form->create($user, ['class' => 'responsive-form']) ?>
                    
                    <div class="input-group">
                        <?= $this->Form->control('current_password', [
                            'type' => 'password',
                            'label' => 'Mot de passe actuel',
                            'required' => true,
                            'placeholder' => 'Saisissez votre mot de passe actuel',
                            'templateVars' => ['class' => 'form-field']
                        ]) ?>
                    </div>

                    <div class="input-group font-info-block">
                        <?= $this->Form->control('new_password', [
                            'type' => 'password',
                            'label' => 'Nouveau mot de passe',
                            'required' => true,
                            'placeholder' => 'Minimum 8 caractères...',
                            'templateVars' => ['class' => 'form-field']
                        ]) ?>
                        <small class="help-text">Astuce : Utilisez des chiffres, lettres et symboles pour plus de sécurité.</small>
                    </div>

                    <div class="input-group">
                        <?= $this->Form->control('confirm_password', [
                            'type' => 'password',
                            'label' => 'Confirmer le nouveau mot de passe',
                            'required' => true,
                            'placeholder' => 'Répétez le nouveau mot de passe',
                            'templateVars' => ['class' => 'form-field']
                        ]) ?>
                    </div>

                    <!-- BOUTONS D'ACTION -->
                    <div class="form-actions">
                        <?= $this->Html->link(
                            'Annuler', 
                            ['action' => 'profile'], 
                            ['class' => 'btn btn-cancel']
                        ) ?>
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-save"></i> Mettre à jour
                        </button>
                    </div>

                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>
<style>
    /* ==========================================================================
       CONCEPTION MOBILE FIRST
       ========================================================================== */
    .password-wrapper { padding: 15px; display: flex; justify-content: center; font-family: system-ui, -apple-system, sans-serif; }
    .shadow-card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eef0f2; width: 100%; max-width: 500px; }
    
    /* En-tête du formulaire */
    .form-header { text-align: center; margin-bottom: 20px; }
    .icon-shield { width: 50px; height: 50px; background: #ffeaa7; color: #d63031; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; font-size: 1.3rem; }
    .form-header h1 { margin: 0; font-size: 1.4rem; color: #2d3436; }
    .form-header p { margin: 5px 0 0; color: #b2bec3; font-size: 0.9rem; }
    .divider { border: 0; border-top: 1px solid #f1f2f6; margin: 20px 0; }

    /* Formulaire et champs */
    .responsive-form { display: flex; flex-direction: column; gap: 18px; }
    .input-group { display: flex; flex-direction: column; }
    .input-group label { font-size: 0.85rem; font-weight: 600; color: #636e72; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
    
    /* Personnalisation des inputs générés par CakePHP */
    .input-group input[type="password"] { width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 6px; font-size: 1rem; color: #2d3436; transition: border-color 0.2s, box-shadow 0.2s; background: #fafafa; box-sizing: border-box; }
    .input-group input[type="password"]:focus { border-color: #74b9ff; background: #fff; box-shadow: 0 0 0 3px rgba(116, 185, 255, 0.15); outline: none; }
    .help-text { font-size: 0.75rem; color: #b2bec3; margin-top: 4px; }

    /* Boutons de soumission */
    .form-actions { display: flex; flex-direction: column-reverse; gap: 10px; margin-top: 10px; }
    .btn { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px; border-radius: 6px; font-weight: bold; font-size: 0.95rem; text-decoration: none; text-align: center; border: none; cursor: pointer; width: 100%; transition: opacity 0.2s; box-sizing: border-box; }
    .btn-cancel { background: #f1f2f6; color: #57606f; }
    .btn-submit { background: #2ed573; color: #fff; box-shadow: 0 4px 6px rgba(46, 213, 115, 0.15); }
    .btn:hover { opacity: 0.9; }

    /* ==========================================================================
       MEDIA QUERIES DESKTOP (Écrans >= 600px)
       ========================================================================== */
    @media (min-width: 600px) {
        .password-wrapper { padding: 50px 20px; }
        .shadow-card { padding: 40px; }
        
        /* Alignement horizontal des boutons en mode bureau */
        .form-actions { flex-direction: row; justify-content: flex-end; gap: 15px; }
        .btn { width: auto; padding: 10px 25px; font-size: 0.9rem; }
    }
</div>