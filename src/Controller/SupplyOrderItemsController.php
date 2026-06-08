<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * SupplyOrderItems Controller
 *
 * @property \App\Model\Table\SupplyOrderItemsTable $SupplyOrderItems
 */
class SupplyOrderItemsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->SupplyOrderItems->find()
            ->contain(['SupplyOrders', 'Ingredients']);
        $supplyOrderItems = $this->paginate($query);

        $this->set(compact('supplyOrderItems'));
    }

    /**
     * View method
     *
     * @param string|null $id Supply Order Item id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $supplyOrderItem = $this->SupplyOrderItems->get($id, contain: ['SupplyOrders', 'Ingredients']);
        $this->set(compact('supplyOrderItem'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $supplyOrderItem = $this->SupplyOrderItems->newEmptyEntity();
        if ($this->request->is('post')) {
            $supplyOrderItem = $this->SupplyOrderItems->patchEntity($supplyOrderItem, $this->request->getData());
            if ($this->SupplyOrderItems->save($supplyOrderItem)) {
                $this->Flash->success(__('The supply order item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The supply order item could not be saved. Please, try again.'));
        }
        $supplyOrders = $this->SupplyOrderItems->SupplyOrders->find('list', limit: 200)->all();
        $ingredients = $this->SupplyOrderItems->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('supplyOrderItem', 'supplyOrders', 'ingredients'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Supply Order Item id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $supplyOrderItem = $this->SupplyOrderItems->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $supplyOrderItem = $this->SupplyOrderItems->patchEntity($supplyOrderItem, $this->request->getData());
            if ($this->SupplyOrderItems->save($supplyOrderItem)) {
                $this->Flash->success(__('The supply order item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The supply order item could not be saved. Please, try again.'));
        }
        $supplyOrders = $this->SupplyOrderItems->SupplyOrders->find('list', limit: 200)->all();
        $ingredients = $this->SupplyOrderItems->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('supplyOrderItem', 'supplyOrders', 'ingredients'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Supply Order Item id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $supplyOrderItem = $this->SupplyOrderItems->get($id);
        if ($this->SupplyOrderItems->delete($supplyOrderItem)) {
            $this->Flash->success(__('The supply order item has been deleted.'));
        } else {
            $this->Flash->error(__('The supply order item could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
