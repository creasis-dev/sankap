<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SupplyDeliveries Model
 *
 * @property \App\Model\Table\SupplyOrdersTable&\Cake\ORM\Association\BelongsTo $SupplyOrders
 * @property \App\Model\Table\SupplyDeliveryItemsTable&\Cake\ORM\Association\HasMany $SupplyDeliveryItems
 *
 * @method \App\Model\Entity\SupplyDelivery newEmptyEntity()
 * @method \App\Model\Entity\SupplyDelivery newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\SupplyDelivery> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SupplyDelivery get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\SupplyDelivery findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\SupplyDelivery patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\SupplyDelivery> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\SupplyDelivery|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\SupplyDelivery saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyDelivery>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyDelivery>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyDelivery>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyDelivery> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyDelivery>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyDelivery>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyDelivery>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyDelivery> deleteManyOrFail(iterable $entities, array $options = [])
 */
class SupplyDeliveriesTable extends Table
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

        $this->setTable('supply_deliveries');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('SupplyOrders', [
            'foreignKey' => 'supply_order_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('SupplyDeliveryItems', [
            'foreignKey' => 'supply_delivery_id',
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
            ->allowEmptyString('uuid');

        $validator
            ->integer('supply_order_id')
            ->notEmptyString('supply_order_id');

        $validator
            ->scalar('delivery_note_number')
            ->maxLength('delivery_note_number', 50)
            ->allowEmptyString('delivery_note_number');

        $validator
            ->dateTime('received_date')
            ->notEmptyDateTime('received_date');

        $validator
            ->integer('received_by')
            ->requirePresence('received_by', 'create')
            ->notEmptyString('received_by');

        $validator
            ->scalar('notes')
            ->allowEmptyString('notes');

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

        return $rules;
    }
}
