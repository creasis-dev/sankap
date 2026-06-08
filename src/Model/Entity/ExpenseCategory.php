<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ExpenseCategory Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property string $name
 * @property int|null $parent_id
 * @property string|null $description
 * @property int $subcategories_count
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\ParentExpenseCategory $parent_expense_category
 * @property \App\Model\Entity\ChildExpenseCategory[] $child_expense_categories
 */
class ExpenseCategory extends Entity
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
        'name' => true,
        'parent_id' => true,
        'description' => true,
        'subcategories_count' => false,
        'created_at' => true,
        'updated_at' => true,
        'company' => true,
        'parent_expense_category' => true,
        'child_expense_categories' => true,
    ];
}
