<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SupplyDeliveryItems Model
 *
 * @property \App\Model\Table\SupplyDeliveriesTable&\Cake\ORM\Association\BelongsTo $SupplyDeliveries
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\BelongsTo $Ingredients
 *
 * @method \App\Model\Entity\SupplyDeliveryItem newEmptyEntity()
 * @method \App\Model\Entity\SupplyDeliveryItem newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\SupplyDeliveryItem> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SupplyDeliveryItem get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\SupplyDeliveryItem findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\SupplyDeliveryItem patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\SupplyDeliveryItem> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\SupplyDeliveryItem|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\SupplyDeliveryItem saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyDeliveryItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyDeliveryItem>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyDeliveryItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyDeliveryItem> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyDeliveryItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyDeliveryItem>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyDeliveryItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyDeliveryItem> deleteManyOrFail(iterable $entities, array $options = [])
 */
class SupplyDeliveryItemsTable extends Table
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

        $this->setTable('supply_delivery_items');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('SupplyDeliveries', [
            'foreignKey' => 'supply_delivery_id',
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
            ->integer('supply_delivery_id')
            ->notEmptyString('supply_delivery_id');

        $validator
            ->integer('ingredient_id')
            ->notEmptyString('ingredient_id');

        $validator
            ->decimal('quantity_received')
            ->requirePresence('quantity_received', 'create')
            ->notEmptyString('quantity_received');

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
        $rules->add($rules->existsIn(['supply_delivery_id'], 'SupplyDeliveries'), ['errorField' => 'supply_delivery_id']);
        $rules->add($rules->existsIn(['ingredient_id'], 'Ingredients'), ['errorField' => 'ingredient_id']);

        return $rules;
    }
}
