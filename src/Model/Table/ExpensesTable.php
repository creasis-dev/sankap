<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Expenses Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\CompanyBankAccountsTable&\Cake\ORM\Association\BelongsTo $CompanyBankAccounts
 * @property \App\Model\Table\ExpenseCategoriesTable&\Cake\ORM\Association\BelongsTo $Categories
 * @property \App\Model\Table\ExpenseCategoriesTable&\Cake\ORM\Association\BelongsTo $Subcategories
 * @property \App\Model\Table\SessionsTable&\Cake\ORM\Association\BelongsTo $Sessions
 *
 * @method \App\Model\Entity\Expense newEmptyEntity()
 * @method \App\Model\Entity\Expense newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Expense> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Expense get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Expense findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Expense patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Expense> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Expense|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Expense saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Expense>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Expense>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Expense>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Expense> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Expense>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Expense>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Expense>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Expense> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ExpensesTable extends Table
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

        $this->setTable('expenses');
        $this->setDisplayField('type');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
        ]);
        $this->belongsTo('CompanyBankAccounts', [
            'foreignKey' => 'company_bank_account_id',
        ]);
        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
            'joinType' => 'INNER',
            'className' => 'ExpenseCategories',
        ]);
        $this->belongsTo('Subcategories', [
            'foreignKey' => 'subcategory_id',
            'className' => 'ExpenseCategories',
        ]);
        $this->belongsTo('Sessions', [
            'foreignKey' => 'session_id',
        ]);
        $this->hasMany('ExpenseProofs', [
            'foreignKey' => 'expense_id',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'initiated_by',
            'joinType' => 'INNER',
            'className' => 'Users',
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
            ->allowEmptyString('agency_id');

        $validator
            ->integer('company_bank_account_id')
            ->allowEmptyString('company_bank_account_id');

        $validator
            ->integer('category_id')
            ->notEmptyString('category_id');

        $validator
            ->integer('subcategory_id')
            ->allowEmptyString('subcategory_id');

        $validator
            ->integer('session_id')
            ->allowEmptyString('session_id');

        $validator
            ->scalar('type')
            ->maxLength('type', 20)
            ->requirePresence('type', 'create')
            ->notEmptyString('type');

        $validator
            ->decimal('amount')
            ->requirePresence('amount', 'create')
            ->notEmptyString('amount');

        $validator
            ->scalar('payment_mode')
            ->maxLength('payment_mode', 20)
            ->notEmptyString('payment_mode');

        $validator
            ->scalar('currency')
            ->maxLength('currency', 3)
            ->allowEmptyString('currency');

        $validator
            ->scalar('currency_long')
            ->maxLength('currency_long', 7)
            ->notEmptyString('currency_long');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->integer('initiated_by')
            ->allowEmptyString('initiated_by');

        $validator
            ->dateTime('initiated_at')
            ->notEmptyDateTime('initiated_at');

        $validator
            ->integer('ordered_by')
            ->allowEmptyString('ordered_by');

        $validator
            ->dateTime('ordered_at')
            ->allowEmptyDateTime('ordered_at');

        $validator
            ->dateTime('planned_for')
            ->allowEmptyDateTime('planned_for');

        $validator
            ->boolean('is_priority')
            ->allowEmptyString('is_priority');

        $validator
            ->boolean('approval_required')
            ->allowEmptyString('approval_required');

        $validator
            ->integer('approval_by')
            ->allowEmptyString('approval_by');

        $validator
            ->dateTime('approval_at')
            ->allowEmptyDateTime('approval_at');

        $validator
            ->integer('executed_by')
            ->allowEmptyString('executed_by');

        $validator
            ->dateTime('executed_at')
            ->allowEmptyDateTime('executed_at');

        $validator
            ->integer('completed_by')
            ->allowEmptyString('completed_by');

        $validator
            ->dateTime('completed_at')
            ->allowEmptyDateTime('completed_at');

        $validator
            ->integer('validated_by')
            ->allowEmptyString('validated_by');

        $validator
            ->dateTime('validated_at')
            ->allowEmptyDateTime('validated_at');

        $validator
            ->scalar('rejection_reason')
            ->allowEmptyString('rejection_reason');

        $validator
            ->scalar('status')
            ->maxLength('status', 30)
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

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
        $rules->add($rules->isUnique(['uuid'], ['allowMultipleNulls' => true]), ['errorField' => 'uuid']);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);
        $rules->add($rules->existsIn(['company_bank_account_id'], 'CompanyBankAccounts'), ['errorField' => 'company_bank_account_id']);
        $rules->add($rules->existsIn(['category_id'], 'Categories'), ['errorField' => 'category_id']);
        $rules->add($rules->existsIn(['subcategory_id'], 'Subcategories'), ['errorField' => 'subcategory_id']);
        $rules->add($rules->existsIn(['session_id'], 'Sessions'), ['errorField' => 'session_id']);
        // Règle personnalisée : Si CASH, agency_id obligatoire. Si BANK, company_bank_account_id obligatoire.
        $rules->add(function ($entity, $options) {
            if ($entity->payment_mode === 'CASH' && empty($entity->agency_id)) {
                return false;
            }
            if ($entity->payment_mode === 'BANK' && empty($entity->company_bank_account_id)) {
                return false;
            }
            return true;
        }, 'contextValidation', [
            'errorField' => 'payment_mode',
            'message' => __('L\'agence ou le compte bancaire est manquant selon le mode de paiement sélectionné.')
        ]);

        return $rules;
    }

    /**
     * Scope de recherche sécurisé pour les dépenses selon le rôle et l'agence active
     *
     * @param \Cake\ORM\Query\SelectQuery $query La requête de sélection
     * @param array $options Les options contenant l'utilisateur connecté
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findByRole(SelectQuery $query, array $options): SelectQuery
    {
        $user = $options['user'] ?? null;

        if (!$user) {
            return $query;
        }

        // Sécurité de base : Cloisonnement strict à l'entreprise
        $query->where(['Expenses.company_id' => $user['company_id']]);

        // 1. Cas OWNER / ADMIN GLOBAL : Pas d'agence attitrée ni active -> Vue globale sur l'entreprise
        if (empty($user['agency_id']) && empty($user['current_agency_id'])) {
            return $query;
        }

        // Détermination de l'agence active de l'utilisateur
        $agencyId = $user['current_agency_id'] ?? $user['agency_id'];

        // 2. Cas CASHIER / INITIATOR : Ne voit que les dépenses qu'il/elle a initiées au sein de son agence
        if (isset($user['role']) && in_array($user['role'], ['cashier', 'initiator'])) {
            return $query->where([
                'Expenses.agency_id' => $agencyId,
                'Expenses.initiated_by' => $user['id'] // Filtrage strict sur ses propres actions
            ]);
        }

        // 3. Cas MANAGER d'agence : Voit toutes les dépenses de son agence active (CASH)
        // ainsi que les dépenses de type externe (BANK) initiées par les membres de son agence.
        return $query->where([
            'OR' => [
                'Expenses.agency_id' => $agencyId,
                'Expenses.initiated_by' => $user['id']
            ]
        ]);
    }
}
