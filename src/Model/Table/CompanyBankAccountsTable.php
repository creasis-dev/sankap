<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CompanyBankAccounts Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\BanksTable&\Cake\ORM\Association\BelongsTo $Banks
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $AccountHolderUsers
 * @property \App\Model\Table\ExpensesTable&\Cake\ORM\Association\HasMany $Expenses
 *
 * @method \App\Model\Entity\CompanyBankAccount newEmptyEntity()
 * @method \App\Model\Entity\CompanyBankAccount newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\CompanyBankAccount> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CompanyBankAccount get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\CompanyBankAccount findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\CompanyBankAccount patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\CompanyBankAccount> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\CompanyBankAccount|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\CompanyBankAccount saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\CompanyBankAccount>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CompanyBankAccount>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CompanyBankAccount>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CompanyBankAccount> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CompanyBankAccount>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CompanyBankAccount>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CompanyBankAccount>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CompanyBankAccount> deleteManyOrFail(iterable $entities, array $options = [])
 */
class CompanyBankAccountsTable extends Table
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

        $this->setTable('company_bank_accounts');
        $this->setDisplayField('account_number_masked');
        $this->setPrimaryKey('id');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Banks', [
            'foreignKey' => 'bank_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('AccountHolderUsers', [
            'foreignKey' => 'account_holder_user_id',
            'className' => 'Users',
        ]);
        $this->hasMany('Expenses', [
            'foreignKey' => 'company_bank_account_id',
        ]);

        $this->belongsTo('AccountHolders', ['className' => 'Users', 'foreignKey' => 'account_holder_user_id']);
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
            ->notEmptyString('bank_id', 'Le choix de la banque est obligatoire.');

        $validator
            ->allowEmptyString('iban')
            ->regex('iban', '/^[A-Z]{2}[0-9]{2}[A-Z0-9]{1,30}$/', 'Le format IBAN est invalide.');

        $validator
            ->allowEmptyString('bic_swift')
            ->regex('bic_swift', '/^[A-Za-z]{4}[A-Za-z]{2}[A-Za-z0-9]{2}([A-Za-z0-9]{3})?$/', 'Le code BIC/SWIFT est invalide.');

        $validator
            ->allowEmptyString('account_type')
            ->inList('account_type', ['current', 'savings', 'checking', 'other']);


        $validator
            ->scalar('account_holder_name')
            ->maxLength('account_holder_name', 200)
            ->allowEmptyString('account_holder_name');

        $validator
            ->integer('account_holder_user_id')
            ->allowEmptyString('account_holder_user_id');

        $validator
            ->scalar('account_type')
            ->maxLength('account_type', 30)
            ->allowEmptyString('account_type');

        $validator
            ->scalar('currency')
            ->maxLength('currency', 3)
            ->allowEmptyString('currency');

        $validator
            ->scalar('currency_long')
            ->maxLength('currency_long', 7)
            ->notEmptyString('currency_long');

        $validator
            ->decimal('balance')
            ->notEmptyString('balance');

        $validator
            ->scalar('iban')
            ->maxLength('iban', 34)
            ->allowEmptyString('iban');

        $validator
            ->scalar('bic_swift')
            ->maxLength('bic_swift', 11)
            ->allowEmptyString('bic_swift');

        $validator
            ->scalar('branch_code')
            ->maxLength('branch_code', 50)
            ->allowEmptyString('branch_code');

        $validator
            ->scalar('bank_branch_name')
            ->maxLength('bank_branch_name', 150)
            ->allowEmptyString('bank_branch_name');

        $validator
            ->boolean('is_primary')
            ->allowEmptyString('is_primary');

        $validator
            ->scalar('verification_status')
            ->maxLength('verification_status', 20)
            ->allowEmptyString('verification_status');

        $validator
            ->scalar('verification_document_url')
            ->allowEmptyString('verification_document_url');

        $validator
            ->scalar('notes')
            ->allowEmptyString('notes');

        $validator
            ->scalar('anonymity_code')
            ->maxLength('anonymity_code', 30)
            ->allowEmptyString('anonymity_code')
            ->add('anonymity_code', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->dateTime('created_at')
            ->notEmptyDateTime('created_at');

        $validator
            ->dateTime('updated_at')
            ->notEmptyDateTime('updated_at');

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->integer('updated_by')
            ->allowEmptyString('updated_by');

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
        $rules->add($rules->isUnique(['company_id', 'account_number_hash']), ['errorField' => 'company_id', 'message' => __('This combination of company_id and account_number_hash already exists')]);
        $rules->add($rules->isUnique(['uuid'], ['allowMultipleNulls' => true]), ['errorField' => 'uuid']);
        $rules->add($rules->isUnique(['anonymity_code'], ['allowMultipleNulls' => true]), ['errorField' => 'anonymity_code']);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['bank_id'], 'Banks'), ['errorField' => 'bank_id']);
        $rules->add($rules->existsIn(['account_holder_user_id'], 'AccountHolderUsers'), ['errorField' => 'account_holder_user_id']);

        return $rules;
    }
}
