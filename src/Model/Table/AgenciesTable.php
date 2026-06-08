<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Agencies Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Managers
 * @property \App\Model\Table\AgencyFinancesTable&\Cake\ORM\Association\HasMany $AgencyFinances
 * @property \App\Model\Table\ProductionSessionsTable&\Cake\ORM\Association\HasMany $ProductionSessions
 * @property \App\Model\Table\ProductionsTable&\Cake\ORM\Association\HasMany $Productions
 * @property \App\Model\Table\RecipesTable&\Cake\ORM\Association\HasMany $Recipes
 * @property \App\Model\Table\UserConnectionsTable&\Cake\ORM\Association\HasMany $UserConnections
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\HasMany $Users
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsToMany $Products
 *
 * @method \App\Model\Entity\Agency newEmptyEntity()
 * @method \App\Model\Entity\Agency newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Agency> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Agency get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Agency findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Agency patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Agency> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Agency|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Agency saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Agency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Agency>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Agency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Agency> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Agency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Agency>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Agency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Agency> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AgenciesTable extends Table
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

        $this->setTable('agencies');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Managers', [
            'foreignKey' => 'manager_id',
            'className' => 'Users',
        ]);
        $this->hasMany('AgencyFinances', [
            'foreignKey' => 'agency_id',
        ]);
        $this->hasMany('ProductionSessions', [
            'foreignKey' => 'agency_id',
        ]);
        $this->hasMany('Productions', [
            'foreignKey' => 'agency_id',
        ]);
        $this->hasMany('Recipes', [
            'foreignKey' => 'agency_id',
        ]);
        $this->hasMany('UserConnections', [
            'foreignKey' => 'agency_id',
        ]);
        $this->hasMany('Users', [
            'foreignKey' => 'agency_id',
        ]);
        $this->hasMany('Tills', [
            'foreignKey' => 'agency_id',
        ]);
        $this->hasMany('TillTransfers', [
            'foreignKey' => 'agency_id',
        ]);
        $this->belongsToMany('Products', [
            'foreignKey' => 'agency_id',
            'targetForeignKey' => 'product_id',
            'joinTable' => 'agencies_products',
        ]);
        $this->hasMany('AgenciesProducts', [
            'foreignKey' => 'agency_id',
        ]);
        $this->hasMany('Orders', [
            'foreignKey' => 'agency_id',
        ]);
        $this->belongsToMany('Ingredients', [
            'foreignKey' => 'agency_id',
            'targetForeignKey' => 'ingredient_id',
            'through' => 'AgencyIngredients', // Indique à CakePHP que c'est la table d'association        ]);
            // 'joinTable' => 'agencies_ingredients',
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
            ->integer('manager_id')
            ->allowEmptyString('manager_id');

        $validator
            ->scalar('manager_name')
            ->maxLength('manager_name', 100)
            ->allowEmptyString('manager_name');

        $validator
            ->scalar('manager_phone')
            ->maxLength('manager_phone', 30)
            ->allowEmptyString('manager_phone');

        $validator
            ->scalar('manager_email')
            ->maxLength('manager_email', 100)
            ->allowEmptyString('manager_email');

        $validator
            ->scalar('name')
            ->maxLength('name', 150)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('code')
            ->maxLength('code', 50)
            ->requirePresence('code', 'create')
            ->notEmptyString('code')
            ->add('code', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->scalar('city')
            ->maxLength('city', 100)
            ->allowEmptyString('city');

        $validator
            ->scalar('region')
            ->maxLength('region', 100)
            ->allowEmptyString('region');

        $validator
            ->scalar('address')
            ->requirePresence('address', 'create')
            ->notEmptyString('address');

        $validator
            ->scalar('phone')
            ->maxLength('phone', 30)
            ->allowEmptyString('phone');

        $validator
            ->email('email')
            ->allowEmptyString('email');

        $validator
            ->scalar('currency')
            ->maxLength('currency', 3)
            ->notEmptyString('currency');

        $validator
            ->scalar('currency_long')
            ->maxLength('currency_long', 7)
            ->notEmptyString('currency_long');

        $validator
            ->dateTime('last_finance_snapshot_date')
            ->allowEmptyDateTime('last_finance_snapshot_date');

        $validator
            ->decimal('gain')
            ->notEmptyString('gain');

        $validator
            ->decimal('expense')
            ->notEmptyString('expense');

        $validator
            ->decimal('losses')
            ->notEmptyString('losses');

        $validator
            ->decimal('cash_on_hand')
            ->notEmptyString('cash_on_hand');

        $validator
            ->decimal('bank_balance')
            ->allowEmptyString('bank_balance');

        $validator
            ->decimal('balance')
            ->notEmptyString('balance');

        $validator
            ->decimal('working_capital')
            ->notEmptyString('working_capital');

        $validator
            ->decimal('working_capital_req')
            ->notEmptyString('working_capital_req');

        $validator
            ->decimal('net_cash')
            ->notEmptyString('net_cash');

        $validator
            ->decimal('total_receivables')
            ->notEmptyString('total_receivables');

        $validator
            ->decimal('total_payables')
            ->notEmptyString('total_payables');

        $validator
            ->decimal('debt')
            ->notEmptyString('debt');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status');

        $validator
            ->dateTime('deleted_at')
            ->allowEmptyDateTime('deleted_at');

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->integer('modified_by')
            ->allowEmptyString('modified_by');

        $validator
            ->integer('deleted_by')
            ->allowEmptyString('deleted_by');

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
        $rules->add($rules->isUnique(['code']), ['errorField' => 'code']);
        $rules->add($rules->isUnique(['company_id', 'name']), ['errorField' => 'company_id', 'message' => __('This combination of company_id and name already exists')]);
        $rules->add($rules->isUnique(['uuid'], ['allowMultipleNulls' => true]), ['errorField' => 'uuid']);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['manager_id'], 'Managers'), ['errorField' => 'manager_id']);

        return $rules;
    }
}
