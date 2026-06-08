<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Expense Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property int|null $agency_id
 * @property int|null $company_bank_account_id
 * @property int $category_id
 * @property int|null $subcategory_id
 * @property int|null $session_id
 * @property string $type
 * @property string $amount
 * @property string $payment_mode
 * @property string|null $currency
 * @property string $currency_long
 * @property string|null $description
 * @property int|null $initiated_by
 * @property \Cake\I18n\DateTime $initiated_at
 * @property int|null $ordered_by
 * @property \Cake\I18n\DateTime|null $ordered_at
 * @property \Cake\I18n\DateTime|null $planned_for
 * @property bool|null $is_priority
 * @property bool|null $approval_required
 * @property int|null $approval_by
 * @property \Cake\I18n\DateTime|null $approval_at
 * @property int|null $executed_by
 * @property \Cake\I18n\DateTime|null $executed_at
 * @property int|null $completed_by
 * @property \Cake\I18n\DateTime|null $completed_at
 * @property int|null $validated_by
 * @property \Cake\I18n\DateTime|null $validated_at
 * @property string|null $rejection_reason
 * @property string $status
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\CompanyBankAccount $company_bank_account
 * @property \App\Model\Entity\ExpenseCategory $category
 * @property \App\Model\Entity\ExpenseCategory $subcategory
 * @property \App\Model\Entity\Session $session
 */
class Expense extends Entity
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
        'company_bank_account_id' => true,
        'category_id' => true,
        'subcategory_id' => true,
        'session_id' => true,
        'type' => true,
        'amount' => true,
        'payment_mode' => true,
        'currency' => true,
        'currency_long' => true,
        'description' => true,
        'initiated_by' => true,
        'initiated_at' => true,
        'ordered_by' => true,
        'ordered_at' => true,
        'planned_for' => true,
        'is_priority' => true,
        'approval_required' => true,
        'approval_by' => true,
        'approval_at' => true,
        'executed_by' => true,
        'executed_at' => true,
        'completed_by' => true,
        'completed_at' => true,
        'validated_by' => true,
        'validated_at' => true,
        'rejection_reason' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'company' => true,
        'agency' => true,
        'company_bank_account' => true,
        'category' => true,
        'subcategory' => true,
        'session' => true,
        'beneficiary' => true,
        'id_number' => true,
    ];
}
