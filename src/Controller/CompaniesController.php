<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\i18n\FrozenTime;
use Cake\Utility\Text;

/**
 * Companies Controller
 *
 * @property \App\Model\Table\CompaniesTable $Companies
 */
class CompaniesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        // $companyId = $this->request->getSession()->read('Config.company_id');
        // debug($companyId);
        // exit;
        $query = $this->Companies->find()
            ->contain(['Owners']);
        $companies = $this->paginate($query);

        $this->set(compact('companies'));
    }

    /**
     * View method
     *
     * @param string|null $id Company id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $company = $this->Companies->get($id, contain: ['Owners', 'Agencies', 'AgenciesProducts', 'AgencyFinances', 'CompanyFinances', 'Ingredients', 'ProductionSessions', 'Productions', 'Products', 'Recipes', 'UserConnections', 'Users']);
        $this->set(compact('company'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    
    public function add()
    {
        if (!$this->userCan(['create_company'])) {
            $this->Flash->error('Accès refusé.');
            return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
        }

        $thisUser = $this->Authentication->getIdentity()->getOriginalData();
               
        $company = $this->Companies->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();

            if (strlen($data['password']) > 3 && $data['password'] === $data['confirm_password']) {
                $data['owner_name'] = $data['last_name'] . ' ' . $data['first_name'];
                $data['owner_email'] = $data['email'];
                $data['city'] = 'Yaoundé';

                // le proprietaire
                $Users = $this->fetchTable('Users');
                $user = $Users->newEmptyEntity();
                $user->first_name = $data['first_name'];
                $user->last_name = $data['last_name'];
                $user->username = $data['username'];
                $user->email = $data['email'];
                $user->password = $data['password'];
                $user->role = 'owner';
                $user->companies_assigned = $user->companies_assigned + 1;
                $user->roles_assigned = $user->roles_assigned + 1;
                $user->created_by = $thisUser->id;
                // la compagnie
                $company = $this->Companies->patchEntity($company, $data);
                $company->owner_id = $user->id;
                $company->logo_url = 'logo.png';
                $company->created_by = $thisUser->id;
                $company->created = FrozenTime::now();
                // la liaison utilisateur entreprise
                $UserCompanies = $this->fetchTable('UserCompanies');
                $UserCompany = $UserCompanies->newEmptyEntity();
                $UserCompany->created_by = $thisUser->id;
                $UserCompany->assigned_by = $thisUser->id;
                $UserCompany->created = FrozenTime::now();
                $UserCompany->assigned_at = $UserCompany->created;
                $UserCompany->role_in_company = 'owner';

                if ($this->Companies->save($company)) {
                    $user->company_id = $company->id;
                    $user->current_company_id = $company->id;
                    $Users->save($user);

                    $UserCompany->company_id = $company->id;
                    $UserCompany->user_id = $user->id;
                    $UserCompanies->save($UserCompany);

                    $this->Flash->success(__('L\'entreprise a été crée.'));

                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__('L\'entreprise n\'a pas pu être sauvée. Veuillez réessayer..'));

            }
            $this->Flash->error(__('Vos mots de passes ne correspondent pas. vérifiez-les puis, reéssayez de nouveau')); 
        }
        $this->set(compact('company'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Company id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $company = $this->Companies->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $company = $this->Companies->patchEntity($company, $this->request->getData());
            if ($this->Companies->save($company)) {
                $this->Flash->success(__('The company has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The company could not be saved. Please, try again.'));
        }
        $owners = $this->Companies->Owners->find('list', limit: 200)->all();
        $this->set(compact('company', 'owners'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Company id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $company = $this->Companies->get($id);
        if ($this->Companies->delete($company)) {
            $this->Flash->success(__('The company has been deleted.'));
        } else {
            $this->Flash->error(__('The company could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
