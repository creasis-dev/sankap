<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 * @var string[]|\Cake\Collection\CollectionInterface $agencies
 * @var string[]|\Cake\Collection\CollectionInterface $productionSessions
 * @var string[]|\Cake\Collection\CollectionInterface $productions
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $product->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $product->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="ingredients form content">
            <?= $this->Form->create($product) ?>
            <fieldset>
                <legend><?= __('Nouvel produit') ?></legend>
                <div class="row">
                    <div class="column">
                        <?= $this->Form->control('name', [
                                    'label' => __('Nom de l\'article'),
                                    'required' => true,
                                    'placeholder' => __('Ex: Pain complet')
                        ]) ?>
                    </div>
                    <div class="column">
                        <?= $this->Form->control('code', [
                                    'label' => __('Ref interne'),
                                    'required' => true,
                                    'placeholder' => __('Ex: P_100')
                        ]) ?>
                    </div>
                    </div>
                
            </fieldset>
            <?= $this->Form->button(__('Enregistrer')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
