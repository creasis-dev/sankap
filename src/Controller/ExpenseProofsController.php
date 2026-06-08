<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ExpenseProofs Controller
 *
 * @property \App\Model\Table\ExpenseProofsTable $ExpenseProofs
 */
class ExpenseProofsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->ExpenseProofs->find()
            ->contain(['Expenses']);
        $expenseProofs = $this->paginate($query);

        $this->set(compact('expenseProofs'));
    }

    /**
     * View method
     *
     * @param string|null $id Expense Proof id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $expenseProof = $this->ExpenseProofs->get($id, contain: ['Expenses']);
        $this->set(compact('expenseProof'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $expenseProof = $this->ExpenseProofs->newEmptyEntity();
        if ($this->request->is('post')) {
            $expenseProof = $this->ExpenseProofs->patchEntity($expenseProof, $this->request->getData());
            if ($this->ExpenseProofs->save($expenseProof)) {
                $this->Flash->success(__('The expense proof has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The expense proof could not be saved. Please, try again.'));
        }
        $expenses = $this->ExpenseProofs->Expenses->find('list', limit: 200)->all();
        $this->set(compact('expenseProof', 'expenses'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Expense Proof id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $expenseProof = $this->ExpenseProofs->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $expenseProof = $this->ExpenseProofs->patchEntity($expenseProof, $this->request->getData());
            if ($this->ExpenseProofs->save($expenseProof)) {
                $this->Flash->success(__('The expense proof has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The expense proof could not be saved. Please, try again.'));
        }
        $expenses = $this->ExpenseProofs->Expenses->find('list', limit: 200)->all();
        $this->set(compact('expenseProof', 'expenses'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Expense Proof id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $expenseProof = $this->ExpenseProofs->get($id);
        if ($this->ExpenseProofs->delete($expenseProof)) {
            $this->Flash->success(__('The expense proof has been deleted.'));
        } else {
            $this->Flash->error(__('The expense proof could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
