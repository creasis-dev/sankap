<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductionsIngredients Model
 *
 * @property \App\Model\Table\ProductionsTable&\Cake\ORM\Association\BelongsTo $Productions
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\BelongsTo $Ingredients
 *
 * @method \App\Model\Entity\ProductionsIngredient newEmptyEntity()
 * @method \App\Model\Entity\ProductionsIngredient newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionsIngredient> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductionsIngredient get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductionsIngredient findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductionsIngredient patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionsIngredient> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductionsIngredient|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductionsIngredient saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionsIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionsIngredient>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionsIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionsIngredient> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionsIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionsIngredient>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionsIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionsIngredient> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductionsIngredientsTable extends Table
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

        $this->setTable('productions_ingredients');
        $this->setDisplayField(['production_id', 'ingredient_id']);
        $this->setPrimaryKey(['production_id', 'ingredient_id']);

        $this->belongsTo('Productions', [
            'foreignKey' => 'production_id',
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
        $rules->add($rules->existsIn(['production_id'], 'Productions'), ['errorField' => 'production_id']);
        $rules->add($rules->existsIn(['ingredient_id'], 'Ingredients'), ['errorField' => 'ingredient_id']);

        return $rules;
    }
}
