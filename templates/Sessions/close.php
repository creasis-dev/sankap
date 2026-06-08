<?php
/** 
 * @var \App\Model\Entity\Session $session 
 * @var float $expectedBalance
 * @var float $totalPayments
 * @var float $totalExpenses
 * @var bool $isManager
 */
?>
<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="sessions form content" style="border: 0.1rem solid #dcdcdc; border-radius: 0.6rem; padding: 2.5rem; background: #fff;">
                
                <h3 style="font-weight: 600; color: #d32f2f; margin-bottom:0.5rem;">
                    <i class="fa-solid fa-lock" style="margin-right: 0.8rem;"></i>Fermeture Sécurisée de Caisse
                </h3>
                
                <!-- ALERTE MANAGER SÉCURISÉE -->
                <?php if ($isManager && (int)$session->user_id !== (int)$this->getRequest()->getSession()->read('Auth.id')): ?>
                    <div style="background: #fff3e0; border-left: 0.4rem solid #ff9800; padding: 1rem 1.5rem; border-radius: 0.4rem; margin-bottom: 2rem; font-size: 1.3rem; color: #e65100;">
                        <i class="fa-solid fa-triangle-exclamation" style="margin-right: 0.5rem;"></i>
                        <strong>Action de Supervision :</strong> Vous êtes sur le point de clôturer la session de l'agent <strong><?= h($session->agent_name) ?></strong>.
                    </div>
                <?php else: ?>
                    <p style="color: #616161; font-size:1.3rem;">Agent responsable : <strong>Moi-même</strong></p>
                <?php endif; ?>

                <p style="color: #757575;">Ouverte depuis le : <strong><?= $session->opening_date->format('d/m/Y à H:i') ?></strong></p>
                <hr style="border:0; border-top: 0.1rem solid #eceff1; margin-bottom: 2rem;">

                <!-- GRILLE DE COMPTABILITÉ -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(20rem, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
                    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 0.4rem; border-left: 0.4rem solid #607d8b;">
                        <small style="text-transform: uppercase; color: #757575; font-weight: 600; font-size: 1.1rem;">Fond de Caisse Initial</small>
                        <div style="font-size: 1.8rem; font-weight: bold; color: #212121;"><?= number_format($session->opening_balance, 2, ',', ' ') ?> F</div>
                    </div>
                    <div style="background: #e8f5e9; padding: 1.5rem; border-radius: 0.4rem; border-left: 0.4rem solid #2e7d32;">
                        <small style="text-transform: uppercase; color: #2e7d32; font-weight: 600; font-size: 1.1rem;">+ Avoirs</small>
                        <div style="font-size: 1.8rem; font-weight: bold; color: #2e7d32;">+ <?= number_format($session->total_credit_generated, 2, ',', ' ') ?> F</div>
                    </div>
                    <div style="background: #e8f5e9; padding: 1.5rem; border-radius: 0.4rem; border-left: 0.4rem solid #2e7d32;">
                        <small style="text-transform: uppercase; color: #2e7d32; font-weight: 600; font-size: 1.1rem;">+ Flux Entrants</small>
                        <div style="font-size: 1.8rem; font-weight: bold; color: #2e7d32;">+ <?= number_format($totalPayments, 2, ',', ' ') ?> F</div>
                    </div>
                    <div style="background: #ffebee; padding: 1.5rem; border-radius: 0.4rem; border-left: 0.4rem solid #d32f2f;">
                        <small style="text-transform: uppercase; color: #d32f2f; font-weight: 600; font-size: 1.1rem;">- Flux Sortants</small>
                        <div style="font-size: 1.8rem; font-weight: bold; color: #d32f2f;">- <?= number_format($totalExpenses, 2, ',', ' ') ?> F</div>
                    </div>
                </div>

                <div style="background: #f1f8ff; padding: 2rem; border-radius: 0.6rem; text-align: center; margin-bottom: 3rem; border: 0.1rem dashed #0366d6;">
                    <span style="font-weight: 600; text-transform: uppercase; color: #0366d6; font-size: 1.2rem;">Solde Théorique Exigé</span>
                    <h2 style="margin: 0.5rem 0 0 0; font-weight: 800; color: #05264c; font-size: 3rem;"><?= number_format($expectedBalance, 2, ',', ' ') ?> <span style="font-size: 1.4rem; font-weight: 400;">FCFA</span></h2>
                </div>

                <!-- FORMULAIRE -->
                <?= $this->Form->create($session) ?>
                <fieldset style="border: 0; padding: 0; margin-bottom: 2rem;">
                    <legend style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem;"><i class="fa-solid fa-calculator" style="margin-right:0.5rem;"></i>Résultat du Comptage Physique de l'Encaisse</legend>
                    <?php
                        echo $this->Form->control('closing_balance', [
                            'label' => 'Montant réel physique trouvé dans le tiroir-caisse *',
                            'placeholder' => 'Saisir les espèces comptées',
                            'required' => true,
                            'type' => 'number',
                            'step' => '0.01',
                            'value' => (float)$expectedBalance
                        ]);
                    ?>
                </fieldset>
                
                <div style="display: flex; justify-content: space-between; align-items:center;">
                    <?= $this->Html->link(__('Retour'), ['action' => 'index'], ['class' => 'button button-clear', 'style' => 'color:#757575;']) ?>
                    <?= $this->Form->button($isManager ? __('Forcer la clôture de caisse') : __('Valider et Fermer ma Caisse'), ['class' => 'button', 'style' => 'background-color: #d32f2f; border-color: #d32f2f; font-weight: bold; height: 4.5rem; line-height: 4.5rem;']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>