<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * SupplyDeliveries Controller
 *
 * @property \App\Model\Table\SupplyDeliveriesTable $SupplyDeliveries
 */
class SupplyDeliveriesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->SupplyDeliveries->find()
            ->contain(['SupplyOrders']);
        $supplyDeliveries = $this->paginate($query);

        $this->set(compact('supplyDeliveries'));
    }

    /**
     * View method
     *
     * @param string|null $id Supply Delivery id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $supplyDelivery = $this->SupplyDeliveries->get($id, contain: ['SupplyOrders', 'SupplyDeliveryItems']);
        $this->set(compact('supplyDelivery'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $supplyDelivery = $this->SupplyDeliveries->newEmptyEntity();
        if ($this->request->is('post')) {
            $supplyDelivery = $this->SupplyDeliveries->patchEntity($supplyDelivery, $this->request->getData());
            if ($this->SupplyDeliveries->save($supplyDelivery)) {
                $this->Flash->success(__('The supply delivery has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The supply delivery could not be saved. Please, try again.'));
        }
        $supplyOrders = $this->SupplyDeliveries->SupplyOrders->find('list', limit: 200)->all();
        $this->set(compact('supplyDelivery', 'supplyOrders'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Supply Delivery id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $supplyDelivery = $this->SupplyDeliveries->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $supplyDelivery = $this->SupplyDeliveries->patchEntity($supplyDelivery, $this->request->getData());
            if ($this->SupplyDeliveries->save($supplyDelivery)) {
                $this->Flash->success(__('The supply delivery has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The supply delivery could not be saved. Please, try again.'));
        }
        $supplyOrders = $this->SupplyDeliveries->SupplyOrders->find('list', limit: 200)->all();
        $this->set(compact('supplyDelivery', 'supplyOrders'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Supply Delivery id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $supplyDelivery = $this->SupplyDeliveries->get($id);
        if ($this->SupplyDeliveries->delete($supplyDelivery)) {
            $this->Flash->success(__('The supply delivery has been deleted.'));
        } else {
            $this->Flash->error(__('The supply delivery could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
