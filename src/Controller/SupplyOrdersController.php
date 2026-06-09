<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\ORM\TableRegistry;
use Cake\Datasource\ConnectionManager;
use Exception;
use Cake\I18n\DateTime;

/**
 * SupplyOrders Controller
 *
 * @property \App\Model\Table\SupplyOrdersTable $SupplyOrders
 */
class SupplyOrdersController extends AppController
{
    /**
     * Ajouter un Bon de Commande Fournisseur
     */
    public function add()
    {
        $supplyOrder = $this->SupplyOrders->newEmptyEntity();
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity ? $identity->get('company_id') : null;
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $userId = $identity ? $identity->get('id') : null;

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // 1. Fusion des doublons d'ingrédients et calcul automatique des totaux financiers
            $totalAmount = 0.00;
            
            if (!empty($data['supply_order_items'])) {
                $mergedItems = [];

                foreach ($data['supply_order_items'] as $item) {
                    $ingredientId = $item['ingredient_id'] ?? null;
                    
                    if (empty($ingredientId)) {
                        continue; // Sécurité si une ligne est vide
                    }

                    $qty = (float)($item['quantity_ordered'] ?? 0);
                    $price = (float)($item['unit_price'] ?? 0);

                    if (isset($mergedItems[$ingredientId])) {
                        // Si l'ingrédient existe déjà, on cumule la quantité
                        $mergedItems[$ingredientId]['quantity_ordered'] += $qty;
                        // Optionnel : On peut mettre à jour le prix si le dernier saisi est différent
                        $mergedItems[$ingredientId]['unit_price'] = $price; 
                    } else {
                        // Initialisation de la ligne unique pour cet ingrédient
                        $mergedItems[$ingredientId] = [
                            'ingredient_id' => $ingredientId,
                            'quantity_ordered' => $qty,
                            'unit_price' => $price
                        ];
                    }
                }

                // Recalcul des sous-totaux et du montant total global sur les lignes fusionnées
                foreach ($mergedItems as $ingredientId => $item) {
                    $subtotal = $item['quantity_ordered'] * $item['unit_price'];
                    $mergedItems[$ingredientId]['subtotal'] = $subtotal;
                    $totalAmount += $subtotal;
                }

                // On remplace les items d'origine par le tableau réindexé et fusionné
                $data['supply_order_items'] = array_values($mergedItems);
            }

            $discount = (float)($data['discount_value'] ?? 0.00);
            $netAmount = $totalAmount - $discount;
            $paid = (float)($data['amount_paid'] ?? 0.00);
            $due = $netAmount - $paid;

            // 2. Préparation et hydratation de l'entité
            $supplyOrder = $this->SupplyOrders->patchEntity($supplyOrder, $data, [
                'associated' => ['SupplyOrderItems']
            ]);

            $supplyOrder->company_id = $companyId;
            $supplyOrder->total_amount = $totalAmount;
            $supplyOrder->net_amount = $netAmount;
            $supplyOrder->amount_due = $due;
            $supplyOrder->created_by = $userId;
            $supplyOrder->delivery_status = 'pending';

            // Détermination du statut de paiement initial
            if ($paid <= 0) {
                $supplyOrder->payment_status = 'unpaid';
            } elseif ($paid >= $netAmount) {
                $supplyOrder->payment_status = 'paid';
            } else {
                $supplyOrder->payment_status = 'partial';
            }

            if ($this->SupplyOrders->save($supplyOrder)) {
                $this->Flash->success(__('Le bon de commande fournisseur a été créé avec succès (les articles en doublon ont été fusionnés).'));
                return $this->redirect(['action' => 'activeOrders']);
            }
            $this->Flash->error(__('Impossible de générer le bon de commande. Veuillez vérifier les données.'));
        }

        // 3. Génération automatique du numéro de commande unique (Format : BC-ANNEEMOIS-RANDOM)
        $uniqueRef = 'BC-' . date('Ym') . '-' . strtoupper(substr(uniqid(), -4));

