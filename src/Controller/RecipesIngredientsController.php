<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * RecipesIngredients Controller
 *
 * @property \App\Model\Table\RecipesIngredientsTable $RecipesIngredients
 */
class RecipesIngredientsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->RecipesIngredients->find()
            ->contain(['Recipes', 'Ingredients']);
        $recipesIngredients = $this->paginate($query);

        $this->set(compact('recipesIngredients'));
    }

    /**
     * View method
     *
     * @param string|null $id Recipes Ingredient id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $recipesIngredient = $this->RecipesIngredients->get($id, contain: ['Recipes', 'Ingredients']);
        $this->set(compact('recipesIngredient'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $recipesIngredient = $this->RecipesIngredients->newEmptyEntity();
        if ($this->request->is('post')) {
            $recipesIngredient = $this->RecipesIngredients->patchEntity($recipesIngredient, $this->request->getData());
            if ($this->RecipesIngredients->save($recipesIngredient)) {
                $this->Flash->success(__('The recipes ingredient has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The recipes ingredient could not be saved. Please, try again.'));
        }
        $recipes = $this->RecipesIngredients->Recipes->find('list', limit: 200)->all();
        $ingredients = $this->RecipesIngredients->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('recipesIngredient', 'recipes', 'ingredients'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Recipes Ingredient id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $recipesIngredient = $this->RecipesIngredients->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $recipesIngredient = $this->RecipesIngredients->patchEntity($recipesIngredient, $this->request->getData());
            if ($this->RecipesIngredients->save($recipesIngredient)) {
                $this->Flash->success(__('The recipes ingredient has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The recipes ingredient could not be saved. Please, try again.'));
        }
        $recipes = $this->RecipesIngredients->Recipes->find('list', limit: 200)->all();
        $ingredients = $this->RecipesIngredients->Ingredients->find('list', limit: 200)->all();
        $this->set(compact('recipesIngredient', 'recipes', 'ingredients'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Recipes Ingredient id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $recipesIngredient = $this->RecipesIngredients->get($id);
        if ($this->RecipesIngredients->delete($recipesIngredient)) {
            $this->Flash->success(__('The recipes ingredient has been deleted.'));
        } else {
            $this->Flash->error(__('The recipes ingredient could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
