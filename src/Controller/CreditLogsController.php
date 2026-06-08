<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * CreditLogs Controller
 *
 * @property \App\Model\Table\CreditLogsTable $CreditLogs
 */
class CreditLogsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->CreditLogs->find()
            ->contain(['Companies', 'Agencies', 'Customers', 'Payments', 'Users']);
        $creditLogs = $this->paginate($query);

        $this->set(compact('creditLogs'));
    }

    /**
     * View method
     *
     * @param string|null $id Credit Log id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $creditLog = $this->CreditLogs->get($id, contain: ['Companies', 'Agencies', 'Customers', 'Payments', 'Users']);
        $this->set(compact('creditLog'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $creditLog = $this->CreditLogs->newEmptyEntity();
        if ($this->request->is('post')) {
            $creditLog = $this->CreditLogs->patchEntity($creditLog, $this->request->getData());
            if ($this->CreditLogs->save($creditLog)) {
                $this->Flash->success(__('The credit log has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The credit log could not be saved. Please, try again.'));
        }
        $companies = $this->CreditLogs->Companies->find('list', limit: 200)->all();
        $agencies = $this->CreditLogs->Agencies->find('list', limit: 200)->all();
        $customers = $this->CreditLogs->Customers->find('list', limit: 200)->all();
        $payments = $this->CreditLogs->Payments->find('list', limit: 200)->all();
        $users = $this->CreditLogs->Users->find('list', limit: 200)->all();
        $this->set(compact('creditLog', 'companies', 'agencies', 'customers', 'payments', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Credit Log id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $creditLog = $this->CreditLogs->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $creditLog = $this->CreditLogs->patchEntity($creditLog, $this->request->getData());
            if ($this->CreditLogs->save($creditLog)) {
                $this->Flash->success(__('The credit log has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The credit log could not be saved. Please, try again.'));
        }
        $companies = $this->CreditLogs->Companies->find('list', limit: 200)->all();
        $agencies = $this->CreditLogs->Agencies->find('list', limit: 200)->all();
        $customers = $this->CreditLogs->Customers->find('list', limit: 200)->all();
        $payments = $this->CreditLogs->Payments->find('list', limit: 200)->all();
        $users = $this->CreditLogs->Users->find('list', limit: 200)->all();
        $this->set(compact('creditLog', 'companies', 'agencies', 'customers', 'payments', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Credit Log id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $creditLog = $this->CreditLogs->get($id);
        if ($this->CreditLogs->delete($creditLog)) {
            $this->Flash->success(__('The credit log has been deleted.'));
        } else {
            $this->Flash->error(__('The credit log could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
