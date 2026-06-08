<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Recipes Controller
 *
 * @property \App\Model\Table\RecipesTable $Recipes
 */
class RecipesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $companyId = $this->request->getSession()->read('Config.company_id');

        $query = $this->Recipes->find()
            ->where([
                'Recipes.company_id' => $companyId,
                'Recipes.deleted_at IS' => null
            ])
            ->contain(['Agencies']); // Pour voir si une recette est spécifique à une agence

        $recipes = $this->paginate($query);

        // Stats pour le Dashboard
        $stats = [
            'total' => $query->count(),
            'active' => $this->Recipes->find()->where(['company_id' => $companyId, 'status' => 'active', 'deleted_at IS' => null])->count(),
        ];

        $this->set(compact('recipes', 'stats'));
    }

    /**
     * View method
     *
     * @param string|null $id Recipe id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($uuid = null)
    {
        $companyId = $this->request->getSession()->read('Config.company_id');

        $recipe = $this->Recipes->find()
            ->where([
                'Recipes.uuid' => $uuid,
                'Recipes.company_id' => $companyId,
                'Recipes.deleted_at IS' => null
            ])
            ->contain([
                'Agencies', 
                'Ingredients' // CakePHP récupère auto les colonnes de la pivot dans _joinData
            ])
            ->firstOrFail();

        $this->set(compact('recipe'));
    }
    /**
     * Méthode Ajouter (Add)
     */
    public function add()
    {
        $companyId = $this->request->getSession()->read('Config.company_id');
        $recipe = $this->Recipes->newEmptyEntity();

        if ($this->request->is('post')) {
            $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData(), [
                'associated' => ['RecipesIngredients']
            ]);

            // On force l'appartenance à la compagnie de l'utilisateur
            $recipe->company_id = $companyId;
            $recipe->uuid = \Cake\Utility\Text::uuid(); // Génération manuelle si non gérée par DB

            if ($this->Recipes->save($recipe)) {
                $this->Flash->success(__('La nouvelle recette a été créée avec succès.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Impossible d\'ajouter la recette. Veuillez vérifier les données.'));
        }

        // Récupération des données pour les listes déroulantes
        $agencies = $this->Recipes->Agencies->find('list')
            ->where(['company_id' => $companyId]);
            
        $ingredients = $this->Recipes->RecipesIngredients->Ingredients->find('list')
            ->where(['company_id' => $companyId, 'status' => 'active']);

        $this->set(compact('recipe', 'agencies', 'ingredients'));
    }

    public function edit($uuid = null)
    {
        $companyId = $this->request->getSession()->read('Config.company_id');
        
        $recipe = $this->Recipes->findByUuid($uuid)
            ->where(['Recipes.company_id' => $companyId])
            ->contain(['RecipesIngredients.Ingredients']) // Correction ici
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData(), [
                'associated' => ['RecipesIngredients'] // Correction ici
            ]);

            if ($this->Recipes->save($recipe)) {
                $this->Flash->success(__('Fiche technique mise à jour.'));
                return $this->redirect(['action' => 'view', $recipe->uuid]);
            }
            $this->Flash->error(__('Erreur lors de la sauvegarde.'));
        }

        $agencies = $this->Recipes->Agencies->find('list')->where(['company_id' => $companyId]);
        // ASSUREZ-VOUS d'utiliser find('list') ET de finir par toArray()
        $ingredients = $this->Recipes->RecipesIngredients->Ingredients
        ->find('list', [
            'keyField' => 'id',
            'valueField' => 'name'
        ])
        ->where([
            'Ingredients.company_id' => $companyId,
            'Ingredients.status' => 'active'
        ])
        ->toArray(); 

        $this->set(compact('recipe', 'agencies', 'ingredients'));
    }

    public function delete($uuid = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $recipe = $this->Recipes->findByUuid($uuid)->firstOrFail();
        
        // Soft Delete : On remplit deleted_at et on change le status
        $recipe->deleted_at = new \DateTime();
        $recipe->status = 'deleted'; 

        if ($this->Recipes->save($recipe)) {
            $this->Flash->success(__('La recette a été supprimée.'));
        }
        return $this->redirect(['action' => 'index']);
    }
}
