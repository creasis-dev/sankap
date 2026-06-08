<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductionSessionsProducts Model
 *
 * @property \App\Model\Table\ProductionSessionsTable&\Cake\ORM\Association\BelongsTo $ProductionSessions
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsTo $Products
 *
 * @method \App\Model\Entity\ProductionSessionsProduct newEmptyEntity()
 * @method \App\Model\Entity\ProductionSessionsProduct newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionSessionsProduct> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductionSessionsProduct get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductionSessionsProduct findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductionSessionsProduct patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionSessionsProduct> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductionSessionsProduct|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductionSessionsProduct saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSessionsProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSessionsProduct>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSessionsProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSessionsProduct> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSessionsProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSessionsProduct>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSessionsProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSessionsProduct> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductionSessionsProductsTable extends Table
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

        $this->setTable('production_sessions_products');
        $this->setDisplayField(['production_session_id', 'product_id']);
        $this->setPrimaryKey(['production_session_id', 'product_id']);

        $this->belongsTo('ProductionSessions', [
            'foreignKey' => 'production_session_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Products', [
            'foreignKey' => 'product_id',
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
            ->integer('quantity')
            ->allowEmptyString('quantity');

        $validator
            ->decimal('unit_price')
            ->allowEmptyString('unit_price');

        $validator
            ->decimal('unit_weight')
            ->allowEmptyString('unit_weight');

        $validator
            ->decimal('total_price')
            ->allowEmptyString('total_price');

        $validator
            ->decimal('total_weight')
            ->allowEmptyString('total_weight');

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
        $rules->add($rules->existsIn(['production_session_id'], 'ProductionSessions'), ['errorField' => 'production_session_id']);
        $rules->add($rules->existsIn(['product_id'], 'Products'), ['errorField' => 'product_id']);

        return $rules;
    }
}
