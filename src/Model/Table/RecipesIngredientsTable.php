<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecipesIngredients Model
 *
 * @property \App\Model\Table\RecipesTable&\Cake\ORM\Association\BelongsTo $Recipes
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\BelongsTo $Ingredients
 *
 * @method \App\Model\Entity\RecipesIngredient newEmptyEntity()
 * @method \App\Model\Entity\RecipesIngredient newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\RecipesIngredient> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecipesIngredient get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\RecipesIngredient findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\RecipesIngredient patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\RecipesIngredient> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecipesIngredient|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\RecipesIngredient saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\RecipesIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecipesIngredient>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecipesIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecipesIngredient> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecipesIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecipesIngredient>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecipesIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecipesIngredient> deleteManyOrFail(iterable $entities, array $options = [])
 */
class RecipesIngredientsTable extends Table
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

        $this->setTable('recipes_ingredients');
        $this->setDisplayField(['recipe_id', 'ingredient_id']);
        $this->setPrimaryKey(['recipe_id', 'ingredient_id']);

        $this->belongsTo('Recipes', [
            'foreignKey' => 'recipe_id',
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
            ->scalar('uuid')
            ->maxLength('uuid', 36)
            ->allowEmptyString('uuid')
            ->add('uuid', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->integer('recipe_id')
            ->notEmptyString('recipe_id');

        $validator
            ->integer('ingredient_id')
            ->notEmptyString('ingredient_id');

        $validator
            ->decimal('standard_quantity')
            ->allowEmptyString('standard_quantity');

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
        $rules->add($rules->existsIn(['recipe_id'], 'Recipes'), ['errorField' => 'recipe_id']);
        $rules->add($rules->existsIn(['ingredient_id'], 'Ingredients'), ['errorField' => 'ingredient_id']);

        return $rules;
    }
}
