<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserAgency Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $user_id
 * @property int $agency_id
 * @property int $company_id
 * @property \Cake\I18n\DateTime $assigned_at
 * @property int|null $assigned_by
 * @property string|null $role_in_agency
 * @property string $status
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $deleted_by
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\Company $company
 */
class UserAgency extends Entity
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
        'user_id' => true,
        'agency_id' => true,
        'company_id' => true,
        'assigned_at' => true,
        'assigned_by' => true,
        'role_in_agency' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_by' => true,
        'user' => true,
        'agency' => true,
        'company' => true,
    ];
}
