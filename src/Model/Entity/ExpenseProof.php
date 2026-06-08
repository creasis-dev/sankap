<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ExpenseProof Entity
 *
 * @property int $id
 * @property int $expense_id
 * @property string $file_name
 * @property string $file_url
 * @property int $uploaded_by
 * @property \Cake\I18n\DateTime $uploaded_at
 *
 * @property \App\Model\Entity\Expense $expense
 */
class ExpenseProof extends Entity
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
        'expense_id' => true,
        'file_name' => true,
        'file_url' => true,
        'uploaded_by' => true,
        'uploaded_at' => true,
        'expense' => true,
    ];
}
