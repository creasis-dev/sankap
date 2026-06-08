<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * IngredientTransferItems Controller
 *
 * @property \App\Model\Table\IngredientTransferItemsTable $IngredientTransferItems
 */
class IngredientTransferItemsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->IngredientTransferItems->find()
            ->contain(['IngredientTransfers', 'Ingredients']);
        $ingredientTransferItems = $this->paginate($query);

        $this->set(compact('ingredientTransferItems'));
    }

    /**
     * View method
     *
     * @param string|null $id Ingredient Transfer Item id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $ingredientTransferItem = $this->IngredientTransferItems->get($id, contain: ['IngredientTransfers', 'Ingredients']);
        $this->set(compact('ingredientTransferItem'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $ingredientTransferItem = $this->IngredientTransferItems->newEmptyEntity();
        if ($this->request->is('post')) {
            $ingredientTransferItem = $this->IngredientTransferItems->patchEntity($ingredientTransferItem, $this->request->getData());
            if ($this->IngredientTransferItems->save($ingredientTransferItem)) {
                $this->Flash->success(__('The ingredient transfer item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The ingredient transfer item could not be saved. Please, try again.'));
        }
        $ingredientTransfers = $this->IngredientTransferItems->IngredientTransfers->find('list', limit: 200)->all();
        $ingredients = $this->IngredientTransferItems->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('ingredientTransferItem', 'ingredientTransfers', 'ingredients'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Ingredient Transfer Item id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $ingredientTransferItem = $this->IngredientTransferItems->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $ingredientTransferItem = $this->IngredientTransferItems->patchEntity($ingredientTransferItem, $this->request->getData());
            if ($this->IngredientTransferItems->save($ingredientTransferItem)) {
                $this->Flash->success(__('The ingredient transfer item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The ingredient transfer item could not be saved. Please, try again.'));
        }
        $ingredientTransfers = $this->IngredientTransferItems->IngredientTransfers->find('list', limit: 200)->all();
        $ingredients = $this->IngredientTransferItems->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('ingredientTransferItem', 'ingredientTransfers', 'ingredients'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Ingredient Transfer Item id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $ingredientTransferItem = $this->IngredientTransferItems->get($id);
        if ($this->IngredientTransferItems->delete($ingredientTransferItem)) {
            $this->Flash->success(__('The ingredient transfer item has been deleted.'));
        } else {
            $this->Flash->error(__('The ingredient transfer item could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
