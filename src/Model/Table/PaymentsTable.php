<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Event\EventInterface;
use Cake\Datasource\EntityInterface;
use ArrayObject;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\Validation\Validator;
use Cake\Utility\Text;

class PaymentsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('payments');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Companies', ['foreignKey' => 'company_id', 'joinType' => 'INNER']);
        $this->belongsTo('Customers', ['foreignKey' => 'customer_id', 'joinType' => 'INNER']);
        $this->belongsTo('Agencies', ['foreignKey' => 'agency_id']);
        $this->belongsTo('Users', ['foreignKey' => 'user_id', 'joinType' => 'INNER']);
        $this->belongsTo('Orders', ['foreignKey' => 'order_id']); 
        $this->belongsTo('Sessions', ['foreignKey' => 'session_id', 'joinType' => 'INNER']);
        $this->belongsTo('PaymentMethods', ['foreignKey' => 'payment_method_id', 'joinType' => 'INNER']);
        
        // Association avec la table des avoirs
        $this->hasMany('Credits', ['foreignKey' => 'payment_id']);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->uuid('uuid')
            ->notEmptyString('uuid')
            ->add('uuid', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator->integer('company_id')->notEmptyString('company_id');
        $validator->integer('agency_id')->allowEmptyString('agency_id');
        $validator->integer('user_id')->notEmptyString('user_id');
        $validator->integer('order_id')->allowEmptyString('order_id');
        $validator->integer('session_id')->notEmptyString('session_id');
        $validator->integer('payment_method_id')->notEmptyString('payment_method_id');

        $validator
            ->decimal('amount')
            ->requirePresence('amount', 'create')
            ->notEmptyString('amount');

        $validator->scalar('reference')->maxLength('reference', 100)->allowEmptyString('reference');
        $validator->dateTime('payment_date')->allowEmptyDateTime('payment_date');
        $validator->dateTime('deleted_at')->allowEmptyDateTime('deleted_at');
        $validator->integer('created_by')->allowEmptyString('created_by');
        $validator->integer('modified_by')->allowEmptyString('modified_by');
        $validator->integer('deleted_by')->allowEmptyString('deleted_by');

        // --- VALIDATION DE L'ÉQUILIBRE FINANCIER ---
        $validator->add('amount', 'checkPaymentEquilibrium', [
            'rule' => function ($value, $context) {
                $data = $context['data'];
                $amount = (float)$value;
                $tendered = isset($data['amount_tendered']) ? (float)$data['amount_tendered'] : 0.0;
                $refunded = isset($data['amount_refunded']) ? (float)$data['amount_refunded'] : 0.0;
                $retained = isset($data['amount_retained']) ? (float)$data['amount_retained'] : 0.0;

                return abs($tendered - ($amount + $refunded + $retained)) < 0.001;
            },
            'message' => __("Erreur de caisse : Le montant tendu doit être strictement égal à la somme du montant appliqué, de la monnaie rendue et de l'avoir conservé."),
        ]);

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['uuid']), ['errorField' => 'uuid']);
        $rules->add($rules->existsIn(['company_id'], 'Companies'), ['errorField' => 'company_id']);
        $rules->add($rules->existsIn(['agency_id'], 'Agencies'), ['errorField' => 'agency_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        // --- MODIFICATION ICI : Autoriser la valeur NULL pour le paiement libre ---
        $rules->add($rules->existsIn(['order_id'], 'Orders', ['allowNullableNulls' => true]), [
            'errorField' => 'order_id'
        ]);
        // $rules->add($rules->existsIn(['order_id'], 'Orders'), ['errorField' => 'order_id']);
        $rules->add($rules->existsIn(['session_id'], 'Sessions'), ['errorField' => 'session_id']);
        $rules->add($rules->existsIn(['payment_method_id'], 'PaymentMethods'), ['errorField' => 'payment_method_id']);

        // 1. COMMANDE LIVRÉE
        $rules->add(function ($entity) {
            if (empty($entity->order_id)) {
                return true;
            }
            $order = $this->Orders->find()->where(['id' => $entity->order_id])->first();
            return $order && $order->status >= 4; 
        }, 'isOrderDelivered', [
            'errorField' => 'order_id',
            'message' => __('Paiement refusé : la commande n\'est pas encore livrée.')
        ]);

        // 2. LIMITE MONTANT RESTANT DÛ
        $rules->add(function ($entity) {
            if (empty($entity->order_id)) {
                return true;
            }
            $order = $this->Orders->find()->where(['id' => $entity->order_id])->first();
            return $order && (float)$entity->amount <= ((float)$order->amount_due + 0.0001);
        }, 'limitAmountDue', [
            'errorField' => 'amount',
            'message' => __('Paiement refusé : Le montant dépasse le solde restant de la commande.')
        ]);
        
        // 3. DATE PAIEMENT COHÉRENTE AVEC LA SESSION
        $rules->add(function ($entity) {
            if (empty($entity->session_id) || empty($entity->payment_date)) {
                return true;
            } 
            $session = \Cake\ORM\TableRegistry::getTableLocator()->get('Sessions')->find()->where(['id' => $entity->session_id])->first();
            return $session && !empty($session->opening_date) && $entity->payment_date >= $session->opening_date;
        }, 'paymentDateCheck', [
            'errorField' => 'payment_date',
            'message' => __('Paiement refusé : La date de paiement est antérieure à l\'ouverture de la session de caisse.')
        ]);

        return $rules;
    }

    /**
     * AUTOMATISMES APRÈS ENCAISSEMENT OU ANNULATION
     */
    public function afterSave(EventInterface $event, EntityInterface $entity, ArrayObject $options)
    {
        if ($entity->isDirty('deleted_at') && !empty($entity->deleted_at)) {
            $this->_triggerPaymentCancellation($entity);
            return;
        }

        if ($entity->isNew() || $entity->isDirty('amount')) {
            $amountRemaining = (float)$entity->amount; // Montant disponible à ventiler
            $creditToCreate = (float)$entity->amount_retained; // avoir conservee
            $amount_given = $entity->amount + $entity->amount_retained;

            $customerId = $entity->customer_id;
            $agencyId = $entity->agency_id;
            $agencyTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Agencies');
            $methodTable = \Cake\ORM\TableRegistry::getTableLocator()->get('PaymentMethods');
            $agency = $agencyTable->get($agencyId);
            $method = $methodTable->get($entity->payment_method_id);


            $isCash = true; $isCredit = false;
            if ($method) {
                if ($method->short_name == 'AVOIR') {
                    $isCash = false;
                    $isCredit = true;
                }
            }


            // 1. MISE À JOUR DE LA SESSION DE CAISSE
            if (!empty($entity->session_id)) {
                $sessionsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Sessions');
                $session = $sessionsTable->find()->where(['id' => $entity->session_id])->first();
                if ($session) {
                    if ($isCash) {
                        $session->expected_balance += $amount_given;
                        $session->total_credit_generated += $creditToCreate;
                    }

                    if ($isCredit) {
                        $session->total_credit_consumed += $amountRemaining;
                    }

                    $sessionsTable->save($session);
                }
            }

            // 2. MISE À JOUR DE LA CAISSE
            if ($isCash) {
                if (!empty($entity->till_id)) {
                    $tillTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Tills');
                    $till = $tillTable->find()->where(['id' => $entity->till_id])->first();
                    if ($till) {
                        $till->total_incomes += $amount_given;
                        $till->total_current_inputs += $amount_given;
                        $till->net_balance = $till->initial_balance + $till->total_current_inputs;
                        $tillTable->save($till);
                    }
                }
            }

            // 3. MISE À JOUR DE L'agence
            if (!empty($agency)) {
                if ($isCash) {
                    $agency->cash_on_hand += $amount_given; 
                    $agency->balance += $amount_given; 
                    // $agency->total_payables += $creditValue; 
                }

                if ($isCredit) {
                    $agency->total_payables -= $amountRemaining; 
                }

                $agency->gain += $amountRemaining; 
            }

            // 4. RÉCUPÉRATION DES ENTITÉS
            $acTable = \Cake\ORM\TableRegistry::getTableLocator()->get('AgenciesCustomers');
            $customersTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Customers');
            $ordersTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Orders');

            $acRelation = $acTable->find()->where(['customer_id' => $customerId, 'agency_id' => $agencyId])->first();
            $customer = $customersTable->find()->where(['id' => $customerId])->first();

            if ($acRelation && $customer && !$entity->order_id) {
                // Sauvegarder le montant de départ pour calculer la déduction nette à la fin
                $totalAmountApplied = $amountRemaining;

                // Capturer la dette agence globale au moment T
                $agencyAmountDue = (float)$acRelation->amount_due;

                // Calculer la somme des montants dus sur les commandes réelles
                $subQuery = $ordersTable->find();
                $orderAmountDueResult = $subQuery->select([
                        'total_due' => $subQuery->func()->sum('amount_due'),
                        // 'total_net' => $subQuery->func()->sum('net_amount'),
                    ])
                    ->where([
                        'Orders.customer_id' => $customerId,
                        'Orders.agency_id' => $agencyId,
                        'Orders.amount_due >' => 0
                    ])->first();

                $orderAmountDue = $orderAmountDueResult && $orderAmountDueResult->total_due ? (float)$orderAmountDueResult->total_due : 0.0;

                // --- ÉTAPE A : GESTION DE LA DETTE HISTORIQUE PENDANTE ---
                $historicalDebt = $agencyAmountDue - $orderAmountDue;

                if ($historicalDebt > 0) {
                    $absorbedByHistory = min($amountRemaining, $historicalDebt);
                    // On consomme le montant sans toucher aux compteurs globaux immédiatement
                    $amountRemaining -= $absorbedByHistory;
                }

                // --- ÉTAPE B : VENTILATION DU SOLDE RESTANT SUR LES COMMANDES ---
                if ($amountRemaining > 0) {
                    $oldOrders = $ordersTable->find()
                        ->where([
                            'customer_id' => $customerId,
                            'agency_id' => $agencyId,
                            'amount_due >' => 0
                        ])
                        ->order(['created' => 'ASC'])
                        ->all();

                    foreach ($oldOrders as $order) {
                        if ($amountRemaining <= 0) {
                            break;
                        }

                        $orderDue = (float)$order->amount_due;
                        $paymentToApply = min($amountRemaining, $orderDue);

                        // Déduction sur la commande
                        $order->amount_due -= $paymentToApply;

                        if ($order->amount_due <= 0.001) {
                            $order->amount_due = 0;
                            $order->status = 5; // Statut passé à "Soldé"
                            $order->paid_at = $entity->payment_date;
                            $order->paid_by = $entity->user_id;
                        }

                        // Sauvegarde immédiate de la commande modifiée
                        if ($ordersTable->save($order)) {

                            if($orderDue > $order->net_amount){
                                $agency->debt -= $paymentToApply;
                            }else{
                                $agency->total_receivables -= $paymentToApply;
                            }

                            // Consommation du solde
                            $amountRemaining -= $paymentToApply;
                        }
                    }
                }

                // --- ÉTAPE C : APPLICATION DE LA DÉDUCTION UNIQUE SUR LES COMPTEURS GLOBAUX ---
                // Le montant net déduit est égal à la dette épongée (Montant total initial moins le trop-perçu s'il y en a un)
                $netDeduction = $totalAmountApplied - $amountRemaining;

                if ($netDeduction > 0) {
                    $acRelation->amount_due = max(0.0, $acRelation->amount_due - $netDeduction);
                    $customer->amount_due = max(0.0, $customer->amount_due - $netDeduction);

                    if ($isCredit) {
                        $acRelation->credit_balance = max(0.0, $acRelation->credit_balance - $netDeduction);
                        $customer->credit_balance = max(0.0, $customer->credit_balance - $netDeduction);
                    }
                }

                // --- ÉTAPE D : CRÉATION AUTOMATIQUE D'AVOIR EN CAS DE TROP-PERÇU ---
                // S'il reste de l'argent après avoir couvert la dette historique ET toutes les commandes
                if ($amountRemaining > 0) {
                    $creditsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Credits');
                    // a. Récupérer le dernier avoir (Credit) du client dans CETTE agence pour calculer les soldes glissants
                    $lastCredit = $creditsTable->find()
                        ->where([
                            'customer_id' => $entity->customer_id,
                            'agency_id' => $entity->agency_id,
                            'company_id' => $entity->company_id
                        ])
                        ->orderBy(['created' => 'DESC', 'id' => 'DESC'])
                        ->first();

                    $balanceBefore = $lastCredit ? (float)$lastCredit->balance_after : 0.00;
                    $balanceAfter = $balanceBefore + $amountRemaining;

                    // b. Créer la ligne d'historique immuable dans la table 'credits' (Grand Livre Comptable)
                    $credit = $creditsTable->newEntity([
                        'uuid' => Text::uuid(),
                        'company_id' => $entity->company_id,
                        'agency_id' => $entity->agency_id,
                        'customer_id' => $entity->customer_id,
                        'user_id' => $entity->user_id,
                        'till_id' => $entity->till_id,
                        'type' => 2, // Code conventionnel : 5 = Conversion Ristourne
                        'amount' => $amountRemaining,
                        'balance_before' => $balanceBefore,
                        'balance_after' => $balanceAfter,
                        'note' => "Sur plus de paiement lors de la regularisation de la dette client transféré en avoir.",
                        'created_by' => $entity->user_id
                    ]);
                    
                    if ($creditsTable->save($credit)) {
                        // Injection du trop-perçu dans les compteurs de solde d'avoirs
                        $acRelation->credit_balance += $amountRemaining;
                        $customer->credit_balance += $amountRemaining;
                        $agency->total_payables += $amountRemaining;
                    }
                }

                // Sauvegarde finale et consolidée des fiches clients
                $acTable->save($acRelation);
                $customersTable->save($customer);
                $agencyTable->save($agency);

            } elseif ($entity->order_id) {
                // --- SCÉNARIO 1 : REGULARISATION VIA COMMANDE PRECISE ---
                $order = $ordersTable->get($entity->order_id);
                if ($order) {
                    $order->amount_due = max(0.0, $order->amount_due - $amountRemaining);
                    if ($order->amount_due <= 0.001) {
                        $order->amount_due = 0;
                        $order->status = 5;
                        $order->paid_at = $entity->payment_date;
                        $order->paid_by = $entity->user_id;
                    }
                    $ordersTable->save($order);

                    $agency->total_receivables -= $amountRemaining;

                    if ($order->net_amount == 0) {
                        $agency->debt -= $amountRemaining;
                    }
                }
                
                if ($acRelation) {
                    $acRelation->amount_due = max(0.0, $acRelation->amount_due - $amountRemaining);
                    $acTable->save($acRelation);
                }
                if ($customer) {
                    $customer->amount_due = max(0.0, $customer->amount_due - $amountRemaining);
                    $customersTable->save($customer);
                }

                $agencyTable->save($agency);
            }

            // 5. GESTION DE L'AVOIR CONSERVÉ (Optionnel depuis le formulaire d'origine)
            if ($entity->isNew() && $creditToCreate > 0) {
                $creditsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Credits');
                // a. Récupérer le dernier avoir (Credit) du client dans CETTE agence pour calculer les soldes glissants
                $lastCredit = $creditsTable->find()
                        ->where([
                            'customer_id' => $entity->customer_id,
                            'agency_id' => $entity->agency_id,
                            'company_id' => $entity->company_id
                        ])
                        ->orderBy(['created' => 'DESC', 'id' => 'DESC'])
                        ->first();

                $balanceBefore = $lastCredit ? (float)$lastCredit->balance_after : 0.00;
                $balanceAfter = $balanceBefore + $creditToCreate;

                    // b. Créer la ligne d'historique immuable dans la table 'credits' (Grand Livre Comptable)
                $credit = $creditsTable->newEntity([
                        'uuid' => Text::uuid(),
                        'company_id' => $entity->company_id,
                        'agency_id' => $entity->agency_id,
                        'customer_id' => $entity->customer_id,
                        'user_id' => $entity->user_id,
                        'till_id' => $entity->till_id,
                        'type' => 2, // Code conventionnel : 5 = Conversion Ristourne
                        'amount' => $creditToCreate,
                        'balance_before' => $balanceBefore,
                        'balance_after' => $balanceAfter,
                        'note' => "Sur plus de paiement lors de la regularisation de la dette client transféré en avoir.",
                        'created_by' => $entity->user_id
                    ]);
                if ($creditsTable->save($credit)) {
                    if ($acRelation) {
                        $acRelation->credit_balance += $creditToCreate;
                        $acTable->save($acRelation);
                    }
                    if ($customer) {
                        $customer->credit_balance += $creditToCreate;
                        $customersTable->save($customer);
                    }
                    if ($agency) {
                        $agency->total_payables += $creditToCreate;
                        $agencyTable->save($agency);
                    }
                }
            }
        }
    }

    /**
     * Centralisation de la logique d'annulation financière d'un paiement
     */
    protected function _triggerPaymentCancellation(EntityInterface $entity): void
    {
        $amount = (float)$entity->amount;

        // 1. Rectifier la session de caisse
        $sessionsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Sessions');
        $session = $sessionsTable->find()->where(['id' => $entity->session_id])->first();
        if ($session) {
            $session->expected_balance -= $amount;
            $sessionsTable->save($session);
        }

        // 2. Traitement de la commande si elle existe
        if (!empty($entity->order_id)) {
            $order = $this->Orders->find()->where(['id' => $entity->order_id])->first();
            if ($order) {
                $order->amount_due += $amount;
                if ($order->status == 5) {
                    $order->status = 4; 
                }
                $this->Orders->save($order);
            }
        }

        // 3. Suppression / Annulation de l'avoir associé dans la table "credits"
        if ((float)$entity->amount_retained > 0) {
            $creditsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Credits');
            // Si votre table utilise le soft delete, faites un update, sinon un deleteAll
            $creditsTable->deleteAll(['payment_id' => $entity->id]);
        }

        // 4. Ré-incrémenter les dettes et soustraire l'avoir des compteurs clients
        if (!empty($entity->customer_id) && !empty($entity->agency_id)) {
            $acTable = \Cake\ORM\TableRegistry::getTableLocator()->get('AgenciesCustomers');
            $acRelation = $acTable->find()->where(['customer_id' => $entity->customer_id, 'agency_id' => $entity->agency_id])->first();
            if ($acRelation) {
                $acRelation->amount_due += $amount;
                if ((float)$entity->amount_retained > 0) {
                    $acRelation->credit_balance = max(0, $acRelation->credit_balance - (float)$entity->amount_retained);
                }
                $acTable->save($acRelation);
            }
        }

        if (!empty($entity->customer_id)) {
            $customersTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Customers');
            $customer = $customersTable->find()->where(['id' => $entity->customer_id])->first();
            if ($customer) {
                $customer->amount_due += $amount;
                if ((float)$entity->amount_retained > 0) {
                    $customer->credit_balance = max(0, $customer->credit_balance - (float)$entity->amount_retained);
                }
                $customersTable->save($customer);
            }
        }
    }

    public function findByRole(SelectQuery $query, array $options): SelectQuery
    {
        $user = $options['user'] ?? null;
        if (!$user) {
            return $query;
        }

        $query->where(['Payments.company_id' => $user['company_id']]);

        if (empty($user['agency_id']) && empty($user['current_agency_id'])) {
            return $query;
        }

        $agencyId = $user['current_agency_id'] ?? $user['agency_id'];

        if (isset($user['role']) && $user['role'] === 'cashier') {
            return $query->where([
                'Payments.agency_id' => $agencyId,
                'Payments.created_by' => $user['id']
            ]);
        }

        return $query->where(['Payments.agency_id' => $agencyId]);
    }
}