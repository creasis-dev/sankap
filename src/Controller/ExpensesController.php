<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Database\Exception\DatabaseException;
use Cake\I18n\FrozenDate;
use Cake\Http\Response;
/**
 * Expenses Controller
 *
 * @property \App\Model\Table\ExpensesTable $Expenses
 */
class ExpensesController extends AppController
{

    /**
     * Ajouter/Initier une dépense
     * Gère dynamiquement les Scénarios 1&2 (Agence) ou 3&4 (Siège) selon le profil utilisateur
     */
    public function add()
    {
        $expense = $this->Expenses->newEmptyEntity();
        
        // 1. Détection du contexte de l'utilisateur connecté
        $user = $this->Authentication->getIdentity()->getOriginalData();
        $userAgencyId = $user['current_agency_id'] ?? $user['agency_id'] ?? null;
        $isAgencyUser = !empty($userAgencyId);

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            // Sécurités et traçabilité injectées côté serveur
            $data['company_id'] = $user['company_id'];
            $data['initiated_by'] = $user['id'];
            $data['initiated_at'] = date('Y-m-d H:i:s');
            $data['status'] = 'pending_approval'; // Intercepté/modifié par vos triggers SQL

            // Application stricte des règles selon le profil détecté
            if ($isAgencyUser) {
                // --- CONTEXTE AGENCE : Force les Scénarios 1 & 2 ---
                $data['agency_id'] = $userAgencyId;
                $data['type'] = 'internal';
                $data['payment_mode'] = 'CASH';
                $data['company_bank_account_id'] = null;
                $data['planned_for'] = null;
                $data['is_priority'] = false;

                // Récupération de la session de caisse active de l'utilisateur
                $activeSession = $this->Expenses->Sessions->find()
                    ->where([
                        'user_id' => $user['id'],
                        'agency_id' => $userAgencyId,
                        'can_receive_payment' => true // Ajustez selon le nom exact de votre champ (ex: 'status' => 'open')
                    ])
                    ->first();

                if (!$activeSession) {
                    $this->Flash->error(__('Opération refusée : Vous devez obligatoirement ouvrir ou débloquer une session de caisse avant d\'initier une dépense en espèces.'));
                    // On arrête l'exécution ici pour ne pas tenter de sauvegarder sans session
                    return $this->redirect($this->referer(['action' => 'index']));
                }

                // Injection automatique de la session et de la caisse liée
                $data['session_id'] = $activeSession->id;
                $data['till_id'] = $activeSession->till_id; // Récupère la caisse liée à cette session

            } else {
                // --- CONTEXTE SIÈGE : Scénarios 3 & 4 ---
                $data['session_id'] = null;
                $data['till_id'] = null;
                
                // S'il choisit BANK, pas d'agence payeuse directe.
                if (($data['payment_mode'] ?? null) === 'BANK') {
                    $data['agency_id'] = null;
                }
            }

            // Gestion automatique de l'ordonnateur (Si l'utilisateur est de la Direction)
            if (in_array($user['role'] ?? '', ['boss', 'manager', 'director'])) {
                $data['ordered_by'] = $user['id'];
                $data['ordered_at'] = date('Y-m-d H:i:s');
            }

            $expense = $this->Expenses->patchEntity($expense, $data);

            try {
                if ($this->Expenses->save($expense)) {
                    $this->Flash->success(__('La dépense a été enregistrée avec succès.'));
                    return $this->redirect(['action' => 'index']);
                }
                
                $this->Flash->error(__('Impossible d\'enregistrer la dépense. Veuillez vérifier les erreurs dans le formulaire.'));

            } catch (\PDOException | DatabaseException $e) {
                $rawMessage = $e->getMessage();
                $this->log($rawMessage, 'error'); // Log de sécurité discret

                // Extraction propre du texte généré par vos clauses SIGNAL SQLSTATE '45000' dans les triggers
                if (preg_match('/Erreur\s*:\s*([^.\n\])]+)/', $rawMessage, $matches)) {
                    $cleanMessage = trim($matches[1]);
                    $this->Flash->error(__('Erreur : {0}.', $cleanMessage));
                } else {
                    $this->Flash->error(__('Impossible d\'effectuer l\'opération. Le solde disponible est insuffisant ou une règle de gestion a été violée.'));
                }
            }
        }

        // --- Chargement des listes uniquement pour l'affichage initial du formulaire ---
        $categories = $this->Expenses->Categories->find('list', [
            'conditions' => ['parent_id IS' => null]
        ])->all();
        
