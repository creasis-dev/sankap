<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Ingredient $ingredient
 * @var \Cake\Collection\CollectionInterface|string[] $companies
 * @var \Cake\Collection\CollectionInterface|string[] $productionSessions
 * @var \Cake\Collection\CollectionInterface|string[] $productions
 * @var \Cake\Collection\CollectionInterface|string[] $recipes
 */
?>
<div class="row">
    <?= $this->element('sidebar') ?>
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