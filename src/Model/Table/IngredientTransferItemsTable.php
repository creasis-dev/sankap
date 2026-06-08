<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * IngredientTransferItems Model
 *
 * @property \App\Model\Table\IngredientTransfersTable&\Cake\ORM\Association\BelongsTo $IngredientTransfers
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\BelongsTo $Ingredients
 *
 * @method \App\Model\Entity\IngredientTransferItem newEmptyEntity()
 * @method \App\Model\Entity\IngredientTransferItem newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\IngredientTransferItem> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\IngredientTransferItem get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\IngredientTransferItem findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\IngredientTransferItem patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\IngredientTransferItem> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\IngredientTransferItem|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\IngredientTransferItem saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransferItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransferItem>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransferItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransferItem> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransferItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransferItem>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IngredientTransferItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IngredientTransferItem> deleteManyOrFail(iterable $entities, array $options = [])
 */
class IngredientTransferItemsTable extends Table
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

        $this->setTable('ingredient_transfer_items');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('IngredientTransfers', [
            'foreignKey' => 'ingredient_transfer_id',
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
            ->integer('ingredient_transfer_id')
            ->notEmptyString('ingredient_transfer_id');

        $validator
            ->integer('ingredient_id')
            ->notEmptyString('ingredient_id');

        $validator
            ->decimal('quantity')
            ->requirePresence('quantity', 'create')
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
        $rules->add($rules->existsIn(['ingredient_transfer_id'], 'IngredientTransfers'), ['errorField' => 'ingredient_transfer_id']);
        $rules->add($rules->existsIn(['ingredient_id'], 'Ingredients'), ['errorField' => 'ingredient_id']);

        return $rules;
    }
}
