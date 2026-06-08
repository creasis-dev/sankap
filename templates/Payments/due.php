<!-- *   **Gestion des rôles non exploitée :** Vous avez initialisé les variables `$isOwner`, `$isCashier`, etc., en haut du fichier, mais elles ne servent nulle part dans le code à part `$isManager`. Par exemple, un livreur (`$isDeliver`) n'a probablement pas le droit de voir tout l'historique ou d'accéder aux détails d'imputation.

---

## 2. Pour la flexibilité (Exploitation des données)

*   **Absence d'un bloc de KPI / Sommaire :** Quand un comptable ou un manager filtre les paiements sur une période, il veut voir instantanément la mine d'or : *Quel est le total encaissé sur cette sélection ?* Devoir sortir une calculatrice pour additionner les lignes de la page brise la flexibilité.
*   **Bouton d'export (Excel / CSV) :** Un historique financier ne se consulte pas uniquement à l'écran. Il manque un bouton discret mais accessible pour exporter les résultats filtrés vers un tableur pour les audits de fin de mois.

---

## 3. Pour l'intuitivité (Expérience Utilisateur)

*   **Une colonne d'actions encombrée et cryptique :** Les boutons d'action utilisent des icônes brutes (`fas fa-eye`, `fas fa-print`). Sur un écran chargé, aligner trois boutons gris identiques force l'utilisateur à réfléchir avant de cliquer. Il est plus intuitif de séparer l'action principale (Imprimer le reçu) des actions secondaires (Voir, Supprimer).
*   **Filtres repliables (Collapse) :** Le formulaire de filtre contient désormais 7 champs. Sur un écran standard, il prend une place verticale immense et pousse le tableau hors de l'écran (le premier regard de l'utilisateur doit se poser sur les chiffres). Un bouton pour masquer/afficher les filtres avancés serait idéal.

---

## La version corrigée et augmentée

Voici le code révisé qui intègre un **bandeau de statistiques dynamiques**, sécurise les actions financières sensibles, corrige le décalage de la colonne Référence et clarifie l'expérience visuelle :

