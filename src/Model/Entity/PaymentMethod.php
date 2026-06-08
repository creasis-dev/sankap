<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PaymentMethod Entity
 *
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property string $name
 * @property string|null $note
 * @property bool|null $requires_reference
 * @property int $status
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $deleted_by
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Payment[] $payments
 */
class PaymentMethod extends Entity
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
        'note' => true,
        'requires_reference' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_by' => true,
        'company' => true,
        'payments' => true,
    ];

    protected function _getUsageCount()
    {
        return count($payments);
    }
}
