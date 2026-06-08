<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <title>Impression Ticket</title>
    <style>
        @page { margin: 0; }
        body { 
            margin: 0; 
            padding: 5px; 
            font-family: 'Courier New', Courier, monospace; 
            font-size: 12px;
            width: 80mm; 
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .dashed-line { border-bottom: 1px dashed #000; margin: 5px 0; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <?= $this->fetch('content') ?>

    <script>
        window.onload = function() {
            // Un petit délai de 500ms assure que le contenu est bien rendu
            // avant que la boîte de dialogue d'impression ne bloque le thread
            setTimeout(function() {
                window.print();
            }, 500);
        };

        // Événement déclenché après que l'utilisateur a cliqué sur "Imprimer" ou "Annuler"
        window.onafterprint = function() {
            // Redirection vers l'index des commandes
            // On utilise l'URL générée par CakePHP pour être sûr du chemin
            window.location.href = "<?= $this->Url->build(['action' => 'index']) ?>";
        };

        // Sécurité : Si l'utilisateur reste bloqué trop longtemps (certains navigateurs)
        // On peut ajouter un bouton de secours visible uniquement à l'écran
    </script>
    
    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <hr>
        <p>Si la redirection ne se fait pas automatiquement :</p>
        <a href="<?= $this->Url->build(['action' => 'index']) ?>" 
           style="padding: 10px; background: #4361ee; color: white; text-decoration: none; border-radius: 5px;">
            Retour à la liste des commandes
        </a>
    </div>
</body>
</html>