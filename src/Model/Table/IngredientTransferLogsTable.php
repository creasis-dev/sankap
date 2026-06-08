<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
/**
 * IngredientTransferLogs Model
 *
 * @property \App\Model\Table\IngredientTransfersTable&\Cake\ORM\Association\BelongsTo $IngredientTransfers
 *
 * @method \App\Model\Entity\IngredientTransferLog newEmptyEntity()
 * @method \App\Model\Entity\IngredientTransferLog newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\IngredientTransferLog> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\IngredientTransferLog get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\IngredientTransferLog findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\IngredientTransferLog patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\IngredientTransferLog> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\IngredientTransferLog|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\IngredientTransferLog saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransferLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransferLog>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransferLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransferLog> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransferLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransferLog>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransferLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransferLog> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class IngredientTransferLogsTable extends Table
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

        $this->setTable('ingredient_transfer_logs');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('IngredientTransfers', [
            'foreignKey' => 'ingredient_transfer_id',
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
            ->integer('ingredient_transfer_id')
            ->notEmptyString('ingredient_transfer_id');

        $validator
            ->scalar('status')
            ->maxLength('status', 30)
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator
            ->integer('created_by')
            ->requirePresence('created_by', 'create')
            ->notEmptyString('created_by');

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
        $rules->add($rules->existsIn(['ingredient_transfer_id'], 'IngredientTransfers'), ['errorField' => 'ingredient_transfer_id']);

        return $rules;
    }
}
