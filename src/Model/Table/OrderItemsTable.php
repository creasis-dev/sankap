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

/**
 * OrderItems Model
 *
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\AgenciesProductsTable&\Cake\ORM\Association\BelongsTo $AgencyProducts
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsTo $Products
 *
 * @method \App\Model\Entity\OrderItem newEmptyEntity()
 * @method \App\Model\Entity\OrderItem newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\OrderItem> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\OrderItem get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\OrderItem findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\OrderItem patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\OrderItem> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\OrderItem|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\OrderItem saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\OrderItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\OrderItem>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\OrderItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\OrderItem> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\OrderItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\OrderItem>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\OrderItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\OrderItem> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */

class OrderItemsTable extends Table
{
    
/**
     * Déclaration explicite pour PHP 8.2+
     */
    public $Orders;
    public $AgencyProducts;
    public $Products;
    
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('order_items');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('AgencyProducts', [
            'foreignKey' => 'agency_product_id',
            'className' => 'AgenciesProducts',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Products', [
            'foreignKey' => 'product_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('DeliveryNoteItems', [
            'foreignKey' => 'order_item_id',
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
            ->integer('order_id')
            ->notEmptyString('order_id');

        $validator
            ->integer('agency_product_id')
            ->notEmptyString('agency_product_id');

        $validator
            ->integer('product_id')
            ->notEmptyString('product_id');

        $validator
            ->decimal('quantity')
            ->notEmptyString('quantity');

        $validator
            ->decimal('unit_price')
            ->requirePresence('unit_price', 'create')
            ->notEmptyString('unit_price');

        $validator
            ->decimal('subtotal')
            ->allowEmptyString('subtotal');

        $validator
            ->decimal('discount_value')
            ->allowEmptyString('discount_value');

        $validator
            ->dateTime('deleted_at')
            ->allowEmptyDateTime('deleted_at');

        return $validator;
    }
public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['uuid']), ['errorField' => 'uuid']);
        $rules->add($rules->existsIn(['order_id'], 'Orders'), ['errorField' => 'order_id']);
        $rules->add($rules->existsIn(['agency_product_id'], 'AgencyProducts'), ['errorField' => 'agency_product_id']);
        $rules->add($rules->existsIn(['product_id'], 'Products'), ['errorField' => 'product_id']);

        $rules->add(function ($entity, $options) {
            // Utilisation de fetchTable pour plus de robustesse
            $ordersTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Orders');
            $order = $ordersTable->get($entity->order_id);
            
            $apTable = \Cake\ORM\TableRegistry::getTableLocator()->get('AgenciesProducts');
            $ap = $apTable->find()
                ->where([
                    'agency_id' => $order->agency_id,
                    'product_id' => $entity->product_id
                ])
                ->first();
            
            return $ap && $order->agency_id === $ap->agency_id;
        }, 'checkAgencyMatch', [
            'errorField' => 'agency_product_id',
            'message' => __('Ce produit n\'est pas disponible dans cette agence.')
        ]);

        return $rules;
    }

    /**
     * BEFORE SAVE : Calcul des prix, sous-totaux et ristournes par ligne
     */
    public function beforeSave(EventInterface $event, EntityInterface $entity, ArrayObject $options)
    {
        if ($entity->isNew()) {
            $apTable = TableRegistry::getTableLocator()->get('AgenciesProducts');
            $ordersTable = TableRegistry::getTableLocator()->get('Orders');
            
            // 1. Récupération sécurisée de la commande et de l'agence
            $order = $entity->get('order'); 
            $orderId = $entity->order_id;
            $agencyId = $order?->agency_id;

            if (!$agencyId && $orderId) {
                $o = $ordersTable->find()->where(['id' => $orderId])->first();
                $agencyId = $o?->agency_id;
                $order = $o; // On garde la commande sous la main
            }

            // 2. Traitement du prix spécifique à l'agence
            if ($agencyId) {
                $ap = $apTable->find()
                    ->where([
                        'agency_id' => $agencyId,
                        'product_id' => $entity->product_id
                    ])
                    ->first();

                if ($ap) {
                    $entity->unit_price = $ap->price;
                    $entity->agency_product_id = $ap->id;
                    
                    // Calcul de la ristourne brute pour cette ligne de produit
                    $lineDiscount = (float)$entity->quantity * (float)($ap->discount_value ?? 0);
                    
                    // Récupération du statut du client
                    $customerTable = TableRegistry::getTableLocator()->get('Customers');
                    $customer = $customerTable->find()->where(['id' => $order->customer_id])->first();

                    // APPLICATION DE TES RÈGLES
                    if ($customer && $customer->discount_enabled) {
                        // SI VRAI : On stocke la ristourne sur la ligne
                        $entity->discount_value = $lineDiscount;
                    } else {
                        // SI FAUX : Pas de ristourne stockée sur la ligne
                        $entity->discount_value = 0;
                        
                        // Le prix unitaire de la ligne est diminué de la ristourne (Ajustement du prix)
                        // Comme ça, le total_amount de la commande (calculé par la somme des subtotaux) sera naturellement décrémenté
                        $unitDiscount = (float)($ap->discount_value ?? 0);
                        $entity->unit_price = max(0, (float)$ap->price - $unitDiscount);
                    }
                }
            }

            // Calcul du sous-total final de la ligne
            $entity->subtotal = (float)$entity->quantity * (float)$entity->unit_price;
        }
    }

    /**
     * AFTER SAVE : Recalcul et mise à jour de la commande parente
     */
    public function afterSave(EventInterface $event, EntityInterface $entity, ArrayObject $options)
    {
        // Une fois la ligne sauvegardée, on demande à la table Orders de recalculer ses totaux officiels
        $ordersTable = TableRegistry::getTableLocator()->get('Orders');
        $ordersTable->recalculateOrderTotals($entity->order_id);
    }
}
