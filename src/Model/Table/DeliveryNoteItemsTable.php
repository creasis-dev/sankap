<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DeliveryNoteItems Model
 *
 * @property \App\Model\Table\DeliveryNotesTable&\Cake\ORM\Association\BelongsTo $DeliveryNotes
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\OrderItemsTable&\Cake\ORM\Association\BelongsTo $OrderItems
 * @property \App\Model\Table\CustomersTable&\Cake\ORM\Association\BelongsTo $Customers
 *
 * @method \App\Model\Entity\DeliveryNoteItem newEmptyEntity()
 * @method \App\Model\Entity\DeliveryNoteItem newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\DeliveryNoteItem> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DeliveryNoteItem get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\DeliveryNoteItem findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\DeliveryNoteItem patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\DeliveryNoteItem> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\DeliveryNoteItem|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\DeliveryNoteItem saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\DeliveryNoteItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DeliveryNoteItem>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DeliveryNoteItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DeliveryNoteItem> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DeliveryNoteItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DeliveryNoteItem>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DeliveryNoteItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DeliveryNoteItem> deleteManyOrFail(iterable $entities, array $options = [])
 */
class DeliveryNoteItemsTable extends Table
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

        $this->setTable('delivery_note_items');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('DeliveryNotes', [
            'foreignKey' => 'delivery_note_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('OrderItems', [
            'foreignKey' => 'order_item_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Products', [
            'foreignKey' => 'product_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Customers', [
            'foreignKey' => 'customer_id',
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
            ->integer('delivery_note_id')
            ->notEmptyString('delivery_note_id');

        $validator
            ->integer('order_id')
            ->notEmptyString('order_id');

        $validator
            ->integer('order_item_id')
            ->notEmptyString('order_item_id');

        $validator
            ->integer('customer_id')
            ->notEmptyString('customer_id');

        $validator
            ->integer('quantity_delivered')
            ->requirePresence('quantity_delivered', 'create')
            ->notEmptyString('quantity_delivered');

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
        $rules->add($rules->existsIn(['delivery_note_id'], 'DeliveryNotes'), ['errorField' => 'delivery_note_id']);
        $rules->add($rules->existsIn(['order_id'], 'Orders'), ['errorField' => 'order_id']);
        $rules->add($rules->existsIn(['order_item_id'], 'OrderItems'), ['errorField' => 'order_item_id']);
        $rules->add($rules->existsIn(['customer_id'], 'Customers'), ['errorField' => 'customer_id']);

        return $rules;
    }
}
