<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * IngredientTransfers Controller
 *
 * @property \App\Model\Table\IngredientTransfersTable $IngredientTransfers
 */
class IngredientTransfersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        // Chargement des modèles nécessaires
        $this->Agencies = $this->fetchTable('Agencies');
        $this->Ingredients = $this->fetchTable('Ingredients');
        $this->AgenciesIngredients = $this->fetchTable('AgenciesIngredients');
        $this->IngredientTransfers = $this->fetchTable('IngredientTransfers');
        $this->IngredientTransferLogs = $this->fetchTable('IngredientTransferLogs');
        $this->IngredientInventories = $this->fetchTable('IngredientInventories');
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->IngredientTransfers->find()
            ->contain(['Companies', 'SourceAgencies', 'DestinationAgencies', 'Ingredients']);
        $ingredientTransfers = $this->paginate($query);

        $this->set(compact('ingredientTransfers'));
    }

    /**
     * View method
     *
     * @param string|null $id Ingredient Transfer id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $ingredientTransfer = $this->IngredientTransfers->get($id, contain: ['Companies', 'SourceAgencies', 'DestinationAgencies', 'Ingredients', 'IngredientTransferLogs']);
        $this->set(compact('ingredientTransfer'));
    }

    /**
     * Créer une demande de transfert multi-ingrédients (Réservé aux Managers)
     */
    public function add()
    {
        $identity = $this->request->getAttribute('identity');
        $userRole = $identity ? $identity->get('role') : null;
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        // SÉCURITÉ : Seuls les utilisateurs avec le rôle 'manager' peuvent initier une demande
        if ($userRole !== 'manager') {
            $this->Flash->error(__('Accès refusé. Seuls les managers peuvent créer une demande de transfert.'));
            return $this->redirect(['controller' => 'IngredientDashboards', 'action' => 'dashboard']);
        }

        // Vérification qu'une agence est bien rattachée au manager
        if (!$userAgencyId) {
            $this->Flash->error(__('Votre compte n\'est associé à aucune agence. Demande impossible.'));
            return $this->redirect(['controller' => 'IngredientDashboards', 'action' => 'dashboard']);
        }

        $ingredientTransfer = $this->IngredientTransfers->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            // VERROUILLAGE SÉCURISÉ DES DONNÉES PAR DÉFAUT
            $data['destination_agency_id'] = $userAgencyId; // L'agence demandeuse est celle du manager connecté
            $data['source_agency_id'] = null; // L'agence demandeuse est celle du manager connecté
            $data['company_id'] = $companyId;
            $data['status'] = 'pending'; // Statut initial du workflow
            $data['created_by'] = $identity ? $identity->get('id') : null;

            // Association avec la table des items (multi-produits)
            $ingredientTransfer = $this->IngredientTransfers->patchEntity($ingredientTransfer, $data, [
                'associated' => ['IngredientTransferItems']
            ]);

            // Sécurité : Empêcher de demander du stock à sa propre agence
            if ($ingredientTransfer->source_agency_id === $ingredientTransfer->destination_agency_id) {
                $this->Flash->error(__('Vous ne pouvez pas demander un transfert d’ingrédients à votre propre agence.'));
            } else {
                if ($this->IngredientTransfers->save($ingredientTransfer)) {
                    $this->Flash->success(__('Votre demande de transfert multi-produits a été publiée avec succès.'));
                    return $this->redirect(['controller' => 'IngredientTransfers', 'action' => 'myPendingRequests']);
                }
                $this->Flash->error(__('Impossible d\'enregistrer la demande. Veuillez vérifier vos saisies.'));
            }
        } else {
            // Optionnel : Pré-créer une première ligne vide pour l'affichage initial du formulaire
            $ingredientTransfer->ingredient_transfer_items = [$this->IngredientTransfers->IngredientTransferItems->newEmptyEntity()];
        }

        // Récupération des agences sources potentielles (toutes les agences de l'entreprise sauf la sienne)
        $sourceAgencies = $this->Agencies->find('list', keyField: 'id', valueField: 'name')
            ->where([
                'id !=' => $userAgencyId,
                'company_id' => $companyId
            ])
            ->orderBy(['name' => 'ASC'])
            ->all();

        // Récupération des ingrédients pour le sélecteur
        $ingredients = $this->Ingredients->find('list', keyField: 'id', valueField: 'name')
            ->orderBy(['name' => 'ASC'])
            ->all();

        $this->set(compact('ingredientTransfer', 'sourceAgencies', 'ingredients'));
    }

    /**
     * Liste des demandes de transfert en attente (Filtrée par rôle)
     */
    public function myPendingRequests()
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity ? $identity->get('company_id') : null;
        $userRole = $identity ? $identity->get('role') : 'manager';
        $userAgencyId = $identity ? $identity->get('agency_id') : null;

        $conditions = [
            'IngredientTransfers.company_id' => $companyId,
            'IngredientTransfers.status' => 'pending',
            'IngredientTransfers.destination_agency_id' => $userAgencyId
        ];

        $pendingTransfers = $this->IngredientTransfers->find()
            ->contain([
                'SourceAgencies', // Grâce au LEFT JOIN configuré, le NULL ne bloquera plus !
                'DestinationAgencies',
                'IngredientTransferItems' => ['Ingredients']
            ])
            ->where($conditions)
            ->orderBy(['IngredientTransfers.created' => 'DESC'])
            ->all();

        $this->set(compact('pendingTransfers', 'userRole', 'userAgencyId'));
    }


    /**
     * Liste des demandes de transfert en attente (Filtrée par rôle)
     */
    public function pendingRequests()
    {
        $identity = $this->request->getAttribute('identity');
        $userRole = $identity ? $identity->get('role') : 'manager';
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        // CONDITIONS STRICTES : Statut en attente ET aucun expéditeur assigné
        $conditions = [
            'IngredientTransfers.company_id' => $companyId,
            'IngredientTransfers.status' => 'pending',
            'IngredientTransfers.source_agency_id IS' => null // Toutes les demandes ouvertes
        ];

        // SÉCURITÉ OPTIONNELLE : Un manager ne peut pas pourvoir sa propre demande
        if ($userRole !== 'owner' && !empty($userAgencyId)) {
            $conditions['IngredientTransfers.destination_agency_id !='] = $userAgencyId;
        }

        $pendingTransfers = $this->IngredientTransfers->find()
            ->contain([
                'SourceAgencies', // Chargera null proprement grâce au LEFT JOIN configuré avant
                'DestinationAgencies',
                'IngredientTransferItems' => ['Ingredients']
            ])
            ->where($conditions)
            ->orderBy(['IngredientTransfers.created' => 'DESC'])
            ->all();

        $this->set(compact('pendingTransfers', 'userRole', 'userAgencyId'));
    }

    /**
     * Un manager accepte de répondre à un appel d'offres ouvert (source_agency était NULL)
     */
    public function acceptBroadcast($id = null)
    {
        $this->request->allowMethod(['post']);
        $userAgencyId = $this->request->getAttribute('identity')->get('agency_id');
        
        $transfer = $this->IngredientTransfers->get($id);
        
        $transfer->source_agency_id = $userAgencyId;
        $transfer->status = 'approved'; // Passe directement à approuvé, prêt pour la logistique
        
        if ($this->IngredientTransfers->save($transfer)) {
            $this->Flash->success(__('Vous êtes désormais assigné comme fournisseur de ce transfert. Préparez les marchandises !'));
        } else {
            $this->Flash->error(__('Erreur lors de l\'affectation du transfert.'));
        }
        return $this->redirect($this->referer());
    }

    /**
     * Annuler une demande de transfert
     */
    public function cancelRequest($id = null)
    {
        $this->request->allowMethod(['post']);
        $transfer = $this->IngredientTransfers->get($id);
        
        // Changement de statut ou suppression physique selon ton choix
        $transfer->status = 'cancelled';
        
        if ($this->IngredientTransfers->save($transfer)) {
            $this->Flash->success(__('La demande de transfert a bien été annulée.'));
        } else {
            $this->Flash->error(__('Impossible d\'annuler ce transfert.'));
        }
        return $this->redirect($this->referer());
    }

    /**
     * Liste et évolution des transferts acceptés / en cours
     */
    public function activeTransfers()
    {
        $identity = $this->request->getAttribute('identity');
        $userRole = $identity ? $identity->get('role') : 'manager';
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        // ÉVOLUTION DU STATUT (POST)
        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            $transferId = $data['transfer_id'] ?? null;
            $nextStatus = $data['next_status'] ?? null;

            if ($transferId && $nextStatus) {
                // On récupère le transfert AVEC ses items pour pouvoir boucler sur les stocks si besoin
                $transfer = $this->IngredientTransfers->find()
                    ->contain(['IngredientTransferItems'])
                    ->where(['IngredientTransfers.id' => $transferId])
                    ->firstOrFail();
                
                // Sécurité : On vérifie que le transfert appartient bien à la même entreprise
                if ($transfer->company_id === $companyId) {
                    $transfer->status = $nextStatus;
                    $transfer->modified_by = $identity ? $identity->get('id') : null;

                    // UTILISATION D'UNE TRANSACTION pour blinder les mouvements de stock
                    $connection = \Cake\Datasource\ConnectionManager::get('default');
                    $success = $connection->transactional(function () use ($transfer, $nextStatus, $identity) {
                        
                        // 1. Sauvegarde du changement de statut sur le transfert principal
                        if (!$this->IngredientTransfers->save($transfer)) {
                            return false;
                        }

                        // 2. ÉCRITURE AUTOMATIQUE DU LOG (via ta méthode privée précédente)
                        $this->_logStatusChange($transfer->id, $nextStatus, $identity ? $identity->get('id') : null);

                        // 3. MISE À JOUR DES STOCKS : Uniquement si le statut passe à 'delivered'
                        if ($nextStatus === 'delivered') {
                            // Charger le modèle qui gère le stock réel par agence
                            // Ajuste 'AgencyIngredients' selon le nom de ta table de stock (ex: IngredientStocks)
                            $AgencyIngredientsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('AgenciesIngredients');

                            foreach ($transfer->ingredient_transfer_items as $item) {
                                
                                // A. DÉCRÉMENTATION STOCK SOURCE
                                $sourceStock = $AgencyIngredientsTable->find()
                                    ->where([
                                        'agency_id' => $transfer->source_agency_id,
                                        'ingredient_id' => $item->ingredient_id
                                    ])
                                    ->first();

                                if ($sourceStock) {
                                    $sourceStock->quantity -= $item->quantity;
                                    $AgencyIngredientsTable->save($sourceStock);
                                } else {
                                    // Optionnel : Si le stock source n'existait pas en base, on peut choisir de le créer en négatif ou lever une erreur
                                    $sourceStock = $AgencyIngredientsTable->newEmptyEntity();
                                    $sourceStock->agency_id = $transfer->source_agency_id;
                                    $sourceStock->ingredient_id = $item->ingredient_id;
                                    $sourceStock->quantity = -$item->quantity;
                                    $AgencyIngredientsTable->save($sourceStock);
                                }

                                // B. INCRÉMENTATION STOCK DESTINATION
                                $destStock = $AgencyIngredientsTable->find()
                                    ->where([
                                        'agency_id' => $transfer->destination_agency_id,
                                        'ingredient_id' => $item->ingredient_id
                                    ])
                                    ->first();

                                // S'il existe déjà dans l'agence de destination, on additionne
                                if ($destStock) {
                                    $destStock->quantity += $item->quantity;
                                } else {
                                    // S'il n'existe pas encore dans cette agence, on crée l'enregistrement de stock
                                    $destStock = $AgencyIngredientsTable->newEmptyEntity();
                                    $destStock->agency_id = $transfer->destination_agency_id;
                                    $destStock->ingredient_id = $item->ingredient_id;
                                    $destStock->quantity = $item->quantity;
                                }
                                
                                if (!$AgencyIngredientsTable->save($destStock)) {
                                    return false; // Annule toute la transaction si un enregistrement échoue
                                }
                            }
                        }

                        return true; // Tout s'est bien passé, la transaction est validée (Commit)
                    });

                    if ($success) {
                        $this->Flash->success(__('Le statut du transfert a été mis à jour et les stocks ont été ajustés.'));
                    } else {
                        $this->Flash->error(__('Impossible de faire évoluer le statut ou de mettre à jour les stocks.'));
                    }
                }
                return $this->redirect(['action' => 'activeTransfers']);
            }
        }

        // CONDITIONS D'AFFICHAGE (Inchangées, reste propre pour ta vue active)
        $conditions = [
            'IngredientTransfers.company_id' => $companyId,
            'IngredientTransfers.status IN' => ['approved', 'in_transit']
        ];

        if ($userRole !== 'owner' && !empty($userAgencyId)) {
            $conditions[] = [
                'OR' => [
                    'IngredientTransfers.source_agency_id' => $userAgencyId,
                    'IngredientTransfers.destination_agency_id' => $userAgencyId
                ]
            ];
        }

        $activeTransfers = $this->IngredientTransfers->find()
            ->contain([
                'SourceAgencies',
                'DestinationAgencies',
                'IngredientTransferItems' => ['Ingredients']
            ])
            ->where($conditions)
            ->orderBy(['IngredientTransfers.modified' => 'DESC'])
            ->all();

        $this->set(compact('activeTransfers', 'userAgencyId', 'userRole'));
    }

    /**
     * Enregistre un log historique lors du changement de statut d'un transfert.
     * * @param int $transferId L'ID du transfert concerné
     * @param string $status Le nouveau statut à journaliser
     * @param int|null $userId L'ID de l'utilisateur qui fait l'action
     * @return bool True si le log est enregistré, false sinon
     */
    private function _logStatusChange(int $transferId, string $status, ?int $userId): bool
    {
        if (empty($userId)) {
            return false;
        }

        // Création d'une nouvelle entité vide pour le log
        $log = $this->IngredientTransferLogs->newEmptyEntity();
        
        $log->ingredient_transfer_id = $transferId;
        $log->status = $status;
        $log->created_by = $userId;

        return (bool)$this->IngredientTransferLogs->save($log);
    }

    /**
     * Archive et historique des transferts terminés ou annulés
     */
    public function history()
    {
        $identity = $this->request->getAttribute('identity');
        $userRole = $identity ? $identity->get('role') : 'manager';
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        // Conditions : Uniquement les transferts clos (Livrés ou Annulés) au sein de l'entreprise
        $conditions = [
            'IngredientTransfers.company_id' => $companyId,
            'IngredientTransfers.status IN' => ['delivered', 'cancelled']
        ];

        // Restriction d'agence pour le Manager local
        if ($userRole !== 'owner' && !empty($userAgencyId)) {
            $conditions[] = [
                'OR' => [
                    'IngredientTransfers.source_agency_id' => $userAgencyId,
                    'IngredientTransfers.destination_agency_id' => $userAgencyId
                ]
            ];
        }

        $transfers = $this->IngredientTransfers->find()
            ->contain([
                'SourceAgencies',
                'DestinationAgencies',
                'IngredientTransferItems' => ['Ingredients'],
                // On charge les logs associés triés par ordre chronologique
                'IngredientTransferLogs' => function ($q) {
                    return $q->orderBy(['IngredientTransferLogs.created' => 'ASC']);
                }
            ])
            ->where($conditions)
            ->orderBy(['IngredientTransfers.modified' => 'DESC']) // Le plus récemment fermé en premier
            ->all();

        $this->set(compact('transfers', 'userAgencyId'));
    }

    /**
     * Génère le bordereau de livraison en PDF
     * @param int|null $id ID du transfert
     */
    public function downloadPdf($id = null)
    {
        // Sécurité : On force l'extension PDF ou la configuration CakePDF
        $this->viewBuilder()->setClassName('CakePdf.Pdf');
        
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity ? $identity->get('company_id') : null;

        // Récupération complète du transfert clôturé
        $transfer = $this->IngredientTransfers->find()
            ->contain([
                'SourceAgencies',
                'DestinationAgencies',
                'IngredientTransferItems' => ['Ingredients']
            ])
            ->where([
                'IngredientTransfers.id' => $id,
                'IngredientTransfers.company_id' => $companyId,
                'IngredientTransfers.status' => 'delivered' // Uniquement si livré
            ])
            ->firstOrFail();

        // Options CakePDF dynamiques
        $this->viewBuilder()->setOption('pdfConfig', [
            'orientation' => 'portrait',
            'pageSize' => 'A4',
            'filename' => 'Bordereau_Livraison_#' . substr((string)$transfer->id.$transfer->company_id, 0, 8) . '.pdf',
            'download' => true // Force le téléchargement immédiat chez l'utilisateur
        ]);

        $this->set(compact('transfer'));
    }

    /**
     * Rapport et filtrage avancé des transferts d'ingrédients
     */
    public function report()
    {
        $identity = $this->request->getAttribute('identity');
        $userRole = $identity ? $identity->get('role') : 'manager';
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        // 1. Initialisation des conditions de base (Sécurité Entreprise)
        $conditions = [
            'IngredientTransfers.company_id' => $companyId
        ];

        // Restreindre les managers à leur propre agence (Source OU Destination)
        if ($userRole !== 'owner' && !empty($userAgencyId)) {
            $conditions[] = [
                'OR' => [
                    'IngredientTransfers.source_agency_id' => $userAgencyId,
                    'IngredientTransfers.destination_agency_id' => $userAgencyId
                ]
            ];
        }

        // 2. Récupération et application dynamique des filtres (Query String GET)
        $filterSource = $this->request->getQuery('source_agency_id');
        $filterDest = $this->request->getQuery('destination_agency_id');
        $filterStatus = $this->request->getQuery('status');
        $filterIngredient = $this->request->getQuery('ingredient_id');

        if (!empty($filterSource)) {
            $conditions['IngredientTransfers.source_agency_id'] = $filterSource;
        }
        if (!empty($filterDest)) {
            $conditions['IngredientTransfers.destination_agency_id'] = $filterDest;
        }
        if (!empty($filterStatus)) {
            $conditions['IngredientTransfers.status'] = $filterStatus;
        }
        
        // Filtrage par produit (nécessite une condition sur la table jointe esclave)
        if (!empty($filterIngredient)) {
            $conditions['IngredientTransferItems.ingredient_id'] = $filterIngredient;
        }

        // 3. Exécution de la requête avec les jointures requises
        $transfers = $this->IngredientTransfers->find()
            ->contain([
                'SourceAgencies',
                'DestinationAgencies',
                'IngredientTransferItems' => ['Ingredients']
            ])
            // Si on filtre par ingrédient, on force une jointure interne sur les items
            ->leftJoinWith('IngredientTransferItems') 
            ->where($conditions)
            ->distinct(['IngredientTransfers.id']) // Évite les doublons si plusieurs sous-produits matchent
            ->orderBy(['IngredientTransfers.created' => 'DESC'])
            ->all();

        // 4. Chargement des données pour les listes déroulantes (Selects) des filtres
        $agenciesTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Agencies');
        $ingredientsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Ingredients');

        // Si c'est un owner, il peut filtrer toutes les agences, sinon uniquement la sienne
        $agencyQuery = $agenciesTable->find()->where(['company_id' => $companyId]);
        if ($userRole !== 'owner' && !empty($userAgencyId)) {
            $agencyQuery->where(['id' => $userAgencyId]);
        }
        $agencies = $agencyQuery->find('list', keyField: 'id', valueField: 'name')->toArray();
        
        $ingredients = $ingredientsTable->find()
            ->where(['company_id' => $companyId])
            ->find('list', keyField: 'id', valueField: 'name')
            ->toArray();

        // Liste des statuts traduits pour le filtre
        $statuses = [
            'pending' => '⏳ En attente (Pending)',
            'approved' => '🛠️ En préparation (Approved)',
            'in_transit' => '🚚 En transit (In Transit)',
            'delivered' => '✅ Livré (Delivered)',
            'cancelled' => '❌ Annulé (Cancelled)'
        ];

        $this->set(compact('transfers', 'agencies', 'ingredients', 'statuses', 'userRole'));
    }

    /**
     * Génère le rapport de transfert filtré au format PDF
     */
    public function reportPdf()
    {
        $this->viewBuilder()->setClassName('CakePdf.Pdf');

        $identity = $this->request->getAttribute('identity');
        $userRole = $identity ? $identity->get('role') : 'manager';
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        // Conditions de base (Sécurité Entreprise)
        $conditions = [
            'IngredientTransfers.company_id' => $companyId
        ];

        if ($userRole !== 'owner' && !empty($userAgencyId)) {
            $conditions[] = [
                'OR' => [
                    'IngredientTransfers.source_agency_id' => $userAgencyId,
                    'IngredientTransfers.destination_agency_id' => $userAgencyId
                ]
            ];
        }

        // Récupération des filtres GET passés depuis l'interface
        $filterSource = $this->request->getQuery('source_agency_id');
        $filterDest = $this->request->getQuery('destination_agency_id');
        $filterStatus = $this->request->getQuery('status');
        $filterIngredient = $this->request->getQuery('ingredient_id');

        if (!empty($filterSource)) $conditions['IngredientTransfers.source_agency_id'] = $filterSource;
        if (!empty($filterDest)) $conditions['IngredientTransfers.destination_agency_id'] = $filterDest;
        if (!empty($filterStatus)) $conditions['IngredientTransfers.status'] = $filterStatus;
        if (!empty($filterIngredient)) $conditions['IngredientTransferItems.ingredient_id'] = $filterIngredient;

        // Requête ORM
        $transfers = $this->IngredientTransfers->find()
            ->contain([
                'SourceAgencies',
                'DestinationAgencies',
                'IngredientTransferItems' => ['Ingredients']
            ])
            ->leftJoinWith('IngredientTransferItems')
            ->where($conditions)
            ->distinct(['IngredientTransfers.id'])
            ->orderBy(['IngredientTransfers.created' => 'DESC'])
            ->all();

        // Configuration du moteur CakePDF
        $this->viewBuilder()->setOption('pdfConfig', [
            'orientation' => 'landscape', // Format Paysage idéal pour les rapports en tableau
            'pageSize' => 'A4',
            'filename' => 'Rapport_Transferts_' . date('Y-md') . '.pdf',
            'download' => true
        ]);

        $this->set(compact('transfers'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Ingredient Transfer id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $ingredientTransfer = $this->IngredientTransfers->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $ingredientTransfer = $this->IngredientTransfers->patchEntity($ingredientTransfer, $this->request->getData());
            if ($this->IngredientTransfers->save($ingredientTransfer)) {
                $this->Flash->success(__('The ingredient transfer has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The ingredient transfer could not be saved. Please, try again.'));
        }
        $companies = $this->IngredientTransfers->Companies->find('list', limit: 200)->all();
        $sourceAgencies = $this->IngredientTransfers->SourceAgencies->find('list', limit: 200)->all();
        $destinationAgencies = $this->IngredientTransfers->DestinationAgencies->find('list', limit: 200)->all();
        $ingredients = $this->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('ingredientTransfer', 'companies', 'sourceAgencies', 'destinationAgencies', 'ingredients'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Ingredient Transfer id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $ingredientTransfer = $this->IngredientTransfers->get($id);
        if ($this->IngredientTransfers->delete($ingredientTransfer)) {
            $this->Flash->success(__('The ingredient transfer has been deleted.'));
        } else {
            $this->Flash->error(__('The ingredient transfer could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
