<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SupplyOrderItems Model
 *
 * @property \App\Model\Table\SupplyOrdersTable&\Cake\ORM\Association\BelongsTo $SupplyOrders
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\BelongsTo $Ingredients
 *
 * @method \App\Model\Entity\SupplyOrderItem newEmptyEntity()
 * @method \App\Model\Entity\SupplyOrderItem newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\SupplyOrderItem> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SupplyOrderItem get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\SupplyOrderItem findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\SupplyOrderItem patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\SupplyOrderItem> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\SupplyOrderItem|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\SupplyOrderItem saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyOrderItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyOrderItem>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyOrderItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyOrderItem> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyOrderItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyOrderItem>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyOrderItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyOrderItem> deleteManyOrFail(iterable $entities, array $options = [])
 */
class SupplyOrderItemsTable extends Table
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

        $this->setTable('supply_order_items');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('SupplyOrders', [
            'foreignKey' => 'supply_order_id',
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
            ->integer('supply_order_id')
            ->notEmptyString('supply_order_id');

        $validator
            ->integer('ingredient_id')
            ->notEmptyString('ingredient_id');

        $validator
            ->decimal('quantity_ordered')
            ->requirePresence('quantity_ordered', 'create')
            ->notEmptyString('quantity_ordered');

        $validator
            ->decimal('quantity_received')
            ->notEmptyString('quantity_received');

        $validator
            ->decimal('unit_price')
            ->requirePresence('unit_price', 'create')
            ->notEmptyString('unit_price');

        $validator
            ->decimal('subtotal')
            ->requirePresence('subtotal', 'create')
            ->notEmptyString('subtotal');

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
        $rules->add($rules->existsIn(['supply_order_id'], 'SupplyOrders'), ['errorField' => 'supply_order_id']);
        $rules->add($rules->existsIn(['ingredient_id'], 'Ingredients'), ['errorField' => 'ingredient_id']);

        return $rules;
    }
}
