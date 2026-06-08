<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SupplyOrders Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\SuppliersTable&\Cake\ORM\Association\BelongsTo $Suppliers
 * @property \App\Model\Table\ExpensesTable&\Cake\ORM\Association\HasMany $Expenses
 * @property \App\Model\Table\SupplyOrderItemsTable&\Cake\ORM\Association\HasMany $SupplyOrderItems
 *
 * @method \App\Model\Entity\SupplyOrder newEmptyEntity()
 * @method \App\Model\Entity\SupplyOrder newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\SupplyOrder> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SupplyOrder get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\SupplyOrder findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\SupplyOrder patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\SupplyOrder> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\SupplyOrder|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\SupplyOrder saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyOrder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyOrder>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyOrder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyOrder> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyOrder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyOrder>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SupplyOrder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupplyOrder> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SupplyOrdersTable extends Table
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

        $this->setTable('supply_orders');
        $this->setDisplayField('order_number');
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
        $this->belongsTo('Suppliers', [
            'foreignKey' => 'supplier_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Expenses', [
            'foreignKey' => 'supply_order_id',
        ]);
        $this->hasMany('SupplyOrderItems', [
            'foreignKey' => 'supply_order_id',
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
            ->integer('company_id')
            ->notEmptyString('company_id');

        $validator
            ->integer('agency_id')
            ->notEmptyString('agency_id');

        $validator
            ->integer('supplier_id')
            ->notEmptyString('supplier_id');

        $validator
            ->scalar('order_number')
            ->maxLength('order_number', 50)
            ->requirePresence('order_number', 'create')
            ->notEmptyString('order_number');

        $validator
            ->scalar('invoice_number')
            ->maxLength('invoice_number', 50)
            ->allowEmptyString('invoice_number');

        $validator
            ->decimal('total_amount')
            ->notEmptyString('total_amount');

        $validator
            ->decimal('discount_value')
            ->allowEmptyString('discount_value');

        $validator
            ->decimal('net_amount')
            ->notEmptyString('net_amount');

        $validator
            ->decimal('amount_paid')
            ->notEmptyString('amount_paid');

        $validator
            ->decimal('amount_due')
            ->notEmptyString('amount_due');

        $validator
            ->scalar('delivery_status')
            ->maxLength('delivery_status', 30)
            ->notEmptyString('delivery_status');

        $validator
            ->scalar('payment_status')
            ->maxLength('payment_status', 30)
            ->notEmptyString('payment_status');

        $validator
            ->dateTime('delivery_date')
            ->allowEmptyDateTime('delivery_date');

        $validator
            ->scalar('notes')
            ->allowEmptyString('notes');

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->integer('modified_by')
            ->allowEmptyString('modified_by');

        $validator
            ->dateTime('deleted_at')
            ->allowEmptyDateTime('deleted_at');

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
        $rules->add($rules->isUnique(['company_id', 'order_number']), ['errorField' => 'company_id', 'message' => __('This combination of company_id and order_number already exists')]);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);
        $rules->add($rules->existsIn(['supplier_id'], 'Suppliers'), ['errorField' => 'supplier_id']);

        return $rules;
    }
}
