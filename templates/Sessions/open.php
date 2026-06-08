<?php
/** 
 * @var \App\Model\Entity\Session $sessionEntity 
 * @var float $defaultOpeningBalance
 * @var \App\Model\Entity\Session|null $lastSession
 */
?>
<div class="row">
    <?= $this->element('Finance/sidebar') ?>
    <div class="column column-80">
        <div class="row" style="margin-top: 2rem;">
                <div class="sessions form content" style="border: 0.1rem solid #dcdcdc; border-radius: 0.6rem; padding: 3rem; background: #fff; box-shadow: 0 0.4rem 0.6rem rgba(0,0,0,0.05);">
                    
                    <h3 style="font-weight: 600; color: #2e7d32; margin-bottom: 0.5rem;">
                        <i class="fa-solid fa-door-open" style="margin-right: 0.8rem;"></i>Prise de Service : Ouverture de Caisse
                    </h3>
                    <p style="color: #757575; font-size: 1.4rem;">Veuillez configurer et confirmer les paramètres de votre nouvelle session de travail.</p>
                    
                    <hr style="border:0; border-top: 0.1rem solid #eceff1; margin-bottom: 2.5rem;">

                    <!-- RAPPEL COMPTABLE DE LA SESSION PRÉCÉDENTE -->
                    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 0.4rem; margin-bottom: 2.5rem; border-left: 0.4rem solid #607d8b; font-size: 1.3rem;">
                        <strong style="color: #455a64; display: block; margin-bottom: 0.5rem;"><i class="fa-solid fa-clock-rotate-left" style="margin-right: 0.5rem;"></i>Historique de votre dernière session :</strong>
                        <?php if ($lastSession): ?>
                            * Clôturée le : <strong><?= $lastSession->closing_date->format('d/m/Y à H:i') ?></strong><br>
                            * Solde de fermeture laissé en caisse : <strong style="color: #2e7d32;"><?= number_format($lastSession->closing_balance, 2, ',', ' ') ?> FCFA</strong>
                        <?php else: ?>
                            * Aucune session précédente trouvée pour votre compte. Le solde initial recommandé est de 0 FCFA.
                        <?php endif; ?>
                    </div>

                    <!-- FORMULAIRE -->
                    <?= $this->Form->create($session) ?>
                    <fieldset style="border: 0; padding: 0; margin-bottom: 2rem;">
                        
                        <!-- CHAMP 1 : DATE ET HEURE D'OUVERTURE (Modifiable / Antidatable) -->
                        <div class="input datetime required">
                            <label for="opening-date" style="font-weight: 600;">Date et Heure d'ouverture de la session *</label>
                            <p style="font-size: 1.2rem; color: #9e9e9e; margin-top: -0.5rem; margin-bottom: 0.5rem;">
                                Vous pouvez modifier ce champ pour antidater l'ouverture. Les dates futures ne sont pas acceptées.
                            </p>
                            <input 
                                type="datetime-local" 
                                name="opening_date" 
                                id="opening-date" 
                                required="required"
                                value="<?= date('Y-m-d\TH:i') ?>" 
                                max="<?= date('Y-m-d\TH:i') ?>"
                                style="margin-bottom: 2rem;"
                            >
                        </div>

                        <!-- CHAMP 2 : CONFIRMATION DU SOLDE D'OUVERTURE -->
                        <?php
                            echo $this->Form->control('opening_balance', [
                                'label' => 'Confirmer le solde d\'ouverture (Fond de caisse attendu) *',
                                'type' => 'number',
                                'step' => '0.01',
                                'required' => true,
                                'readonly' => true,
                                'value' => $defaultOpeningBalance, // Rempli automatiquement par le solde précédent
                                'placeholder' => 'Ex: 25000',
                            ]);
                        ?>
                        <p style="font-size: 1.2rem; color: #616161; margin-top: -1rem; margin-bottom: 2rem; italic">
                            <i class="fa-solid fa-circle-info text-primary"></i> Ce montant correspond par défaut au solde de clôture de votre service précédent. Veuillez recompter vos espèces physiques pour confirmer.
                        </p>

                    </fieldset>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 3rem;">
                        <?= $this->Html->link(__('Annuler'), ['controller' => 'FinanceDashboard', 'action' => 'index'], ['class' => 'button button-clear', 'style' => 'color: #757575;']) ?>
                        <?= $this->Form->button(__('Valider et Ouvrir la Caisse'), ['class' => 'button', 'style' => 'background-color: #2e7d32; border-color: #2e7d32; font-weight: bold; height: 4.5rem; line-height: 4.5rem; padding: 0 3rem;']) ?>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
        </div>
    </div>
</div>