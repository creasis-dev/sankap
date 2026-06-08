<!DOCTYPE html>
<html lang="fr">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SANKAP POS - <?= $this->fetch('title') ?></title>
    <?= $this->Html->meta('icon') ?>

    <!-- Google Fonts & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Styles de base CakePHP + Tes styles spécifiques -->
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'cake']) ?>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            overflow-x: hidden;
        }
        /* Navigation simplifiée */
        .pos-nav {
            background: #2c3e50;
            color: white;
            padding: 0.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .pos-logo { font-weight: 800; font-size: 1.2rem; letter-spacing: 1px; }
        .nav-links a { color: #bdc3c7; margin-left: 15px; font-size: 0.9rem; text-decoration: none; }
        .nav-links a:hover { color: white; }

        /* Conteneur principal sans marges excessives */
        .pos-wrapper {
            padding: 10px;
            max-width: 100vw;
        }

        /* Personnalisation Select2 pour le POS */
        .select2-container .select2-selection--single {
            height: 45px !important;
            border: 1px solid #d1d1d1 !important;
        }
    </style>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>
<body>
    <nav class="pos-nav">
        <div class="pos-logo">
            <i class="fas fa-bread-slice"></i> SAN <span style="color: #27ae60;">'NKAP</span>
        </div>
        <div class="nav-links">
            <?= $this->Html->link('<i class="fas fa-list"></i> Retour', ['controller' => 'Orders', 'action' => 'restricted'], ['escape' => false]) ?>
            <?= $this->Html->link('<i class="fas fa-sign-out-alt"></i> Quitter', ['controller' => 'Users', 'action' => 'logout'], ['escape' => false]) ?>
        </div>
    </nav>

    <main class="pos-wrapper">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </main>

    <!-- Scripts de base -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <?= $this->fetch('script') ?>
</body>
</html>