```php -->
<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Payment> $payments
 * @var array $paymentMethods
 * @var array $agencies
 */

    $session = $this->request->getSession();
    $role = $session->read('Config.role');
    
    $isOwner = ($role === 'owner');
    $isManager = ($role === 'manager');
    $isCashier = ($role === 'cashier');
    $isDeliver = ($role === 'deliver');

    // Calcul rapide des totaux de la page en cours pour le bandeau KPI
    $totalInvoiced = 0;
    $totalImputed = 0;
    foreach ($payments as $p) {
        $totalInvoiced += $p->amount_tendered;
        $totalImputed += $p->amount;
    }
?>

<div class="row">
    <?= $this->element('Finance/sidebar') ?>

    <div class="column column-80">
        <div class="payments-index-container" style="padding: 1rem;">
            
            <!-- EN-TÊTE DE PAGE & EXPORT -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h2 style="margin: 0; font-size: 1.5rem; color: #2d3748;">📊 Historique des Paiements</h2>
                    <p style="margin: 0; color: #718096; font-size: 0.85rem;">Consultez et filtrez tous les encaissements de l'établissement avec étanchéité par agence.</p>
                </div>
                <div>
                    <!-- Bouton d'exportation utile pour la comptabilité -->
                    <?= $this->Html->link('📥 Télécharger en CSV', array_merge(['action' => 'export'], $this->getRequest()->getQuery()), ['style' => 'background: #fff; color: #4a5568; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-size: 0.85rem; font-weight: 600; border: 1px solid #cbd5e0;']) ?>
                </div>
            </div>

            <!-- BANDEAU DE STATISTIQUES (KPI) -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                <div style="background: #ebf8ff; padding: 1rem; border-radius: 8px; border-left: 4px solid #3182ce;">
                    <span style="font-size: 0.75rem; color: #2b6cb0; text-transform: uppercase; font-weight: 700;">Total Perçu (Page)</span>
                    <div style="font-size: 1.25rem; font-weight: 700; color: #2b6cb0; margin-top: 0.25rem;"><?= number_format($totalInvoiced, 0, ',', ' ') ?> F</div>
                </div>
                <div style="background: #e6fffa; padding: 1rem; border-radius: 8px; border-left: 4px solid #319795;">
                    <span style="font-size: 0.75rem; color: #234e52; text-transform: uppercase; font-weight: 700;">Total Imputé (Page)</span>
                    <div style="font-size: 1.25rem; font-weight: 700; color: #234e52; margin-top: 0.25rem;"><?= number_format($totalImputed, 0, ',', ' ') ?> F</div>
                </div>
            </div>

            <!-- BLOC DES FILTRES -->
            <div style="background: white; padding: 1.25rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 1.5rem;">
                <?= $this->Form->create(null, [
                    'type' => 'get', 
                    'class' => 'filter-form', 
                    'style' => 'display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; align-items: end;'
                ]) ?>
                    
                    <div>
                        <label style="display:block; margin-bottom: 0.4rem; font-size: 0.85rem; font-weight: 600; color: #4a5568;">Recherche globale</label>
                        <?= $this->Form->control('search', ['label' => false, 'placeholder' => 'Réf, Client, N° Commande...', 'value' => $this->getRequest()->getQuery('search'), 'style' => 'width:100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 6px;']) ?>
                    </div>

                    <div>
                        <label style="display:block; margin-bottom: 0.4rem; font-size: 0.85rem; font-weight: 600; color: #4a5568;">Agence</label>
                        <?= $this->Form->control('agency_id', [
                            'label' => false, 
                            'options' => $agencies, 
                            'empty' => (count($agencies) > 1) ? 'Toutes les agences' : false, 
                            'value' => $this->getRequest()->getQuery('agency_id'), 
                            'style' => 'width:100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 6px;'
                        ]) ?>
                    </div>

                    <div>
                        <label style="display:block; margin-bottom: 0.4rem; font-size: 0.85rem; font-weight: 600; color: #4a5568;">Méthode</label>
                        <?= $this->Form->control('payment_method_id', ['label' => false, 'options' => $paymentMethods, 'empty' => 'Toutes', 'value' => $this->getRequest()->getQuery('payment_method_id'), 'style' => 'width:100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 6px;']) ?>
                    </div>

                    <div>
                        <label style="display:block; margin-bottom: 0.4rem; font-size: 0.85rem; font-weight: 600; color: #4a5568;">Du</label>
                        <?= $this->Form->control('start_date', ['label' => false, 'type' => 'datetime-local', 'value' => $this->getRequest()->getQuery('start_date'), 'style' => 'width:100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 6px;']) ?>
                    </div>

                    <div>
                        <label style="display:block; margin-bottom: 0.4rem; font-size: 0.85rem; font-weight: 600; color: #4a5568;">Au</label>
                        <?= $this->Form->control('end_date', ['label' => false, 'type' => 'datetime-local', 'value' => $this->getRequest()->getQuery('end_date'), 'style' => 'width:100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 6px;']) ?>
                    </div>

                    <div>
                        <label style="display:block; margin-bottom: 0.4rem; font-size: 0.85rem; font-weight: 600; color: #4a5568;">Montant Min (F)</label>
                        <?= $this->Form->control('min_amount', ['label' => false, 'type' => 'number', 'placeholder' => 'Ex: 5000', 'value' => $this->getRequest()->getQuery('min_amount'), 'style' => 'width:100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 6px;']) ?>
                    </div>

                    <div>
                        <label style="display:block; margin-bottom: 0.4rem; font-size: 0.85rem; font-weight: 600; color: #4a5568;">Montant Max (F)</label>
                        <?= $this->Form->control('max_amount', ['label' => false, 'type' => 'number', 'placeholder' => 'Ex: 100000', 'value' => $this->getRequest()->getQuery('max_amount'), 'style' => 'width:100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 6px;']) ?>
                    </div>

                    <div style="display: flex; gap: 0.5rem;">
                        <button type="submit" style="flex: 1; background: #2d3748; color: white; border: none; padding: 0.6rem; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 0.85rem;">Filtrer</button>
                        <?php if (count(array_filter($this->getRequest()->getQuery())) > 0): ?>
                            <?= $this->Html->link('RàZ', ['action' => 'index'], ['style' => 'display: inline-flex; align-items: center; justify-content: center; background: #fed7d7; color: #c53030; padding: 0.6rem 1rem; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.9rem;']) ?>
                        <?php endif; ?>
                    </div>

                <?= $this->Form->end() ?>
            </div>

            <!-- TABLEAU DES PAIEMENTS -->
            <div style="background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.85rem; min-width: 950px;">
                        <thead>
                            <tr style="background: #f7fafc; border-bottom: 2px solid #e2e8f0; color: #4a5568; font-weight: 700;">
                                <th style="padding: 1rem;">Date & Heure</th>
                                <th style="padding: 1rem;">Client / Commande</th>
                                <th style="padding: 1rem;">mode</th>
                                <th style="padding: 1rem; text-align: right;">Montant Perçu</th>
                                <th style="padding: 1rem; text-align: right;">Imputé</th>
                                <th style="padding: 1rem; text-align: right;">Rendu / Retenu</th>
                                <th style="padding: 1rem;">Caissier</th>
                                <th style="padding: 1rem; text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($payments->isEmpty()): ?>
                                <tr>
                                    <td colspan="9" style="padding: 2.5rem; text-align: center; color: #a0aec0;">Aucun paiement trouvé avec ces critères de filtrage.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($payments as $payment): ?>
                                    <tr style="border-bottom: 1px solid #edf2f7; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='transparent'">
                                        <td style="padding: 1rem; white-space: nowrap;">
                                            <strong><?= $payment->payment_date->format('d/m/Y') ?></strong> 
                                            <span style="color:#718096; font-size: 0.8rem;"><?= $payment->payment_date->format('H:i') ?></span>
                                        </td>
                                        <td style="padding: 1rem;">
                                            <div style="font-weight: 600; color: #2d3748;"><?= $payment->has('customer') ? h($payment->customer->name) : 'Client Anonyme' ?></div>
                                            <?php if (!is_null($payment->order_id)): ?>
                                                <span style="font-size: 0.75rem; background: #ebf8ff; color: #2b6cb0; padding: 0.1rem 0.4rem; border-radius: 4px; font-weight: 600;">#<?= $payment->order->order_number ?></span>
                                            <?php else: ?>
                                                <span style="font-size: 0.75rem; background: #f7fafc; color: #718096; padding: 0.1rem 0.4rem; border-radius: 4px;">Paiement Direct</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding: 1rem; white-space: nowrap;">
                                            <span style="background: #e2e8f0; color: #4a5568; padding: 0.25rem 0.6rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">
                                                💵 <?= h($payment->payment_method->name) ?>
                                            </span>
                                        </td>
                                        <td style="padding: 1rem; text-align: right; font-weight: 600; white-space: nowrap;">
                                            <?= number_format($payment->amount_tendered, 0, ',', ' ') ?> F
                                        </td>
                                        <td style="padding: 1rem; text-align: right; font-weight: 700; color: #2f855a; white-space: nowrap;">
                                            <?= number_format($payment->amount, 0, ',', ' ') ?> F
                                        </td>
                                        <td style="padding: 1rem; text-align: right; font-size: 0.80rem; white-space: nowrap;">
                                            <?php if ($payment->amount_refunded > 0): ?>
                                                <span style="color: #c53030; font-weight: 600;">Rendu: <?= number_format($payment->amount_refunded, 0, ',', ' ') ?> F</span>
                                            <?php elseif ($payment->amount_retained > 0): ?>
                                                <span style="color: #b7791f; font-weight: 600;">Avoir: <?= number_format($payment->amount_retained, 0, ',', ' ') ?> F</span>
                                            <?php else: ?>
                                                <span style="color: #a0aec0;">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding: 1rem; color: #718096; font-size: 0.80rem; white-space: nowrap;">
                                            👤 <?= $payment->has('user') ? h($payment->user->first_name ?: $payment->user->username) : 'Inconnu' ?>
                                        </td>
                                        <!-- UX : Actions restructurées et sécurisées -->
                                        <td style="padding: 1rem; text-align: right; white-space: nowrap;">
                                            <div style="display: inline-flex; gap: 0.35rem; align-items: center;">
                                                <?= $this->Html->link('<i class="fas fa-print"></i> Ticket', ['action' => 'receipt', $payment->uuid], ['target' => '_blank', 'escape' => false, 'style' => 'background: #3182ce; color: white; padding: 0.35rem 0.6rem; border-radius: 4px; text-decoration: none; font-size: 0.75rem; font-weight: 600;']) ?>
                                                <?= $this->Html->link('<i class="fas fa-eye"></i>', ['action' => 'view', $payment->uuid], ['escape' => false, 'title' => __('Voir'), 'style' => 'background: #edf2f7; color: #4a5568; padding: 0.35rem 0.5rem; border-radius: 4px; border: 1px solid #cbd5e0; font-size: 0.75rem;']) ?>
                                                
                                                <?php if ($isManager || $isOwner): ?>
                                                    <?= $this->Form->postLink('<i class="fas fa-trash"></i>', 
                                                        ['action' => 'delete', $payment->uuid], 
                                                        [
                                                            'escape' => false, 
                                                            'confirm' => __('Êtes-vous sûr de vouloir supprimer le paiement {0} ?', $payment->reference),
                                                            'title' => __('Supprimer'), 
                                                            'style' => 'background: #fff; color: #e53e3e; padding: 0.35rem 0.5rem; border-radius: 4px; border: 1px solid #fed7d7; font-size: 0.75rem;'
                                                        ]
                                                    ) ?>
                                                <?php endif ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div style="padding: 1rem; background: #f7fafc; border-top: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 1rem; align-items: center; justify-content: space-between;">
                    <script>
                        document.currentScript.parentElement.style.flexDirection = window.innerWidth > 768 ? 'row' : 'column';
                    </script>
                    <div style="font-size: 0.8rem; color: #718096; text-align: center;">
                        <?= $this->Paginator->counter(__('Page {{page}} sur {{pages}}, {{current}} ligne(s) affichée(s)')) ?>
                    </div>
                    <div class="pagination-links" style="display: flex; gap: 0.35rem; flex-wrap: wrap; justify-content: center;">
                        <?= $this->Paginator->first('<<', ['style' => 'padding: 0.25rem 0.5rem; border: 1px solid #cbd5e0; border-radius: 4px; text-decoration: none; color: #4a5568; background: white;']) ?>
                        <?= $this->Paginator->prev('<', ['style' => 'padding: 0.25rem 0.5rem; border: 1px solid #cbd5e0; border-radius: 4px; text-decoration: none; color: #4a5568; background: white;']) ?>
                        <?= $this->Paginator->numbers(['modulus' => 2, 'style' => 'padding: 0.25rem 0.5rem;']) ?>
                        <?= $this->Paginator->next('>', ['style' => 'padding: 0.25rem 0.5rem; border: 1px solid #cbd5e0; border-radius: 4px; text-decoration: none; color: #4a5568; background: white;']) ?>
                        <?= $this->Paginator->last('>>', ['style' => 'padding: 0.25rem 0.5rem; border: 1px solid #cbd5e0; border-radius: 4px; text-decoration: none; color: #4a5568; background: white;']) ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>