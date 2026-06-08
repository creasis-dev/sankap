<?php 
$session = $this->request->getSession();
$role = $session->read('Config.role');
$isOwner = ($role === 'owner');
?>

<div class="row">
    <?= $this->element('Deliveries/sidebar') ?>
    <div class="column column-80">
        <div class="custom-report">
            <!-- FORMULAIRE DE FILTRES -->
            <div class="filter-card no-print shadow">
                <?= $this->Form->create(null, ['type' => 'get', 'class' => 'filter-form', 'id' => 'reportFilterForm']) ?>
                <div class="row">
                    <div class="column"><?= $this->Form->control('start_date', ['type' => 'date', 'label' => 'Du', 'value' => $start, 'class' => 'auto-submit']) ?></div>
                    <div class="column"><?= $this->Form->control('end_date', ['type' => 'date', 'label' => 'Au', 'value' => $end, 'class' => 'auto-submit']) ?></div>
                    
                    <?php if ($isOwner): ?>
                        <div class="column"><?= $this->Form->control('agency_id', ['options' => $agencies, 'empty' => 'Toutes les agences', 'label' => 'Agence', 'class' => 'auto-submit']) ?></div>
                    <?php endif ?>
                    
                    <div class="column"><?= $this->Form->control('customer_id', ['options' => $customers, 'empty' => 'Tous les clients', 'label' => 'Client', 'class' => 'auto-submit']) ?></div>
                    <div class="column"><?= $this->Form->control('product_id', ['options' => $products, 'empty' => 'Tous les produits', 'label' => 'Produit', 'class' => 'auto-submit']) ?></div>
                </div>
                <div class="text-right" style="margin-top: 15px;">
                    <?= $this->Html->link('Réinitialiser', ['action' => 'reports'], ['class' => 'button button-outline']) ?>
                    
                    <!-- VRAI BOUTON DE TÉLÉCHARGEMENT PDF -->
                    <button type="button" onclick="downloadPDF()" class="button" style="background:#e74c3c; border:none;">
                        <i class="fas fa-file-pdf"></i> Télécharger PDF
                    </button>
                    
                    <!-- IMPRESSION NAVIGATEUR CLASSIQUE -->
                    <button type="button" onclick="window.print()" class="button" style="background:#27ae60; border:none;">
                        <i class="fas fa-print"></i> Imprimer l'écran
                    </button>
                </div>
                <?= $this->Form->end() ?>
            </div>

            <!-- ZONE DU RAPPORT -->
            <div class="report-paper shadow">
                <div class="report-header">
                    <h2>RAPPORT D'ACTIVITÉ LOGISTIQUE</h2>
                    <p>Période du <strong><?= date('d/m/Y', strtotime($start)) ?></strong> au <strong><?= date('d/m/Y', strtotime($end)) ?></strong></p>
                </div>

                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Date & Heure</th>
                            <th>N° Bon</th>
                            <th>Client</th>
                            <th>Articles Livrés</th>
                            <th class="text-right">Total Unités</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $grandTotal = 0; ?>
                        <?php foreach ($deliveries as $dn): ?>
                            <?php $dnTotal = 0; ?>
                            <tr>
                                <td><?= $dn->delivery_date->format('d/m/Y H:i') ?></td>
                                <td><strong><?= h($dn->delivery_number) ?></strong></td>
                                <td><?= $dn->customer ? h($dn->customer->name) : 'N/A' ?></td>
                                <td>
                                    <?php foreach ($dn->delivery_note_items as $item): ?>
                                        <?php if (isset($item->order_item->product)): ?>
                                            <div style="font-size: 0.85rem;">
                                                - <?= h($item->order_item->product->name) ?> : <strong><?= $item->quantity_delivered ?></strong>
                                            </div>
                                            <?php $dnTotal += $item->quantity_delivered; ?>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </td>
                                <td class="text-right"><strong><?= $dnTotal ?></strong></td>
                            </tr>
                            <?php $grandTotal += $dnTotal; ?>
                        <?php endforeach; ?>
                        
                        <?php if (count($deliveries) === 0): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #999; padding: 30px;">
                                    Aucune donnée trouvée pour les critères sélectionnés.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background: #f8f9fa;">
                            <td colspan="4" class="text-right"><strong>VOLUME TOTAL SORTI :</strong></td>
                            <td class="text-right" style="font-size: 1.2rem; color: #27ae60;"><strong><?= number_format($grandTotal) ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
                
                <div class="report-footer">
                    <p>Document généré par le service de pointage le <?= date('d/m/Y H:i') ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- LOGIQUE JAVASCRIPT POUR FILTRAGE AUTO ET EXPORT -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Écoute les changements sur les inputs et selects ayant la classe .auto-submit
    const autoFields = document.querySelectorAll('.auto-submit');
    autoFields.forEach(field => {
        field.addEventListener('change', function() {
            document.getElementById('reportFilterForm').submit();
        });
    });
});

// Fonction pour générer et télécharger le vrai fichier PDF
function downloadPDF() {
    const form = document.getElementById('reportFilterForm');
    const urlParams = new URLSearchParams(new FormData(form)).toString();
    
    // On redirige vers la même page en ajoutant la variable de téléchargement du PDF
    window.location.href = window.location.pathname + '?' + urlParams + '&download_pdf=1';
}
</script>

<style>
    .filter-card { background: #fff; padding: 25px; border-radius: 8px; margin-bottom: 30px; }
    .report-paper { background: #fff; padding: 40px; min-height: 800px; }
    .report-header { text-align: center; border-bottom: 2px solid #333; margin-bottom: 30px; padding-bottom: 20px; }
    .report-table { width: 100%; border-collapse: collapse; }
    .report-table th { border-bottom: 2px solid #000; padding: 12px; text-align: left; background: #f2f2f2; }
    .report-table td { border-bottom: 1px solid #eee; padding: 12px; vertical-align: top; }
    .report-footer { margin-top: 50px; font-size: 10px; border-top: 1px solid #eee; padding-top: 10px; text-align: center; }

    @media print {
        .no-print { display: none !important; }
        .report-paper { padding: 0; border: none; box-shadow: none; }
        .shadow { box-shadow: none !important; }
        @page { size: landscape; margin: 1cm; }
    }
</style>