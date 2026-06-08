<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <title>Impression Rapport de Caisse</title>
    <?= $this->Html->meta('icon') ?>

    <!-- On n'inclut que le nécessaire pour le style -->
    <link href="https://fonts.googleapis.com/css?family=Raleway:400,700" rel="stylesheet">
    
    <style>
        /* Styles spécifiques pour l'écran */
        body {
            background: #f5f5f5;
            padding: 20px;
            font-family: 'Raleway', sans-serif;
        }
        .print-area {
            background: #fff;
            width: 210mm; /* Largeur A4 */
            min-height: 297mm;
            margin: 0 auto;
            padding: 20mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* Styles spécifiques pour l'imprimante */
        @media print {
            body {
                background: none;
                padding: 0;
            }
            .print-area {
                width: 100%;
                box-shadow: none;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none; /* Pour cacher des boutons si besoin */
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #eee;
            padding: 8px;
            text-align: left;
        }
        .text-right { text-align: right; }
        .badge {
            padding: 4px 8px;
            background: #eee;
            font-size: 0.8em;
        }
    </style>
</head>
<body>
    <div class="print-area">
        <!-- Bouton de retour visible uniquement à l'écran -->
        <div class="no-print" style="margin-bottom: 20px;">
            <?= $this->Html->link('← Retour au Dashboard', ['controller' => 'Sessions', 'action' => 'dashboard'], ['style' => 'text-decoration:none; color:#3498db; font-weight:bold;']) ?>
            <button onclick="window.print();" style="float:right; cursor:pointer;">Imprimer maintenant</button>
        </div>

        <!-- Contenu du rapport (la vue last_report.php) -->
        <?= $this->fetch('content') ?>
    </div>
</body>
</html>