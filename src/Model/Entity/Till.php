<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Till Entity
 *
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property int $agency_id
 * @property string $name
 * @property string $code
 * @property string $type
 * @property string|null $description
 * @property string $current_balance
 * @property int $status
 * @property bool $is_open
 * @property int|null $is_main
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $deleted_by
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\Credit[] $credits
 * @property \App\Model\Entity\Expense[] $expenses
 * @property \App\Model\Entity\Payment[] $payments
 * @property \App\Model\Entity\Session[] $sessions
 * @property \App\Model\Entity\User[] $users
 */
class Till extends Entity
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
        'name' => true,
        'code' => true,
        'type' => true,
        'description' => true,
        'current_balance' => true,
        'status' => true,
        'is_open' => true,
        'is_main' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_by' => true,
        'company' => true,
        'agency' => true,
        'credits' => true,
        'expenses' => true,
        'payments' => true,
        'sessions' => true,
        'users' => true,
    ];

    protected function _getTypeLabeled()
    {
        $values = [
            'physical' => __('Caisse Physique (Espèces / CFA)'),
            'mixed' => __('Caisse complète (Espèces / Mobile)'),
            'mobile' => __('Compte Mobile Money (Flotte Téléphone)'),
            'virtual' => __('Caisse Virtuelle / Compte Bancaire / Virement')
        ];

        return $values[$this->type];
    }
}
