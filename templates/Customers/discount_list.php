<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\Cake\Datasource\EntityInterface> $customers
 * @var string $role
 */
?>

<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h3>
                    <i class="fas fa-percentage"></i> 
                    <?= $role === 'owner' ? __('Suivi Global des Ristournes (Toutes Agences)') : __('Suivi des Ristournes de votre Agence') ?>
                </h3>
            </div>
            
            <div class="box-body table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th><?= __('Code / Client') ?></th>
                            <th class="text-right"><?= __('Chiffre d\'Affaires Brut') ?></th>
                            <th class="text-right" style="color: #2ecc71;"><?= __('Ristournes Cumulées') ?></th>
                            <th class="text-right" style="color: #e74c3c;"><?= __('Reste à Payer') ?></th>
                            <th class="text-center"><?= __('Actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($customers->isEmpty()): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted"><?= __('Aucune donnée financière disponible.') ?></td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($customers as $item): ?>
                            <?php
                                // Adaptation des variables selon la table d'origine (Customers ou AgenciesCustomers)
                                if ($role === 'owner') {
                                    $client = $item;
                                    $totalAmount = $item->total_amount;
                                    $discountValue = $item->discount_value;
                                    $amountDue = $item->amount_due;
                                } else {
                                    $client = $item->customer; // Entité Customer imbriquée
                                    $totalAmount = $item->total_amount;
                                    $discountValue = $item->discount_value;
                                    $amountDue = $item->amount_due;
                                }
                            ?>
                            <tr>
                                <td>
                                    <strong><?= h($client->last_name) ?></strong> <?= h($client->first_name) ?>
                                    <?php if (!empty($client->phone)): ?>
                                        <br><small class="text-muted"><i class="fas fa-phone-alt"></i> <?= h($client->phone) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right font-weight-bold">
                                    <?= $this->Number->format($totalAmount) ?> FCFA
                                </td>
                                <td class="text-right text-success font-weight-bold">
                                    <?= $this->Number->format($discountValue) ?> FCFA
                                </td>
                                <td class="text-right text-danger font-weight-bold">
                                    <?= $this->Number->format($amountDue) ?> FCFA
                                </td>
                                <td class="text-center">
                                    <?= $this->Html->link(
                                        __('<i class="fas fa-eye"></i> Détails'), 
                                        ['action' => 'viewDiscounts', $client->uuid], 
                                        ['escape' => false, 'class' => 'btn btn-xs btn-default', 'title' => __('Voir la fiche détaillée')]
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="box-footer clearfix">
                <ul class="pagination pagination-sm no-margin pull-right">
                    <?= $this->Paginator->first('<<') ?>
                    <?= $this->Paginator->prev('<') ?>
                    <?= $this->Paginator->numbers() ?>
                    <?= $this->Paginator->next('>') ?>
                    <?= $this->Paginator->last('>>') ?>
                </ul>
                <div class="pull-left text-muted" style="padding-top: 5px;">
                    <?= $this->Paginator->counter(__('Page {{page}} sur {{pages}}, affichage de {{current}} enregistrement(s) sur {{count}} au total.')) ?>
                </div>
            </div>
        </div>
    </div>
</div>