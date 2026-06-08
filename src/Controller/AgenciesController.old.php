<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\i18n\FrozenTime;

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

        $this->set(compact('agencies'));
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
        $agency = $this->Agencies->get($uuid, contain: ['Companies', 'Managers', 'Products', 'AgencyFinances', 'ProductionSessions', 'Productions', 'Recipes', 'UserConnections', 'Users']);
        $this->set(compact('agency'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    
    public function add($company_uuid = null)
    {
        // if (!$this->userCan(['create_agency'])) {
        //     $this->Flash->error('Accès refusé.');
        //     return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
        // }

        $thisUser = $this->Authentication->getIdentity()->getOriginalData();
              
        $agency = $this->Agencies->newEmptyEntity();

        if (is_null($company_uuid)) {
            $companies = $this->Agencies->Companies->find('list', limit: 200)->all();
            $this->set(compact('agency', 'companies'));
        } else {  
            $company = $this->Agencies->Companies->findByUuid($company_uuid)->first();
            $agency->company_id = $company->id;
            $this->set(compact('agency', 'company'));
        }
        
        
        if ($this->request->is('post')) {
            $data = $this->request->getData();

            if (strlen($data['password']) > 3 && $data['password'] === $data['confirm_password']) {
                $data['manager_name'] = $data['last_name'] . ' ' . $data['first_name'];
                $data['owner_email'] = $data['email'];
                $data['city'] = 'Yaoundé';
                // le manager
                $Users = $this->fetchTable('Users');
                $user = $Users->newEmptyEntity();
                $user->first_name = $data['first_name'];
                $user->last_name = $data['last_name'];
                $user->username = $data['username'];
                $user->email = $data['email'];
                $user->password = $data['password'];
                $user->role = 'manager';
                $user->agencies_assigned = 1;
                $user->companies_assigned = 1;
                $user->roles_assigned = 1;
                $user->created_by = $thisUser->id;
                // l'agence
                $agency = $this->Agencies->patchEntity($agency, $data);
                $agency->created_by = $thisUser->id;
                // la liaison agence utilisateur
                $Users->save($user);                
                $agency->manager_id = $user->id;
                // on enregistre
                // agence
                if ($this->Agencies->save($agency)) {
                    // on ajuste le compte utilisateur
                    $user = $Users->get($user->id);
                    $user->agency_id = $agency->id;
                    $user->company_id = $agency->company_id;
                    $Users->save($user);                
                    // on le lie a la companie
                    $UserCompanies = $this->fetchTable('UserCompanies');
                    $UserCompany = $UserCompanies->newEmptyEntity();
                    $UserCompany->user_id = $user->id;
                    $UserCompany->created_by = $thisUser->id;
                    $UserCompany->assigned_at = FrozenTime::now();
                    $UserCompany->assigned_by = $thisUser->id;
                    $UserCompany->role_in_company = 'manager';
                    $UserCompany->company_id = $agency->company_id;
                    // on lie user et agence
                    $UserAgencies = $this->fetchTable('UserAgencies');
                    $UserAgency = $UserAgencies->newEmptyEntity();
                    $UserAgency->user_id = $user->id;
                    $UserAgency->agency_id = $agency->id;
                    $UserAgency->company_id = $agency->company_id;
                    $UserAgency->created_by = $thisUser->id;
                    $UserAgency->assigned_at = FrozenTime::now();
                    $UserAgency->role_in_agency = 'manager';
                    $UserAgency->company_id = $company->id;
                    // on enregistre les liens
                    $UserCompanies->save($UserCompany);
                    $UserAgencies->save($UserAgency);

                    $this->Flash->success(__('L\'agence a été enregistré.'));
                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__('L\'agence ne peut etre enregistré. Please, try again.'));

            }
            $this->Flash->error(__('Vos mots de passes ne correspondent pas. vérifiez-les puis, reéssayez de nouveau')); 
            // debug($data);
            // exit;
        }
    }

    /**
     * Edit method
     *
     * @param string|null $id Agency id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $agency = $this->Agencies->get($id, contain: ['Products']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $agency = $this->Agencies->patchEntity($agency, $this->request->getData());
            if ($this->Agencies->save($agency)) {
                $this->Flash->success(__('The agency has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The agency could not be saved. Please, try again.'));
        }
        $companies = $this->Agencies->Companies->find('list', limit: 200)->all();
        $managers = $this->Agencies->Managers->find('list', limit: 200)->all();
        $products = $this->Agencies->Products->find('list', limit: 200)->all();
        $this->set(compact('agency', 'companies', 'managers', 'products'));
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
