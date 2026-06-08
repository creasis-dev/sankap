<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Companies Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Owners
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\HasMany $Agencies
 * @property \App\Model\Table\AgenciesProductsTable&\Cake\ORM\Association\HasMany $AgenciesProducts
 * @property \App\Model\Table\AgencyFinancesTable&\Cake\ORM\Association\HasMany $AgencyFinances
 * @property \App\Model\Table\CompanyFinancesTable&\Cake\ORM\Association\HasMany $CompanyFinances
 * @property \App\Model\Table\IngredientsTable&\Cake\ORM\Association\HasMany $Ingredients
 * @property \App\Model\Table\ProductionSessionsTable&\Cake\ORM\Association\HasMany $ProductionSessions
 * @property \App\Model\Table\ProductionsTable&\Cake\ORM\Association\HasMany $Productions
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\HasMany $Products
 * @property \App\Model\Table\RecipesTable&\Cake\ORM\Association\HasMany $Recipes
 * @property \App\Model\Table\UserConnectionsTable&\Cake\ORM\Association\HasMany $UserConnections
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\HasMany $Users
 *
 * @method \App\Model\Entity\Company newEmptyEntity()
 * @method \App\Model\Entity\Company newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Company> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Company get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Company findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Company patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Company> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Company|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Company saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Company>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Company>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Company>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Company> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Company>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Company>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Company>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Company> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CompaniesTable extends Table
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

        $this->setTable('companies');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Owners', [
            'foreignKey' => 'owner_id',
            'className' => 'Users',
        ]);
        $this->hasMany('Agencies', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('AgenciesProducts', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('AgencyFinances', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('CompanyFinances', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('Ingredients', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('ProductionSessions', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('Productions', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('Products', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('Recipes', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('UserConnections', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('Users', [
            'foreignKey' => 'company_id',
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
            ->integer('owner_id')
            ->allowEmptyString('owner_id');

        $validator
            ->scalar('owner_name')
            ->maxLength('owner_name', 100)
            ->allowEmptyString('owner_name');

        $validator
            ->scalar('owner_phone')
            ->maxLength('owner_phone', 30)
            ->allowEmptyString('owner_phone');

        $validator
            ->scalar('owner_email')
            ->maxLength('owner_email', 100)
            ->allowEmptyString('owner_email');

        $validator
            ->scalar('name')
            ->maxLength('name', 150)
            ->requirePresence('name', 'create')
            ->notEmptyString('name')
            ->add('name', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('trade_name')
            ->maxLength('trade_name', 150)
            ->allowEmptyString('trade_name');

        $validator
            ->scalar('rccm')
            ->maxLength('rccm', 50)
            ->allowEmptyString('rccm')
            ->add('rccm', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('nui')
            ->maxLength('nui', 50)
            ->allowEmptyString('nui')
            ->add('nui', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('sector')
            ->maxLength('sector', 100)
            ->allowEmptyString('sector');

        $validator
            ->scalar('legal_form')
            ->maxLength('legal_form', 50)
            ->requirePresence('legal_form', 'create')
            ->notEmptyString('legal_form');

        $validator
            ->scalar('headquarters')
            ->requirePresence('headquarters', 'create')
            ->notEmptyString('headquarters');

        $validator
            ->scalar('city')
            ->maxLength('city', 100)
            ->allowEmptyString('city');

        $validator
            ->scalar('region')
            ->maxLength('region', 100)
            ->allowEmptyString('region');

        $validator
            ->scalar('country')
            ->maxLength('country', 100)
            ->notEmptyString('country');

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
            ->notEmptyString('bank_balance');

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
            ->scalar('phone')
            ->maxLength('phone', 30)
            ->allowEmptyString('phone');

        $validator
            ->email('email')
            ->allowEmptyString('email');

        $validator
            ->scalar('website')
            ->maxLength('website', 150)
            ->allowEmptyString('website');

        $validator
            ->scalar('logo_url')
            ->allowEmptyString('logo_url');

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->integer('modified_by')
            ->allowEmptyString('modified_by');

        $validator
            ->dateTime('deleted_at')
            ->allowEmptyDateTime('deleted_at');

        $validator
            ->integer('deleted_by')
            ->allowEmptyString('deleted_by');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status');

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
        $rules->add($rules->isUnique(['name']), ['errorField' => 'name']);
        $rules->add($rules->isUnique(['uuid'], ['allowMultipleNulls' => true]), ['errorField' => 'uuid']);
        $rules->add($rules->isUnique(['rccm'], ['allowMultipleNulls' => true]), ['errorField' => 'rccm']);
        $rules->add($rules->isUnique(['nui'], ['allowMultipleNulls' => true]), ['errorField' => 'nui']);
        $rules->add($rules->existsIn(['owner_id'], 'Owners'), ['errorField' => 'owner_id']);

        return $rules;
    }
}
