<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\i18n\Frozentime;


/**
 * UserAgencies Controller
 *
 * @property \App\Model\Table\UserAgenciesTable $UserAgencies
 */
class UserAgenciesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->UserAgencies->find()
            ->contain(['Users', 'Agencies', 'Companies']);
        $userAgencies = $this->paginate($query);

        $this->set(compact('userAgencies'));
    }

    /**
     * View method
     *
     * @param string|null $id User Agency id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $userAgency = $this->UserAgencies->get($id, contain: ['Users', 'Agencies', 'Companies']);
        $this->set(compact('userAgency'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function assign($uuid = null)
    {
        // 1. Récupération de l'utilisateur connecté et de sa compagnie
        $currentUser = $this->Authentication->getIdentity();
        $companyId = $this->request->getSession()->read('Config.company_id');
        // Il faut aussi la liste des utilisateurs de la compagnie
        $user = $this->UserAgencies->Users->findByUuid($uuid)->first();

        if (!$user) {
            $this->Flash->error(__('Impossible d\'assigner l\'utilisateur. Veuillez réessayer.'));
            return $this->redirect(['action' => 'index']);
        }        

        $userAgency = $this->UserAgencies->newEmptyEntity();
        $userCompany = $this->fetchTable('UserCompanies')->newEmptyEntity();

        if ($this->request->is('post')) {
            $userAgency = $this->UserAgencies->patchEntity($userAgency, $this->request->getData());
            
            // 2. Sécurisation des données injectées
            $userAgency->company_id = $companyId;
            $userCompany->company_id = $companyId;
            $userCompany->role_in_company = $userAgency->role_in_agency;
            $userAgency->user_id = $user->id;
            $userCompany->user_id = $user->id;
            $userAgency->assigned_by = $currentUser->id; // Correction orthographe : assigned_by
            $userCompany->assigned_by = $currentUser->id; // Correction orthographe : assigned_by
            $userAgency->assigned_at = \Cake\I18n\DateTime::now(); // Utilisation de DateTime (Cake 5)
            $userCompany->assigned_at = \Cake\I18n\DateTime::now(); // Utilisation de DateTime (Cake 5)


            if ($this->UserAgencies->save($userAgency)) {
                $agency = $this->UserAgencies->Agencies->get($userAgency->agency_id);
                $user->agency_id = $agency->id;
                $user->company_id = $agency->company_id;
                $user->agencies_assigned += 1;
                $user->companies_assigned += 1;
                $user->role_assigned += 1;

                $this->UserAgencies->Users->save($user);
                $this->fetchTable('UserCompanies')->save($userCompany);
                $this->Flash->success(__('L\'utilisateur a été assigné à l\'agence {0} avec succès.', $agency->code));
                return $this->redirect(['controller' => 'Users', 'action' => 'index']);
            }
            $this->Flash->error(__('Impossible d\'assigner l\'utilisateur. Veuillez réessayer.'));
        }

        // 3. Récupération des listes pour le formulaire
        // On ne liste que ce qui appartient à la compagnie actuelle
        $agencies = $this->UserAgencies->Agencies->find('list', [
            'limit' => 200,
            'keyField' => 'id',
            'valueField' => 'name'
        ])
        ->where(['Agencies.company_id' => $companyId])
        ->all();


        $this->set(compact('userAgency', 'agencies'));
    }

    public function add()
    {
        $userAgency = $this->UserAgencies->newEmptyEntity();
        if ($this->request->is('post')) {
            $userAgency = $this->UserAgencies->patchEntity($userAgency, $this->request->getData());
            if ($this->UserAgencies->save($userAgency)) {
                $this->Flash->success(__('The user agency has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user agency could not be saved. Please, try again.'));
        }
        $users = $this->UserAgencies->Users->find('list', limit: 200)->all();
        $agencies = $this->UserAgencies->Agencies->find('list', limit: 200)->all();
        $companies = $this->UserAgencies->Companies->find('list', limit: 200)->all();
        $this->set(compact('userAgency', 'users', 'agencies', 'companies'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User Agency id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $userAgency = $this->UserAgencies->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $userAgency = $this->UserAgencies->patchEntity($userAgency, $this->request->getData());
            if ($this->UserAgencies->save($userAgency)) {
                $this->Flash->success(__('The user agency has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user agency could not be saved. Please, try again.'));
        }
        $users = $this->UserAgencies->Users->find('list', limit: 200)->all();
        $agencies = $this->UserAgencies->Agencies->find('list', limit: 200)->all();
        $companies = $this->UserAgencies->Companies->find('list', limit: 200)->all();
        $this->set(compact('userAgency', 'users', 'agencies', 'companies'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User Agency id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $userAgency = $this->UserAgencies->get($id);
        if ($this->UserAgencies->delete($userAgency)) {
            $this->Flash->success(__('The user agency has been deleted.'));
        } else {
            $this->Flash->error(__('The user agency could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
