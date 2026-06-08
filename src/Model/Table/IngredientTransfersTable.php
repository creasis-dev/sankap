<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

use Cake\Event\EventInterface;
use Cake\Datasource\EntityInterface;
use Cake\ORM\TableRegistry;
/**
 * IngredientTransfers Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $SourceAgencies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $DestinationAgencies
 * @property \App\Model\Table\IngredientTransferLogsTable&\Cake\ORM\Association\HasMany $IngredientTransferLogs
 *
 * @method \App\Model\Entity\IngredientTransfer newEmptyEntity()
 * @method \App\Model\Entity\IngredientTransfer newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\IngredientTransfer> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\IngredientTransfer get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\IngredientTransfer findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\IngredientTransfer patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\IngredientTransfer> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\IngredientTransfer|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\IngredientTransfer saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransfer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransfer>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransfer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransfer> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransfer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransfer>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransfer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransfer> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class IngredientTransfersTable extends Table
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

        $this->setTable('ingredient_transfers');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('SourceAgencies', [
            'foreignKey' => 'source_agency_id',
            'className' => 'Agencies',
            'joinType' => 'LEFT', // <-- CRUCIAL : Permet de charger le transfert même si source_agency_id est NULLER',
        ]);
        $this->belongsTo('DestinationAgencies', [
            'foreignKey' => 'destination_agency_id',
            'className' => 'Agencies',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('IngredientTransferItems', [
            'foreignKey' => 'ingredient_transfer_id',
        ]);
        $this->hasMany('IngredientTransferLogs', [
            'foreignKey' => 'ingredient_transfer_id',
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
            ->integer('source_agency_id')
            ->allowEmptyString('source_agency_id');

        $validator
            ->integer('destination_agency_id')
            ->notEmptyString('destination_agency_id');

        $validator
            ->scalar('status')
            ->maxLength('status', 30)
            ->notEmptyString('status');

        $validator
            ->scalar('notes')
            ->allowEmptyString('notes');

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->integer('modified_by')
            ->allowEmptyString('modified_by');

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
        $rules->add($rules->existsIn(['source_agency_id'], 'SourceAgencies'), ['errorField' => 'source_agency_id']);
        $rules->add($rules->existsIn(['destination_agency_id'], 'DestinationAgencies'), ['errorField' => 'destination_agency_id']);

        return $rules;
    }

    public function afterSave(EventInterface $event, EntityInterface $entity, \ArrayObject $options)
    {
        // Si le statut a changé (ou si c'est une nouvelle ligne)
        if ($entity->isDirty('status') || $entity->isNew()) {
            $logsTable = TableRegistry::getTableLocator()->get('IngredientTransferLogs');
            $log = $logsTable->newEmptyEntity();
            
            $log->ingredient_transfer_id = $entity->id;
            $log->status = $entity->status;
            // On récupère l'ID utilisateur qui a modifié l'entité
            $log->created_by = $entity->modified_by ?? $entity->created_by ?? 1; 

            $logsTable->save($log);
        }
    }
}
