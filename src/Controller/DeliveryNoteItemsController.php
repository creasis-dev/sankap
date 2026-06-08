<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * DeliveryNoteItems Controller
 *
 * @property \App\Model\Table\DeliveryNoteItemsTable $DeliveryNoteItems
 */
class DeliveryNoteItemsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->DeliveryNoteItems->find()
            ->contain(['DeliveryNotes', 'Orders', 'OrderItems', 'Customers']);
        $deliveryNoteItems = $this->paginate($query);

        $this->set(compact('deliveryNoteItems'));
    }

    /**
     * View method
     *
     * @param string|null $id Delivery Note Item id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $deliveryNoteItem = $this->DeliveryNoteItems->get($id, contain: ['DeliveryNotes', 'Orders', 'OrderItems', 'Customers']);
        $this->set(compact('deliveryNoteItem'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $deliveryNoteItem = $this->DeliveryNoteItems->newEmptyEntity();
        if ($this->request->is('post')) {
            $deliveryNoteItem = $this->DeliveryNoteItems->patchEntity($deliveryNoteItem, $this->request->getData());
            if ($this->DeliveryNoteItems->save($deliveryNoteItem)) {
                $this->Flash->success(__('The delivery note item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The delivery note item could not be saved. Please, try again.'));
        }
        $deliveryNotes = $this->DeliveryNoteItems->DeliveryNotes->find('list', limit: 200)->all();
        $orders = $this->DeliveryNoteItems->Orders->find('list', limit: 200)->all();
        $orderItems = $this->DeliveryNoteItems->OrderItems->find('list', limit: 200)->all();
        $customers = $this->DeliveryNoteItems->Customers->find('list', limit: 200)->all();
        $this->set(compact('deliveryNoteItem', 'deliveryNotes', 'orders', 'orderItems', 'customers'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Delivery Note Item id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $deliveryNoteItem = $this->DeliveryNoteItems->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $deliveryNoteItem = $this->DeliveryNoteItems->patchEntity($deliveryNoteItem, $this->request->getData());
            if ($this->DeliveryNoteItems->save($deliveryNoteItem)) {
                $this->Flash->success(__('The delivery note item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The delivery note item could not be saved. Please, try again.'));
        }
        $deliveryNotes = $this->DeliveryNoteItems->DeliveryNotes->find('list', limit: 200)->all();
        $orders = $this->DeliveryNoteItems->Orders->find('list', limit: 200)->all();
        $orderItems = $this->DeliveryNoteItems->OrderItems->find('list', limit: 200)->all();
        $customers = $this->DeliveryNoteItems->Customers->find('list', limit: 200)->all();
        $this->set(compact('deliveryNoteItem', 'deliveryNotes', 'orders', 'orderItems', 'customers'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Delivery Note Item id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $deliveryNoteItem = $this->DeliveryNoteItems->get($id);
        if ($this->DeliveryNoteItems->delete($deliveryNoteItem)) {
            $this->Flash->success(__('The delivery note item has been deleted.'));
        } else {
            $this->Flash->error(__('The delivery note item could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
