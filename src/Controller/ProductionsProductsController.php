<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ProductionsProducts Controller
 *
 * @property \App\Model\Table\ProductionsProductsTable $ProductionsProducts
 */
class ProductionsProductsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->ProductionsProducts->find()
            ->contain(['Productions', 'Products']);
        $productionsProducts = $this->paginate($query);

        $this->set(compact('productionsProducts'));
    }

    /**
     * View method
     *
     * @param string|null $id Productions Product id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $productionsProduct = $this->ProductionsProducts->get($id, contain: ['Productions', 'Products']);
        $this->set(compact('productionsProduct'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $productionsProduct = $this->ProductionsProducts->newEmptyEntity();
        if ($this->request->is('post')) {
            $productionsProduct = $this->ProductionsProducts->patchEntity($productionsProduct, $this->request->getData());
            if ($this->ProductionsProducts->save($productionsProduct)) {
                $this->Flash->success(__('The productions product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The productions product could not be saved. Please, try again.'));
        }
        $productions = $this->ProductionsProducts->Productions->find('list', limit: 200)->all();
        $products = $this->ProductionsProducts->Products->find('list', limit: 200)->all();
        $this->set(compact('productionsProduct', 'productions', 'products'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Productions Product id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $productionsProduct = $this->ProductionsProducts->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $productionsProduct = $this->ProductionsProducts->patchEntity($productionsProduct, $this->request->getData());
            if ($this->ProductionsProducts->save($productionsProduct)) {
                $this->Flash->success(__('The productions product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The productions product could not be saved. Please, try again.'));
        }
        $productions = $this->ProductionsProducts->Productions->find('list', limit: 200)->all();
        $products = $this->ProductionsProducts->Products->find('list', limit: 200)->all();
        $this->set(compact('productionsProduct', 'productions', 'products'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Productions Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $productionsProduct = $this->ProductionsProducts->get($id);
        if ($this->ProductionsProducts->delete($productionsProduct)) {
            $this->Flash->success(__('The productions product has been deleted.'));
        } else {
            $this->Flash->error(__('The productions product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
