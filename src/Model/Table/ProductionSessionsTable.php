<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductionSessions Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\ProductionShiftsTable&\Cake\ORM\Association\BelongsTo $ProductionShifts
 * @property \App\Model\Table\ProductionsTable&\Cake\ORM\Association\HasMany $Productions
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\BelongsToMany $Ingredients
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsToMany $Products
 *
 * @method \App\Model\Entity\ProductionSession newEmptyEntity()
 * @method \App\Model\Entity\ProductionSession newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionSession> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductionSession get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductionSession findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductionSession patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductionSession> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductionSession|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductionSession saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSession>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSession>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSession>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSession> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSession>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSession>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductionSession>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductionSession> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductionSessionsTable extends Table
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

        $this->setTable('production_sessions');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('ProductionShifts', [
            'foreignKey' => 'production_shift_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Productions', [
            'foreignKey' => 'production_session_id',
        ]);
        $this->belongsToMany('Ingredients', [
            'foreignKey' => 'production_session_id',
            'targetForeignKey' => 'ingredient_id',
            'joinTable' => 'production_sessions_ingredients',
        ]);
        $this->hasMany('ProductionSessionsIngredients', [
            'foreignKey' => 'production_session_id',
        ]);
        $this->belongsToMany('Products', [
            'foreignKey' => 'production_session_id',
            'targetForeignKey' => 'product_id',
            'joinTable' => 'production_sessions_products',
        ]);
        $this->hasMany('ProductionSessionsProducts', [
            'foreignKey' => 'production_session_id',
            'dependent' => true,
            'cascadeCallbacks' => true,
            'saveStrategy' => 'replace', // Indispensable pour synchroniser le miroir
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
            ->integer('user_id')
            ->notEmptyString('user_id');

        $validator
            ->integer('production_shift_id')
            ->notEmptyString('production_shift_id');

        $validator
            ->boolean('receiving_order')
            ->allowEmptyString('receiving_order');

        $validator
            ->integer('open_by')
            ->requirePresence('open_by', 'create')
            ->notEmptyString('open_by');

        $validator
            ->integer('close_by')
            ->allowEmptyString('close_by');

        $validator
            ->dateTime('start_time')
            ->allowEmptyDateTime('start_time');

        $validator
            ->dateTime('end_time')
            ->allowEmptyDateTime('end_time');

        $validator
            ->scalar('status')
            ->maxLength('status', 10)
            ->allowEmptyString('status');

        $validator
            ->decimal('total_flour_used')
            ->allowEmptyString('total_flour_used');

        $validator
            ->decimal('bag_weight_standard')
            ->allowEmptyString('bag_weight_standard');

        $validator
            ->decimal('total_session_price')
            ->allowEmptyString('total_session_price');

        $validator
            ->decimal('total_session_weight')
            ->allowEmptyString('total_session_weight');

        $validator
            ->decimal('total_session_qty')
            ->allowEmptyString('total_session_qty');

        $validator
            ->decimal('total_session_yield')
            ->allowEmptyString('total_session_yield');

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
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['production_shift_id'], 'ProductionShifts'), ['errorField' => 'production_shift_id']);

        return $rules;
    }
    
}