        $agencies = $this->Expenses->Agencies->find('list', [
            'conditions' => ['status' => 'active']
        ])->all();
        
        $companyBankAccounts = $this->Expenses->CompanyBankAccounts->find('list', 
            keyPath: 'id',
            valuePath: 'account_number_masked'
        )->all();

        // Envoi des variables et du flag contextuel à la vue
        $this->set(compact('expense', 'categories', 'agencies', 'companyBankAccounts', 'isAgencyUser', 'userAgencyId'));
    }

      /**
     * Récupère les sous-catégories associées à une catégorie parente.
     * Adapté à la table auto-référencée `expense_categories` pour CakePHP 5.3+.
     *
     * @param int|string|null $parentId L'identifiant de la catégorie parente.
     * @return \Cake\Http\Response
     */
    public function getSubcategories($parentId = null): Response
    {
        // Sécurité : Uniquement requêtes AJAX ou GET
        $this->request->allowMethod(['get', 'ajax']);
    
        $subcategories = [];
    
        if ($parentId !== null && $parentId !== '') {
            // Récupération de la table ExpenseCategories via fetchTable()
            $categoriesTable = $this->fetchTable('ExpenseCategories');
    
            // Syntaxe CakePHP 5.3 avec arguments nommés
            $subcategories = $categoriesTable->find('list', 
                keyField: 'id', 
                valueField: 'name'
            )
            ->where([
                'parent_id' => $parentId // On filtre par le parent sélectionné
            ])
            ->orderBy(['name' => 'ASC'])
            ->toArray();
        }
    
        // Retourne le dictionnaire JSON prêt pour le script Javascript
        return $this->response
            ->withType('json')
            ->withStringBody(json_encode($subcategories));
    }

    /**
     * Liste des dépenses filtrable et sécurisée selon le contexte utilisateur
     */
    public function index()
    {
        // 1. Détection et sécurisation du contexte utilisateur
        $user = $this->Authentication->getIdentity()->getOriginalData();
        $userAgencyId = $user['current_agency_id'] ?? $user['agency_id'] ?? null;
        $isAgencyUser = !empty($userAgencyId);

        // Initialisation de la requête sur le modèle
        $query = $this->Expenses->find()
            ->contain(['Categories', 'Agencies', 'Users']) // Associer pour récupérer les libellés sémantiques
            ->order(['Expenses.created' => 'DESC']);

        // 2. Cloisonnement strict des données côté serveur
        if ($isAgencyUser) {
            // Un utilisateur d'agence ne voit STRICTEMENT que les flux internes liés à sa propre agence
            $query->where([
                'Expenses.agency_id' => $userAgencyId,
                'Expenses.type' => 'internal'
            ]);
        } else {
            // Utilisateur Siège : Peut filtrer dynamiquement par agence si le paramètre est fourni
            $filterAgency = $this->request->getQuery('agency_id');
            if (!empty($filterAgency)) {
                $query->where(['Expenses.agency_id' => $filterAgency]);
            }
        }

        // 3. Application des filtres communs (Période & Utilisateur)
        
        // Filtre par Utilisateur (Initiateur)
        $filterUser = $this->request->getQuery('user_id');
        if (!empty($filterUser)) {
            $query->where(['Expenses.initiated_by' => $filterUser]);
        }

        // Filtre par Période (Date début et Date fin)
        $dateStart = $this->request->getQuery('date_start');
        $dateEnd = $this->request->getQuery('date_end');

        if (!empty($dateStart)) {
            $query->where(['Expenses.created >=' => new FrozenDate($dateStart)]);
        }
        if (!empty($dateEnd)) {
            // On ajoute 23:59:59 via la logique ou l'opérateur pour inclure toute la journée de fin
            $query->where(['Expenses.created <=' => (new FrozenDate($dateEnd))->modify('+1 day')]);
        }

        // 4. Pagination compatible mobile (limite à 15 par page pour de meilleures performances)
        $expenses = $this->paginate($query, ['limit' => 15]);

        // 5. Chargement des données pour alimenter les listes déroulantes des filtres (Uniquement Siège pour les agences)
        $users = $this->Expenses->Users->find('list', keyPath: 'id', valuePath: 'username')->where(['company_id' => $user['company_id']])->all();

        $agencies = [];
        if (!$isAgencyUser) {
            $agencies = $this->Expenses->Agencies->find('list', [
                'conditions' => ['company_id' => $user['company_id'], 'status' => 'active']
            ])->all();
        }

        $this->set(compact('expenses', 'users', 'agencies', 'isAgencyUser'));
    }

    /**
     * Voir les détails d'une dépense
     */
    public function view($uuid = null)
    {
        $expense = $this->Expenses->findByUuid($uuid)->contain(['Categories', 'Agencies', 'Users'])->first();


        // Sécurisation du cloisonnement (Périmètre Agence)
        $user = $this->Authentication->getIdentity();
        $userAgencyId = $user->current_agency_id ?? $user->agency_id ?? null;
        if (!empty($userAgencyId) && $expense->agency_id !== $userAgencyId) {
            $this->Flash->error(__('Accès refusé à cette ressource.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('expense'));
    }

    /**
     * Modifier une dépense (Seulement si 'pending_approval' ou 'approved')
     */
    public function edit($uuid = null)
    {
        $expense = $this->Expenses->findByUuid($uuid)->first();

        // 1. Protection par statut : Interdit de modifier si déjà exécuté ou rejeté
        if (!in_array($expense->status, ['pending_approval', 'approved'])) {
            $this->Flash->error(__('Cette dépense ne peut plus être modifiée (Statut actuel : {0}).', $expense->status));
            return $this->redirect(['action' => 'index']);
        }

        // 2. Cloisonnement Agence
        $user = $this->Authentication->getIdentity();
        $userAgencyId = $user->current_agency_id ?? $user->agency_id ?? null;
        if (!empty($userAgencyId) && $expense->agency_id !== $userAgencyId) {
            $this->Flash->error(__('Vous n\'avez pas la permission de modifier cette dépense.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $expense = $this->Expenses->patchEntity($expense, $this->request->getData());
            
            // Si modifiée, on peut optionnellement repasser le statut à 'pending_approval' pour re-validation
            // $expense->status = 'pending_approval';

            if ($this->Expenses->save($expense)) {
                $this->Flash->success(__('La dépense a été modifiée avec succès.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Impossible de modifier la dépense. Veuillez réessayer.'));
        }

        $expenseCategories = $this->Expenses->Categories->find('list', ['limit' => 200])->all();
        $this->set(compact('expense', 'expenseCategories'));
    }

    /**
     * Exécuter une dépense approuvée avec contrôle strict de la session ouverte
     * 
     * @param string|null $id Identifiant de la dépense
     * @return \Cake\Http\Response|null Redirects to index.
     */
    public function execute($uuid = null)
    {
    $this->request->allowMethod(['post']); // Sécurité : Accessible uniquement via formulaire POST
    
    // Récupération de l'utilisateur connecté
    $identity = $this->request->getAttribute('identity');
    $userId = $identity ? $identity->get('id') : null;
    $userRole = $identity ? $identity->get('role') : null;

    // Protection : Vérification du rôle éligible pour décaisser
    if (!in_array($userRole, ['manager', 'cashier'])) {
        $this->Flash->error(__('Vous n\'avez pas les privilèges requis pour exécuter un décaissement.'));
        return $this->redirect(['action' => 'index']);
    }

    // -------------------------------------------------------------------------
    // ÉTAPE 1 : Recherche d'une session OUVERTE (status = 1) pour l'utilisateur courant
    // -------------------------------------------------------------------------
    $sessionsTable = $this->getTableLocator()->get('Sessions');
    $activeSession = $sessionsTable->find()
        ->where([
            'user_id' => $userId,
            'status' => 1, // 1 = Ouverte
            'deleted_at IS' => null
        ])
        ->first();

    if (!$activeSession) {
        $this->Flash->error(__('Opération annulée : Vous devez obligatoirement ouvrir une session de caisse avant de pouvoir exécuter une dépense.'));
        return $this->redirect(['action' => 'index']);
    }

    // -------------------------------------------------------------------------
    // ÉTAPE 2 & 3 : Recherche de la dépense, vérification du statut "approved" et chargement
    // -------------------------------------------------------------------------
    $expense = $this->Expenses->find()
        ->where([
            'uuid' => $uuid,
            'deleted_at IS' => null
        ])
        ->first();

    if (!$expense) {
        $this->Flash->error(__('La dépense demandée n\'existe pas.'));
        return $this->redirect(['action' => 'index']);
    }

    if ($expense->status !== 'approved') {
        $this->Flash->error(__('Impossible d\'exécuter cette dépense. Statut actuel : {0}. Le statut doit être "approved".', h($expense->status)));
        return $this->redirect(['action' => 'index']);
    }

    // -------------------------------------------------------------------------
    // ÉTAPE 6 (Début) : Initialisation de la transaction SQL globale
    // -------------------------------------------------------------------------
    $connection = $this->Expenses->getConnection();
    $connection->begin();

    try {
        // ÉTAPE 3 (Suite) : Chargement et complétion des informations dans l'entité expense
        $expense->status = 'executed';
        $expense->executed_by = $userId;
        $expense->executed_at = new \Cake\I18n\FrozenTime();
        
        // ÉTAPE 5 (Complétion) : On lie la dépense à l'ID de la session ouverte trouvée
        $expense->session_id = $activeSession->id;

        // Tentative de sauvegarde de l'entité dépense (Le trigger BEFORE UPDATE va s'enclencher ici)
        if (!$this->Expenses->save($expense, ['atomic' => false])) {
            throw new \Exception(__('Impossible de mettre à jour la dépense.'));
        }

        // -------------------------------------------------------------------------
        // ÉTAPE 4 : Recherche de l'agence et ajustement des montants (Uniquement si payé en CASH)
        // -------------------------------------------------------------------------
        if (!empty($expense->agency_id) && $expense->payment_mode === 'CASH') {
            $agenciesTable = $this->getTableLocator()->get('Agencies');
            
            // Verrouillage de la ligne de l'agence pour éviter les conflits de calcul simultanés
            $agency = $agenciesTable->find()
                ->where(['id' => $expense->agency_id])
                ->epilog('FOR UPDATE') 
                ->first();

            if (!$agency) {
                throw new \Exception(__('L\'agence associée à cette dépense est introuvable.'));
            }

            // Ajustements financiers selon votre schéma de base de données
            $agency->expense += $expense->amount;      // + Cumul des charges
            $agency->cash_on_hand -= $expense->amount; // - Espèces physiques dans le tiroir
            $agency->balance -= $expense->amount;      // - Solde théorique total

            if (!$agenciesTable->save($agency, ['atomic' => false])) {
                throw new \Exception(__('Erreur lors de la mise à jour des soldes de l\'agence.'));
            }
        }

        // -------------------------------------------------------------------------
        // ÉTAPE 5 (Suite) : Ajustement des montants de la session de caisse ouverte
        // -------------------------------------------------------------------------
        // On applique le verrou de modification sur la session
        $sessionToUpdate = $sessionsTable->find()
            ->where(['id' => $activeSession->id])
            ->epilog('FOR UPDATE')
            ->first();

        // Décrémentation du solde attendu par le système (puisque l'argent est sorti)
        $sessionToUpdate->expected_balance -= $expense->amount;

        if (!$sessionsTable->save($sessionToUpdate, ['atomic' => false])) {
            throw new \Exception(__('Erreur lors de l\'ajustement du solde attendu de votre session.'));
        }

        // -------------------------------------------------------------------------
        // ÉTAPE 6 (Fin) : Tout est OK, on valide définitivement la transaction en BDD
        // -------------------------------------------------------------------------
        $connection->commit();
        $this->Flash->success(__('Décaissement validé avec succès. La caisse de l\'agence et votre session ont été impactées.'));

    } catch (\Exception $e) {
        // ÉTAPE 6 (Sécurité) : En cas de problème ou de blocage du TRIGGER MySQL, on annule TOUT
        $connection->rollback();
        $this->Flash->error(__('Échec de l\'exécution : ') . $e->getMessage());
    }

    return $this->redirect(['action' => 'index']);
    }

    /**
     * Supprimer une dépense (En POST uniquement, si 'pending_approval' ou 'approved')
     */
    public function delete($uuid = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $expense = $this->Expenses->findByUuid($uuid)->first();

        // 1. Protection par statut
        if (!in_array($expense->status, ['pending_approval', 'approved'])) {
            $this->Flash->error(__('Cette dépense est verrouillée et ne peut pas être supprimée.'));
            return $this->redirect(['action' => 'index']);
        }

        // 2. Cloisonnement Agence
        $user = $this->Authentication->getIdentity();
        $userAgencyId = $user->current_agency_id ?? $user->agency_id ?? null;
        if (!empty($userAgencyId) && $expense->agency_id !== $userAgencyId) {
            $this->Flash->error(__('Action non autorisée.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->Expenses->delete($expense)) {
            $this->Flash->success(__('La dépense a été supprimée.'));
        } else {
            $this->Flash->error(__('Erreur lors de la suppression.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
