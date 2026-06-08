<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ExpenseCategories Controller
 *
 * @property \App\Model\Table\ExpenseCategoriesTable $ExpenseCategories
 */
class ExpenseCategoriesController extends AppController
{
    /**
     * Liste des catégories parentes
     */
    public function index()
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity->get('current_company_id');

        $categories = $this->ExpenseCategories->find()
            ->where([
                'ExpenseCategories.company_id' => $companyId,
                'ExpenseCategories.parent_id IS' => null
            ])
            ->contain(['ChildExpenseCategories'])
            ->orderBy(['ExpenseCategories.name' => 'ASC'])
            ->all();

        $this->set(compact('categories'));
    }

    /**
     * Détails d'une catégorie par son UUID
     */
    public function view(string $uuid = null)
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity->get('current_company_id');

        // Recherche stricte par UUID pour préserver l'anonymat des IDs séquentiels
        $category = $this->ExpenseCategories->find()
            ->where([
                'ExpenseCategories.uuid' => $uuid,
                'ExpenseCategories.company_id' => $companyId
            ])
            ->contain(['ChildExpenseCategories', 'ParentExpenseCategories'])
            ->firstOrFail();

        $this->set(compact('category'));
    }

    /**
     * Ajouter une catégorie / sous-catégorie
     */
    public function add()
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity->get('current_company_id');

        $expenseCategory = $this->ExpenseCategories->newEmptyEntity();
        
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['company_id'] = $companyId; 

            $expenseCategory = $this->ExpenseCategories->patchEntity($expenseCategory, $data);
            if ($this->ExpenseCategories->save($expenseCategory)) {
                $this->Flash->success(__("La catégorie a été enregistrée avec succès."));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__("Impossible d'enregistrer la catégorie. Veuillez corriger les erreurs."));
        }

        // Pour le sélecteur, on récupère l'id réel pour la liaison parent_id, mais trié par nom
        $parentCategories = $this->ExpenseCategories->find('list', keyPath: 'id', valuePath: 'name')
            ->where([
                'company_id' => $companyId,
                'parent_id IS' => null
            ])
            ->orderBy(['name' => 'ASC'])
            ->toArray();

        $this->set(compact('expenseCategory', 'parentCategories'));
    }

    /**
     * Modifier une catégorie via son UUID
     */
    public function edit(string $uuid = null)
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity->get('current_company_id');

        $expenseCategory = $this->ExpenseCategories->find()
            ->where([
                'uuid' => $uuid, 
                'company_id' => $companyId
            ])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $expenseCategory = $this->ExpenseCategories->patchEntity($expenseCategory, $this->request->getData(), [
                'accessibleFields' => ['company_id' => false, 'uuid' => false] // Sécurité renforcée
            ]);
            
            if ($this->ExpenseCategories->save($expenseCategory)) {
                $this->Flash->success(__("La catégorie a été mise à jour."));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__("Modifications impossibles à enregistrer."));
        }

        $parentCategories = $this->ExpenseCategories->find('list', keyPath: 'id', valuePath: 'name')
            ->where([
                'company_id' => $companyId, 
                'parent_id IS' => null, 
                'id !=' => $expenseCategory->id
            ])
            ->orderBy(['name' => 'ASC'])
            ->toArray();

        $this->set(compact('expenseCategory', 'parentCategories'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Expense Category id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $expenseCategory = $this->ExpenseCategories->get($id);
        if ($this->ExpenseCategories->delete($expenseCategory)) {
            $this->Flash->success(__('The expense category has been deleted.'));
        } else {
            $this->Flash->error(__('The expense category could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
