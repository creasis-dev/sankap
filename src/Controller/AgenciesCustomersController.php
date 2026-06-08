<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * AgenciesCustomers Controller
 *
 * @property \App\Model\Table\AgenciesCustomersTable $AgenciesCustomers
 */
class AgenciesCustomersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->AgenciesCustomers->find()
            ->contain(['Companies', 'Agencies', 'Customers']);
        $agenciesCustomers = $this->paginate($query);

        $this->set(compact('agenciesCustomers'));
    }

    /**
     * View method
     *
     * @param string|null $id Agencies Customer id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $agenciesCustomer = $this->AgenciesCustomers->get($id, contain: ['Companies', 'Agencies', 'Customers']);
        $this->set(compact('agenciesCustomer'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $agenciesCustomer = $this->AgenciesCustomers->newEmptyEntity();
        if ($this->request->is('post')) {
            $agenciesCustomer = $this->AgenciesCustomers->patchEntity($agenciesCustomer, $this->request->getData());
            if ($this->AgenciesCustomers->save($agenciesCustomer)) {
                $this->Flash->success(__('The agencies customer has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The agencies customer could not be saved. Please, try again.'));
        }
        $companies = $this->AgenciesCustomers->Companies->find('list', limit: 200)->all();
        $agencies = $this->AgenciesCustomers->Agencies->find('list', limit: 200)->all();
        $customers = $this->AgenciesCustomers->Customers->find('list', limit: 200)->all();
        $this->set(compact('agenciesCustomer', 'companies', 'agencies', 'customers'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Agencies Customer id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $agenciesCustomer = $this->AgenciesCustomers->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $agenciesCustomer = $this->AgenciesCustomers->patchEntity($agenciesCustomer, $this->request->getData());
            if ($this->AgenciesCustomers->save($agenciesCustomer)) {
                $this->Flash->success(__('The agencies customer has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The agencies customer could not be saved. Please, try again.'));
        }
        $companies = $this->AgenciesCustomers->Companies->find('list', limit: 200)->all();
        $agencies = $this->AgenciesCustomers->Agencies->find('list', limit: 200)->all();
        $customers = $this->AgenciesCustomers->Customers->find('list', limit: 200)->all();
        $this->set(compact('agenciesCustomer', 'companies', 'agencies', 'customers'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Agencies Customer id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $agenciesCustomer = $this->AgenciesCustomers->get($id);
        if ($this->AgenciesCustomers->delete($agenciesCustomer)) {
            $this->Flash->success(__('The agencies customer has been deleted.'));
        } else {
            $this->Flash->error(__('The agencies customer could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
