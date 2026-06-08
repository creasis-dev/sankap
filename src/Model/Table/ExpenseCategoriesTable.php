<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use ArrayObject;
/**
 * ExpenseCategories Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\ExpenseCategoriesTable&\Cake\ORM\Association\BelongsTo $ParentExpenseCategories
 * @property \App\Model\Table\ExpenseCategoriesTable&\Cake\ORM\Association\HasMany $ChildExpenseCategories
 *
 * @method \App\Model\Entity\ExpenseCategory newEmptyEntity()
 * @method \App\Model\Entity\ExpenseCategory newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ExpenseCategory> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ExpenseCategory get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ExpenseCategory findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ExpenseCategory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ExpenseCategory> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ExpenseCategory|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ExpenseCategory saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ExpenseCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpenseCategory>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExpenseCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpenseCategory> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExpenseCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpenseCategory>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExpenseCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpenseCategory> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ExpenseCategoriesTable extends Table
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

        $this->setTable('expense_categories');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('ParentExpenseCategories', [
            'className' => 'ExpenseCategories',
            'foreignKey' => 'parent_id',
            // Ajoutez cette option pour lier le compteur à la colonne correspondante :
            'counterCache' => ['subcategories_count' => true]
        ]);
        $this->hasMany('ChildExpenseCategories', [
            'className' => 'ExpenseCategories',
            'foreignKey' => 'parent_id',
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
            ->scalar('name')
            ->maxLength('name', 200)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->integer('parent_id')
            ->allowEmptyString('parent_id');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->integer('subcategories_count')
            ->notEmptyString('subcategories_count');

        $validator
            ->dateTime('created_at')
            ->notEmptyDateTime('created_at');

        $validator
            ->dateTime('updated_at')
            ->notEmptyDateTime('updated_at');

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
        $rules->add($rules->isUnique(['company_id', 'name']), ['errorField' => 'company_id', 'message' => __('This combination of company_id and name already exists')]);
        $rules->add($rules->isUnique(['uuid'], ['allowMultipleNulls' => true]), ['errorField' => 'uuid']);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['parent_id'], 'ParentExpenseCategories'), ['errorField' => 'parent_id']);

        return $rules;
    }

    /**
     * Callback après la sauvegarde d'une entité
     * Remplace avantageusement le trigger MySQL AFTER INSERT
     */
    public function afterSave(EventInterface $event, $entity, ArrayObject $options): void
    {
        // On vérifie s'il s'agit d'une NOUVELLE entité et si elle a un parent_id
        if ($entity->isNew() && !empty($entity->parent_id)) {
            
            // On exécute une requête de mise à jour atomique sur le parent
            $this->updateAll(
                ['subcategories_count' => new \Cake\Database\Expression\QueryExpression('subcategories_count + 1')],
                ['id' => $entity->parent_id]
            );
        }
    }
}
