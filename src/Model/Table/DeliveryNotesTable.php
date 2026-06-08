<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\Datasource\ConnectionManager;
use Exception;
use Cake\Database\Expression\QueryExpression;

/**
 * DeliveryNotes Model
 *
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\CustomersTable&\Cake\ORM\Association\BelongsTo $Customers
 * @property \App\Model\Table\DeliveryNoteItemsTable&\Cake\ORM\Association\HasMany $DeliveryNoteItems
 *
 * @method \App\Model\Entity\DeliveryNote newEmptyEntity()
 * @method \App\Model\Entity\DeliveryNote newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\DeliveryNote> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DeliveryNote get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\DeliveryNote findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\DeliveryNote patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\DeliveryNote> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\DeliveryNote|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\DeliveryNote saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\DeliveryNote>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DeliveryNote>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DeliveryNote>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DeliveryNote> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DeliveryNote>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DeliveryNote>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DeliveryNote>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DeliveryNote> deleteManyOrFail(iterable $entities, array $options = [])
 */
class DeliveryNotesTable extends Table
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

        $this->setTable('delivery_notes');
        $this->setDisplayField('delivery_number');
        $this->setPrimaryKey('id');

        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Customers', [
            'foreignKey' => 'customer_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Agencies', [
            'foreignKey' => 'agency_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('DeliveryNoteItems', [
            'foreignKey' => 'delivery_note_id',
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
            ->integer('order_id')
            ->notEmptyString('order_id');

        $validator
            ->integer('customer_id')
            ->notEmptyString('customer_id');

        $validator
            ->scalar('delivery_number')
            ->maxLength('delivery_number', 20)
            ->requirePresence('delivery_number', 'create')
            ->notEmptyString('delivery_number')
            ->add('delivery_number', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->dateTime('delivery_date')
            ->allowEmptyDateTime('delivery_date');

        $validator
            ->scalar('received_by')
            ->maxLength('received_by', 100)
            ->allowEmptyString('received_by');

        $validator
            ->scalar('notes')
            ->allowEmptyString('notes');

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
        $rules->add($rules->isUnique(['delivery_number']), ['errorField' => 'delivery_number']);
        $rules->add($rules->existsIn(['order_id'], 'Orders'), ['errorField' => 'order_id']);
        $rules->add($rules->existsIn(['customer_id'], 'Customers'), ['errorField' => 'customer_id']);

        return $rules;
    }

    /**
     * Traitement rigoureux d'une livraison partielle
     */
    public function processPartialDelivery($deliveryNote, array $itemsData, $user): bool
    {
        $conn = $this->getConnection();

        return $conn->transactional(function () use ($deliveryNote, $itemsData) {
            $totalDeliveryValue = 0;
            $totalDiscountvalue = 0;

            foreach ($itemsData as $itemId => $line) {
                $qtyToDeliver = (int)($line['quantity'] ?? 0);
                if ($qtyToDeliver <= 0) continue;

                // 1. Récupération de l'item avec verrouillage (optionnel mais recommandé pour le stock/quantité)
                $orderItem = $this->Orders->OrderItems->get($itemId);
                $discount = $orderItem->discount_value / $orderItem->quantity;

                // CONTROLE STRICT : Vérifier que la nouvelle livraison n'excède pas le reste à livrer
                $remaining = $orderItem->quantity - $orderItem->quantity_delivered;
                if ($qtyToDeliver > $remaining) {
                    throw new Exception(__("Saisie invalide : Vous tentez de livrer {0}, mais le reste dû est de {1}.", $qtyToDeliver, $remaining));
                }

                // 2. Création de l'item de livraison
                $dnItem = $this->DeliveryNoteItems->newEntity([
                    'delivery_note_id' => $deliveryNote->id,
                    'order_id' => $deliveryNote->order_id,
                    'order_item_id' => $itemId,
                    'product_id' => $orderItem->product_id,
                    'customer_id' => $deliveryNote->customer_id,
                    'quantity_delivered' => $qtyToDeliver,
                ]);

                if (!$this->DeliveryNoteItems->save($dnItem)) {
                    throw new Exception(__("Erreur lors de la création d'une ligne de livraison."));
                }

                // 3. Mise à jour incrémentale de order_items
                $orderItem->quantity_delivered += $qtyToDeliver;
                $this->Orders->OrderItems->save($orderItem);

                $customer = $this->Orders->Customers->get($deliveryNote->customer_id);

                // 4. Calcul de la valeur monétaire de la livraison (utilisé pour la dette)
                if ($customer->discount_enabled) {
                    $totalDeliveryValue += ($orderItem->unit_price * $qtyToDeliver);
                    $totalDiscountvalue += ($discount * $qtyToDeliver);
                }else{
                    $discountValue = $discount * $qtyToDeliver;
                    $total = $orderItem->unit_price * $qtyToDeliver;
                    $totalDeliveryValue += ($total - $discountValue);
                }
            }

            // 5. Mise à jour de la DETTE (Seulement si de la valeur a été livrée)
            if ($totalDeliveryValue > 0) {
                $this->incrementDebt(
                    (int)$deliveryNote->order_id,
                    (int)$deliveryNote->customer_id,
                    (int)$deliveryNote->agency_id,
                    $totalDeliveryValue
                );
            }
            if ($totalDeliveryValue > 0) {
                $this->incrementAmount(
                    (int)$deliveryNote->order_id,
                    (int)$deliveryNote->customer_id,
                    (int)$deliveryNote->agency_id,
                    $totalDeliveryValue
                );
            }
            if ($totalDiscountvalue > 0) {
                $this->incrementDiscount(
                    (int)$deliveryNote->order_id,
                    (int)$deliveryNote->customer_id,
                    (int)$deliveryNote->agency_id,
                    $totalDiscountvalue
                );
            }

            return true;
        });
    }

    /**
     * Incrémentation synchronisée des dettes (Triple Update)
     */
    private function incrementDebt(int $orderId, int $customerId, int $agencyId, $amount): void
    {
        // 1. Initialisation des expressions SQL
        $expressionDebt = new QueryExpression("amount_due + $amount");
        $expressionReicevable = new QueryExpression("total_receivables + $amount");
        
        // Cette expression dit : SI (amount_due + X) >= total_amount ALORS status = 4, SINON on garde le status actuel
        $expressionStatus = new QueryExpression("CASE WHEN (amount_due + $amount) >= total_amount THEN 4 ELSE status END");

        // 2. Mise à jour de la Commande (Dette + Changement de statut conditionnel)
        $this->Orders->updateAll(
            [
                'amount_due' => $expressionDebt,
                'status' => $expressionStatus
            ],
            ['id' => $orderId]
        );

        // 3. Mise à jour du Client Global (Uniquement la dette)
        $this->Orders->Customers->updateAll(
            ['amount_due' => $expressionDebt],
            ['id' => $customerId]
        );

        // 4. Mise à jour de la relation Agence-Client (Uniquement la dette)
        $this->Orders->Customers->AgenciesCustomers->updateAll(
            ['amount_due' => $expressionDebt],
            ['customer_id' => $customerId, 'agency_id' => $agencyId]
        );

        // 5. Mise à jour des montants a percevoir de l'agence (Uniquement la dette)
        $this->Orders->Agencies->updateAll(
            ['total_receivables' => $expressionReicevable],
            ['id' => $agencyId]
        );
    }

    /**
     * Incrémentation synchronisée des dettes (Triple Update)
     */
    private function incrementDiscount(int $orderId, int $customerId, int $agencyId, $discount): void
    {
        // On crée l'expression
        $expression = new QueryExpression("discount_value + $discount");
        $o_expression = new QueryExpression("total_discount_value + $discount");
        $expressionPayable = new QueryExpression("total_payables + $discount");

        // 1. Mise à jour de la Commande
        $this->Orders->updateAll(
            ['total_discount_value' => $o_expression],
            ['id' => $orderId]
        );

        // 2. Mise à jour du Client Global
        $this->Orders->Customers->updateAll(
            ['discount_value' => $expression],
            ['id' => $customerId]
        );

        // 3. Mise à jour de la relation Agence-Client
        $this->Orders->Customers->AgenciesCustomers->updateAll(
            ['discount_value' => $expression],
            ['customer_id' => $customerId, 'agency_id' => $agencyId]
        );

        // 4. Mise à jour des montants a payer de l'agence ()
        $this->Orders->Agencies->updateAll(
            ['total_payables' => $expressionPayable],
            ['id' => $agencyId]
        );
    }

    /**
     * Incrémentation synchronisée des chiffre d'affaires (Triple Update)
     */
    private function incrementAmount(int $orderId, int $customerId, int $agencyId, $amount): void
    {
        // On crée l'expression
        $expression = new QueryExpression("total_amount + $amount");
        $o_expression = new QueryExpression("net_amount + $amount");
        $a_expression = new QueryExpression("global_turnover + $amount");

        // 1. Mise à jour de la Commande
        $this->Orders->updateAll(
            ['net_amount' => $o_expression],
            ['id' => $orderId]
        );

        // 2. Mise à jour du Client Global
        $this->Orders->Customers->updateAll(
            ['total_amount' => $expression],
            ['id' => $customerId]
        );

        // 3. Mise à jour de la relation Agence-Client
        $this->Orders->Customers->AgenciesCustomers->updateAll(
            ['total_amount' => $expression],
            ['customer_id' => $customerId, 'agency_id' => $agencyId]
        );

        // 4. Mise à jour de l'Agence
        $this->Orders->Agencies->updateAll(
            ['global_turnover' => $a_expression],
            ['id' => $agencyId]
        );
    }
}
