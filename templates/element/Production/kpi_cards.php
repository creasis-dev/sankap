<div class="col-md-4">
    <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                Total Pâte Utilisée (Kg)
            </div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">
                <?= number_format($sessionStats->total_dough ?? 0, 2) ?> kg
            </div>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                Volume Produit Estimé
            </div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">
                <?= number_format($sessionStats->total_produced ?? 0, 2) ?> unités
            </div>
        </div>
    </div>
</div>

<?php if ($viewType === 'company' || $viewType === 'global'): ?>
<div class="col-md-4">
    <div class="card border-left-info shadow h-100 py-2 bg-light">
        <div class="card-body text-center">
            <i class="fa fa-building fa-2x text-info mb-2"></i>
            <div class="h6 mb-0 font-weight-bold text-gray-800">
                Vue Multi-Agences
            </div>
        </div>
    </div>
</div>
<?php endif; ?>