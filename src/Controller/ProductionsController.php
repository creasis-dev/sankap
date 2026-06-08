<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Productions Controller
 *
 * @property \App\Model\Table\ProductionsTable $Productions
 */
class ProductionsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Productions->find()
            ->contain(['Companies', 'Agencies', 'Users', 'ProductionSessions']);
        $productions = $this->paginate($query);

        $this->set(compact('productions'));
    }

    /**
     * Vue détaillée d'une production spécifique (fournée)
     */
    public function view($uuid = null)
    {
        $production = $this->Productions->find()
            ->where(['Productions.uuid' => $uuid])
            ->contain([
                'Users', 
                'Agencies', 
                'ProductionSessions',
                'ProductionsProducts.Products',
                'ProductionsIngredients.Ingredients'
            ])
            ->firstOrFail();

        $this->set(compact('production'));
    }



    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $production = $this->Productions->newEmptyEntity();
        if ($this->request->is('post')) {
            $production = $this->Productions->patchEntity($production, $this->request->getData());
            if ($this->Productions->save($production)) {
                $this->Flash->success(__('The production has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The production could not be saved. Please, try again.'));
        }
        $companies = $this->Productions->Companies->find('list', limit: 200)->all();
        $agencies = $this->Productions->Agencies->find('list', limit: 200)->all();
        $users = $this->Productions->Users->find('list', limit: 200)->all();
        $productionSessions = $this->Productions->ProductionSessions->find('list', limit: 200)->all();
        $ingredients = $this->Productions->Ingredients->find('list', limit: 200)->all();
        $products = $this->Productions->Products->find('list', limit: 200)->all();
        $this->set(compact('production', 'companies', 'agencies', 'users', 'productionSessions', 'ingredients', 'products'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Production id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $production = $this->Productions->get($id, contain: ['Ingredients', 'Products']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $production = $this->Productions->patchEntity($production, $this->request->getData());
            if ($this->Productions->save($production)) {
                $this->Flash->success(__('The production has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The production could not be saved. Please, try again.'));
        }
        $companies = $this->Productions->Companies->find('list', limit: 200)->all();
        $agencies = $this->Productions->Agencies->find('list', limit: 200)->all();
        $users = $this->Productions->Users->find('list', limit: 200)->all();
        $productionSessions = $this->Productions->ProductionSessions->find('list', limit: 200)->all();
        $ingredients = $this->Productions->Ingredients->find('list', limit: 200)->all();
        $products = $this->Productions->Products->find('list', limit: 200)->all();
        $this->set(compact('production', 'companies', 'agencies', 'users', 'productionSessions', 'ingredients', 'products'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Production id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $production = $this->Productions->get($id);
        if ($this->Productions->delete($production)) {
            $this->Flash->success(__('The production has been deleted.'));
        } else {
            $this->Flash->error(__('The production could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
