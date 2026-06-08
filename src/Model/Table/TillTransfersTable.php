<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * TillTransfers Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\TillsTable&\Cake\ORM\Association\BelongsTo $SourceTills
 * @property \App\Model\Table\TillsTable&\Cake\ORM\Association\BelongsTo $DestinationTills
 *
 * @method \App\Model\Entity\TillTransfer newEmptyEntity()
 * @method \App\Model\Entity\TillTransfer newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\TillTransfer> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\TillTransfer get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\TillTransfer findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\TillTransfer patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\TillTransfer> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\TillTransfer|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\TillTransfer saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\TillTransfer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TillTransfer>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TillTransfer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TillTransfer> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TillTransfer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TillTransfer>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TillTransfer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TillTransfer> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TillTransfersTable extends Table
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

        $this->setTable('till_transfers');
        $this->setDisplayField('status');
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
        $this->belongsTo('SourceTills', [
            'foreignKey' => 'source_till_id',
            'className' => 'Tills',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('DestinationTills', [
            'foreignKey' => 'destination_till_id',
            'className' => 'Tills',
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
            ->uuid('uuid')
            ->notEmptyString('uuid')
            ->add('uuid', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->integer('company_id')
            ->notEmptyString('company_id');

        $validator
            ->integer('agency_id')
            ->notEmptyString('agency_id');

        $validator
            ->integer('source_till_id')
            ->notEmptyString('source_till_id');

        $validator
            ->integer('destination_till_id')
            ->notEmptyString('destination_till_id');

        $validator
            ->decimal('amount')
            ->requirePresence('amount', 'create')
            ->notEmptyString('amount');

        $validator
            ->scalar('reference')
            ->maxLength('reference', 50)
            ->allowEmptyString('reference');

        $validator
            ->scalar('note')
            ->allowEmptyString('note');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status');

        $validator
            ->integer('created_by')
            ->requirePresence('created_by', 'create')
            ->notEmptyString('created_by');

        $validator
            ->integer('validated_by')
            ->allowEmptyString('validated_by');

        $validator
            ->dateTime('validated_at')
            ->allowEmptyDateTime('validated_at');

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
        $rules->add($rules->isUnique(['uuid']), ['errorField' => 'uuid']);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);
        $rules->add($rules->existsIn(['source_till_id'], 'SourceTills'), ['errorField' => 'source_till_id']);
        $rules->add($rules->existsIn(['destination_till_id'], 'DestinationTills'), ['errorField' => 'destination_till_id']);

        return $rules;
    }
}
