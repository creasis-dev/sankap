<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * SupplyDeliveryItems Controller
 *
 * @property \App\Model\Table\SupplyDeliveryItemsTable $SupplyDeliveryItems
 */
class SupplyDeliveryItemsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->SupplyDeliveryItems->find()
            ->contain(['SupplyDeliveries', 'Ingredients']);
        $supplyDeliveryItems = $this->paginate($query);

        $this->set(compact('supplyDeliveryItems'));
    }

    /**
     * View method
     *
     * @param string|null $id Supply Delivery Item id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $supplyDeliveryItem = $this->SupplyDeliveryItems->get($id, contain: ['SupplyDeliveries', 'Ingredients']);
        $this->set(compact('supplyDeliveryItem'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $supplyDeliveryItem = $this->SupplyDeliveryItems->newEmptyEntity();
        if ($this->request->is('post')) {
            $supplyDeliveryItem = $this->SupplyDeliveryItems->patchEntity($supplyDeliveryItem, $this->request->getData());
            if ($this->SupplyDeliveryItems->save($supplyDeliveryItem)) {
                $this->Flash->success(__('The supply delivery item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The supply delivery item could not be saved. Please, try again.'));
        }
        $supplyDeliveries = $this->SupplyDeliveryItems->SupplyDeliveries->find('list', limit: 200)->all();
        $ingredients = $this->SupplyDeliveryItems->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('supplyDeliveryItem', 'supplyDeliveries', 'ingredients'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Supply Delivery Item id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $supplyDeliveryItem = $this->SupplyDeliveryItems->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $supplyDeliveryItem = $this->SupplyDeliveryItems->patchEntity($supplyDeliveryItem, $this->request->getData());
            if ($this->SupplyDeliveryItems->save($supplyDeliveryItem)) {
                $this->Flash->success(__('The supply delivery item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The supply delivery item could not be saved. Please, try again.'));
        }
        $supplyDeliveries = $this->SupplyDeliveryItems->SupplyDeliveries->find('list', limit: 200)->all();
        $ingredients = $this->SupplyDeliveryItems->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('supplyDeliveryItem', 'supplyDeliveries', 'ingredients'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Supply Delivery Item id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $supplyDeliveryItem = $this->SupplyDeliveryItems->get($id);
        if ($this->SupplyDeliveryItems->delete($supplyDeliveryItem)) {
            $this->Flash->success(__('The supply delivery item has been deleted.'));
        } else {
            $this->Flash->error(__('The supply delivery item could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
