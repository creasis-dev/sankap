<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * UserCompanies Controller
 *
 * @property \App\Model\Table\UserCompaniesTable $UserCompanies
 */
class UserCompaniesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->UserCompanies->find()
            ->contain(['Users', 'Companies']);
        $userCompanies = $this->paginate($query);

        $this->set(compact('userCompanies'));
    }

    /**
     * View method
     *
     * @param string|null $id User Company id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $userCompany = $this->UserCompanies->get($id, contain: ['Users', 'Companies']);
        $this->set(compact('userCompany'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $userCompany = $this->UserCompanies->newEmptyEntity();
        if ($this->request->is('post')) {
            $userCompany = $this->UserCompanies->patchEntity($userCompany, $this->request->getData());
            if ($this->UserCompanies->save($userCompany)) {
                $this->Flash->success(__('The user company has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user company could not be saved. Please, try again.'));
        }
        $users = $this->UserCompanies->Users->find('list', limit: 200)->all();
        $companies = $this->UserCompanies->Companies->find('list', limit: 200)->all();
        $this->set(compact('userCompany', 'users', 'companies'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User Company id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $userCompany = $this->UserCompanies->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $userCompany = $this->UserCompanies->patchEntity($userCompany, $this->request->getData());
            if ($this->UserCompanies->save($userCompany)) {
                $this->Flash->success(__('The user company has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user company could not be saved. Please, try again.'));
        }
        $users = $this->UserCompanies->Users->find('list', limit: 200)->all();
        $companies = $this->UserCompanies->Companies->find('list', limit: 200)->all();
        $this->set(compact('userCompany', 'users', 'companies'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User Company id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $userCompany = $this->UserCompanies->get($id);
        if ($this->UserCompanies->delete($userCompany)) {
            $this->Flash->success(__('The user company has been deleted.'));
        } else {
            $this->Flash->error(__('The user company could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
