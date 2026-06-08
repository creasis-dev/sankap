<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * IngredientInventories Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\IngredientInventoryItemsTable&\Cake\ORM\Association\HasMany $IngredientInventoryItems
 *
 * @method \App\Model\Entity\IngredientInventory newEmptyEntity()
 * @method \App\Model\Entity\IngredientInventory newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\IngredientInventory> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\IngredientInventory get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\IngredientInventory findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\IngredientInventory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\IngredientInventory> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\IngredientInventory|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\IngredientInventory saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientInventory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientInventory>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientInventory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientInventory> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientInventory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientInventory>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientInventory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientInventory> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class IngredientInventoriesTable extends Table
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

        $this->setTable('ingredient_inventories');
        $this->setDisplayField('type');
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
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('IngredientInventoryItems', [
            'foreignKey' => 'ingredient_inventory_id',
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
            ->dateTime('inventory_date')
            ->requirePresence('inventory_date', 'create')
            ->notEmptyDateTime('inventory_date');

        $validator
            ->scalar('type')
            ->maxLength('type', 20)
            ->notEmptyString('type');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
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
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
