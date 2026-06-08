<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * User Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property string|null $first_name
 * @property string $last_name
 * @property string $username
 * @property string $email
 * @property bool|null $email_verified
 * @property string $password
 * @property string|null $role
 * @property int|null $company_id
 * @property int|null $agency_id
 * @property int|null $till_id
 * @property int|null $current_agency_id
 * @property int|null $current_company_id
 * @property int $agencies_assigned
 * @property int $companies_assigned
 * @property int $roles_assigned
 * @property \Cake\I18n\DateTime|null $last_login
 * @property \Cake\I18n\DateTime|null $last_logout
 * @property int $active_connections
 * @property string|null $connection_status
 * @property string|null $last_url_before_logout
 * @property string|null $last_action
 * @property string|null $session_token
 * @property \Cake\I18n\DateTime|null $session_expiration
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $deleted_by
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\ProductionSession[] $production_sessions
 * @property \App\Model\Entity\Production[] $productions
 * @property \App\Model\Entity\UserConnection[] $user_connections
 */
class User extends Entity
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
        'first_name' => true,
        'last_name' => true,
        'username' => true,
        'email' => true,
        'email_verified' => true,
        'password' => true,
        'role' => true,
        'company_id' => true,
        'agency_id' => true,
        'till_id' => true,
        'current_agency_id' => true,
        'current_company_id' => true,
        'agencies_assigned' => true,
        'companies_assigned' => true,
        'roles_assigned' => true,
        'last_login' => true,
        'last_logout' => true,
        'active_connections' => true,
        'connection_status' => true,
        'last_url_before_logout' => true,
        'last_action' => true,
        'session_token' => true,
        'session_expiration' => true,
        'created' => true,
        'modified' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_at' => true,
        'deleted_by' => true,
        'company' => true,
        'agency' => true,
        'production_sessions' => true,
        'productions' => true,
        'user_connections' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];

    protected function _setPassword(string $password): ?string
    {
        if (mb_strlen($password) > 0) {
            return (new DefaultPasswordHasher())->hash($password);
        }
        return null;
    }
}
