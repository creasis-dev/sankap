<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Company Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int|null $owner_id
 * @property string|null $owner_name
 * @property string|null $owner_phone
 * @property string|null $owner_email
 * @property string $name
 * @property string|null $trade_name
 * @property string|null $rccm
 * @property string|null $nui
 * @property string|null $sector
 * @property string $legal_form
 * @property string $headquarters
 * @property string|null $city
 * @property string|null $region
 * @property string $country
 * @property string $currency
 * @property string $currency_long
 * @property \Cake\I18n\DateTime|null $last_finance_snapshot_date
 * @property string $gain
 * @property string $expense
 * @property string $losses
 * @property string $cash_on_hand
 * @property string $bank_balance
 * @property string $balance
 * @property string $working_capital
 * @property string $working_capital_req
 * @property string $net_cash
 * @property string $total_receivables
 * @property string $total_payables
 * @property string $debt
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $website
 * @property string|null $logo_url
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $deleted_by
 * @property string $status
 *
 * @property \App\Model\Entity\User $owner
 * @property \App\Model\Entity\Agency[] $agencies
 * @property \App\Model\Entity\AgenciesProduct[] $agencies_products
 * @property \App\Model\Entity\AgencyFinance[] $agency_finances
 * @property \App\Model\Entity\CompanyFinance[] $company_finances
 * @property \App\Model\Entity\Ingredient[] $ingredients
 * @property \App\Model\Entity\ProductionSession[] $production_sessions
 * @property \App\Model\Entity\Production[] $productions
 * @property \App\Model\Entity\Product[] $products
 * @property \App\Model\Entity\Recipe[] $recipes
 * @property \App\Model\Entity\UserConnection[] $user_connections
 * @property \App\Model\Entity\User[] $users
 */
class Company extends Entity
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
        'owner_id' => true,
        'owner_name' => true,
        'owner_phone' => true,
        'owner_email' => true,
        'name' => true,
        'trade_name' => true,
        'rccm' => true,
        'nui' => true,
        'sector' => true,
        'legal_form' => true,
        'headquarters' => true,
        'city' => true,
        'region' => true,
        'country' => true,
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
        'phone' => true,
        'email' => true,
        'website' => true,
        'logo_url' => true,
        'created' => true,
        'modified' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_at' => true,
        'deleted_by' => true,
        'status' => true,
        'owner' => true,
        'agencies' => true,
        'agencies_products' => true,
        'agency_finances' => true,
        'company_finances' => true,
        'ingredients' => true,
        'production_sessions' => true,
        'productions' => true,
        'products' => true,
        'recipes' => true,
        'user_connections' => true,
        'users' => true,
    ];
}
