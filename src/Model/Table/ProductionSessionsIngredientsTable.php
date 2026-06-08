<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductionSessionsIngredients Model
 *
 * @property \App\Model\Table\ProductionSessionsTable&\Cake\ORM\Association\BelongsTo $ProductionSessions
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\BelongsTo $Ingredients
 *
 * @method \App\Model\Entity\ProductionSessionsIngredient newEmptyEntity()
 * @method \App\Model\Entity\ProductionSessionsIngredient newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionSessionsIngredient> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductionSessionsIngredient get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductionSessionsIngredient findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductionSessionsIngredient patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionSessionsIngredient> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductionSessionsIngredient|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductionSessionsIngredient saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSessionsIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSessionsIngredient>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSessionsIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSessionsIngredient> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSessionsIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSessionsIngredient>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSessionsIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSessionsIngredient> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductionSessionsIngredientsTable extends Table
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

        $this->setTable('production_sessions_ingredients');
        $this->setDisplayField(['production_session_id', 'ingredient_id']);
        $this->setPrimaryKey(['production_session_id', 'ingredient_id']);

        $this->belongsTo('ProductionSessions', [
            'foreignKey' => 'production_session_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Ingredients', [
            'foreignKey' => 'ingredient_id',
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
            ->decimal('initial_stock_quantity')
            ->allowEmptyString('initial_stock_quantity');

        $validator
            ->decimal('end_stock_quantity')
            ->allowEmptyString('end_stock_quantity');

        $validator
            ->decimal('used_quantity')
            ->allowEmptyString('used_quantity');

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
        $rules->add($rules->existsIn(['production_session_id'], 'ProductionSessions'), ['errorField' => 'production_session_id']);
        $rules->add($rules->existsIn(['ingredient_id'], 'Ingredients'), ['errorField' => 'ingredient_id']);

        return $rules;
    }
}
