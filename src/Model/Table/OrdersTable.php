<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use ArrayObject;
use Cake\ORM\TableRegistry;
use Cake\Event\EventInterface;
use Cake\Datasource\EntityInterface;
use Cake\Database\Expression\QueryExpression;

/**
 * Orders Model
 *
 * @property \App\Model\Table\CustomersTable&\Cake\ORM\Association\BelongsTo $Customers
 * @property \App\Model\Table\AgenciesTable&\Cake\ORM\Association\BelongsTo $Agencies
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 * @property \App\Model\Table\ProductionShiftsTable&\Cake\ORM\Association\BelongsTo $ProductionShifts
 * @property \App\Model\Table\OrderItemsTable&\Cake\ORM\Association\HasMany $OrderItems
 * @property \App\Model\Table\PaymentsTable&\Cake\ORM\Association\HasMany $Payments
 *
 * @method \App\Model\Entity\Order newEmptyEntity()
 * @method \App\Model\Entity\Order newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Order> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Order get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Order findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Order patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Order> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Order|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Order saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Order>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Order>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Order>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Order> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Order>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Order>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Order>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Order> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class OrdersTable extends Table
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

        $this->setTable('orders');
        $this->setDisplayField('order_number');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Customers', [
            'foreignKey' => 'customer_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('ProductionShifts', [
            'foreignKey' => 'production_shift_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'delivered_by',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('OrderItems', [
            'foreignKey' => 'order_id',
        ]);
        $this->hasMany('DeliveryNotes', [
            'foreignKey' => 'order_id',
        ]);
        $this->hasMany('Payments', [
            'foreignKey' => 'order_id',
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
            ->integer('customer_id')
            ->notEmptyString('customer_id');

        $validator
            ->integer('agency_id')
            ->notEmptyString('agency_id');

        $validator
            ->integer('company_id')
            ->notEmptyString('company_id');

        $validator
            ->integer('production_shift_id')
            ->notEmptyString('production_shift_id');

        $validator
            ->decimal('total_discount_value')
            ->allowEmptyString('total_discount_value');

        $validator
            ->decimal('total_amount')
            ->allowEmptyString('total_amount');

        $validator
            ->decimal('amount_due')
            ->allowEmptyString('amount_due');

        $validator
            ->notEmptyString('status');

        $validator
            ->dateTime('delivered_at')
            ->allowEmptyDateTime('delivered_at');

        $validator
            ->integer('delivered_by')
            ->allowEmptyString('delivered_by');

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
        $rules->add($rules->existsIn(['customer_id'], 'Customers'), ['errorField' => 'customer_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['production_shift_id'], 'ProductionShifts'), ['errorField' => 'production_shift_id']);

        // Règle : Seules les commandes "Nouveau" (1) ou "Accepté" (2) peuvent être supprimées physiquement
        $rules->addDelete(function ($entity) {
            return in_array($entity->status, [1, 2]);
        }, 'checkDeletion', [
            'message' => 'Seules les nouvelles commandes ou acceptées peuvent être supprimées.'
        ]);
        
        $rules->addUpdate(function ($entity) {
            $oldStatus = $entity->getOriginal('status');
            $newStatus = $entity->status;

            // Si la commande est livrée (4)
            if ($oldStatus == 4) {
                // On n'autorise QUE le passage vers le statut 5 (Payé)
                if ($entity->isDirty('status') && $newStatus != 5) {
                    return false;
                }
                // On bloque toute autre modification de données si on ne change pas vers 5
                // (Optionnel selon votre besoin métier)
            }

            // On bloque tout si le statut est déjà >= 5 (déjà payée)
            if ($oldStatus >= 5 && $entity->isDirty('status')) {
                return false;
            }

            return true;
        }, 'lockIfDelivered', [
            'message' => __('Une commande livrée ne peut être modifiée que pour être soldée.')
        ]);

        return $rules;
    }

    /**
     * BEFORE SAVE : Automatisation du numéro de commande
     */
    public function beforeSave(EventInterface $event, EntityInterface $entity, ArrayObject $options)
    {
        if ($entity->isNew() && empty($entity->order_number)) {
            // Format : CMD-ID_AGENCE-DATE-RAND
            // Exemple : CMD-1-20260428-A9F2
            $prefix = 'CMD-' . $entity->agency_id . '-' . date('Ymd');
            $uniquePart = strtoupper(substr(uniqid(), -4));
            $entity->order_number = $prefix . '-' . $uniquePart;
        }
    }

    public function afterSave(EventInterface $event, EntityInterface $entity, ArrayObject $options)
    {
        // On détecte le passage au statut "Livré" (4)
        if ($entity->isDirty('status') && $entity->status == 4) {

            // 1. VERROU LOGISTIQUE : Vérification de l'existence d'au moins un BL
            $hasDeliveryNote = $this->DeliveryNotes->exists([
                'order_id' => $entity->id
            ]);

            if (!$hasDeliveryNote) {
                return; // Sécurité : pas de BL, pas de calcul, on stoppe tout.
            }

            // 2. CALCUL REEL DÉFINITIF : Somme des (unit_price * quantity_delivered)
            // On récupère les éléments de la commande
            $items = $this->OrderItems->find()
                ->where(['order_id' => $entity->id])
                ->all();

            $realDeliveredAmount = 0;
            foreach ($items as $item) {
                // Sécurité si quantity_delivered est null, on considère 0
                $qtyDelivered = $item->quantity_delivered ?? 0; 
                $realDeliveredAmount += ($item->unit_price * $qtyDelivered);
            }

            // Appliquer la remise globale si le client y a droit
            $discount = $entity->total_discount_value ?? 0;

            $customerTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Customers');
            $customer = $customerTable->find()->where(['id' => $entity->customer_id])->first();

            // Si le client n'a PAS droit aux remises, la remise appliquée saute 
            // (votre logique métier initiale conservée)
            $can_receive_discount = (bool)$customer->discount_enabled;
            if ($customer && !$can_receive_discount) {
                $discount = 0;
            }

            // Le montant final dû est basé STRICTEMENT sur le livré, moins la remise acceptée
            $finalAmountDue = $realDeliveredAmount - $discount;
            if ($finalAmountDue < 0) { $finalAmountDue = 0; } // Éviter les montants négatifs
            
            $o_expression = new QueryExpression("net_amount + $realDeliveredAmount");


            // 3. MISE À JOUR DE LA COMMANDE
            $this->updateAll(
                [
                    'amount_due' => $finalAmountDue,
                    'net_amount' => $o_expression,
                    'total_amount' => $realDeliveredAmount // Optionnel : aligner le total de la commande sur le réel livré
                ],
                ['id' => $entity->id]
            );

            // 4. CASCADE VERS AgenciesCustomers (Statistiques de l'agence)
            $acTable = \Cake\ORM\TableRegistry::getTableLocator()->get('AgenciesCustomers');
            $ac = $acTable->find()->where([
                'customer_id' => $entity->customer_id, 
                'agency_id' => $entity->agency_id
            ])->first();
            
            if ($ac) {
                $ac->total_amount += $realDeliveredAmount;
                $ac->amount_due += $finalAmountDue;
                $ac->discount_value += $discount;
                $acTable->save($ac);
            }

            // 5. CASCADE VERS Customers (Statistiques globales du client)
            $cTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Customers');
            $customerGlobal = $cTable->get($entity->customer_id);
            if ($customerGlobal) {
                $customerGlobal->total_amount += $realDeliveredAmount;
                $customerGlobal->amount_due += $finalAmountDue;
                $customerGlobal->discount_value += $discount;
                $cTable->save($customerGlobal);
            }
        }
    }

    // Dans OrdersTable.php
    public function calculateTotal($orderId) {
        $items = $this->OrderItems->find()->where(['order_id' => $orderId]);
        $total = $items->sumOf(function ($item) {
            return $item->unit_price * $item->quantity;
        });
        
        $order = $this->get($orderId);
        $order->total_due = $total;
        return $this->save($order);
    }

    /**
     * Recalcule et synchronise le montant total et les ristournes d'une commande
     */
    public function recalculateOrderTotals(int $orderId): void
    {
        // 1. On récupère tous les items actuels de la commande
        $items = $this->OrderItems->find()->where(['order_id' => $orderId])->all();
        
        $totalAmount = 0;
        $totalDiscount = 0;

        foreach ($items as $item) {
            $totalAmount += (float)$item->subtotal;
            $totalDiscount += (float)$item->discount_value;
        }

        // 2. On met à jour la commande en une seule requête propre
        $this->updateAll(
            [
                'total_amount' => $totalAmount,
                'total_discount_value' => $totalDiscount,
                // 'amount_due' => $totalAmount // Initialement, le reste à payer est égal au total de la commande
            ],
            ['id' => $orderId]
        );
    }

    /**
     * Bascule au statut 3 (confirmé/incomplet) toutes les commandes dont la quantité 
     * commandée est supérieure à la quantité livrée.
     * * @param int|null $agencyId Optionnel : ID de l'agence pour isoler le traitement
     * @return int Nombre de lignes modifiées en base de données
     */
    public function forceStatusForIncompleteOrders(?int $agencyId = null): int
    {
        // 1. Construction de la sous-requête SQL (Incomplète logistiquement)
        $subquery = $this->OrderItems->find()
            ->select(['OrderItems.order_id'])
            ->group(['OrderItems.order_id'])
            ->having(function ($exp) {
                return $exp->gt('SUM(OrderItems.quantity)', 'SUM(OrderItems.quantity_delivered)');
            });

        // 2. Conditions de mise à jour de masse avec double sécurité
        $conditions = [
            'Orders.id IN' => $subquery,
            
            // FILTRE FINANCIER : Exclut les commandes où rien n'a été payé (amount_due == total_amount)
            // On utilise une chaîne brute pour que l'ORM CakePHP compare bien les deux colonnes SQL entre elles
            'Orders.amount_due < Orders.total_amount',
            
            // PROTECTION DU FLUX : On ne traite que les commandes "Nouvelles" ou "Acceptées".
            // On ne touche pas aux commandes déjà Annulées (0), Livrées (4, 5) ou Payées (6, 7).
            'Orders.status NOT IN' => [0, 1, 2, 9]
        ];

        // Si un ID d'agence est fourni, on isole le traitement à cette agence
        if ($agencyId !== null) {
            $conditions['Orders.agency_id'] = $agencyId;
        }

        // 3. Exécution du Bulk Update (Une seule requête SQL transversale)
        return $this->updateAll(
            ['status' => 3], // Passage au statut 3 : Confirmé
            $conditions      // Application des filtres sécurisés
        );
    }
    /**
     * Sélectionne les commandes au statut 4 (Livré partiel) qui sont incomplètes en livraison,
     * ayant un montant dû inférieur au montant total (au moins un acompte payé),
     * et bascule leur statut à 3 (Confirmé).
     *
     * @param int|null $agencyId Optionnel : ID de l'agence pour isoler le traitement
     * @return int Nombre de lignes modifiées en base de données
     */
    public function revertPartialDeliveriesToConfirmed(?int $agencyId = null): int
    {
        // 1. Sous-requête : Quantités livrées < Quantités commandées
        // (Équivaut à : SUM(quantity) > SUM(quantity_delivered))
        $subquery = $this->OrderItems->find()
            ->select(['OrderItems.order_id'])
            ->group(['OrderItems.order_id'])
            ->having(function ($exp) {
                return $exp->gt('SUM(OrderItems.quantity)', 'SUM(OrderItems.quantity_delivered)');
            });

        // 2. Application stricte de tes 3 critères de sélection
        $conditions = [
            'Orders.status' => 4,                      // CRITÈRE 1 : Uniquement le statut = 4
            'Orders.id IN' => $subquery,               // CRITÈRE 2 : Quantités livrées < Quantités commandées
            'Orders.amount_due < Orders.total_amount', // CRITÈRE 3 : Montant dû < Montant total
        ];

        // Sécurité Multitenant : Filtrage par agence si l'ID est fourni
        if ($agencyId !== null) {
            $conditions['Orders.agency_id'] = $agencyId;
        }

        // 3. Exécution de la mise à jour de masse (Bulk Update)
        return $this->updateAll(
            ['status' => 3], // Action : Change le statut en 3
            $conditions      // Applique les filtres
        );
    }
}
