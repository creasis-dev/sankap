<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserConnection Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $user_id
 * @property \Cake\I18n\DateTime $connexion_time
 * @property \Cake\I18n\DateTime|null $logout_time
 * @property int|null $session_duration_seconds
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $device_id
 * @property string|null $connection_type
 * @property string|null $session_token
 * @property int|null $company_id
 * @property int|null $agency_id
 * @property string|null $role_used
 * @property int $actions_count
 * @property string|null $status
 * @property string|null $location
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 */
class UserConnection extends Entity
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
        'connexion_time' => true,
        'logout_time' => true,
        'session_duration_seconds' => true,
        'ip_address' => true,
        'user_agent' => true,
        'device_id' => true,
        'connection_type' => true,
        'session_token' => true,
        'company_id' => true,
        'agency_id' => true,
        'role_used' => true,
        'actions_count' => true,
        'status' => true,
        'location' => true,
        'created_at' => true,
        'updated_at' => true,
        'user' => true,
        'company' => true,
        'agency' => true,
    ];
}
