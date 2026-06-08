<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ExpenseProofs Model
 *
 * @property \App\Model\Table\ExpensesTable&\Cake\ORM\Association\BelongsTo $Expenses
 *
 * @method \App\Model\Entity\ExpenseProof newEmptyEntity()
 * @method \App\Model\Entity\ExpenseProof newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ExpenseProof> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ExpenseProof get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ExpenseProof findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ExpenseProof patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ExpenseProof> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ExpenseProof|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ExpenseProof saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ExpenseProof>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpenseProof>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExpenseProof>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpenseProof> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExpenseProof>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpenseProof>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExpenseProof>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpenseProof> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ExpenseProofsTable extends Table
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

        $this->setTable('expense_proofs');
        $this->setDisplayField('file_name');
        $this->setPrimaryKey('id');

        $this->belongsTo('Expenses', [
            'foreignKey' => 'expense_id',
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
            ->notEmptyString('expense_id');

        $validator
            ->scalar('file_name')
            ->maxLength('file_name', 255)
            ->requirePresence('file_name', 'create')
            ->notEmptyString('file_name');

        $validator
            ->scalar('file_url')
            ->requirePresence('file_url', 'create')
            ->notEmptyString('file_url');

        $validator
            ->integer('uploaded_by')
            ->requirePresence('uploaded_by', 'create')
            ->notEmptyString('uploaded_by');

        $validator
            ->dateTime('uploaded_at')
            ->notEmptyDateTime('uploaded_at');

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
        $rules->add($rules->existsIn(['expense_id'], 'Expenses'), ['errorField' => 'expense_id']);

        return $rules;
    }
}
