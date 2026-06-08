<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\AgenciesCustomer> $credits
 * @var array $customers
 * @var array $agencies
 * @var int|null $userAgencyId
 */
?>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>

    <div class="column column-80">
		<div class="credits-index-container" style="padding: 1.5rem;">
		    
		    <!-- EN-TÊTE -->
		    <div style="margin-bottom: 1.5rem;">
		        <h2 style="margin: 0; font-size: 1.6rem; color: #2d3748;">💰 Portefeuille des Avoirs Clients</h2>
		        <p style="margin: 0; color: #718096; font-size: 0.9rem;">Suivi des soldes positifs et acomptes disponibles par client et par agence.</p>
		    </div>

		    <!-- BARRE DE MENU FILTRABLE -->
		    <div style="background: white; padding: 1.25rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 1.5rem;">
		        <?= $this->Form->create(null, ['type' => 'get', 'style' => 'display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;']) ?>
		            
		            <!-- Filtre Client (Menu déroulant ou texte) -->
		            <div style="flex: 1; min-width: 250px;">
		                <label style="display:block; margin-bottom: 0.4rem; font-size: 0.85rem; font-weight: 600; color: #4a5568;">👤 Sélectionner un Client</label>
		                <?= $this->Form->control('customer_id', [
		                    'label' => false, 
		                    'options' => $customers, 
		                    'empty' => 'Tous les clients', 
		                    'value' => $this->getRequest()->getQuery('customer_id'), 
		                    'style' => 'width:100%; padding: 0.55rem; border: 1px solid #cbd5e0; border-radius: 6px; background:#fff;'
		                ]) ?>
		            </div>

		            <!-- Filtre Agence : Affiché uniquement si l'user connecté a un droit global (agency_id IS null) -->
		            <?php if ($userAgencyId === null): ?>
		                <div style="width: 250px;">
		                    <label style="display:block; margin-bottom: 0.4rem; font-size: 0.85rem; font-weight: 600; color: #4a5568;">🏢 Agence (Vue Générale)</label>
		                    <?= $this->Form->control('agency_id', [
		                        'label' => false, 
		                        'options' => $agencies, 
		                        'empty' => 'Toutes les agences', 
		                        'value' => $this->getRequest()->getQuery('agency_id'), 
		                        'style' => 'width:100%; padding: 0.55rem; border: 1px solid #cbd5e0; border-radius: 6px; background:#fff;'
		                    ]) ?>
		                </div>
		            <?php else: ?>
		                <!-- Mode Agence unique : On affiche l'info de manière figée -->
		                <div style="width: 200px;">
		                    <label style="display:block; margin-bottom: 0.4rem; font-size: 0.85rem; font-weight: 600; color: #a0aec0;">🏢 Agence Actuelle</label>
		                    <input type="text" value="<?= h($agencies[$userAgencyId] ?? 'Mon Agence') ?>" disabled style="width:100%; padding: 0.55rem; border: 1px solid #e2e8f0; border-radius: 6px; background:#f7fafc; color:#718096;">
		                </div>
		            <?php endif; ?>

		            <!-- Boutons d'action du menu -->
		            <div style="display: flex; gap: 0.5rem;">
		                <button type="submit" style="background: #3182ce; color: white; border: none; padding: 0.55rem 1.5rem; border-radius: 6px; cursor: pointer; font-weight: 600; transition: background 0.2s;">
		                    🔍 Appliquer
		                </button>
		                
		                <?php if ($this->getRequest()->getQuery()): ?>
		                    <?= $this->Html->link('✖ Réinitialiser', ['action' => 'listCredits'], [
		                        'style' => 'background: #edf2f7; color: #4a5568; padding: 0.55rem 1rem; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600; border: 1px solid #cbd5e0; display: inline-flex; align-items: center;'
		                    ]) ?>
		                <?php endif; ?>
		            </div>

		        <?= $this->Form->end() ?>
		    </div>

		    <!-- GRILLE D'AFFICHAGE DES AVOIRS -->
		    <div style="background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
		        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
		            <thead>
		                <tr style="background: #f7fafc; border-bottom: 2px solid #e2e8f0; color: #4a5568; font-weight: 700;">
		                    <th style="padding: 1rem;">Client</th>
		                    <th style="padding: 1rem;">Téléphone / Code</th>
		                    <th style="padding: 1rem;">Agence rattachée</th>
		                    <th style="padding: 1rem; text-align: right;">Reste Dû (Dette)</th>
		                    <th style="padding: 1rem; text-align: right; color: #2b6cb0;">Solde Avoir (Disponible)</th>
		                    <th style="padding: 1rem; text-align: center;">Actions</th>
		                </tr>
		            </thead>
		            <tbody>
		                <?php if ($credits->isEmpty()): ?>
		                    <tr>
		                        <td colspan="6" style="padding: 3rem; text-align: center; color: #a0aec0;">
		                            ℹ️ Aucun client ne possède d'avoir disponible pour les critères sélectionnés.
		                        </td>
		                    </tr>
		                <?php else: ?>
		                    <?php foreach ($credits as $relation): ?>
		                        <tr style="border-bottom: 1px solid #edf2f7; transition: background 0.1s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='transparent'">
		                            <td style="padding: 1rem; font-weight: 600; color: #2d3748;">
		                                👤 <?= h($relation->customer->name) ?>
		                            </td>
		                            <td style="padding: 1rem; color: #718096; font-family: monospace;">
		                                <?= h($relation->customer->phone ?: 'Pas de numéro') ?>
		                            </td>
		                            <td style="padding: 1rem;">
		                                <span style="background: #e2e8f0; color: #4a5568; padding: 0.2rem 0.6rem; border-radius: 4px; font-size: 0.8rem; font-weight: 600;">
		                                    🏢 <?= h($relation->agency->name) ?>
		                                </span>
		                            </td>
		                            <td style="padding: 1rem; text-align: right; color: #e53e3e; font-weight: 500;">
		                                <?= number_format($relation->amount_due, 0, ',', ' ') ?> F
		                            </td>
		                            <td style="padding: 1rem; text-align: right; font-weight: 700; font-size: 1.05rem; color: #2f855a; background: #f0fff4;">
		                                <?= number_format($relation->credit_balance, 0, ',', ' ') ?> F
		                            </td>
		                            <td style="padding: 1rem; text-align: center;">
		                                <!-- Bouton d'action pour utiliser directement l'avoir -->
		                                <?= $this->Form->postLink(
																									    '⚡ Imputer l\'avoir',
																									    ['controller' => 'Payments', 'action' => 'imputer', $relation->customer->uuid],
																									    [
																									        'confirm' => __('Êtes-vous sûr de vouloir imputer les avoirs de {0} sur ses dettes ?', $relation->customer->name),
																									        'class' => 'btn-imputer',
																									        'style' => 'background: #2b6cb0; color: white; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 0.85rem; border: none; cursor: pointer;'
																									    ]
																									) ?>
																									
																</td>
		                        </tr>
		                    <?php endforeach; ?>
		                <?php endif; ?>
		            </tbody>
		        </table>
		    </div>
		</div>
	</div>
</div>