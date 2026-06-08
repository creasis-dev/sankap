<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Users Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\ProductionSessionsTable&\Cake\ORM\Association\HasMany $ProductionSessions
 * @property \App\Model\Table\ProductionsTable&\Cake\ORM\Association\HasMany $Productions
 * @property \App\Model\Table\UserConnectionsTable&\Cake\ORM\Association\HasMany $UserConnections
 *
 * @method \App\Model\Entity\User newEmptyEntity()
 * @method \App\Model\Entity\User newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\User> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\User get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\User findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\User patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\User> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\User|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\User saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UsersTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('last_name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
        ]);
        $this->hasMany('ProductionSessions', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('Productions', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('UserConnections', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('UserAgencies', [
            'foreignKey' => 'user_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('uuid')
            ->maxLength('uuid', 36)
            ->allowEmptyString('uuid')
            ->add('uuid', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('first_name')
            ->maxLength('first_name', 100)
            ->allowEmptyString('first_name');

        $validator
            ->scalar('last_name')
            ->maxLength('last_name', 100)
            ->requirePresence('last_name', 'create')
            ->notEmptyString('last_name');

        $validator
            ->scalar('username')
            ->maxLength('username', 50)
            ->requirePresence('username', 'create')
            ->notEmptyString('username')
            ->add('username', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email')
            ->add('email', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->boolean('email_verified')
            ->allowEmptyString('email_verified');

        $validator
            ->scalar('password')
            ->maxLength('password', 255)
            ->requirePresence('password', 'create')
            ->notEmptyString('password');

        $validator
            ->scalar('role')
            ->maxLength('role', 50)
            ->allowEmptyString('role');

        $validator
            ->integer('company_id')
            ->allowEmptyString('company_id');

        $validator
            ->integer('agency_id')
            ->allowEmptyString('agency_id');

        $validator
            ->integer('till_id')
            ->allowEmptyString('till_id');

        $validator
            ->integer('current_agency_id')
            ->allowEmptyString('current_agency_id');

        $validator
            ->integer('current_company_id')
            ->allowEmptyString('current_company_id');

        $validator
            ->integer('agencies_assigned')
            ->notEmptyString('agencies_assigned');

        $validator
            ->integer('companies_assigned')
            ->notEmptyString('companies_assigned');

        $validator
            ->integer('roles_assigned')
            ->notEmptyString('roles_assigned');

        $validator
            ->dateTime('last_login')
            ->allowEmptyDateTime('last_login');

        $validator
            ->dateTime('last_logout')
            ->allowEmptyDateTime('last_logout');

        $validator
            ->integer('active_connections')
            ->notEmptyString('active_connections');

        $validator
            ->scalar('connection_status')
            ->maxLength('connection_status', 20)
            ->allowEmptyString('connection_status');

        $validator
            ->scalar('last_url_before_logout')
            ->allowEmptyString('last_url_before_logout');

        $validator
            ->scalar('last_action')
            ->allowEmptyString('last_action');

        $validator
            ->scalar('session_token')
            ->maxLength('session_token', 36)
            ->allowEmptyString('session_token')
            ->add('session_token', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->dateTime('session_expiration')
            ->allowEmptyDateTime('session_expiration');

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->integer('modified_by')
            ->allowEmptyString('modified_by');

        $validator
            ->dateTime('deleted_at')
            ->allowEmptyDateTime('deleted_at');

        $validator
            ->integer('deleted_by')
            ->allowEmptyString('deleted_by');

        return $validator;
    }

    /**
     * Spécification de validation dédiée au changement de mot de passe
     * Déclenché via ['validate' => 'password'] dans patchEntity()
     *
     * @param \Cake\Validation\Validator $validator L'instance du validateur
     * @return \Cake\Validation\Validator
     */
    public function validationPassword(Validator $validator): Validator
    {
        // 1. Règle pour le nouveau mot de passe
        $validator
            ->scalar('password')
            ->notEmptyString('password', 'Le nouveau mot de passe est obligatoire.');
            // ->minLength('password', 3, 'Le nouveau mot de passe doit contenir au moins 8 caractères.');

        // 2. Règle pour la confirmation
        $validator
            ->scalar('confirm_password')
            ->notEmptyString('confirm_password', 'Veuillez confirmer votre mot de passe.')
            ->sameAs('confirm_password', 'password', 'La confirmation ne correspond pas au nouveau mot de passe.');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['username']), ['errorField' => 'username']);
        $rules->add($rules->isUnique(['email']), ['errorField' => 'email']);
        $rules->add($rules->isUnique(['uuid'], ['allowMultipleNulls' => true]), ['errorField' => 'uuid']);
        $rules->add($rules->isUnique(['session_token'], ['allowMultipleNulls' => true]), ['errorField' => 'session_token']);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);

        return $rules;
    }
}
