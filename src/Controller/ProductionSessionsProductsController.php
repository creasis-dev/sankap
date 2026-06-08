<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ProductionSessionsProducts Controller
 *
 * @property \App\Model\Table\ProductionSessionsProductsTable $ProductionSessionsProducts
 */
class ProductionSessionsProductsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->ProductionSessionsProducts->find()
            ->contain(['ProductionSessions', 'Products']);
        $productionSessionsProducts = $this->paginate($query);

        $this->set(compact('productionSessionsProducts'));
    }

    /**
     * View method
     *
     * @param string|null $id Production Sessions Product id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $productionSessionsProduct = $this->ProductionSessionsProducts->get($id, contain: ['ProductionSessions', 'Products']);
        $this->set(compact('productionSessionsProduct'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $productionSessionsProduct = $this->ProductionSessionsProducts->newEmptyEntity();
        if ($this->request->is('post')) {
            $productionSessionsProduct = $this->ProductionSessionsProducts->patchEntity($productionSessionsProduct, $this->request->getData());
            if ($this->ProductionSessionsProducts->save($productionSessionsProduct)) {
                $this->Flash->success(__('The production sessions product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The production sessions product could not be saved. Please, try again.'));
        }
        $productionSessions = $this->ProductionSessionsProducts->ProductionSessions->find('list', limit: 200)->all();
        $products = $this->ProductionSessionsProducts->Products->find('list', limit: 200)->all();
        $this->set(compact('productionSessionsProduct', 'productionSessions', 'products'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Production Sessions Product id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $productionSessionsProduct = $this->ProductionSessionsProducts->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $productionSessionsProduct = $this->ProductionSessionsProducts->patchEntity($productionSessionsProduct, $this->request->getData());
            if ($this->ProductionSessionsProducts->save($productionSessionsProduct)) {
                $this->Flash->success(__('The production sessions product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The production sessions product could not be saved. Please, try again.'));
        }
        $productionSessions = $this->ProductionSessionsProducts->ProductionSessions->find('list', limit: 200)->all();
        $products = $this->ProductionSessionsProducts->Products->find('list', limit: 200)->all();
        $this->set(compact('productionSessionsProduct', 'productionSessions', 'products'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Production Sessions Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $productionSessionsProduct = $this->ProductionSessionsProducts->get($id);
        if ($this->ProductionSessionsProducts->delete($productionSessionsProduct)) {
            $this->Flash->success(__('The production sessions product has been deleted.'));
        } else {
            $this->Flash->error(__('The production sessions product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
