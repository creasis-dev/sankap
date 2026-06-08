<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * UserConnections Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 *
 * @method \App\Model\Entity\UserConnection newEmptyEntity()
 * @method \App\Model\Entity\UserConnection newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\UserConnection> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\UserConnection get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\UserConnection findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\UserConnection patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\UserConnection> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\UserConnection|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\UserConnection saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\UserConnection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UserConnection>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UserConnection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UserConnection> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UserConnection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UserConnection>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UserConnection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UserConnection> deleteManyOrFail(iterable $entities, array $options = [])
 */
class UserConnectionsTable extends Table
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

        $this->setTable('user_connections');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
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
            ->integer('user_id')
            ->notEmptyString('user_id');

        $validator
            ->dateTime('connexion_time')
            ->notEmptyDateTime('connexion_time');

        $validator
            ->dateTime('logout_time')
            ->allowEmptyDateTime('logout_time');

        $validator
            ->integer('session_duration_seconds')
            ->allowEmptyString('session_duration_seconds');

        $validator
            ->scalar('ip_address')
            ->maxLength('ip_address', 45)
            ->allowEmptyString('ip_address');

        $validator
            ->scalar('user_agent')
            ->allowEmptyString('user_agent');

        $validator
            ->scalar('device_id')
            ->allowEmptyString('device_id');

        $validator
            ->scalar('connection_type')
            ->maxLength('connection_type', 20)
            ->allowEmptyString('connection_type');

        $validator
            ->scalar('session_token')
            ->maxLength('session_token', 36)
            ->allowEmptyString('session_token');

        $validator
            ->integer('company_id')
            ->allowEmptyString('company_id');

        $validator
            ->integer('agency_id')
            ->allowEmptyString('agency_id');

        $validator
            ->scalar('role_used')
            ->maxLength('role_used', 50)
            ->allowEmptyString('role_used');

        $validator
            ->integer('actions_count')
            ->notEmptyString('actions_count');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->allowEmptyString('status');

        $validator
            ->scalar('location')
            ->allowEmptyString('location');

        $validator
            ->dateTime('created_at')
            ->notEmptyDateTime('created_at');

        $validator
            ->dateTime('updated_at')
            ->notEmptyDateTime('updated_at');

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
        $rules->add($rules->isUnique(['uuid'], ['allowMultipleNulls' => true]), ['errorField' => 'uuid']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);

        return $rules;
    }
}
