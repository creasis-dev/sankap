<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

use Cake\Datasource\EntityInterface; // <-- ASSUREZ-VOUS QUE CETTE LIGNE EST EXACTEMENT INCLUSE
/**
 * Tills Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\CreditsTable&\Cake\ORM\Association\HasMany $Credits
 * @property \App\Model\Table\ExpensesTable&\Cake\ORM\Association\HasMany $Expenses
 * @property \App\Model\Table\PaymentsTable&\Cake\ORM\Association\HasMany $Payments
 * @property \App\Model\Table\SessionsTable&\Cake\ORM\Association\HasMany $Sessions
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\HasMany $Users
 *
 * @method \App\Model\Entity\Till newEmptyEntity()
 * @method \App\Model\Entity\Till newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Till> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Till get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Till findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Till patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Till> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Till|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Till saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Till>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Till>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Till>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Till> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Till>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Till>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Till>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Till> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TillsTable extends Table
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

        $this->setTable('tills');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Credits', [
            'foreignKey' => 'till_id',
        ]);
        $this->hasMany('Expenses', [
            'foreignKey' => 'till_id',
        ]);
        $this->hasMany('Payments', [
            'foreignKey' => 'till_id',
        ]);
        $this->hasMany('Sessions', [
            'foreignKey' => 'till_id',
        ]);
        $this->hasMany('Users', [
            'foreignKey' => 'till_id',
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
            ->uuid('uuid')
            ->notEmptyString('uuid')
            ->add('uuid', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->integer('company_id')
            ->notEmptyString('company_id');

        $validator
            ->integer('agency_id')
            ->notEmptyString('agency_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 100)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('code')
            ->maxLength('code', 20)
            ->requirePresence('code', 'create')
            ->notEmptyString('code');

        $validator
            ->scalar('type')
            ->maxLength('type', 20)
            ->notEmptyString('type');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->decimal('current_balance')
            ->notEmptyString('current_balance');

        $validator
            ->notEmptyString('status');

        $validator
            ->boolean('is_open')
            ->notEmptyString('is_open');

        $validator
            ->allowEmptyString('is_main');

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
        $rules->add($rules->isUnique(['uuid']), ['errorField' => 'uuid']);
        $rules->add($rules->isUnique(['company_id', 'code']), ['errorField' => 'company_id', 'message' => __('This combination of company_id and code already exists')]);
        // $rules->add($rules->isUnique(['agency_id', 'is_main'], ['allowMultipleNulls' => true]), ['errorField' => 'agency_id', 'message' => __('This combination of agency_id and is_main already exists')]);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);
        // Règle personnalisée : L'unicité ne s'applique QUE si is_main est vrai (true / 1)
        $rules->add(function (EntityInterface $entity, array $options) {
            if (!$entity->is_main) {
                return true; // Si ce n'est pas une caisse principale, on autorise sans vérifier
            }

            $table = $options['repository'];
            $conditions = [
                'agency_id' => $entity->agency_id,
                'is_main' => true,
            ];

            // Si c'est une mise à jour, on exclut la caisse actuelle de la recherche
            if (!$entity->isNew()) {
                $conditions['id !='] = $entity->id;
            }

            $count = $table->find()->where($conditions)->count();

            return $count === 0; // Retourne vrai s'il n'y a pas déjà de caisse principale
        }, 'uniqueAgencyMainTill', [
            'errorField' => 'is_main',
            'message' => __('Cette agence possède déjà une caisse centrale principale.')
        ]);

        return $rules;
    }
}
