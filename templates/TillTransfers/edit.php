<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TillTransfer $tillTransfer
 * @var string[]|\Cake\Collection\CollectionInterface $companies
 * @var string[]|\Cake\Collection\CollectionInterface $agencies
 * @var string[]|\Cake\Collection\CollectionInterface $sourceTills
 * @var string[]|\Cake\Collection\CollectionInterface $destinationTills
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $tillTransfer->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $tillTransfer->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Till Transfers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="tillTransfers form content">
            <?= $this->Form->create($tillTransfer) ?>
            <fieldset>
                <legend><?= __('Edit Till Transfer') ?></legend>
                <?php
                    echo $this->Form->control('uuid');
                    echo $this->Form->control('company_id', ['options' => $companies]);
                    echo $this->Form->control('agency_id', ['options' => $agencies]);
                    echo $this->Form->control('source_till_id', ['options' => $sourceTills]);
                    echo $this->Form->control('destination_till_id', ['options' => $destinationTills]);
                    echo $this->Form->control('amount');
                    echo $this->Form->control('reference');
                    echo $this->Form->control('note');
                    echo $this->Form->control('status');
                    echo $this->Form->control('created_by');
                    echo $this->Form->control('validated_by');
                    echo $this->Form->control('validated_at', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
