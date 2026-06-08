<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\TableRegistry;

use Cake\Utility\Text;
use Cake\I18n\DateTime;
use Cake\I18n\FrozenTime;
/**
 * Customers Model
 *
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\HasMany $Orders
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsToMany $Agencies
 *
 * @method \App\Model\Entity\Customer newEmptyEntity()
 * @method \App\Model\Entity\Customer newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Customer> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Customer get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Customer findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Customer patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Customer> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Customer|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Customer saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Customer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Customer>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Customer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Customer> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Customer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Customer>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Customer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Customer> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CustomersTable extends Table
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

        $this->setTable('customers');
        $this->setDisplayField('last_name');
        $this->setPrimaryKey('id');
        $this->getSchema()->setColumnType('discount_enabled', 'boolean');
        
        $this->addBehavior('Timestamp');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Orders', [
            'foreignKey' => 'customer_id',
        ]);
        $this->belongsToMany('Agencies', [
            'foreignKey' => 'customer_id',
            'targetForeignKey' => 'agency_id',
            'joinTable' => 'agencies_customers',
        ]);
        $this->hasMany('AgenciesCustomers', [
            'foreignKey' => 'customer_id',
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
            ->scalar('first_name')
            ->maxLength('first_name', 100)
            ->allowEmptyString('first_name');

        $validator
            ->scalar('last_name')
            ->maxLength('last_name', 100)
            ->requirePresence('last_name', 'create')
            ->notEmptyString('last_name');

        $validator
            ->email('email')
            ->allowEmptyString('email')
            ->add('email', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('phone')
            ->maxLength('phone', 20)
            ->allowEmptyString('phone')
            ->add('phone', 'custom', [
                'rule' => function ($value, $context) {
                    // Nettoyage : enlever les espaces
                    $cleaned = preg_replace('/\s+/', '', $value);
                    // Regex : commence par 6 ou 2, suivi de 8 chiffres
                    return (bool)preg_match('/^(6|2)[0-9]{8}$/', $cleaned);
                },
                'message' => 'Le numéro de téléphone doit être un format camerounais valide (9 chiffres commençant par 6 ou 2).'
            ]);

        $validator
            ->notEmptyString('status');

        $validator
            ->decimal('discount_value')
            ->allowEmptyString('discount_value');

        $validator
            ->decimal('amount_due')
            ->notEmptyString('amount_due');

        $validator
            ->boolean('discount_enabled')
            ->notEmptyString('discount_enabled');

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
        // Remplace ta ligne par celle-ci :
        $rules->add(
                $rules->isUnique(['email'], ['allowMultipleNulls' => true]), 
                [
                    'errorField' => 'email',
                    'message' => __('Cette adresse email est déjà utilisée.'),
                    'on' => 'create' // <-- EXÉCUTER UNIQUEMENT À LA CRÉATION !
                ]
            );
        $rules->add($rules->isUnique(['company_id', 'phone'], ['allowMultipleNulls' => true]), ['errorField' => 'company_id', 'message' => __('This combination of company_id and phone already exists')]);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);

        return $rules;
    }

    // Exemple de scope pour filtrer les non-supprimés
    public function findNotDeleted(SelectQuery $query): SelectQuery
    {
        return $query->where([$this->aliasField('deleted_at') . ' IS' => null]);
    }

    /**
     * Recalcule globalement ou pour un client spécifique les montants dus,
     * totaux bruts et ristournes depuis les commandes vers les tables agences et clients.
     *
     * @param int $companyId ID de l'entreprise globale (Multi-tenant)
     * @param int|null $customerId ID du client spécifique (si null, traite TOUS les clients)
     * @return array Résultat de l'opération avec les compteurs
     * @throws \Exception
     */

    /**
     * Recalcule et synchronise les soldes financiers des clients par agence et au global
     * en liant strictement les commandes de la même agence.
     */
    public function syncFinancialBalances(int $companyId, ?int $customerId = null, ?int $agencyId = null, ?int $userId = null): array
    {
        $agenciesCustomersTable = TableRegistry::getTableLocator()->get('AgenciesCustomers');
        $ordersTable = TableRegistry::getTableLocator()->get('Orders');

        // 1. Déterminer la liste des clients à recalculer
        $customerQuery = $this->find('notDeleted')->where(['Customers.company_id' => $companyId]);
        
        if ($customerId !== null) {
            $customerQuery->where(['id' => $customerId]);
        } elseif ($agencyId !== null) {
            // Uniquement les clients liés à l'agence spécifiée
            $customerQuery->innerJoinWith('AgenciesCustomers', function ($q) use ($agencyId) {
                return $q->where(['AgenciesCustomers.agency_id' => $agencyId, 'AgenciesCustomers.status !=' => 9]);
            })->distinct(['Customers.id']);
        }

        $customers = $customerQuery->all();

        if ($customers->isEmpty()) {
            return ['success' => true, 'processed' => 0, 'message' => 'Aucun client trouvé.'];
        }

        $processedCount = 0;

        // 2. Démarrer une transaction globale pour blinder l'exécution en base de données
        $connection = $this->getConnection();
        return $connection->transactional(function () use ($customers, $ordersTable, $agenciesCustomersTable, $companyId, $agencyId, $userId, &$processedCount) {
            
            foreach ($customers as $customer) {
                // Recherche des agences liées à ce client
                $linkQuery = $agenciesCustomersTable->find()
                    ->where(['customer_id' => $customer->id, 'AgenciesCustomers.company_id' => $companyId]);
                
                // Si un ID d'agence est fourni, on restreint le recalcul à cette agence uniquement
                if ($agencyId !== null) {
                    $linkQuery->where(['AgenciesCustomers.agency_id' => $agencyId]);
                }
                
                $links = $linkQuery->all();

                foreach ($links as $link) {
                    // --- RÈGLE : Les commandes et les clients doivent être de la MEME agence ---
                    // 1. Calcul du Chiffre d'affaires (Somme des net_amount) de l'agence
                    $caStats = $ordersTable->find()
                        ->select(['sum_net' => 'SUM(net_amount)'])
                        ->where([
                            'customer_id' => $customer->id,
                            'agency_id' => $link->agency_id, // Même agence
                            'company_id' => $companyId,
                            'deleted_at IS' => null
                        ])
                        ->first();

                    // 2. Calcul de la Dette (Somme des amount_due où status NOT IN (0, 9)) de l'agence
                    $debtStats = $ordersTable->find()
                        ->select(['sum_due' => 'SUM(amount_due)']) // Ajustez en 'SUM(total_amount_due)' si c'est le nom exact en BD
                        ->where([
                            'customer_id' => $customer->id,
                            'agency_id' => $link->agency_id, // Même agence
                            'company_id' => $companyId,
                            'status NOT IN' => [0, 9],       // Statut différent de 0 (Annulé) et 9 (Supprimé)
                            'deleted_at IS' => null
                        ])
                        ->first();

                    // 3. Calcul des Remises (Somme des total_discount_value) de l'agence
                    $discountStats = $ordersTable->find()
                        ->select(['sum_discount' => 'SUM(total_discount_value)'])
                        ->where([
                            'customer_id' => $customer->id,
                            'agency_id' => $link->agency_id, // Même agence
                            'company_id' => $companyId,
                            'deleted_at IS' => null
                        ])
                        ->first();

                    // --- Application des valeurs au niveau local (Relation Agence-Client) ---
                    $link->total_amount = (float)($caStats->sum_net ?? 0.00);
                    $link->amount_due = (float)($debtStats->sum_due ?? 0.00);

                    // Règle conditionnelle sur les remises (discount_enabled)
                    if ((bool)$customer->discount_enabled) {
                        $link->discount_value = (float)($discountStats->sum_discount ?? 0.00);
                        $link->last_discount_calculated_amount = (float)($discountStats->sum_discount ?? 0.00);
                    } else {
                        $link->discount_value = 0.00;
                        $link->last_discount_calculated_amount = 0.00;
                    }

                    // Traçabilité de la synchronisation
                    $link->last_discount_calculated_at = FrozenTime::now();
                    $link->last_discount_calculated_id = $userId;

                    $agenciesCustomersTable->saveOrFail($link);
                }

                // --- Consolidation sur la fiche globale du client (Somme de toutes ses agences actives) ---
                $globalStats = $agenciesCustomersTable->find()
                    ->select([
                        'total_net' => 'SUM(total_amount)',
                        'total_due' => 'SUM(amount_due)',
                        'total_discount' => 'SUM(discount_value)'
                    ])
                    ->where([
                        'customer_id' => $customer->id,
                        'company_id' => $companyId,
                        'status !=' => 9 // Ignore les agences supprimées pour ce client
                    ])
                    ->first();

                $customer->total_amount = (float)($globalStats->total_net ?? 0.00);
                $customer->amount_due = (float)($globalStats->total_due ?? 0.00);
                $customer->discount_value = (float)($globalStats->total_discount ?? 0.00);

                // Sauvegarde de l'entité client principale
                $this->saveOrFail($customer);
                $processedCount++;
            }

            return [
                'success' => true,
                'processed' => $processedCount,
                'message' => sprintf("%d client(s) ont été synchronisés comptablement.", $processedCount)
            ];
        });
    }

    /**
     * Convertit les ristournes cumulées en avoirs (Credits), remet le compteur à 0
     * et enregistre les statistiques du dernier paiement pour une lecture rapide.
     *
     * @param int $companyId ID de l'entreprise (Multi-tenant)
     * @param int $userId ID de l'utilisateur qui valide l'action (Auteur du paiement)
     * @param int|null $customerId ID du client spécifique (si fourni, sinon TOUS)
     * @param int|null $agencyId ID de l'agence (si fourni par un manager, sinon GLOBAL)
     * @return array Résultat de l'opération avec statut et compteur
     * @throws \Exception
     */
    public function payDiscountsToCredits(int $companyId, int $userId, ?int $customerId = null, ?int $agencyId = null): array
    {
        $agenciesCustomersTable = TableRegistry::getTableLocator()->get('AgenciesCustomers');
        $customerTable = TableRegistry::getTableLocator()->get('Customers');
        $creditsTable = TableRegistry::getTableLocator()->get('Credits');

        // 1. Cibler les liaisons agences-clients qui ont des ristournes à payer (> 0)
        $query = $agenciesCustomersTable->find()
            ->where([
                'AgenciesCustomers.company_id' => $companyId,
                'AgenciesCustomers.discount_value >' => 0.00,
                'AgenciesCustomers.status !=' => 9
            ]);

        // Filtre si l'action vise un client particulier
        if ($customerId !== null) {
            $query->where(['AgenciesCustomers.customer_id' => $customerId]);
        }

        // Filtre si nous sommes en contexte d'agence (Ex: Actions d'un Chef d'agence / Manager)
        if ($agencyId !== null) {
            $query->where(['AgenciesCustomers.agency_id' => $agencyId]);
        }

        $linksToPay = $query->all();

        // Si rien à traiter, on s'arrête gentiment ici
        if ($linksToPay->isEmpty()) {
            return [
                'success' => true, 
                'processed' => 0, 
                'message' => "Aucune ristourne à convertir pour le périmètre demandé."
            ];
        }

        $processedCount = 0;
        $now = DateTime::now(); // Date et heure unique pour tout le lot de cette transaction

        // 2. Sécurisation de l'ensemble des écritures par une transaction globale
        $connection = $this->getConnection();
        return $connection->transactional(function () use ($linksToPay, $creditsTable, $agenciesCustomersTable, $customerTable, $companyId, $userId, $now, &$processedCount) {
            
            foreach ($linksToPay as $link) {
                $discountAmount = (float)$link->discount_value;
                $customer = $customerTable->get($link->customer_id);

                // a. Récupérer le dernier avoir (Credit) du client dans CETTE agence pour calculer les soldes glissants
                $lastCredit = $creditsTable->find()
                    ->where([
                        'customer_id' => $link->customer_id,
                        'agency_id' => $link->agency_id,
                        'company_id' => $companyId
                    ])
                    ->orderBy(['created' => 'DESC', 'id' => 'DESC'])
                    ->first();

                $balanceBefore = $lastCredit ? (float)$lastCredit->balance_after : 0.00;
                $balanceAfter = $balanceBefore + $discountAmount;

                // b. Créer la ligne d'historique immuable dans la table 'credits' (Grand Livre Comptable)
                $credit = $creditsTable->newEntity([
                    'uuid' => Text::uuid(),
                    'company_id' => $companyId,
                    'agency_id' => $link->agency_id,
                    'customer_id' => $link->customer_id,
                    'user_id' => $userId,
                    'type' => 5, // Code conventionnel : 5 = Conversion Ristourne
                    'amount' => $discountAmount,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                    'note' => sprintf("Paiement automatique de la ristourne d'un montant de %.2f FCFA transféré en avoir.", $discountAmount),
                    'created_by' => $userId
                ]);
                $creditsTable->saveOrFail($credit);

                // c. Remettre à zéro la ristourne courante ET alimenter les champs de lecture rapide
                $link->discount_value = 0.00;
                $link->credit_balance += $discountAmount;
                $link->last_discount_paid_at = $now;
                $link->last_discount_paid_amount = $discountAmount;
                $link->last_discount_paid_by = $userId;

                $agenciesCustomersTable->saveOrFail($link);

                // d. Mettre à jour la fiche centrale globale 'customers' (Consolidation multi-agences)
                $customer->credit_balance += $discountAmount;
                $customer->last_discount_paid_at = $now;
                $customer->last_discount_paid_amount = $discountAmount;
                $customer->last_discount_paid_by = $userId;
                
                // On recalcule le montant total des ristournes restantes (si le client a d'autres agences non liquidées)
                $globalStats = $agenciesCustomersTable->find()
                    ->select(['total_discount' => 'SUM(discount_value)'])
                    ->where([
                        'customer_id' => $customer->id,
                        'company_id' => $companyId,
                        'status !=' => 9
                    ])
                    ->first();

                $customer->discount_value = (float)($globalStats->total_discount ?? 0.00);
                $this->saveOrFail($customer);

                $processedCount++;
            }

            return [
                'success' => true,
                'processed' => $processedCount,
                'message' => sprintf("Succès : %d ligne(s) de ristournes ont été converties en avoirs avec mise à jour des statistiques.", $processedCount)
            ];
        });
    }
}
