<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AgencyFinances Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 *
 * @method \App\Model\Entity\AgencyFinance newEmptyEntity()
 * @method \App\Model\Entity\AgencyFinance newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\AgencyFinance> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AgencyFinance get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\AgencyFinance findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\AgencyFinance patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\AgencyFinance> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\AgencyFinance|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\AgencyFinance saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\AgencyFinance>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgencyFinance>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AgencyFinance>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgencyFinance> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AgencyFinance>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgencyFinance>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AgencyFinance>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgencyFinance> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AgencyFinancesTable extends Table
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

        $this->setTable('agency_finances');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
            'joinType' => 'INNER',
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
            ->integer('company_id')
            ->notEmptyString('company_id');

        $validator
            ->integer('agency_id')
            ->notEmptyString('agency_id');

        $validator
            ->date('entry_date')
            ->requirePresence('entry_date', 'create')
            ->notEmptyDate('entry_date');

        $validator
            ->date('start_date')
            ->requirePresence('start_date', 'create')
            ->notEmptyDate('start_date');

        $validator
            ->date('end_date')
            ->requirePresence('end_date', 'create')
            ->notEmptyDate('end_date');

        $validator
            ->decimal('gain')
            ->notEmptyString('gain');

        $validator
            ->decimal('expense')
            ->notEmptyString('expense');

        $validator
            ->decimal('losses')
            ->notEmptyString('losses');

        $validator
            ->decimal('cash_on_hand')
            ->notEmptyString('cash_on_hand');

        $validator
            ->decimal('bank_balance')
            ->allowEmptyString('bank_balance');

        $validator
            ->decimal('balance')
            ->notEmptyString('balance');

        $validator
            ->decimal('working_capital')
            ->notEmptyString('working_capital');

        $validator
            ->decimal('working_capital_req')
            ->notEmptyString('working_capital_req');

        $validator
            ->decimal('net_cash')
            ->notEmptyString('net_cash');

        $validator
            ->decimal('total_receivables')
            ->notEmptyString('total_receivables');

        $validator
            ->decimal('total_payables')
            ->notEmptyString('total_payables');

        $validator
            ->decimal('debt')
            ->notEmptyString('debt');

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
        $rules->add($rules->isUnique(['id']), ['errorField' => 'id']);
        $rules->add($rules->isUnique(['uuid'], ['allowMultipleNulls' => true]), ['errorField' => 'uuid']);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);

        return $rules;
    }
}
