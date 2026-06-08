<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Till $till
 * @var array $movements
 * @var string $dateA
 * @var string $dateB
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
    
    <div class="column column-80">
        <div class="tills journal content">
            
            <div class="breadcrumb" style="margin-bottom: 15px;">
                <?= $this->Html->link(
                    sprintf('<i class="fas fa-arrow-left"></i> Retour à la fiche caisse : %s', h($till->name)), 
                    ['action' => 'view', $till->uuid], 
                    ['escape' => false, 'class' => 'back-link']
                ) ?>
            </div>

            <div class="dashboard-header-banner" style="background: #2c3e50; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h2 style="color: white; margin: 0;"><i class="fas fa-book"></i> Livre de Caisse & Journal des Mouvements</h2>
                <p style="margin: 5px 0 0 0; opacity: 0.8;">Extraction rigoureuse et chronologique • Caisse : <strong><?= h($till->name) ?></strong></p>
            </div>

            <div class="content-section" style="background: #f8fafc; padding: 15px; border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 20px;">
                <?= $this->Form->create(null, ['type' => 'get', 'style' => 'display: flex; gap: 15px; align-items: flex-end; margin: 0;']) ?>
                    <div style="flex: 1;">
                        <?= $this->Form->control('date_a', [
                            'type' => 'date', 
                            'label' => ['text' => 'Du (Date A) *', 'style' => 'font-weight: bold; font-size: 0.85rem;'], 
                            'required' => true, 
                            'value' => $dateA
                        ]) ?>
                    </div>
                    <div style="flex: 1;">
                        <?= $this->Form->control('date_b', [
                            'type' => 'date', 
                            'label' => ['text' => 'Au (Date B) *', 'style' => 'font-weight: bold; font-size: 0.85rem;'], 
                            'required' => true, 
                            'value' => $dateB
                        ]) ?>
                    </div>
                    <div>
                        <?= $this->Form->button('<i class="fas fa-search"></i> Extraire le journal', ['type' => 'submit', 'class' => 'button', 'escape' => false, 'style' => 'margin:0;']) ?>
                    </div>
                <?= $this->Form->end() ?>
            </div>

            <div class="content-section" style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #eee;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                    <thead>
                        <tr style="background: #2c3e50; color: white;">
                            <th style="padding: 12px 10px; color: white;">Date & Heure</th>
                            <th style="padding: 12px 10px; color: white;">Référence</th>
                            <th style="padding: 12px 10px; color: white;">Opération</th>
                            <th style="padding: 12px 10px; color: white;">Libellé / Note</th>
                            <th style="padding: 12px 10px; text-align: right; color: white;">Débit (Entrées +)</th>
                            <th style="padding: 12px 10px; text-align: right; color: white;">Crédit (Sorties -)</th>
                            <th style="padding: 12px 10px; text-align: right; color: white;">Solde Progressif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $runningBalance = 0.0; 
                        if (!empty($movements)): 
                        ?>
                            <?php foreach ($movements as $mv): 
                                // Extraction sécurisée des montants typés
                                $debit = (float)($mv['debit'] ?? 0);
                                $credit = (float)($mv['credit'] ?? 0);
                                $runningBalance += ($debit - $credit);
                                
                                // Conversion de la date via le TimeHelper de CakePHP 5
                                $dateMouvement = $this->Time->format($mv['date_action'], 'dd/MM/yyyy HH:mm');
                            ?>
                            <tr style="border-bottom: 1px solid #edf2f7;">
                                <td style="padding: 12px 10px; color: #4a5568;">
                                    <?= h($dateMouvement) ?>
                                </td>
                                <td style="padding: 12px 10px;">
                                    <code><?= !empty($mv['reference']) ? h($mv['reference']) : '-' ?></code>
                                </td>
                                <td style="padding: 12px 10px;">
                                    <span class="journal-badge <?= strtolower(str_replace(' ', '-', (string)$mv['type_action'])) ?>">
                                        <?= h($mv['type_action']) ?>
                                    </span>
                                </td>
                                <td style="padding: 12px 10px; color: #718096; max-width: 250px;">
                                    <?= h($mv['description']) ?>
                                </td>
                                <td style="padding: 12px 10px; text-align: right; color: #2e7d32; font-weight: 500;">
                                    <?= $debit > 0 ? $this->Number->format($debit) . ' F' : '-' ?>
                                </td>
                                <td style="padding: 12px 10px; text-align: right; color: #c62828; font-weight: 500;">
                                    <?= $credit > 0 ? $this->Number->format($credit) . ' F' : '-' ?>
                                </td>
                                <td style="padding: 12px 10px; text-align: right; font-weight: bold; color: #2d3748; background: #fcfcfc;">
                                    <?= $this->Number->format($runningBalance) ?> F
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: #718096;">
                                    <i class="fas fa-folder-open fa-2x"></i><br><br>
                                    Aucun mouvement pour cette période.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<style>
    .back-link { color: #555; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
    .back-link:hover { color: #2e7d32; }
    .journal-badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
    .journal-badge.ouverture-session { background: #e3f2fd; color: #0d47a1; }
    .journal-badge.clôture-session { background: #eceff1; color: #37474f; }
    .journal-badge.encaissement { background: #e8f5e9; color: #1b5e20; }
    .journal-badge.dépense { background: #ffebee; color: #b71c1c; }
    .journal-badge.transfert-émis { background: #fff3e0; color: #e65100; }
    .journal-badge.transfert-reçu { background: #f3e5f5; color: #4a148c; }
</style>