        // 4. Chargement des données pour alimenter les listes déroulantes
        $suppliersTable = TableRegistry::getTableLocator()->get('Suppliers');
        $ingredientsTable = TableRegistry::getTableLocator()->get('Ingredients');
        $agenciesTable = TableRegistry::getTableLocator()->get('Agencies');

        $suppliers = $suppliersTable->find()
            ->where(['company_id' => $companyId, 'status' => 'active', 'deleted_at IS' => null])
            ->find('list', keyField: 'id', valueField: 'name')->toArray();

        $ingredients = $ingredientsTable->find()
            ->where(['company_id' => $companyId])
            ->find('list', keyField: 'id', valueField: 'name')->toArray();

        // Si l'utilisateur est un manager local, sa commande est bloquée sur son agence
        $agenciesQuery = $agenciesTable->find()->where(['company_id' => $companyId]);
        if (!empty($userAgencyId)) {
            $agenciesQuery->where(['id' => $userAgencyId]);
        }
        $agencies = $agenciesQuery->find('list', keyField: 'id', valueField: 'name')->toArray();

        $this->set(compact('supplyOrder', 'uniqueRef', 'suppliers', 'ingredients', 'agencies', 'userAgencyId'));
    }

    /**
     * Tableau de bord logistique de l'agence : Réceptions et vagues de livraison
     */
    public function activeOrders()
    {
        $identity = $this->request->getAttribute('identity');
        $userRole = $identity ? $identity->get('role') : 'manager';
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        // Conditions de base (Sécurité Entreprise + Uniquement l'actif logistique)
        $conditions = [
            'SupplyOrders.company_id' => $companyId,
            'SupplyOrders.delivery_status IN' => ['pending', 'partial'],
            'SupplyOrders.deleted_at IS' => null
        ];

        // RÈGLE : Si l'utilisateur est lié à une agence (non nul), on filtre STRICTEMENT sur son agence.
        // Sinon (Ex: Admin/Owner sans agence fixe), il voit tout.
        if (!empty($userAgencyId)) {
            $conditions['SupplyOrders.agency_id'] = $userAgencyId;
        }

        // Chargement des commandes avec les détails quantitatifs (SANS les colonnes financières)
        $activeOrders = $this->SupplyOrders->find()
            ->contain([
                'Suppliers', 
                'Agencies', 
                'SupplyOrderItems' => [
                    'fields' => ['id', 'supply_order_id', 'ingredient_id', 'quantity_ordered'],
                    'Ingredients' => ['fields' => ['id', 'name', 'unit']] // Récupère le nom et l'unité (Kg, Sac, etc.)
                ]
            ])
            ->where($conditions)
            ->orderBy(['SupplyOrders.created' => 'ASC']) // Priorité aux plus anciennes commandes en attente
            ->all();

        $this->set(compact('activeOrders', 'userAgencyId'));
    }

    /**
     * Formulaire et traitement d'une vague de livraison (BL Fournisseur)
     */
    public function processDelivery($uuid = null)
    {
        $identity = $this->request->getAttribute('identity');
        $userRole = $identity ? $identity->get('role') : 'manager';
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;
        $userId = $identity ? $identity->get('id') : null;

        // 1. Charger la commande d'origine avec ses articles (Filtres de sécurité inclus)
        $conditions = [
            'SupplyOrders.uuid' => $uuid,
            'SupplyOrders.company_id' => $companyId,
            'SupplyOrders.delivery_status IN' => ['pending', 'partial'],
            'SupplyOrders.deleted_at IS' => null
        ];  
        if (!empty($userAgencyId)) {
            $conditions['SupplyOrders.agency_id'] = $userAgencyId;
        }

        $supplyOrder = $this->SupplyOrders->find()
            ->contain(['Suppliers', 'Agencies', 'SupplyOrderItems' => ['Ingredients']])
            ->where($conditions)
            ->firstOrFail();

        // 2. Récupérer l'historique des vagues passées pour calculer les restes à recevoir
        $deliveriesTable = TableRegistry::getTableLocator()->get('SupplyDeliveries');
        $deliveryItemsTable = TableRegistry::getTableLocator()->get('SupplyDeliveryItems');
        $stocksTable = TableRegistry::getTableLocator()->get('AgenciesIngredients');

        $pastDeliveriesIds = $deliveriesTable->find()
            ->select(['id'])
            ->where(['supply_order_id' => $supplyOrder->id])
            ->all()
            ->extract('id')
            ->toArray();

        // Créer un tableau associatif des quantités déjà reçues par ingrédient
        $alreadyReceived = [];
        if (!empty($pastDeliveriesIds)) {
            $pastItems = $deliveryItemsTable->find()
                ->where(['supply_delivery_id IN' => $pastDeliveriesIds])
                ->all();
            
            foreach ($pastItems as $pi) {
                if (!isset($alreadyReceived[$pi->ingredient_id])) {
                    $alreadyReceived[$pi->ingredient_id] = 0;
                }
                $alreadyReceived[$pi->ingredient_id] += (float)$pi->quantity_received;
            }
        }

        // --- TRAITEMENT DU FORMULAIRE (POST) ---
        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            $connection = ConnectionManager::get('default');

            try {
                $connection->transactional(function () use ($supplyOrder, $data, $userId, $companyId, $deliveriesTable, $deliveryItemsTable, $stocksTable, $alreadyReceived) {
                    
                    // A. Création de l'entête de la réception (Bon de Livraison)
                    $delivery = $deliveriesTable->newEmptyEntity();
                    $delivery->supply_order_id = $supplyOrder->id;
                    $delivery->delivery_note_number = $data['delivery_note_number'];
                    $delivery->received_by = $userId;
                    $delivery->notes = $data['notes'] ?? null;

                    if (!$deliveriesTable->save($delivery, ['atomic' => false])) {
                        throw new Exception(__('Impossible d\'enregistrer l\'en-tête du bon de livraison.'));
                    }

                    $totalOrdered = 0;
                    $totalCumulatedReceived = 0;

                    // B. Enregistrement des lignes et ajustement des stocks
                    foreach ($supplyOrder->supply_order_items as $item) {
                        $totalOrdered += (float)$item->quantity_ordered;
                        
                        // Quantité livrée pour cette vague spécifique
                        $qtyInThisVague = (float)($data['quantites_recues'][$item->ingredient_id] ?? 0);
                        
                        // Cumul historique + cette vague
                        $prevReceived = $alreadyReceived[$item->ingredient_id] ?? 0;
                        $totalCumulatedReceived += ($prevReceived + $qtyInThisVague);

                        if ($qtyInThisVague <= 0) {
                            continue; // Rien reçu pour cet ingrédient dans cette vague
                        }

                        // Sécurité : Empêcher de recevoir plus que le reliquat restant
                        $reliquat = (float)$item->quantity_ordered - $prevReceived;
                        if ($qtyInThisVague > $reliquat) {
                            throw new Exception(__('La quantité saisie pour "{0}" excède le reliquat restant attendu ({1}).', $item->ingredient->name, $reliquat));
                        }

                        // Sauvegarde de la ligne du BL
                        $dItem = $deliveryItemsTable->newEmptyEntity();
                        $dItem->supply_delivery_id = $delivery->id;
                        $dItem->ingredient_id = $item->ingredient_id;
                        $dItem->quantity_received = $qtyInThisVague;

                        if (!$deliveryItemsTable->save($dItem, ['atomic' => false])) {
                            throw new Exception(__('Erreur lors de l\'enregistrement de la ligne pour l\'ingrédient ID: ' . $item->ingredient_id));
                        }

                        // Incrémentation du stock physique de l'agence
                        $stock = $stocksTable->find()
                            ->where([
                                'agency_id' => $supplyOrder->agency_id,
                                'ingredient_id' => $item->ingredient_id,
                                // 'company_id' => $companyId
                            ])
                            ->first();

                        if ($stock) {
                            $stock->quantity += $qtyInThisVague;
                        } else {
                            $stock = $stocksTable->newEmptyEntity();
                            $stock->agency_id = $supplyOrder->agency_id;
                            $stock->ingredient_id = $item->ingredient_id;
                            $stock->company_id = $companyId;
                            $stock->quantity = $qtyInThisVague;
                            $stock->alert_threshold = 0;
                        }

                        if (!$stocksTable->save($stock, ['atomic' => false])) {
                            throw new Exception(__('Erreur de mise à jour du stock d\'agence.'));
                        }
                    }

                    // C. Calcul intelligent du nouveau statut logistique de la commande d'achat
                    if ($totalCumulatedReceived >= $totalOrdered) {
                        $supplyOrder->delivery_status = 'received'; // Le compte est bon (Clôturé)
                    } else {
                        $supplyOrder->delivery_status = 'partial'; // Il reste encore des vagues à venir
                    }

                    $this->SupplyOrders->save($supplyOrder, ['atomic' => false]);
                });

                $this->Flash->success(__('Vague de livraison enregistrée avec succès. Stocks agence mis à jour.'));
                return $this->redirect(['action' => 'activeOrders']);

            } catch (Exception $e) {
                $this->Flash->error(__('Erreur logistique : ') . $e->getMessage());
            }
        }

        $this->set(compact('supplyOrder', 'alreadyReceived'));
    }

    /**
     * Liste globale des commandes d'approvisionnement (Actives et archives)
     */
    public function index()
    {
        $identity = $this->request->getAttribute('identity');
        $userRole = $identity ? $identity->get('role') : 'manager';
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        // Conditions de base (Sécurité Entreprise)
        $conditions = [
            'SupplyOrders.company_id' => $companyId,
            'SupplyOrders.deleted_at IS' => null
        ];

        // Restriction géographique : Un manager local ne voit que les achats de son agence
        if ($userRole !== 'owner' && !empty($userAgencyId)) {
            $conditions['SupplyOrders.agency_id'] = $userAgencyId;
        }

        // Extraction des commandes avec liaisons logistiques
        $supplyOrders = $this->SupplyOrders->find()
            ->contain(['Suppliers', 'Agencies'])
            ->where($conditions)
            ->orderBy(['SupplyOrders.created' => 'DESC'])
            ->all();

        $this->set(compact('supplyOrders', 'userRole', 'userAgencyId'));
    }

    /**
     * Inspecter les détails complets d'un bon de commande (UUID)
     */
    public function view($uuid = null)
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity ? $identity->get('company_id') : null;
        $userRole = $identity ? $identity->get('role') : 'manager';
        $userAgencyId = $identity ? $identity->get('agency_id') : null;

        $conditions = [
            'SupplyOrders.uuid' => $uuid,
            'SupplyOrders.company_id' => $companyId,
            'SupplyOrders.deleted_at IS' => null
        ];

        // Restriction d'agence pour le personnel local
        if ($userRole !== 'owner' && !empty($userAgencyId)) {
            $conditions['SupplyOrders.agency_id'] = $userAgencyId;
        }

        // Récupération de la commande avec ses lignes d'articles et les entités liées
        $supplyOrder = $this->SupplyOrders->find()
            ->contain([
                'Suppliers', 
                'Agencies', 
                'SupplyOrderItems' => ['Ingredients'] // Récupère le nom de chaque ingrédient commandé
            ])
            ->where($conditions)
            ->firstOrFail();

        $this->set(compact('supplyOrder'));
    }

    /**
     * Supprimer (Soft Delete) un bon de commande via son UUID
     */
    public function delete($uuid = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity ? $identity->get('company_id') : null;

        $supplyOrder = $this->SupplyOrders->find()
            ->where([
                'SupplyOrders.uuid' => $uuid,
                'SupplyOrders.company_id' => $companyId,
                'SupplyOrders.deleted_at IS' => null
            ])
            ->firstOrFail();

        // Application du Soft Delete (Marquage avec l'horodatage actuel)
        $supplyOrder->deleted_at = new DateTime();
        
        if ($this->SupplyOrders->save($supplyOrder)) {
            $this->Flash->success(__('Le bon de commande ' . $supplyOrder->order_number . ' a été retiré du registre avec succès.'));
        } else {
            $this->Flash->error(__('Impossible d\'annuler ce bon de commande.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Modifier un Bon de Commande Existant (UUID)
     */
    public function edit($uuid = null)
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity ? $identity->get('company_id') : null;
        $userId = $identity ? $identity->get('id') : null;

        // 1. Récupération de la commande et de ses lignes d'articles
        $supplyOrder = $this->SupplyOrders->find()
            ->contain(['SupplyOrderItems'])
            ->where([
                'SupplyOrders.uuid' => $uuid,
                'SupplyOrders.company_id' => $companyId,
                'SupplyOrders.deleted_at IS' => null
            ])
            ->firstOrFail();

        // Sécurité : Empêcher la modification si la commande est déjà entièrement réceptionnée
        if ($supplyOrder->delivery_status === 'received') {
            $this->Flash->error(__('Cette commande a déjà été réceptionnée et stockée. Elle ne peut plus être modifiée.'));
            return $this->redirect(['action' => 'activeOrders']);
        }

        if ($this->request->is(['post', 'put', 'patch'])) {
            $data = $this->request->getData();

            // Sécurité : Si l'utilisateur supprime TOUTES les lignes de l'écran
            if (!isset($data['supply_order_items'])) {
                $data['supply_order_items'] = [];
            }

            // 2. Recalcul des sous-totaux des lignes et du montant brut global
            $totalAmount = 0.00;
            foreach ($data['supply_order_items'] as $key => $item) {
                // Si la ligne est marquée pour suppression, on l'ignore dans le calcul des totaux financière
                if (isset($item['_delete']) && $item['_delete'] === '1') {
                    continue;
                }
                
                $subtotal = (float)($item['quantity_ordered'] ?? 0) * (float)($item['unit_price'] ?? 0);
                $data['supply_order_items'][$key]['subtotal'] = $subtotal;
                $totalAmount += $subtotal;
            }

            // 3. Recalcul des balances financières (Remise, Acompte, Reste à payer)
            $discount = (float)($data['discount_value'] ?? 0.00);
            $netAmount = $totalAmount - $discount;
            $paid = (float)($data['amount_paid'] ?? 0.00);
            $due = $netAmount - $paid;

            // 4. Injection des données nettoyées dans l'entité avec la stratégie de remplacement
            $supplyOrder = $this->SupplyOrders->patchEntity($supplyOrder, $data, [
                'associated' => [
                    'SupplyOrderItems' => ['saveStrategy' => 'replace']
                ]
            ]);

            $supplyOrder->total_amount = $totalAmount;
            $supplyOrder->net_amount = $netAmount;
            $supplyOrder->amount_due = $due;
            $supplyOrder->modified_by = $userId;

            // Ajustement dynamique du statut de paiement
            if ($paid <= 0) {
                $supplyOrder->payment_status = 'unpaid';
            } elseif ($paid >= $netAmount) {
                $supplyOrder->payment_status = 'paid';
            } else {
                $supplyOrder->payment_status = 'partial';
            }

            if ($this->SupplyOrders->save($supplyOrder)) {
                $this->Flash->success(__('Le bon de commande a été mis à jour avec succès.'));
                return $this->redirect(['action' => 'activeOrders']);
            }
            $this->Flash->error(__('Impossible de mettre à jour le bon de commande. Veuillez vérifier les erreurs.'));
        }

        // 5. Chargement des tables liées pour les listes déroulantes
        $suppliersTable = TableRegistry::getTableLocator()->get('Suppliers');
        $ingredientsTable = TableRegistry::getTableLocator()->get('Ingredients');
        $agenciesTable = TableRegistry::getTableLocator()->get('Agencies');

        $suppliers = $suppliersTable->find()->where(['company_id' => $companyId, 'status' => 'active', 'deleted_at IS' => null])->find('list', keyField: 'id', valueField: 'name')->toArray();
        $ingredients = $ingredientsTable->find()->where(['company_id' => $companyId])->find('list', keyField: 'id', valueField: 'name')->toArray();
        $agencies = $agenciesTable->find()->where(['company_id' => $companyId])->find('list', keyField: 'id', valueField: 'name')->toArray();

        $this->set(compact('supplyOrder', 'suppliers', 'ingredients', 'agencies'));
    }
}
