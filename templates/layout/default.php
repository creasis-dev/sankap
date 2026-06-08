<?php
$cakeDescription = 'SNK Ultra est une plateforme de gestion centralisée qui permet aux entrepreneurs de superviser l\'ensemble de leur écosystème commercial, de la matière première au point de vente final.';

$session = $this->request->getSession();
$role = $session->read('Config.role');
$currentAgency = $session->read('Config.agency_id');
$currentCompany = $session->read('Config.company_id');
$active = $this->request->getParam('controller');


/**
 * Helper logique pour éviter de répéter les conditions complexes
 */
$isOwner = ($role === 'owner');
$isManager = ($role === 'manager');
$isCashier = ($role === 'cashier');
$isDeliver = ($role === 'deliver');
$isAdmin = ($role === 'super_admin');
?>

<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'style']) ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <?= $this->element('modals/payment_modal') ?>
    <nav class="top-nav">
        <div class="top-nav-title">
            <a href="<?= $this->Url->build('/dashboard') ?>"><span>SAN</span>NKAP</a>
        </div>
        <?php if ($thisUser): ?>
            <div class="top-nav-links">
                <a href="<?= $this->url->build('/logout') ?>">Se Deconnecter</a>
            </div>
        <?php endif ?>
    </nav>
    <main class="main">
        <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </main>
    <footer>
    </footer>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            // Liste des boutons et des sidebars associés
            const toggles = [
                { btn: 'menuToggle', sidebar: 'mainSidebar' },
                { btn: 'menuToggleProduction', sidebar: 'productionSidebar' }
            ];

            toggles.forEach(item => {
                const btn = document.getElementById(item.btn);
                const sidebar = document.getElementById(item.sidebar);

                if (btn && sidebar) {
                    btn.addEventListener('click', function() {
                        sidebar.classList.toggle('open');
                        const icon = this.querySelector('i');
                        // Gestion de l'icône (bars -> times)
                        if (sidebar.classList.contains('open')) {
                            icon.classList.add('fa-times');
                        } else {
                            icon.classList.remove('fa-times');
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
