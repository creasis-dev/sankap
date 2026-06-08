<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\I18n\FrozenTime;
/**
 * Agencies Controller
 *
 * @property \App\Model\Table\AgenciesTable $Agencies
 */
class AgenciesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $companyId = $this->request->getSession()->read('Config.company_id');
        $companyUuid = null;
        if ($companyId) {
            $companyUuid = $this->Agencies->Companies->get($companyId)->uuid;
        }
        // On récupère les agences avec le compte de leurs produits et personnels
        $agencies = $this->Agencies->find()
            ->where(['Agencies.company_id' => $companyId])
            ->contain(['Users']) // Pour compter le personnel
            ->select([
                'id', 'name', 'code', 'city', 'status', 'uuid',
                'products_count' => $this->Agencies->AgenciesProducts->find()
                    ->select(['count' => 'COUNT(*)'])
                    ->where(['agency_id = Agencies.id']),
            ])
            ->all();

        $this->set(compact('agencies', 'companyUuid'));
    }

    /**
     * View method
     *
     * @param string|null $id Agency id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($uuid = null)
    {
        // On récupère l'agence par son UUID avec ses relations essentielles
        $agency = $this->Agencies->findByUuid($uuid)
            ->contain([
                'Companies', 
                'Managers', // L'utilisateur lié comme manager
                'Users',    // Tous les employés de l'agence
                'Tills',    // Toutes les caisses de l'agence
                'Products' => function ($q) {
                    return $q->limit(10); // On limite l'affichage initial des produits
                },
                'AgencyFinances' => function ($q) {
                    return $q->orderBy(['entry_date' => 'DESC'])->limit(5); // Les 5 derniers rapports financiers
                }
            ])
            ->firstOrFail();

        // Optionnel : Calculer des statistiques rapides si elles ne sont pas en base
        // $totalStaff = count($agency->users);

        $this->set(compact('agency'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add($company_uuid = null)
    {
        $thisUser = $this->Authentication->getIdentity()->getOriginalData();
        $agency = $this->Agencies->newEmptyEntity();

        // Gestion du contexte Compagnie
        if (!is_null($company_uuid)) {
            $company = $this->Agencies->Companies->findByUuid($company_uuid)->firstOrFail();
            $agency->company_id = $company->id;
            $this->set(compact('company'));
        }

        if ($this->request->is('post')) {
            $agency = $this->Agencies->patchEntity($agency, $this->request->getData());
            $agency->created_by = $thisUser->id;

            if ($this->Agencies->save($agency)) {
                $this->Flash->success(__('La nouvelle agence a bien été enregistrée.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('L\'agence n\'a pas pu être sauvegardée. Veuillez réessayer.'));
        }

        // Chargement des listes pour les formulaires (uniquement si nécessaire)
        $this->set(compact('agency'));
    }

    public function init($company_uuid = null)
    {
        $thisUser = $this->Authentication->getIdentity()->getOriginalData();
        $agency = $this->Agencies->newEmptyEntity();

        // Gestion de la compagnie
        if (is_null($company_uuid)) {
            $companies = $this->Agencies->Companies->find('list', limit: 200)->all();
            $this->set(compact('agency', 'companies'));
        } else {  
            $company = $this->Agencies->Companies->findByUuid($company_uuid)->firstOrFail();
            $agency->company_id = $company->id;
            $this->set(compact('agency', 'company'));
        }
        
        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Validation rapide des mots de passe
            if (empty($data['password']) || $data['password'] !== $data['confirm_password']) {
                $this->Flash->error(__('Les mots de passe ne correspondent pas ou sont trop courts.'));
                return;
            }

            // Utilisation d'une transaction pour garantir l'intégrité des données
            $this->Agencies->getConnection()->transactional(function () use ($data, $agency, $thisUser) {
                $Users = $this->fetchTable('Users');
                $UserCompanies = $this->fetchTable('UserCompanies');
                $UserAgencies = $this->fetchTable('UserAgencies');

                // 1. Création de l'utilisateur (Manager)
                $user = $Users->newEntity([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'role' => 'manager',
                    'created_by' => $thisUser->id,
                    'agencies_assigned' => 1,
                    'companies_assigned' => 1,
                    'roles_assigned' => 1
                ]);
                $Users->saveOrFail($user);

                // 2. Création de l'Agence
                $agency = $this->Agencies->patchEntity($agency, $data);
                $agency->manager_id = $user->id;
                $agency->manager_name = $data['last_name'] . ' ' . $data['first_name'];
                $agency->owner_email = $data['email'];
                $agency->city = $data['city'] ?? 'Yaoundé';
                $agency->created_by = $thisUser->id;
                $this->Agencies->saveOrFail($agency);

                // 3. Mise à jour de l'utilisateur avec les IDs définitifs
                $user->agency_id = $agency->id;
                $user->company_id = $agency->company_id;
                $Users->saveOrFail($user);

                // 4. Création du lien Compagnie
                $userCompany = $UserCompanies->newEntity([
                    'user_id' => $user->id,
                    'company_id' => $agency->company_id,
                    'role_in_company' => 'manager',
                    'assigned_at' => FrozenTime::now(),
                    'assigned_by' => $thisUser->id,
                    'created_by' => $thisUser->id
                ]);
                $UserCompanies->saveOrFail($userCompany);

                // 5. Création du lien Agence
                $userAgency = $UserAgencies->newEntity([
                    'user_id' => $user->id,
                    'agency_id' => $agency->id,
                    'company_id' => $agency->company_id,
                    'role_in_agency' => 'manager',
                    'assigned_at' => FrozenTime::now(),
                    'created_by' => $thisUser->id
                ]);
                $UserAgencies->saveOrFail($userAgency);
            });

            $this->Flash->success(__('L\'agence et son manager ont été initialisés avec succès.'));
            return $this->redirect(['action' => 'index']);
        }
    }

    public function assignUser($agency_uuid = null)
    {
        $thisUser = $this->Authentication->getIdentity()->getOriginalData();
        $agency = $this->Agencies->findByUuid($agency_uuid)->firstOrFail();
        
        // On récupère la table des liens et celle des utilisateurs
        $UserAgencies = $this->fetchTable('UserAgencies');
        $UserCompanies = $this->fetchTable('UserCompanies');
        $Users = $this->fetchTable('Users');

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            
            try {
                $this->Agencies->getConnection()->transactional(function () use ($data, $agency, $thisUser, $Users, $UserAgencies) {
                    
                    // --- SCÉNARIO 1 : Utilisateur existant sélectionné ---
                    if (!empty($data['user_id'])) {
                        $userId = $data['user_id'];
                        $user = $Users->get($userId);
                        $user->role = $data['role_in_agency'];
                        $user->company_id = $agency->company_id;
                        $user->agency_id = $agency->id;
                        $user->current_company_id = $agency->company_id;
                        $user->current_agency_id = $agency->id;
                        $user->agencies_assigned += 1;
                        $user->companies_assigned += 1;
                        $user->roles_assigned += 1;
                    } 
                    // --- SCÉNARIO 2 : Création d'un nouvel utilisateur ---
                    else {
                        $user = $Users->newEntity($data['new_user']);
                        $user->role = $data['role_in_agency'];
                        $user->created_by = $thisUser->id;
                        $user->company_id = $agency->company_id;
                        $user->agency_id = $agency->id;
                        $user->current_company_id = $agency->company_id;
                        $user->current_agency_id = $agency->id;
                        $user->agencies_assigned += 1;
                        $user->companies_assigned += 1;
                        $user->roles_assigned += 1;
                    }
                    $userId = $user->id;
                    $Users->saveOrFail($user);

                    // debug($user);
                    // exit;
                    // Création du lien dans UserAgencies (Liaison pivot)
                    $userAgency = $UserAgencies->newEntity([
                        'user_id' => $userId,
                        'agency_id' => $agency->id,
                        'company_id' => $agency->company_id,
                        'role_in_agency' => $data['role_in_agency'],
                        'assigned_at' => \Cake\I18n\FrozenTime::now(),
                        'assigned_by' => $thisUser->id,
                        'created_by' => $thisUser->id
                    ]);
                    $UserAgencies->saveOrFail($userAgency);

                    // Création du lien dans UserAgencies (Liaison pivot)
                    $userCompany = $this->fetchTable('UserCompanies')->newEntity([
                        'user_id' => $userId,
                        'company_id' => $agency->company_id,
                        'role_in_company' => $data['role_in_agency'],
                        'assigned_at' => \Cake\I18n\FrozenTime::now(),
                        'assigned_by' => $thisUser->id,
                        'created_by' => $thisUser->id
                    ]);
                    $this->fetchTable('UserCompanies')->saveOrFail($userCompany);
                });

                $this->Flash->success(__('L\'utilisateur a été rattaché à l\'agence.'));
                return $this->redirect(['action' => 'view', $agency->uuid]);

            } catch (\Exception $e) {
                $this->Flash->error(__('Erreur lors de l\'assignation : ' . $e->getMessage()));
            }
        }

        // Liste des utilisateurs de la même compagnie qui ne sont pas encore dans cette agence

        $existingUsers = $Users->find('list', 
            keyField: 'id', 
            valueField: function ($u) { return $u->first_name . ' ' . $u->last_name . ' (' . $u->email . ')'; }
        )
        // ->where(['company_id' => $agency->company_id])
        ->all();

        $this->set(compact('agency', 'existingUsers'));
    }

    public function setManager($uuid = null)
    {
        $thisUser = $this->Authentication->getIdentity()->getOriginalData();
        $agency = $this->Agencies->findByUuid($uuid)->firstOrFail();
        $Users = $this->fetchTable('Users');

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            
            try {
                $this->Agencies->getConnection()->transactional(function () use ($data, $agency, $thisUser, $Users) {
                    
                    // SCÉNARIO 1 : Manager existant
                    if ($data['manager_mode'] === 'existing' && !empty($data['manager_id'])) {
                        $manager = $Users->get($data['manager_id']);
                        $manager->company_id = $agency->company_id;
                        $manager->agency_id = $agency->id;
                        $manager->current_company_id = $agency->company_id;
                        $manager->current_agency_id = $agency->id;
                        $manager->agencies_assigned += 1;
                        $manager->companies_assigned += 1;
                        $manager->roles_assigned += 1;
                    } 
                    // SCÉNARIO 2 : Nouveau Manager
                    else {
                        $manager = $Users->newEntity($data['new_manager']);
                        $manager->role = 'manager';
                        $manager->created_by = $thisUser->id;
                        $manager->company_id = $agency->company_id;
                        $manager->agency_id = $agency->id;
                        $manager->current_company_id = $agency->company_id;
                        $manager->current_agency_id = $agency->id;
                        $manager->agencies_assigned += 1;
                        $manager->companies_assigned += 1;
                        $manager->roles_assigned += 1;
                    }
                    $Users->saveOrFail($manager);
                    
                    $UserAgencies = $this->fetchTable('UserAgencies');
                    $userAgency = $UserAgencies->newEntity([
                        'user_id' => $manager->id,
                        'agency_id' => $agency->id,
                        'company_id' => $agency->company_id,
                        'role_in_agency' => 'manager',
                        'assigned_at' => \Cake\I18n\FrozenTime::now(),
                        'assigned_by' => $thisUser->id,
                        'created_by' => $thisUser->id
                    ]);
                    $UserAgencies->saveOrFail($userAgency);

                    // Création du lien dans UserAgencies (Liaison pivot)
                    $userCompany = $this->fetchTable('UserCompanies')->newEntity([
                        'user_id' => $manager->id,
                        'company_id' => $agency->company_id,
                        'role_in_company' => 'manager',
                        'assigned_at' => \Cake\I18n\FrozenTime::now(),
                        'assigned_by' => $thisUser->id,
                        'created_by' => $thisUser->id
                    ]);
                    $this->fetchTable('UserCompanies')->saveOrFail($userCompany);

                    // Mise à jour de l'agence avec le nouveau manager
                    $agency->manager_id = $manager->id;
                    $agency->manager_name = $manager->first_name . ' ' . $manager->last_name;
                    $agency->manager_email = $manager->email;
                    $this->Agencies->saveOrFail($agency);

                    // Mise à jour de l'utilisateur (on lui assigne l'agence)
                    $manager->agency_id = $agency->id;
                    $Users->saveOrFail($manager);
                    
                    // Optionnel : Créer les entrées dans UserAgencies et UserCompanies 
                    // (Réutiliser la logique de la méthode init ou assignUser ici)
                });

                $this->Flash->success(__('Le manager a été défini avec succès.'));
                return $this->redirect(['action' => 'view', $agency->uuid]);
            } catch (\Exception $e) {
                $this->Flash->error(__('Erreur : ' . $e->getMessage()));
            }
        }

        $existingUsers = $Users->find('list')->all();
        $this->set(compact('agency', 'existingUsers'));
    }
    /**
     * Edit method
     *
     * @param string|null $id Agency id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($uuid = null)
    {
        // Récupération par UUID
        $agency = $this->Agencies->findByUuid($uuid)->firstOrFail();
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            $agency = $this->Agencies->patchEntity($agency, $this->request->getData());
            
            // Logique de dénormalisation du nom du manager pour les rapports rapides
            if ($agency->isDirty('manager_id') && !empty($agency->manager_id)) {
                $user = $this->Agencies->Managers->get($agency->manager_id);
                $agency->manager_name = $user->first_name . ' ' . $user->last_name;
                $agency->manager_email = $user->email;
            }

            if ($this->Agencies->save($agency)) {
                $this->Flash->success(__('Les informations de l\'agence ont été mises à jour.'));
                return $this->redirect(['action' => 'view', $agency->uuid]);
            }
            $this->Flash->error(__('Erreur lors de la sauvegarde. Veuillez vérifier les champs.'));
        }

        $companies = $this->Agencies->Companies->find('list', limit: 200)->all();
        
        // On ne liste que les utilisateurs qui peuvent être managers au sein de la même compagnie
        $managers = $this->Agencies->Managers->find('list', [
            'keyField' => 'id',
            'valueField' => function ($u) { return $u->first_name . ' ' . $u->last_name; }
        ])
        // ->where(['company_id' => $agency->company_id])
        ->all();

        $this->set(compact('agency', 'companies', 'managers'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Agency id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $agency = $this->Agencies->get($id);
        if ($this->Agencies->delete($agency)) {
            $this->Flash->success(__('The agency has been deleted.'));
        } else {
            $this->Flash->error(__('The agency could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
