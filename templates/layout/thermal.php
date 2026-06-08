<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <title>Impression Ticket #<?= h($order->order_number) ?></title>
    <style>
        @page { margin: 0; }
        body { 
            margin: 0; 
            padding: 5mm; 
            font-family: 'Courier New', Courier, monospace; 
            font-size: 12px;
            width: 80mm; 
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .dashed-line { border-bottom: 1px dashed #000; margin: 5px 0; }
    </style>
</head>
<body>
    <?= $this->fetch('content') ?>

    <script>
        // On lance l'impression dès que le contenu est chargé
        window.onload = function() {
            window.print();
        };

        // On ferme la fenêtre/l'onglet dès que l'impression est terminée ou annulée
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>