<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Company $company
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Company'), ['action' => 'edit', $company->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Company'), ['action' => 'delete', $company->id], ['confirm' => __('Are you sure you want to delete # {0}?', $company->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Companies'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Company'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="companies view content">
            <h3><?= h($company->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Uuid') ?></th>
                    <td><?= h($company->uuid) ?></td>
                </tr>
                <tr>
                    <th><?= __('Owner') ?></th>
                    <td><?= $company->hasValue('owner') ? $this->Html->link($company->owner->last_name, ['controller' => 'Users', 'action' => 'view', $company->owner->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Owner Name') ?></th>
                    <td><?= h($company->owner_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Owner Phone') ?></th>
                    <td><?= h($company->owner_phone) ?></td>
                </tr>
                <tr>
                    <th><?= __('Owner Email') ?></th>
                    <td><?= h($company->owner_email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($company->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Trade Name') ?></th>
                    <td><?= h($company->trade_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Rccm') ?></th>
                    <td><?= h($company->rccm) ?></td>
                </tr>
                <tr>
                    <th><?= __('Nui') ?></th>
                    <td><?= h($company->nui) ?></td>
                </tr>
                <tr>
                    <th><?= __('Sector') ?></th>
                    <td><?= h($company->sector) ?></td>
                </tr>
                <tr>
                    <th><?= __('Legal Form') ?></th>
                    <td><?= h($company->legal_form) ?></td>
                </tr>
                <tr>
                    <th><?= __('City') ?></th>
                    <td><?= h($company->city) ?></td>
                </tr>
                <tr>
                    <th><?= __('Region') ?></th>
                    <td><?= h($company->region) ?></td>
                </tr>
                <tr>
                    <th><?= __('Country') ?></th>
                    <td><?= h($company->country) ?></td>
                </tr>
                <tr>
                    <th><?= __('Currency') ?></th>
                    <td><?= h($company->currency) ?></td>
                </tr>
                <tr>
                    <th><?= __('Currency Long') ?></th>
                    <td><?= h($company->currency_long) ?></td>
                </tr>
                <tr>
                    <th><?= __('Phone') ?></th>
                    <td><?= h($company->phone) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($company->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Website') ?></th>
                    <td><?= h($company->website) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($company->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($company->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Gain') ?></th>
                    <td><?= $this->Number->format($company->gain) ?></td>
                </tr>
                <tr>
                    <th><?= __('Expense') ?></th>
                    <td><?= $this->Number->format($company->expense) ?></td>
                </tr>
                <tr>
                    <th><?= __('Losses') ?></th>
                    <td><?= $this->Number->format($company->losses) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cash On Hand') ?></th>
                    <td><?= $this->Number->format($company->cash_on_hand) ?></td>
                </tr>
                <tr>
                    <th><?= __('Bank Balance') ?></th>
                    <td><?= $this->Number->format($company->bank_balance) ?></td>
                </tr>
                <tr>
                    <th><?= __('Balance') ?></th>
                    <td><?= $this->Number->format($company->balance) ?></td>
                </tr>
                <tr>
                    <th><?= __('Working Capital') ?></th>
                    <td><?= $this->Number->format($company->working_capital) ?></td>
                </tr>
                <tr>
                    <th><?= __('Working Capital Req') ?></th>
                    <td><?= $this->Number->format($company->working_capital_req) ?></td>
                </tr>
                <tr>
                    <th><?= __('Net Cash') ?></th>
                    <td><?= $this->Number->format($company->net_cash) ?></td>
                </tr>
                <tr>
                    <th><?= __('Total Receivables') ?></th>
                    <td><?= $this->Number->format($company->total_receivables) ?></td>
                </tr>
                <tr>
                    <th><?= __('Total Payables') ?></th>
                    <td><?= $this->Number->format($company->total_payables) ?></td>
                </tr>
                <tr>
                    <th><?= __('Debt') ?></th>
                    <td><?= $this->Number->format($company->debt) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created By') ?></th>
                    <td><?= $company->created_by === null ? '' : $this->Number->format($company->created_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified By') ?></th>
                    <td><?= $company->modified_by === null ? '' : $this->Number->format($company->modified_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted By') ?></th>
                    <td><?= $company->deleted_by === null ? '' : $this->Number->format($company->deleted_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Last Finance Snapshot Date') ?></th>
                    <td><?= h($company->last_finance_snapshot_date) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($company->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($company->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Deleted At') ?></th>
                    <td><?= h($company->deleted_at) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Headquarters') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($company->headquarters)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Logo Url') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($company->logo_url)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Agencies') ?></h4>
                <?php if (!empty($company->agencies)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Manager Id') ?></th>
                            <th><?= __('Manager Name') ?></th>
                            <th><?= __('Manager Phone') ?></th>
                            <th><?= __('Manager Email') ?></th>
                            <th><?= __('Name') ?></th>
                            <th><?= __('Code') ?></th>
                            <th><?= __('Description') ?></th>
                            <th><?= __('City') ?></th>
                            <th><?= __('Region') ?></th>
                            <th><?= __('Address') ?></th>
                            <th><?= __('Phone') ?></th>
                            <th><?= __('Email') ?></th>
                            <th><?= __('Currency') ?></th>
                            <th><?= __('Currency Long') ?></th>
                            <th><?= __('Last Finance Snapshot Date') ?></th>
                            <th><?= __('Gain') ?></th>
                            <th><?= __('Expense') ?></th>
                            <th><?= __('Losses') ?></th>
                            <th><?= __('Cash On Hand') ?></th>
                            <th><?= __('Bank Balance') ?></th>
                            <th><?= __('Balance') ?></th>
                            <th><?= __('Working Capital') ?></th>
                            <th><?= __('Working Capital Req') ?></th>
                            <th><?= __('Net Cash') ?></th>
                            <th><?= __('Total Receivables') ?></th>
                            <th><?= __('Total Payables') ?></th>
                            <th><?= __('Debt') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th><?= __('Deleted At') ?></th>
                            <th><?= __('Created By') ?></th>
                            <th><?= __('Modified By') ?></th>
                            <th><?= __('Deleted By') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($company->agencies as $agency) : ?>
                        <tr>
                            <td><?= h($agency->id) ?></td>
                            <td><?= h($agency->uuid) ?></td>
                            <td><?= h($agency->manager_id) ?></td>
                            <td><?= h($agency->manager_name) ?></td>
                            <td><?= h($agency->manager_phone) ?></td>
                            <td><?= h($agency->manager_email) ?></td>
                            <td><?= h($agency->name) ?></td>
                            <td><?= h($agency->code) ?></td>
                            <td><?= h($agency->description) ?></td>
                            <td><?= h($agency->city) ?></td>
                            <td><?= h($agency->region) ?></td>
                            <td><?= h($agency->address) ?></td>
                            <td><?= h($agency->phone) ?></td>
                            <td><?= h($agency->email) ?></td>
                            <td><?= h($agency->currency) ?></td>
                            <td><?= h($agency->currency_long) ?></td>
                            <td><?= h($agency->last_finance_snapshot_date) ?></td>
                            <td><?= h($agency->gain) ?></td>
                            <td><?= h($agency->expense) ?></td>
                            <td><?= h($agency->losses) ?></td>
                            <td><?= h($agency->cash_on_hand) ?></td>
                            <td><?= h($agency->bank_balance) ?></td>
                            <td><?= h($agency->balance) ?></td>
                            <td><?= h($agency->working_capital) ?></td>
                            <td><?= h($agency->working_capital_req) ?></td>
                            <td><?= h($agency->net_cash) ?></td>
                            <td><?= h($agency->total_receivables) ?></td>
                            <td><?= h($agency->total_payables) ?></td>
                            <td><?= h($agency->debt) ?></td>
                            <td><?= h($agency->status) ?></td>
                            <td><?= h($agency->created) ?></td>
                            <td><?= h($agency->modified) ?></td>
                            <td><?= h($agency->deleted_at) ?></td>
                            <td><?= h($agency->created_by) ?></td>
                            <td><?= h($agency->modified_by) ?></td>
                            <td><?= h($agency->deleted_by) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Agencies', 'action' => 'view', $agency->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Agencies', 'action' => 'edit', $agency->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Agencies', 'action' => 'delete', $agency->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $agency->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Agencies Products') ?></h4>
                <?php if (!empty($company->agencies_products)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Agency Id') ?></th>
                            <th><?= __('Product Id') ?></th>
                            <th><?= __('Price') ?></th>
                            <th><?= __('Mass Grams') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Discount Value') ?></th>
                            <th><?= __('To Be Produced') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th><?= __('Deleted At') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($company->agencies_products as $agenciesProduct) : ?>
                        <tr>
                            <td><?= h($agenciesProduct->id) ?></td>
                            <td><?= h($agenciesProduct->uuid) ?></td>
                            <td><?= h($agenciesProduct->agency_id) ?></td>
                            <td><?= h($agenciesProduct->product_id) ?></td>
                            <td><?= h($agenciesProduct->price) ?></td>
                            <td><?= h($agenciesProduct->mass_grams) ?></td>
                            <td><?= h($agenciesProduct->status) ?></td>
                            <td><?= h($agenciesProduct->discount_value) ?></td>
                            <td><?= h($agenciesProduct->to_be_produced) ?></td>
                            <td><?= h($agenciesProduct->created) ?></td>
                            <td><?= h($agenciesProduct->modified) ?></td>
                            <td><?= h($agenciesProduct->deleted_at) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'AgenciesProducts', 'action' => 'view', $agenciesProduct->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'AgenciesProducts', 'action' => 'edit', $agenciesProduct->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'AgenciesProducts', 'action' => 'delete', $agenciesProduct->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $agenciesProduct->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Agency Finances') ?></h4>
                <?php if (!empty($company->agency_finances)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Agency Id') ?></th>
                            <th><?= __('Entry Date') ?></th>
                            <th><?= __('Start Date') ?></th>
                            <th><?= __('End Date') ?></th>
                            <th><?= __('Gain') ?></th>
                            <th><?= __('Expense') ?></th>
                            <th><?= __('Losses') ?></th>
                            <th><?= __('Cash On Hand') ?></th>
                            <th><?= __('Bank Balance') ?></th>
                            <th><?= __('Balance') ?></th>
                            <th><?= __('Working Capital') ?></th>
                            <th><?= __('Working Capital Req') ?></th>
                            <th><?= __('Net Cash') ?></th>
                            <th><?= __('Total Receivables') ?></th>
                            <th><?= __('Total Payables') ?></th>
                            <th><?= __('Debt') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($company->agency_finances as $agencyFinance) : ?>
                        <tr>
                            <td><?= h($agencyFinance->id) ?></td>
                            <td><?= h($agencyFinance->uuid) ?></td>
                            <td><?= h($agencyFinance->agency_id) ?></td>
                            <td><?= h($agencyFinance->entry_date) ?></td>
                            <td><?= h($agencyFinance->start_date) ?></td>
                            <td><?= h($agencyFinance->end_date) ?></td>
                            <td><?= h($agencyFinance->gain) ?></td>
                            <td><?= h($agencyFinance->expense) ?></td>
                            <td><?= h($agencyFinance->losses) ?></td>
                            <td><?= h($agencyFinance->cash_on_hand) ?></td>
                            <td><?= h($agencyFinance->bank_balance) ?></td>
                            <td><?= h($agencyFinance->balance) ?></td>
                            <td><?= h($agencyFinance->working_capital) ?></td>
                            <td><?= h($agencyFinance->working_capital_req) ?></td>
                            <td><?= h($agencyFinance->net_cash) ?></td>
                            <td><?= h($agencyFinance->total_receivables) ?></td>
                            <td><?= h($agencyFinance->total_payables) ?></td>
                            <td><?= h($agencyFinance->debt) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'AgencyFinances', 'action' => 'view', $agencyFinance->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'AgencyFinances', 'action' => 'edit', $agencyFinance->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'AgencyFinances', 'action' => 'delete', $agencyFinance->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $agencyFinance->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Company Finances') ?></h4>
                <?php if (!empty($company->company_finances)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Entry Date') ?></th>
                            <th><?= __('Start Date') ?></th>
                            <th><?= __('End Date') ?></th>
                            <th><?= __('Gain') ?></th>
                            <th><?= __('Expense') ?></th>
                            <th><?= __('Losses') ?></th>
                            <th><?= __('Cash On Hand') ?></th>
                            <th><?= __('Bank Balance') ?></th>
                            <th><?= __('Balance') ?></th>
                            <th><?= __('Working Capital') ?></th>
                            <th><?= __('Working Capital Req') ?></th>
                            <th><?= __('Net Cash') ?></th>
                            <th><?= __('Total Receivables') ?></th>
                            <th><?= __('Total Payables') ?></th>
                            <th><?= __('Debt') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($company->company_finances as $companyFinance) : ?>
                        <tr>
                            <td><?= h($companyFinance->id) ?></td>
                            <td><?= h($companyFinance->uuid) ?></td>
                            <td><?= h($companyFinance->entry_date) ?></td>
                            <td><?= h($companyFinance->start_date) ?></td>
                            <td><?= h($companyFinance->end_date) ?></td>
                            <td><?= h($companyFinance->gain) ?></td>
                            <td><?= h($companyFinance->expense) ?></td>
                            <td><?= h($companyFinance->losses) ?></td>
                            <td><?= h($companyFinance->cash_on_hand) ?></td>
                            <td><?= h($companyFinance->bank_balance) ?></td>
                            <td><?= h($companyFinance->balance) ?></td>
                            <td><?= h($companyFinance->working_capital) ?></td>
                            <td><?= h($companyFinance->working_capital_req) ?></td>
                            <td><?= h($companyFinance->net_cash) ?></td>
                            <td><?= h($companyFinance->total_receivables) ?></td>
                            <td><?= h($companyFinance->total_payables) ?></td>
                            <td><?= h($companyFinance->debt) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'CompanyFinances', 'action' => 'view', $companyFinance->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'CompanyFinances', 'action' => 'edit', $companyFinance->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'CompanyFinances', 'action' => 'delete', $companyFinance->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $companyFinance->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Ingredients') ?></h4>
                <?php if (!empty($company->ingredients)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Name') ?></th>
                            <th><?= __('Unit') ?></th>
                            <th><?= __('Note') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Is Mandatory') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th><?= __('Deleted At') ?></th>
                            <th><?= __('Created By') ?></th>
                            <th><?= __('Modified By') ?></th>
                            <th><?= __('Deleted By') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($company->ingredients as $ingredient) : ?>
                        <tr>
                            <td><?= h($ingredient->id) ?></td>
                            <td><?= h($ingredient->uuid) ?></td>
                            <td><?= h($ingredient->name) ?></td>
                            <td><?= h($ingredient->unit) ?></td>
                            <td><?= h($ingredient->note) ?></td>
                            <td><?= h($ingredient->status) ?></td>
                            <td><?= h($ingredient->is_mandatory) ?></td>
                            <td><?= h($ingredient->created) ?></td>
                            <td><?= h($ingredient->modified) ?></td>
                            <td><?= h($ingredient->deleted_at) ?></td>
                            <td><?= h($ingredient->created_by) ?></td>
                            <td><?= h($ingredient->modified_by) ?></td>
                            <td><?= h($ingredient->deleted_by) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Ingredients', 'action' => 'view', $ingredient->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Ingredients', 'action' => 'edit', $ingredient->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Ingredients', 'action' => 'delete', $ingredient->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $ingredient->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Production Sessions') ?></h4>
                <?php if (!empty($company->production_sessions)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Agency Id') ?></th>
                            <th><?= __('User Id') ?></th>
                            <th><?= __('Open By') ?></th>
                            <th><?= __('Close By') ?></th>
                            <th><?= __('Start Time') ?></th>
                            <th><?= __('End Time') ?></th>
                            <th><?= __('Dough Value') ?></th>
                            <th><?= __('Avg Produced Qty') ?></th>
                            <th><?= __('Status') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($company->production_sessions as $productionSession) : ?>
                        <tr>
                            <td><?= h($productionSession->id) ?></td>
                            <td><?= h($productionSession->uuid) ?></td>
                            <td><?= h($productionSession->agency_id) ?></td>
                            <td><?= h($productionSession->user_id) ?></td>
                            <td><?= h($productionSession->open_by) ?></td>
                            <td><?= h($productionSession->close_by) ?></td>
                            <td><?= h($productionSession->start_time) ?></td>
                            <td><?= h($productionSession->end_time) ?></td>
                            <td><?= h($productionSession->dough_value) ?></td>
                            <td><?= h($productionSession->avg_produced_qty) ?></td>
                            <td><?= h($productionSession->status) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'ProductionSessions', 'action' => 'view', $productionSession->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'ProductionSessions', 'action' => 'edit', $productionSession->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'ProductionSessions', 'action' => 'delete', $productionSession->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $productionSession->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Productions') ?></h4>
                <?php if (!empty($company->productions)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Agency Id') ?></th>
                            <th><?= __('User Id') ?></th>
                            <th><?= __('Production Session Id') ?></th>
                            <th><?= __('Start Time') ?></th>
                            <th><?= __('End Time') ?></th>
                            <th><?= __('Is Standard') ?></th>
                            <th><?= __('Note') ?></th>
                            <th><?= __('Status') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($company->productions as $production) : ?>
                        <tr>
                            <td><?= h($production->id) ?></td>
                            <td><?= h($production->uuid) ?></td>
                            <td><?= h($production->agency_id) ?></td>
                            <td><?= h($production->user_id) ?></td>
                            <td><?= h($production->production_session_id) ?></td>
                            <td><?= h($production->start_time) ?></td>
                            <td><?= h($production->end_time) ?></td>
                            <td><?= h($production->is_standard) ?></td>
                            <td><?= h($production->note) ?></td>
                            <td><?= h($production->status) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Productions', 'action' => 'view', $production->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Productions', 'action' => 'edit', $production->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Productions', 'action' => 'delete', $production->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $production->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Products') ?></h4>
                <?php if (!empty($company->products)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Name') ?></th>
                            <th><?= __('Code') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th><?= __('Deleted At') ?></th>
                            <th><?= __('Created By') ?></th>
                            <th><?= __('Modified By') ?></th>
                            <th><?= __('Deleted By') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($company->products as $product) : ?>
                        <tr>
                            <td><?= h($product->id) ?></td>
                            <td><?= h($product->uuid) ?></td>
                            <td><?= h($product->name) ?></td>
                            <td><?= h($product->code) ?></td>
                            <td><?= h($product->status) ?></td>
                            <td><?= h($product->created) ?></td>
                            <td><?= h($product->modified) ?></td>
                            <td><?= h($product->deleted_at) ?></td>
                            <td><?= h($product->created_by) ?></td>
                            <td><?= h($product->modified_by) ?></td>
                            <td><?= h($product->deleted_by) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Products', 'action' => 'view', $product->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Products', 'action' => 'edit', $product->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Products', 'action' => 'delete', $product->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $product->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Recipes') ?></h4>
                <?php if (!empty($company->recipes)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('Agency Id') ?></th>
                            <th><?= __('Name') ?></th>
                            <th><?= __('Code') ?></th>
                            <th><?= __('Note') ?></th>
                            <th><?= __('Status') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($company->recipes as $recipe) : ?>
                        <tr>
                            <td><?= h($recipe->id) ?></td>
                            <td><?= h($recipe->uuid) ?></td>
                            <td><?= h($recipe->agency_id) ?></td>
                            <td><?= h($recipe->name) ?></td>
                            <td><?= h($recipe->code) ?></td>
                            <td><?= h($recipe->note) ?></td>
                            <td><?= h($recipe->status) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Recipes', 'action' => 'view', $recipe->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Recipes', 'action' => 'edit', $recipe->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Recipes', 'action' => 'delete', $recipe->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $recipe->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related User Connections') ?></h4>
                <?php if (!empty($company->user_connections)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('User Id') ?></th>
                            <th><?= __('Connexion Time') ?></th>
                            <th><?= __('Logout Time') ?></th>
                            <th><?= __('Session Duration Seconds') ?></th>
                            <th><?= __('Ip Address') ?></th>
                            <th><?= __('User Agent') ?></th>
                            <th><?= __('Device Id') ?></th>
                            <th><?= __('Connection Type') ?></th>
                            <th><?= __('Session Token') ?></th>
                            <th><?= __('Agency Id') ?></th>
                            <th><?= __('Role Used') ?></th>
                            <th><?= __('Actions Count') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Location') ?></th>
                            <th><?= __('Created At') ?></th>
                            <th><?= __('Updated At') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($company->user_connections as $userConnection) : ?>
                        <tr>
                            <td><?= h($userConnection->id) ?></td>
                            <td><?= h($userConnection->uuid) ?></td>
                            <td><?= h($userConnection->user_id) ?></td>
                            <td><?= h($userConnection->connexion_time) ?></td>
                            <td><?= h($userConnection->logout_time) ?></td>
                            <td><?= h($userConnection->session_duration_seconds) ?></td>
                            <td><?= h($userConnection->ip_address) ?></td>
                            <td><?= h($userConnection->user_agent) ?></td>
                            <td><?= h($userConnection->device_id) ?></td>
                            <td><?= h($userConnection->connection_type) ?></td>
                            <td><?= h($userConnection->session_token) ?></td>
                            <td><?= h($userConnection->agency_id) ?></td>
                            <td><?= h($userConnection->role_used) ?></td>
                            <td><?= h($userConnection->actions_count) ?></td>
                            <td><?= h($userConnection->status) ?></td>
                            <td><?= h($userConnection->location) ?></td>
                            <td><?= h($userConnection->created_at) ?></td>
                            <td><?= h($userConnection->updated_at) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'UserConnections', 'action' => 'view', $userConnection->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'UserConnections', 'action' => 'edit', $userConnection->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'UserConnections', 'action' => 'delete', $userConnection->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $userConnection->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Users') ?></h4>
                <?php if (!empty($company->users)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Uuid') ?></th>
                            <th><?= __('First Name') ?></th>
                            <th><?= __('Last Name') ?></th>
                            <th><?= __('Username') ?></th>
                            <th><?= __('Email') ?></th>
                            <th><?= __('Email Verified') ?></th>
                            <th><?= __('Password') ?></th>
                            <th><?= __('Role') ?></th>
                            <th><?= __('Agency Id') ?></th>
                            <th><?= __('Till Id') ?></th>
                            <th><?= __('Current Agency Id') ?></th>
                            <th><?= __('Current Company Id') ?></th>
                            <th><?= __('Agencies Assigned') ?></th>
                            <th><?= __('Companies Assigned') ?></th>
                            <th><?= __('Roles Assigned') ?></th>
                            <th><?= __('Last Login') ?></th>
                            <th><?= __('Last Logout') ?></th>
                            <th><?= __('Active Connections') ?></th>
                            <th><?= __('Connection Status') ?></th>
                            <th><?= __('Last Url Before Logout') ?></th>
                            <th><?= __('Last Action') ?></th>
                            <th><?= __('Session Token') ?></th>
                            <th><?= __('Session Expiration') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th><?= __('Created By') ?></th>
                            <th><?= __('Modified By') ?></th>
                            <th><?= __('Deleted At') ?></th>
                            <th><?= __('Deleted By') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($company->users as $user) : ?>
                        <tr>
                            <td><?= h($user->id) ?></td>
                            <td><?= h($user->uuid) ?></td>
                            <td><?= h($user->first_name) ?></td>
                            <td><?= h($user->last_name) ?></td>
                            <td><?= h($user->username) ?></td>
                            <td><?= h($user->email) ?></td>
                            <td><?= h($user->email_verified) ?></td>
                            <td><?= h($user->password) ?></td>
                            <td><?= h($user->role) ?></td>
                            <td><?= h($user->agency_id) ?></td>
                            <td><?= h($user->till_id) ?></td>
                            <td><?= h($user->current_agency_id) ?></td>
                            <td><?= h($user->current_company_id) ?></td>
                            <td><?= h($user->agencies_assigned) ?></td>
                            <td><?= h($user->companies_assigned) ?></td>
                            <td><?= h($user->roles_assigned) ?></td>
                            <td><?= h($user->last_login) ?></td>
                            <td><?= h($user->last_logout) ?></td>
                            <td><?= h($user->active_connections) ?></td>
                            <td><?= h($user->connection_status) ?></td>
                            <td><?= h($user->last_url_before_logout) ?></td>
                            <td><?= h($user->last_action) ?></td>
                            <td><?= h($user->session_token) ?></td>
                            <td><?= h($user->session_expiration) ?></td>
                            <td><?= h($user->created) ?></td>
                            <td><?= h($user->modified) ?></td>
                            <td><?= h($user->created_by) ?></td>
                            <td><?= h($user->modified_by) ?></td>
                            <td><?= h($user->deleted_at) ?></td>
                            <td><?= h($user->deleted_by) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Users', 'action' => 'view', $user->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Users', 'action' => 'edit', $user->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Users', 'action' => 'delete', $user->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $user->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>