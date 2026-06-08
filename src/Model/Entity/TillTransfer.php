<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * TillTransfer Entity
 *
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property int $agency_id
 * @property int $source_till_id
 * @property int $destination_till_id
 * @property string $amount
 * @property string|null $reference
 * @property string|null $note
 * @property string $status
 * @property int $created_by
 * @property int|null $validated_by
 * @property \Cake\I18n\DateTime|null $validated_at
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\Till $source_till
 * @property \App\Model\Entity\Till $destination_till
 */
class TillTransfer extends Entity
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
        'source_till_id' => true,
        'destination_till_id' => true,
        'amount' => true,
        'reference' => true,
        'note' => true,
        'status' => true,
        'created_by' => true,
        'validated_by' => true,
        'validated_at' => true,
        'created' => true,
        'modified' => true,
        'company' => true,
        'agency' => true,
        'source_till' => true,
        'destination_till' => true,
    ];
}
