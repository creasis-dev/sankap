<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Productions Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\ProductionSessionsTable&\Cake\ORM\Association\BelongsTo $ProductionSessions
 * @property \App\Model\Table\RecipesTable&\Cake\ORM\Association\BelongsTo $Recipes
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\BelongsToMany $Ingredients
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsToMany $Products
 *
 * @method \App\Model\Entity\Production newEmptyEntity()
 * @method \App\Model\Entity\Production newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Production> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Production get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Production findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Production patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Production> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Production|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Production saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Production>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Production>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Production>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Production> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Production>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Production>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Production>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Production> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ProductionsTable extends Table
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

        $this->setTable('productions');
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
        $this->belongsTo('ProductionSessions', [
            'foreignKey' => 'production_session_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Recipes', [
            'foreignKey' => 'recipe_id',
        ]);
        $this->belongsToMany('Ingredients', [
            'foreignKey' => 'production_id',
            'targetForeignKey' => 'ingredient_id',
            'joinTable' => 'productions_ingredients',
        ]);
        $this->belongsToMany('Products', [
            'foreignKey' => 'production_id',
            'targetForeignKey' => 'product_id',
            'joinTable' => 'productions_products',
        ]);
        $this->hasMany('ProductionsIngredients', [
            'foreignKey' => 'production_id',
        ]);
        $this->hasMany('ProductionsProducts', [
            'foreignKey' => 'production_id',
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
            ->integer('production_session_id')
            ->notEmptyString('production_session_id');

        $validator
            ->integer('recipe_id')
            ->allowEmptyString('recipe_id');

        $validator
            ->scalar('status')
            ->maxLength('status', 15)
            ->allowEmptyString('status');

        $validator
            ->boolean('is_standard')
            ->allowEmptyString('is_standard');

        $validator
            ->decimal('flour_used')
            ->allowEmptyString('flour_used');

        $validator
            ->decimal('bag_weight_standard')
            ->allowEmptyString('bag_weight_standard');

        $validator
            ->decimal('total_production_price')
            ->allowEmptyString('total_production_price');

        $validator
            ->decimal('total_production_weight')
            ->allowEmptyString('total_production_weight');

        $validator
            ->decimal('total_produced_qty')
            ->allowEmptyString('total_produced_qty');

        $validator
            ->decimal('yield_ratio')
            ->allowEmptyString('yield_ratio');

        $validator
            ->decimal('avg_price_per_bag')
            ->allowEmptyString('avg_price_per_bag');

        $validator
            ->decimal('avg_weight_per_bag')
            ->allowEmptyString('avg_weight_per_bag');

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
        $rules->add($rules->existsIn(['production_session_id'], 'ProductionSessions'), ['errorField' => 'production_session_id']);
        $rules->add($rules->existsIn(['recipe_id'], 'Recipes'), ['errorField' => 'recipe_id']);

        return $rules;
    }
}
