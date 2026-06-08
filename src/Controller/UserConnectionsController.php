<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * UserConnections Controller
 *
 * @property \App\Model\Table\UserConnectionsTable $UserConnections
 */
class UserConnectionsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->UserConnections->find()
            ->contain(['Users', 'Companies', 'Agencies']);
        $userConnections = $this->paginate($query);

        $this->set(compact('userConnections'));
    }

    /**
     * View method
     *
     * @param string|null $id User Connection id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $userConnection = $this->UserConnections->get($id, contain: ['Users', 'Companies', 'Agencies']);
        $this->set(compact('userConnection'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $userConnection = $this->UserConnections->newEmptyEntity();
        if ($this->request->is('post')) {
            $userConnection = $this->UserConnections->patchEntity($userConnection, $this->request->getData());
            if ($this->UserConnections->save($userConnection)) {
                $this->Flash->success(__('The user connection has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user connection could not be saved. Please, try again.'));
        }
        $users = $this->UserConnections->Users->find('list', limit: 200)->all();
        $companies = $this->UserConnections->Companies->find('list', limit: 200)->all();
        $agencies = $this->UserConnections->Agencies->find('list', limit: 200)->all();
        $this->set(compact('userConnection', 'users', 'companies', 'agencies'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User Connection id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $userConnection = $this->UserConnections->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $userConnection = $this->UserConnections->patchEntity($userConnection, $this->request->getData());
            if ($this->UserConnections->save($userConnection)) {
                $this->Flash->success(__('The user connection has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user connection could not be saved. Please, try again.'));
        }
        $users = $this->UserConnections->Users->find('list', limit: 200)->all();
        $companies = $this->UserConnections->Companies->find('list', limit: 200)->all();
        $agencies = $this->UserConnections->Agencies->find('list', limit: 200)->all();
        $this->set(compact('userConnection', 'users', 'companies', 'agencies'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User Connection id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $userConnection = $this->UserConnections->get($id);
        if ($this->UserConnections->delete($userConnection)) {
            $this->Flash->success(__('The user connection has been deleted.'));
        } else {
            $this->Flash->error(__('The user connection could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
