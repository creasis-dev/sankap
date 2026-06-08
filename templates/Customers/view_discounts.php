<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
 * @var string $role
 * @var int|null $agencyId
 */
?>

<div class="row">
    <div class="col-md-12">
        <h2>Ristournes & Situation Financière : <?= h($customer->first_name) ?> <?= h($customer->last_name) ?></h2>
        <hr>
    </div>
</div>

<div class="dashboard-cards" style="display: flex; gap: 20px; margin-bottom: 30px;">
    
    <?php if ($role === 'owner'): ?>
        <div class="card style-owner" style="border-left: 5px solid #3498db; padding: 20px; background: #f8f9fa; flex: 1;">
            <h5><i class="fas fa-globe"></i> Cumul Ristournes (Toutes Agences)</h5>
            <h3 style="color: #3498db;"><?= $this->Number->format($customer->discount_value, ['places' => 2]) ?> FCFA</h3>
            <small>Chiffre d'affaires brut global : <?= $this->Number->format($customer->total_amount) ?> FCFA</small>
        </div>
        
        <div class="card" style="border-left: 5px solid #e74c3c; padding: 20px; background: #f8f9fa; flex: 1;">
            <h5><i class="fas fa-exclamation-circle"></i> Reste à payer Global</h5>
            <h3 style="color: #e74c3c;"><?= $this->Number->format($customer->amount_due, ['places' => 2]) ?> FCFA</h3>
        </div>
    <?php else: ?>
        <?php 
            $localData = $customer->agencies_customers[0] ?? null; 
            $localDiscount = $localData ? $localData->discount_value : 0.00;
            $localDue = $localData ? $localData->amount_due : 0.00;
            $localTotal = $localData ? $localData->total_amount : 0.00;
        ?>
        <div class="card style-agency" style="border-left: 5px solid #2ecc71; padding: 20px; background: #f8f9fa; flex: 1;">
            <h5><i class="fas fa-building"></i> Ristournes Générées (Votre Agence)</h5>
            <h3 style="color: #2ecc71;"><?= $this->Number->format($localDiscount, ['places' => 2]) ?> FCFA</h3>
            <small>Chiffre d'affaires dans votre agence : <?= $this->Number->format($localTotal) ?> FCFA</small>
        </div>

        <div class="card" style="border-left: 5px solid #e67e22; padding: 20px; background: #f8f9fa; flex: 1;">
            <h5><i class="fas fa-wallet"></i> Reste à payer (Votre Agence)</h5>
            <h3 style="color: #e67e22;"><?= $this->Number->format($localDue, ['places' => 2]) ?> FCFA</h3>
        </div>
    <?php endif; ?>
</div>

<?php if ($role === 'owner'): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header">
                    <h4><i class="fas fa-chart-pie"></i> Ventilation des ristournes par Agence</h4>
                </div>
                <div class="box-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Agence</th>
                                <th>Statut Relation</th>
                                <th class="text-right">Ristournes cumulées</th>
                                <th class="text-right">Dette Locale</th>
                                <th class="text-right">Total CA Émis</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customer->agencies_customers as $ac): ?>
                                <tr>
                                    <td><strong><?= h($ac->agency->name) ?></strong></td>
                                    <td>
                                        <span class="badge <?= $ac->status === 1 ? 'bg-success' : 'bg-danger' ?>">
                                            <?= $ac->status === 1 ? __('Actif') : __('Suspendu') ?>
                                        </span>
                                    </td>
                                    <td class="text-right text-success font-weight-bold">
                                        <?= $this->Number->format($ac->discount_value) ?> FCFA
                                    </td>
                                    <td class="text-right text-danger">
                                        <?= $this->Number->format($ac->amount_due) ?> FCFA
                                    </td>
                                    <td class="text-right">
                                        <?= $this->Number->format($ac->total_amount) ?> FCFA
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>