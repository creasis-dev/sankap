<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\I18n\FrozenDate;

/**
 * AgencySpendingLimits Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 *
 * @method \App\Model\Entity\AgencySpendingLimit newEmptyEntity()
 * @method \App\Model\Entity\AgencySpendingLimit newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\AgencySpendingLimit> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AgencySpendingLimit get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\AgencySpendingLimit findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\AgencySpendingLimit patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\AgencySpendingLimit> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\AgencySpendingLimit|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\AgencySpendingLimit saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\AgencySpendingLimit>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgencySpendingLimit>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AgencySpendingLimit>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgencySpendingLimit> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AgencySpendingLimit>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgencySpendingLimit>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AgencySpendingLimit>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgencySpendingLimit> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AgencySpendingLimitsTable extends Table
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

        $this->setTable('agency_spending_limits');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Creators', [
            'className' => 'Users', 
            'foreignKey' => 'created_by'
        ]);
        $this->belongsTo('Updaters', [
            'className' => 'Users', 
            'foreignKey' => 'updated_by'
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
            ->integer('company_id')
            ->notEmptyString('company_id');

        $validator
            ->integer('agency_id')
            ->notEmptyString('agency_id');

        $validator
            ->decimal('limit_amount')
            ->requirePresence('limit_amount', 'create')
            ->notEmptyString('limit_amount');

        $validator
            ->date('effective_from')
            ->allowEmptyDate('effective_from');

        $validator
            ->date('effective_to')
            ->allowEmptyDate('effective_to');

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->integer('updated_by')
            ->allowEmptyString('updated_by');

        $validator
            ->integer('modified_count')
            ->notEmptyString('modified_count');

        $validator
            ->integer('times_reached_count')
            ->notEmptyString('times_reached_count');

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
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);

        return $rules;
    }

    /**
     * Recherche la limite active pour une agence et calcule sa consommation actuelle
     */
    public function findCurrentStatus($query, array $options)
    {
        $agencyId = $options['agency_id'];
        $today = FrozenDate::now()->format('Y-m-d');

        return $query->select([
                'id',
                'limit_amount',
                'effective_from',
                'effective_to',
                'times_reached_count',
                // Sous-requête SQL pour sommer les dépenses réelles de l'agence sur la période de la limite
                'total_consumed' => $this->Expenses->find()
                    ->select(['sum' => $query->func()->sum('amount')])
                    ->where([
                        'Expenses.agency_id' => $agencyId,
                        'Expenses.status IN' => ['executed', 'completed'], // Statuts comptabilisés
                        'Expenses.deleted_at IS' => null,
                        'Expenses.initiated_at >= ' => new \Cake\Database\Expression\IdentifierExpression('AgencySpendingLimits.effective_from'),
                        'OR' => [
                            'AgencySpendingLimits.effective_to IS' => null,
                            'Expenses.initiated_at <= ' => new \Cake\Database\Expression\IdentifierExpression('AgencySpendingLimits.effective_to')
                        ]
                    ])
            ])
            ->where([
                'AgencySpendingLimits.agency_id' => $agencyId,
                'AgencySpendingLimits.effective_from <=' => $today,
                'OR' => [
                    'AgencySpendingLimits.effective_to IS' => null,
                    'AgencySpendingLimits.effective_to >=' => $today
                ]
            ]);
    }

}
