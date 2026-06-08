<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Agency Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property int|null $manager_id
 * @property string|null $manager_name
 * @property string|null $manager_phone
 * @property string|null $manager_email
 * @property string $name
 * @property string $code
 * @property string|null $description
 * @property string|null $city
 * @property string|null $region
 * @property string $address
 * @property string|null $phone
 * @property string|null $email
 * @property string $currency
 * @property string $currency_long
 * @property \Cake\I18n\DateTime|null $last_finance_snapshot_date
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
 * @property string $status
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $deleted_by
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\User $manager
 * @property \App\Model\Entity\AgencyFinance[] $agency_finances
 * @property \App\Model\Entity\ProductionSession[] $production_sessions
 * @property \App\Model\Entity\Production[] $productions
 * @property \App\Model\Entity\Recipe[] $recipes
 * @property \App\Model\Entity\UserConnection[] $user_connections
 * @property \App\Model\Entity\User[] $users
 * @property \App\Model\Entity\Product[] $products
 */
class Agency extends Entity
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
        'manager_id' => true,
        'manager_name' => true,
        'manager_phone' => true,
        'manager_email' => true,
        'name' => true,
        'code' => true,
        'description' => true,
        'city' => true,
        'region' => true,
        'address' => true,
        'phone' => true,
        'email' => true,
        'currency' => true,
        'currency_long' => true,
        'last_finance_snapshot_date' => true,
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
        'status' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_by' => true,
        'company' => true,
        'manager' => true,
        'agency_finances' => true,
        'production_sessions' => true,
        'productions' => true,
        'recipes' => true,
        'user_connections' => true,
        'users' => true,
        'products' => true,
        'ingredients' => true,
        'orders' => true,
    ];
}
