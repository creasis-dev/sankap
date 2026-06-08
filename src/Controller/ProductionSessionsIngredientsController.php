<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ProductionSessionsIngredients Controller
 *
 * @property \App\Model\Table\ProductionSessionsIngredientsTable $ProductionSessionsIngredients
 */
class ProductionSessionsIngredientsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->ProductionSessionsIngredients->find()
            ->contain(['ProductionSessions', 'Ingredients']);
        $productionSessionsIngredients = $this->paginate($query);

        $this->set(compact('productionSessionsIngredients'));
    }

    /**
     * View method
     *
     * @param string|null $id Production Sessions Ingredient id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $productionSessionsIngredient = $this->ProductionSessionsIngredients->get($id, contain: ['ProductionSessions', 'Ingredients']);
        $this->set(compact('productionSessionsIngredient'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $productionSessionsIngredient = $this->ProductionSessionsIngredients->newEmptyEntity();
        if ($this->request->is('post')) {
            $productionSessionsIngredient = $this->ProductionSessionsIngredients->patchEntity($productionSessionsIngredient, $this->request->getData());
            if ($this->ProductionSessionsIngredients->save($productionSessionsIngredient)) {
                $this->Flash->success(__('The production sessions ingredient has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The production sessions ingredient could not be saved. Please, try again.'));
        }
        $productionSessions = $this->ProductionSessionsIngredients->ProductionSessions->find('list', limit: 200)->all();
        $ingredients = $this->ProductionSessionsIngredients->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('productionSessionsIngredient', 'productionSessions', 'ingredients'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Production Sessions Ingredient id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $productionSessionsIngredient = $this->ProductionSessionsIngredients->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $productionSessionsIngredient = $this->ProductionSessionsIngredients->patchEntity($productionSessionsIngredient, $this->request->getData());
            if ($this->ProductionSessionsIngredients->save($productionSessionsIngredient)) {
                $this->Flash->success(__('The production sessions ingredient has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The production sessions ingredient could not be saved. Please, try again.'));
        }
        $productionSessions = $this->ProductionSessionsIngredients->ProductionSessions->find('list', limit: 200)->all();
        $ingredients = $this->ProductionSessionsIngredients->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('productionSessionsIngredient', 'productionSessions', 'ingredients'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Production Sessions Ingredient id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $productionSessionsIngredient = $this->ProductionSessionsIngredients->get($id);
        if ($this->ProductionSessionsIngredients->delete($productionSessionsIngredient)) {
            $this->Flash->success(__('The production sessions ingredient has been deleted.'));
        } else {
            $this->Flash->error(__('The production sessions ingredient could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
