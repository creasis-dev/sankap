<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ProductionsIngredients Controller
 *
 * @property \App\Model\Table\ProductionsIngredientsTable $ProductionsIngredients
 */
class ProductionsIngredientsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->ProductionsIngredients->find()
            ->contain(['Productions', 'Ingredients']);
        $productionsIngredients = $this->paginate($query);

        $this->set(compact('productionsIngredients'));
    }

    /**
     * View method
     *
     * @param string|null $id Productions Ingredient id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $productionsIngredient = $this->ProductionsIngredients->get($id, contain: ['Productions', 'Ingredients']);
        $this->set(compact('productionsIngredient'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $productionsIngredient = $this->ProductionsIngredients->newEmptyEntity();
        if ($this->request->is('post')) {
            $productionsIngredient = $this->ProductionsIngredients->patchEntity($productionsIngredient, $this->request->getData());
            if ($this->ProductionsIngredients->save($productionsIngredient)) {
                $this->Flash->success(__('The productions ingredient has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The productions ingredient could not be saved. Please, try again.'));
        }
        $productions = $this->ProductionsIngredients->Productions->find('list', limit: 200)->all();
        $ingredients = $this->ProductionsIngredients->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('productionsIngredient', 'productions', 'ingredients'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Productions Ingredient id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $productionsIngredient = $this->ProductionsIngredients->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $productionsIngredient = $this->ProductionsIngredients->patchEntity($productionsIngredient, $this->request->getData());
            if ($this->ProductionsIngredients->save($productionsIngredient)) {
                $this->Flash->success(__('The productions ingredient has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The productions ingredient could not be saved. Please, try again.'));
        }
        $productions = $this->ProductionsIngredients->Productions->find('list', limit: 200)->all();
        $ingredients = $this->ProductionsIngredients->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('productionsIngredient', 'productions', 'ingredients'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Productions Ingredient id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $productionsIngredient = $this->ProductionsIngredients->get($id);
        if ($this->ProductionsIngredients->delete($productionsIngredient)) {
            $this->Flash->success(__('The productions ingredient has been deleted.'));
        } else {
            $this->Flash->error(__('The productions ingredient could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
