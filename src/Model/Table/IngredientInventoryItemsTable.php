<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * IngredientInventoryItems Model
 *
 * @property \App\Model\Table\IngredientInventoriesTable&\Cake\ORM\Association\BelongsTo $IngredientInventories
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\BelongsTo $Ingredients
 *
 * @method \App\Model\Entity\IngredientInventoryItem newEmptyEntity()
 * @method \App\Model\Entity\IngredientInventoryItem newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\IngredientInventoryItem> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\IngredientInventoryItem get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\IngredientInventoryItem findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\IngredientInventoryItem patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\IngredientInventoryItem> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\IngredientInventoryItem|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\IngredientInventoryItem saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientInventoryItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientInventoryItem>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientInventoryItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientInventoryItem> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientInventoryItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientInventoryItem>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientInventoryItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientInventoryItem> deleteManyOrFail(iterable $entities, array $options = [])
 */
class IngredientInventoryItemsTable extends Table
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

        $this->setTable('ingredient_inventory_items');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('IngredientInventories', [
            'foreignKey' => 'ingredient_inventory_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Ingredients', [
            'foreignKey' => 'ingredient_id',
            'joinType' => 'INNER',
        ]);
        // src/Model/Table/IngredientInventoryItemsTable.php

        $this->belongsTo('AgenciesIngredients', [
            'foreignKey' => ['agency_id', 'ingredient_id'],
            'targetForeignKey' => ['agency_id', 'ingredient_id'],
            'joinType' => 'INNER',
            'propertyName' => 'current_stock'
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
            ->integer('ingredient_inventory_id')
            ->notEmptyString('ingredient_inventory_id');

        $validator
            ->integer('agency_id')
            ->notEmptyString('agency_id');

        $validator
            ->integer('ingredient_id')
            ->notEmptyString('ingredient_id');

        $validator
            ->decimal('theoretical_quantity')
            ->notEmptyString('theoretical_quantity');

        $validator
            ->decimal('actual_quantity')
            ->notEmptyString('actual_quantity');

        $validator
            ->decimal('discrepancy')
            ->notEmptyString('discrepancy');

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
        $rules->add($rules->existsIn(['ingredient_inventory_id'], 'IngredientInventories'), ['errorField' => 'ingredient_inventory_id']);
        // Règle composite : force la vérification de l'existence du stock de cette agence
        $rules->add($rules->existsIn(['agency_id', 'ingredient_id'], 'AgenciesIngredients'), ['errorField' => 'ingredient_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);
        $rules->add($rules->existsIn(['ingredient_id'], 'Ingredients'), ['errorField' => 'ingredient_id']);

        return $rules;
    }
}
