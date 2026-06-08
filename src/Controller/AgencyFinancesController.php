<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * AgencyFinances Controller
 *
 * @property \App\Model\Table\AgencyFinancesTable $AgencyFinances
 */
class AgencyFinancesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->AgencyFinances->find()
            ->contain(['Companies', 'Agencies']);
        $agencyFinances = $this->paginate($query);

        $this->set(compact('agencyFinances'));
    }

    /**
     * View method
     *
     * @param string|null $id Agency Finance id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $agencyFinance = $this->AgencyFinances->get($id, contain: ['Companies', 'Agencies']);
        $this->set(compact('agencyFinance'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $agencyFinance = $this->AgencyFinances->newEmptyEntity();
        if ($this->request->is('post')) {
            $agencyFinance = $this->AgencyFinances->patchEntity($agencyFinance, $this->request->getData());
            if ($this->AgencyFinances->save($agencyFinance)) {
                $this->Flash->success(__('The agency finance has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The agency finance could not be saved. Please, try again.'));
        }
        $companies = $this->AgencyFinances->Companies->find('list', limit: 200)->all();
        $agencies = $this->AgencyFinances->Agencies->find('list', limit: 200)->all();
        $this->set(compact('agencyFinance', 'companies', 'agencies'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Agency Finance id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $agencyFinance = $this->AgencyFinances->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $agencyFinance = $this->AgencyFinances->patchEntity($agencyFinance, $this->request->getData());
            if ($this->AgencyFinances->save($agencyFinance)) {
                $this->Flash->success(__('The agency finance has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The agency finance could not be saved. Please, try again.'));
        }
        $companies = $this->AgencyFinances->Companies->find('list', limit: 200)->all();
        $agencies = $this->AgencyFinances->Agencies->find('list', limit: 200)->all();
        $this->set(compact('agencyFinance', 'companies', 'agencies'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Agency Finance id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $agencyFinance = $this->AgencyFinances->get($id);
        if ($this->AgencyFinances->delete($agencyFinance)) {
            $this->Flash->success(__('The agency finance has been deleted.'));
        } else {
            $this->Flash->error(__('The agency finance could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
