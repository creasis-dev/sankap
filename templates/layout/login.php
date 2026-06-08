<?php
$appDescription = 'SNK Ultra est une plateforme de gestion centralisée qui permet aux entrepreneurs de superviser l\'ensemble de leur écosystème commercial, de la matière première au point de vente final.';
?>

<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $appDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css([
          'normalize.min', 
          'milligram.min' 
          ]) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>
<body>
    <nav class="top-nav">
        <div class="top-nav-title">
            <a href="<?= $this->Url->build('/') ?>"><span>Cake</span>PHP</a>
        </div>
        <div class="top-nav-links">
            <a target="_blank" rel="noopener" href="https://book.cakephp.org/5/">Documentation</a>
            <a target="_blank" rel="noopener" href="https://api.cakephp.org/">API</a>
        </div>
    </nav>
    <main class="main">
        <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </main>
    <footer>
    </footer>
    
    <?= $this->Html->script([
            '../vendor/global/global.min', 
            '../vendor/bootstrap-select/js/bootstrap-select.min', 
            '../template/js/deznav-init', 
            '../template/js/custom.min',
          ]) ?>
    <?= $this->fetch('script') ?>
</body>
</html>
