<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductionShifts Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\ProductionSessionsTable&\Cake\ORM\Association\HasMany $ProductionSessions
 *
 * @method \App\Model\Entity\ProductionShift newEmptyEntity()
 * @method \App\Model\Entity\ProductionShift newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionShift> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductionShift get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductionShift findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductionShift patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionShift> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductionShift|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductionShift saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionShift>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionShift>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionShift>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionShift> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionShift>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionShift>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionShift>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionShift> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductionShiftsTable extends Table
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

        $this->setTable('production_shifts');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('ProductionSessions', [
            'foreignKey' => 'production_shift_id',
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
            ->scalar('name')
            ->maxLength('name', 50)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->time('start_hour')
            ->requirePresence('start_hour', 'create')
            ->notEmptyTime('start_hour');

        $validator
            ->time('end_hour')
            ->requirePresence('end_hour', 'create')
            ->notEmptyTime('end_hour');

        $validator
            ->integer('company_id')
            ->notEmptyString('company_id');

        $validator
            ->integer('agency_id')
            ->notEmptyString('agency_id');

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
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);

        return $rules;
    }
}
