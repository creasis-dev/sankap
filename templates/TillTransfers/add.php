<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TillTransfer $tillTransfer
 * @var \Cake\Collection\CollectionInterface|string[] $companies
 * @var \Cake\Collection\CollectionInterface|string[] $agencies
 * @var \Cake\Collection\CollectionInterface|string[] $sourceTills
 * @var \Cake\Collection\CollectionInterface|string[] $destinationTills
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Till Transfers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="tillTransfers form content">
            <?= $this->Form->create($tillTransfer) ?>
            <fieldset>
                <legend><?= __('Add Till Transfer') ?></legend>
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
