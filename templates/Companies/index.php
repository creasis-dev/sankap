<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Company> $companies
 */
?>
<div class="companies index content">
    <?= $this->Html->link(__('Nouvelle entreprise'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Liste des entreprises') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('owner_name') ?></th>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('legal_form') ?></th>
                    <th><?= $this->Paginator->sort('sector') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($companies as $company): ?>
                <tr>
                    <td><?= h($company->owner_name) ?></td>
                    <td><?= h($company->name) ?></td>
                    <td><?= h($company->legal_form) ?></td>
                    <td><?= h($company->sector) ?></td>
                    <td><?= h($company->status) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('details'), ['action' => 'view', $company->id]) ?>
                        <?= $this->Html->link(__('modifier'), ['action' => 'edit', $company->id]) ?>
                        <?= $this->Html->link(__('ajouter Agence'), ['controller' => 'Agencies', 'action' => 'add', $company->uuid]) ?>
                        <?= $this->Html->link(__('Ouvrir un compte'), ['controller' => 'CompanyBankAccounts', 'action' => 'add', $company->uuid]) ?>

                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>