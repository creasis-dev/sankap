<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AgencySpendingLimit Entity
 *
 * @property int $id
 * @property int $company_id
 * @property int $agency_id
 * @property string $limit_amount
 * @property \Cake\I18n\Date|null $effective_from
 * @property \Cake\I18n\Date|null $effective_to
 * @property int|null $created_by
 * @property \Cake\I18n\DateTime $created
 * @property int|null $updated_by
 * @property \Cake\I18n\DateTime $modified
 * @property int $modified_count
 * @property int $times_reached_count
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 */
class AgencySpendingLimit extends Entity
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
        'company_id' => true,
        'agency_id' => true,
        'limit_amount' => true,
        'effective_from' => true,
        'effective_to' => true,
        'created_by' => true,
        'created' => true,
        'updated_by' => true,
        'modified' => true,
        'modified_count' => true,
        'times_reached_count' => true,
        'company' => true,
        'agency' => true,
    ];
}
