<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductionsProducts Model
 *
 * @property \App\Model\Table\ProductionsTable&\Cake\ORM\Association\BelongsTo $Productions
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsTo $Products
 *
 * @method \App\Model\Entity\ProductionsProduct newEmptyEntity()
 * @method \App\Model\Entity\ProductionsProduct newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionsProduct> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductionsProduct get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductionsProduct findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductionsProduct patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionsProduct> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductionsProduct|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductionsProduct saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionsProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionsProduct>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionsProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionsProduct> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionsProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionsProduct>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionsProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionsProduct> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductionsProductsTable extends Table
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

        $this->setTable('productions_products');
        $this->setDisplayField(['production_id', 'product_id']);
        $this->setPrimaryKey(['production_id', 'product_id']);

        $this->belongsTo('Productions', [
            'foreignKey' => 'production_id',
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
        $rules->add($rules->existsIn(['production_id'], 'Productions'), ['errorField' => 'production_id']);
        $rules->add($rules->existsIn(['product_id'], 'Products'), ['errorField' => 'product_id']);

        return $rules;
    }
}
