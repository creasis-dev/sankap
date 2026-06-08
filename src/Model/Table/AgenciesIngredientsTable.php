<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AgenciesIngredients Model
 *
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\BelongsTo $Ingredients
 *
 * @method \App\Model\Entity\AgenciesIngredient newEmptyEntity()
 * @method \App\Model\Entity\AgenciesIngredient newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\AgenciesIngredient> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AgenciesIngredient get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\AgenciesIngredient findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\AgenciesIngredient patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\AgenciesIngredient> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\AgenciesIngredient|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\AgenciesIngredient saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\AgenciesIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgenciesIngredient>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AgenciesIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgenciesIngredient> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AgenciesIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgenciesIngredient>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AgenciesIngredient>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AgenciesIngredient> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AgenciesIngredientsTable extends Table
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

        $this->setTable('agencies_ingredients');
        $this->setDisplayField(['agency_id', 'ingredient_id']);
        $this->setPrimaryKey(['agency_id', 'ingredient_id']);

        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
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
            ->decimal('quantity')
            ->notEmptyString('quantity');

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
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);
        $rules->add($rules->existsIn(['ingredient_id'], 'Ingredients'), ['errorField' => 'ingredient_id']);

        return $rules;
    }
}
