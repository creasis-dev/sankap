<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\i18n\FrozenTime;
use Cake\Utility\Text;
use Authentication\PasswordHasher\DefaultPasswordHasher;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    public function beforeFilter(\Cake\Event\EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['login', 'register']);
    }

    public function login()
    {
        $result = $this->Authentication->getResult();

        // If the user is logged in send them away.
        if ($result && $result->isValid()) {
            $currentUser = $result->getData();
            $currentUser->active_connections ++;
            $currentUser->connection_status = 'online';
            $currentUser->last_login = FrozenTime::now();

            $UserCompanies = $this->fetchTable('UserCompanies');
            $UserAgencies = $this->fetchTable('UserAgencies');

            $company_count = (int)$UserCompanies->findByUserId($currentUser->id)->count();
            $agency_count = (int)$UserAgencies->findByUserId($currentUser->id)->count();

            if ($company_count == 1) {
                $currentUser->current_company_id = $UserCompanies->findByUserId($currentUser->id)->first()->company_id;
            }

            if ($agency_count == 1) {
                $currentUser->current_agency_id = $UserAgencies->findByUserId($currentUser->id)->first()->agency_id;
            }

            $userConnection = $this->Users->UserConnections->newEmptyEntity();
            $userConnection->user_id = $currentUser->id;
            $userConnection->connexion_time = $currentUser->last_login;
            $userConnection->session_token = $currentUser->session_token;
            $userConnection->company_id = $currentUser->current_company_id;
            $userConnection->agency_id = $currentUser->current_agency_id;
            $userConnection->status = 'success';
            $userConnection->role_used = $currentUser->role;
            $userConnection->ip_address = $this->request->clientIp();
            $userConnection->user_agent = $this->request->getHeaderLine('User-Agent');
            $userConnection->device_id = $this->request->getCookie('device_id') ?? Text::uuid();
            $userConnection->connection_type = 'web';
            // debug($userConnection);
            // debug($currentUser);
            // exit;

            //on enregistre
            $this->Users->save($currentUser);
            $this->Users->UserConnections->save($userConnection);
            $session = $this->request->getSession();
            $session->write('Config.role', $currentUser->role);
            // Cas 1 : Aucune affectation -> Redirection vers la création/liste des entreprises
            if ($company_count === 0) {
                $session->write('Config.company_id', null);
                $session->write('Config.agency_id', null);
                return $this->redirect(['controller' => 'Companies', 'action' => 'index']);
            }
            // Cas 2 : Un seul choix possible (1 entreprise + 1 agence OU 1 entreprise seule)
            if ($company_count === 1 && ($agency_count === 1 || $agency_count === 0)) {      
                // On s'assure de récupérer l'ID de l'entreprise même si l'agence est à 0
                $companyId = $currentUser->current_company_id;
                $agencyId = ($agency_count === 1) ? $currentUser->current_agency_id : null;

                $session->write('Config.company_id', $companyId);
                $session->write('Config.agency_id', $agencyId);
                
                return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
            }
            // Cas 3 : Choix multiples -> Page de sélection
            return $this->redirect(['controller' => 'Users', 'action' => 'selectContext']);
        }
        if ($this->request->is('post')) {
            $this->Flash->error(__('Invalid username or password'));
        }
    }

    public function logout()
    {
        $currentUser = $this->Authentication->getIdentity()->getOriginalData();
        $currentUser->connection_status = 'offline';
        $currentUser->session_token = null;
        $currentUser->session_expiration = null;
        $currentUser->active_connections = $currentUser->active_connections - 1;
        $currentUser->last_url_before_logout = $this->request->referer();
        $currentUser->last_logout = FrozenTime::now();
        
        $userConnection = $this->Users->UserConnections->findByUserId($currentUser->id)
                                                    ->where([
                                                        'logout_time IS' => null,
                                                        'status' => 'success'
                                                        ])
                                                    ->orderBy(['connexion_time' => 'desc'])
                                                    ->first();
        $userConnection->logout_time = $currentUser->last_logout;
        $userConnection->status = 'closed';
        $userConnection->session_duration_seconds = $userConnection->logout_time->diffInSeconds($userConnection->connexion_time);
        
        $this->Users->save($currentUser);
        if ($this->Users->UserConnections->save($userConnection)) {
            // Cela efface tout (flash messages, anciennes variables de config)
            $this->request->getSession()->destroy();
            $this->Authentication->logout();
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
    }

    /**
     * Permet à l'utilisateur connecté de modifier son mot de passe
     *
     * @return \Cake\Http\Response|null|void
     */
    public function changePassword()
    {
        // 1. Récupération de l'identité de session
        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            $this->Flash->error(__('Vous devez être connecté pour effectuer cette action.'));
            return $this->redirect(['action' => 'login']);
        }

        // 2. Chargement de l'entité fraîche depuis la BDD
        $user = $this->Users->get($identity->id);

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();

            // 3. Validation de sécurité : Est-ce que l'ancien mot de passe est correct ?
            if (!(new DefaultPasswordHasher())->check($data['current_password'] ?? '', $user->password)) {
                $this->Flash->error(__('Votre mot de passe actuel est incorrect.'));
            } else {
                // 4. Injection des nouvelles données pour validation
                // (CakePHP va automatiquement valider la longueur >= 60 après hashage dans ton Table)
                $user = $this->Users->patchEntity($user, [
                    'password' => $data['new_password'],
                    'confirm_password' => $data['confirm_password'] // Pour la validation croisée si configurée
                ], [
                    'validate' => 'password' // Utilisation d'un groupe de validation dédié si tu veux
                ]);

                // Vérification manuelle de la correspondance si non gérée dans le UsersTable
                if ($data['new_password'] !== $data['confirm_password']) {
                    $this->Flash->error(__('Le nouveau mot de passe et sa confirmation ne correspondent pas.'));
                } elseif ($this->Users->save($user)) {
                    
                    // Optionnel : Tracer l'action dans ton historique utilisateur
                    $user->last_action = "Changement de mot de passe sécurisé";
                    $this->Users->save($user);

                    $this->Flash->success(__('Votre mot de passe a été modifié avec succès.'));
                    return $this->redirect(['action' => 'profile']);
                } else {
                    $this->Flash->error(__('Impossible de mettre à jour le mot de passe. Veuillez vérifier les règles.'));
                }
            }
        }

        $this->set(compact('user'));
    }
    
    /**
     * Affiche le profil de l'utilisateur courant ou ciblé par son UUID
     *
     * @param string|null $uuid UUID de l'utilisateur à afficher (optionnel)
     * @return \Cake\Http\Response|null|void
     */
    public function profile(?string $uuid = null)
    {
        // 1. Récupérer l'identité de la session courante
        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            $this->Flash->error(__('Vous devez être connecté pour accéder à cette page.'));
            return $this->redirect(['action' => 'login']);
        }

        // 2. Déterminer si on cherche le profil courant ou un profil tiers
        $isCurrentUser = true;
        $conditions = [];

        if (empty($uuid)) {
            // Pas d'UUID fourni -> Profil de la personne connectée
            $conditions['Users.id'] = $identity->id;
        } else {
            // UUID fourni -> On cherche l'utilisateur ciblé
            $conditions['Users.uuid'] = $uuid;
            // On vérifie si l'UUID passé correspond à la personne connectée
            $isCurrentUser = ($uuid === $identity->uuid);
        }

        // Sécurité renforcée contre le soft delete
        $conditions['Users.deleted_at IS'] = null;

        try {
            $user = $this->Users->find()
                ->where($conditions)
                ->contain([
                    'Companies', 
                    'Agencies', 
                ])
                ->firstOrFail();
        } catch (\Cake\Datasource\Exception\RecordNotFoundException $e) {
            $this->Flash->error(__('Utilisateur introuvable ou accès refusé.'));
            return $this->redirect($this->referer(['action' => 'index']));
        }

        // 3. Passer les variables d'état à la vue
        $this->set(compact('user', 'isCurrentUser'));
    }

    /**
     * Modifie le rôle et l'affectation d'un utilisateur (Réservé au rôle owner)
     *
     * @param string|null $id ID de l'utilisateur à modifier
     * @return \Cake\Http\Response|null
     */
    public function changeRole(?string $id = null)
    {
        $this->request->allowMethod(['post', 'put']);
        
        // 1. Contrôle de sécurité strict côté serveur
        $currentUser = $this->request->getAttribute('identity');
        if (!$currentUser || $currentUser->role !== 'owner') {
            $this->Flash->error(__('Accès refusé. Seul le propriétaire (owner) peut modifier les rôles.'));
            return $this->redirect($this->referer(['action' => 'index']));
        }

        $user = $this->Users->get($id);
        
        // 2. Récupération des données du formulaire
        $data = $this->request->getData();

        // 3. Logique métier demandée
        if ($data['role'] === 'supervisor') {
            // Nettoyage automatique complet pour le rôle superviseur
            $data['agency_id'] = null;
            $data['current_agency_id'] = null;
        }

        // 4. Enregistrement sécurisé (on n'autorise que ces champs spécifiques)
        $user = $this->Users->patchEntity($user, $data, [
            'fields' => ['role', 'agency_id', 'current_agency_id']
        ]);
        
        $user->last_action = "Mise à jour des privilèges en tant que : " . strtoupper($user->role);

        if ($this->Users->save($user)) {
            $this->Flash->success(__('Le rôle et le contexte de l\'utilisateur ont été mis à jour.'));
        } else {
            $this->Flash->error(__('Une erreur est survenue lors de l\'enregistrement.'));
        }

        return $this->redirect(['action' => 'view', $user->uuid]);
    }



    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $companyId = $this->request->getSession()->read('Config.company_id');

        $query = $this->Users->find()
            ->where([
                'Users.company_id' => $companyId,
                'Users.deleted_at IS' => null // Filtre Soft Delete
            ])
            ->contain(['Agencies']);

        $users = $this->paginate($query);

        // Statistiques pour le Dashboard
        $stats = [
            'total' => $query->count(),
            'hq' => $this->Users->find()->where(['company_id' => $companyId, 'agency_id IS' => null, 'deleted_at IS' => null])->count(),
            'agencies' => $this->Users->find()->where(['company_id' => $companyId, 'agency_id IS NOT' => null, 'deleted_at IS' => null])->count(),
        ];

        $this->set(compact('users', 'stats'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($uuid = null)
    {
        // 1. Récupérer l'ID de la compagnie de l'utilisateur connecté
        $companyId = $this->request->getSession()->read('Config.company_id');

        // 2. Chercher l'utilisateur par UUID en vérifiant l'appartenance à la compagnie
        // On contient 'Agencies' pour afficher les infos du lieu de travail
        $user = $this->Users->find()
            ->where([
                'Users.uuid' => $uuid,
                'Users.company_id' => $companyId,
                'Users.deleted_at IS' => null // Sécurité : on ne voit pas les supprimés
            ])
            ->contain(['Agencies'])
            ->firstOrFail(); 
        // Renvoie une 404 si l'UUID est faux ou appartient à une autre compagnie
        $agencies = $this->Users->Agencies->find('list', keyField: 'id', valueField: 'name')->where(['company_id' => $companyId])->toArray();
        
        $currentUser = $this->request->getAttribute('identity');

        $this->set(compact('user', 'agencies', 'currentUser'));
    }

    /**
     * Register method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful register, renders view otherwise.
     */
    public function register()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['email'] = $data['username'].'@app.snk';
            if (!empty($data['last_name']) || !empty($data['username'] || !empty($data['password']) || !empty($data['password_hash']))) {
                if ($data['password'] == $data['confirm_password']) {
                    $user = $this->Users->patchEntity($user, $data);
                    if ($this->Users->save($user)) {
                        $this->Flash->success(__('Utilisateur enregistré avec succes.'));

                        return $this->redirect(['action' => 'login']);
                    }
                    $this->Flash->error(__('Une erreur bloque la creation de ce compte. patientez et reéssayez plus tard.'));
                }
                $this->Flash->error(__('Vos mots de passes ne correspondent pas.'));
            }
            $this->Flash->error(__('Un ou plusieurs champs important n\'a pas été fourni pour la création de ce compte. patientez et reéssayez plus tard.'));

        }
        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $companies = $this->Users->Companies->find('list', limit: 200)->all();
        $agencies = $this->Users->Agencies->find('list', limit: 200)->all();
        $this->set(compact('user', 'companies', 'agencies'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($uuid = null)
    {
        $user = $this->Users->findByUuid($uuid)->contain(['Agencies'])->firstOrFail();
        $companyId = $this->request->getSession()->read('Config.company_id');

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            
            // On ne change le mot de passe que s'il est rempli
            if (empty($data['password'])) {
                unset($data['password']);
            }

            $user = $this->Users->patchEntity($user, $data);
            if ($this->Users->save($user)) {
                $this->Flash->success(__('Profil mis à jour.'));
                return $this->redirect(['action' => 'view', $user->uuid]);
            }
            $this->Flash->error(__('Erreur lors de la sauvegarde.'));
        }

        $agencies = $this->Users->Agencies->find('list')
            ->where(['company_id' => $companyId])
            ->all();

        $this->set(compact('user', 'agencies'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    /**
     * Soft Delete : On ne supprime pas, on marque la date
     */
    public function delete($uuid = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->findByUuid($uuid)->firstOrFail();
        
        $user->deleted_at = new \DateTime();
        $user->status = 'inactive';

        if ($this->Users->save($user)) {
            $this->Flash->success(__('L\'utilisateur a été désactivé (Soft Delete).'));
        } else {
            $this->Flash->error(__('Erreur lors de la suppression.'));
        }

        return $this->redirect(['action' => 'index']);
    }


    public function selectContext()
    {
        $currentUser = $this->Authentication->getIdentity();
        
        // Récupération des accès via les tables de liaison
        $companies = $this->fetchTable('UserCompanies')->find()
            ->where(['user_id' => $currentUser->id])
            ->contain(['Companies'])
            ->all();

        $agencies = $this->fetchTable('UserAgencies')->find()
            ->where(['user_id' => $currentUser->id])
            ->contain(['Agencies'])
            ->all();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $session = $this->request->getSession();

            // On stocke le choix en session pour l'utiliser partout
            $session->write('Config.company_id', $data['company_id']);
            $session->write('Config.agency_id', $data['agency_id']);

            // Optionnel : Mettre à jour current_company_id en base pour la persistence
            $user = $this->Users->get($currentUser->id);
            $user->current_company_id = $data['company_id'];
            $user->current_agency_id = $data['agency_id'];
            $this->Users->save($user);

            return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
        }

        $this->set(compact('companies', 'agencies'));
    }
}
