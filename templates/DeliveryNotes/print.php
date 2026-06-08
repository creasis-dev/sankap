<?php $this->layout = 'ajax'; ?>

<div class="print-container">
    <!-- ENTETE DU BL -->
    <div class="bl-header">
        <div class="company-logo">
            <h2 style="margin:0;"><?= h($deliveryNote->order->company->name) ?></h2>
            <p style="margin:0; font-size: 12px;">Service Logistique / Expédition</p>
        </div>
        <div class="bl-title">
            <h1>BORDEREAU DE LIVRAISON</h1>
            <p class="bl-number">N° <?= h($deliveryNote->delivery_number) ?></p>
        </div>
    </div>

    <div class="divider"></div>

    <!-- INFOS CLIENT & COMMANDE -->
    <div class="bl-info-grid">
        <div class="info-box">
            <span class="label">DESTINATAIRE :</span><br>
            <span class="client-name"><?= h($deliveryNote->customer->last_name) ?> <?= h($deliveryNote->customer->first_name ?? '') ?></span><br>
            <strong>Téléphone :</strong> <?= h($deliveryNote->customer->phone) ?><br>
            <strong>Agence :</strong> <?= h($deliveryNote->order->agency->name) ?>
        </div>
        <div class="info-box text-right">
            <span class="label">DÉTAILS EXPÉDITION :</span><br>
            <strong>Date :</strong> <?= $deliveryNote->delivery_date->format('d/m/Y H:i') ?><br>
            <strong>Commande :</strong> #<?= h($deliveryNote->order->order_number) ?><br>
            <strong>Réceptionnaire :</strong> <?= h($deliveryNote->received_by) ?>
        </div>
    </div>

    <!-- TABLEAU DES PRODUITS LIVRÉS -->
    <table class="bl-table">
        <thead>
            <tr>
                <th style="width: 45%;">Désignation de l'article</th>
                <th style="width: 15%;" class="text-center">Qté Comm.</th>
                <th style="width: 20%;" class="text-center">Qté Livrée</th>
                <th style="width: 20%;" class="text-center">Reliquat</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($deliveryNote->delivery_note_items as $item): ?>
                <tr>
                    <td>
                        <strong><?= h($item->order_item->product->name) ?></strong><br>
                        <span class="sku">Réf: <?= h($item->order_item->product->sku ?? 'N/A') ?></span>
                    </td>
                    <td class="text-center"><?= $item->order_item->quantity ?></td>
                    <td class="text-center highlight"><?= $item->quantity_delivered ?></td>
                    <td class="text-center">
                        <?php 
                            $remain = $item->order_item->quantity - $item->quantity_delivered;
                            echo ($remain > 0) ? $remain : '-';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- NOTES -->
    <?php if (!empty($deliveryNote->notes)): ?>
        <div class="bl-notes">
            <strong>Observations :</strong><br>
            <?= nl2br(h($deliveryNote->notes)) ?>
        </div>
    <?php endif; ?>

    <!-- ZONE DE SIGNATURE -->
    <div class="signature-section">
        <div class="sig-box">
            <p>Le Pointeur (Cachet & Signature)</p>
            <div class="sig-line"></div>
        </div>
        <div class="sig-box">
            <p>Le Client / Chauffeur (Signature)</p>
            <div class="sig-line"></div>
        </div>
    </div>

    <div class="print-footer">
        Document généré le <?= date('d/m/Y à H:i') ?> - SAN'NKAP Management System
    </div>
</div>

<style>
    /* RESET & FONT */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap');
    
    * { box-sizing: border-box; -webkit-print-color-adjust: exact; }
    
    body { 
        background: #fff; 
        margin: 0; 
        padding: 0; 
        font-family: 'Inter', Arial, sans-serif;
        font-size: 11pt;
    }

    .print-container {
        width: 100%;
        max-width: 210mm;
        margin: 0 auto;
        padding: 15mm;
    }

    /* HEADER */
    .bl-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10mm; }
    .bl-title { text-align: right; }
    .bl-title h1 { margin: 0; font-size: 18pt; color: #1a1a1a; }
    .bl-number { font-size: 14pt; font-weight: bold; margin-top: 5px; color: #444; }
    
    .divider { border-bottom: 2px solid #000; margin-bottom: 5mm; }

    /* INFOS */
    .bl-info-grid { display: flex; justify-content: space-between; margin-bottom: 8mm; gap: 20px; }
    .info-box { flex: 1; line-height: 1.5; }
    .label { font-weight: bold; text-decoration: underline; font-size: 9pt; color: #555; }
    .client-name { font-size: 12pt; font-weight: bold; }

    /* TABLE */
    .bl-table { width: 100%; border-collapse: collapse; margin-bottom: 10mm; }
    .bl-table th { 
        background-color: #f0f0f0 !important; 
        border: 1pt solid #000; 
        padding: 8px; 
        font-size: 10pt; 
        text-transform: uppercase;
    }
    .bl-table td { border: 1pt solid #000; padding: 8px; vertical-align: top; font-size: 10pt; }
    .sku { font-size: 8pt; color: #666; }
    .highlight { font-weight: bold; background-color: #f9f9f9 !important; }

    /* SIGNATURES */
    .signature-section { display: flex; justify-content: space-between; margin-top: 15mm; }
    .sig-box { width: 40%; text-align: center; }
    .sig-line { border-bottom: 1pt solid #000; height: 80px; margin-top: 10px; }

    /* FOOTER */
    .print-footer { 
        position: fixed; 
        bottom: 10mm; 
        width: 100%; 
        left: 0; 
        text-align: center; 
        font-size: 8pt; 
        color: #888; 
    }

    /* PRINT DIRECTIVES */
    @media print {
        body { margin: 0; }
        .print-container { padding: 10mm; }
        .print-footer { position: absolute; bottom: 5mm; }
        
        /* Éviter de couper les lignes de tableau sur deux pages */
        tr { page-break-inside: avoid; }
    }

    /* UTILS */
    .text-right { text-align: right; }
    .text-center { text-align: center; }
</style>

<script>
    window.onload = function() {
        window.print();
        // Optionnel : ferme la fenêtre après impression
        window.onafterprint = function() { window.close(); }
    }
</script>