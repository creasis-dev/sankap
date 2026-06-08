<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AgencyFinance Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property int $agency_id
 * @property \Cake\I18n\Date $entry_date
 * @property \Cake\I18n\Date $start_date
 * @property \Cake\I18n\Date $end_date
 * @property string $gain
 * @property string $expense
 * @property string $losses
 * @property string $cash_on_hand
 * @property string|null $bank_balance
 * @property string $balance
 * @property string $working_capital
 * @property string $working_capital_req
 * @property string $net_cash
 * @property string $total_receivables
 * @property string $total_payables
 * @property string $debt
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 */
class AgencyFinance extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'uuid' => true,
        'company_id' => true,
        'agency_id' => true,
        'entry_date' => true,
        'start_date' => true,
        'end_date' => true,
        'gain' => true,
        'expense' => true,
        'losses' => true,
        'cash_on_hand' => true,
        'bank_balance' => true,
        'balance' => true,
        'working_capital' => true,
        'working_capital_req' => true,
        'net_cash' => true,
        'total_receivables' => true,
        'total_payables' => true,
        'debt' => true,
        'company' => true,
        'agency' => true,
    ];
}
