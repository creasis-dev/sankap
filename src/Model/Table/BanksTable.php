<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Banks Model
 *
 * @method \App\Model\Entity\Bank newEmptyEntity()
 * @method \App\Model\Entity\Bank newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Bank> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Bank get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Bank findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Bank patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Bank> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Bank|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Bank saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Bank>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Bank>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Bank>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Bank> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Bank>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Bank>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Bank>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Bank> deleteManyOrFail(iterable $entities, array $options = [])
 */
class BanksTable extends Table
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

        $this->setTable('banks');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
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
            ->scalar('name')
            ->maxLength('name', 200)
            ->requirePresence('name', 'create')
            ->notEmptyString('name')
            ->add('name', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('short_name')
            ->maxLength('short_name', 200)
            ->requirePresence('short_name', 'create')
            ->notEmptyString('short_name')
            ->add('short_name', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('country')
            ->maxLength('country', 100)
            ->notEmptyString('country');

        $validator
            ->scalar('bank_code')
            ->maxLength('bank_code', 50)
            ->allowEmptyString('bank_code');

        $validator
            ->scalar('bic_swift')
            ->maxLength('bic_swift', 11)
            ->allowEmptyString('bic_swift');

        $validator
            ->scalar('website')
            ->maxLength('website', 200)
            ->allowEmptyString('website');

        $validator
            ->scalar('contact_email')
            ->maxLength('contact_email', 150)
            ->allowEmptyString('contact_email');

        $validator
            ->scalar('contact_phone')
            ->maxLength('contact_phone', 30)
            ->allowEmptyString('contact_phone');

        $validator
            ->dateTime('created_at')
            ->notEmptyDateTime('created_at');

        $validator
            ->dateTime('updated_at')
            ->notEmptyDateTime('updated_at');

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
        $rules->add($rules->isUnique(['name']), ['errorField' => 'name']);
        $rules->add($rules->isUnique(['short_name']), ['errorField' => 'short_name']);
        $rules->add($rules->isUnique(['name', 'country']), ['errorField' => 'name', 'message' => __('This combination of name and country already exists')]);
        $rules->add($rules->isUnique(['uuid'], ['allowMultipleNulls' => true]), ['errorField' => 'uuid']);

        return $rules;
    }
}
