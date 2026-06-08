<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * TillTransfers Controller
 *
 * @property \App\Model\Table\TillTransfersTable $TillTransfers
 */
class TillTransfersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->TillTransfers->find()
            ->contain(['Companies', 'Agencies', 'SourceTills', 'DestinationTills']);
        $tillTransfers = $this->paginate($query);

        $this->set(compact('tillTransfers'));
    }

    /**
     * View method
     *
     * @param string|null $id Till Transfer id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $tillTransfer = $this->TillTransfers->get($id, contain: ['Companies', 'Agencies', 'SourceTills', 'DestinationTills']);
        $this->set(compact('tillTransfer'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $tillTransfer = $this->TillTransfers->newEmptyEntity();
        if ($this->request->is('post')) {
            $tillTransfer = $this->TillTransfers->patchEntity($tillTransfer, $this->request->getData());
            if ($this->TillTransfers->save($tillTransfer)) {
                $this->Flash->success(__('The till transfer has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The till transfer could not be saved. Please, try again.'));
        }
        $companies = $this->TillTransfers->Companies->find('list', limit: 200)->all();
        $agencies = $this->TillTransfers->Agencies->find('list', limit: 200)->all();
        $sourceTills = $this->TillTransfers->SourceTills->find('list', limit: 200)->all();
        $destinationTills = $this->TillTransfers->DestinationTills->find('list', limit: 200)->all();
        $this->set(compact('tillTransfer', 'companies', 'agencies', 'sourceTills', 'destinationTills'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Till Transfer id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $tillTransfer = $this->TillTransfers->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $tillTransfer = $this->TillTransfers->patchEntity($tillTransfer, $this->request->getData());
            if ($this->TillTransfers->save($tillTransfer)) {
                $this->Flash->success(__('The till transfer has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The till transfer could not be saved. Please, try again.'));
        }
        $companies = $this->TillTransfers->Companies->find('list', limit: 200)->all();
        $agencies = $this->TillTransfers->Agencies->find('list', limit: 200)->all();
        $sourceTills = $this->TillTransfers->SourceTills->find('list', limit: 200)->all();
        $destinationTills = $this->TillTransfers->DestinationTills->find('list', limit: 200)->all();
        $this->set(compact('tillTransfer', 'companies', 'agencies', 'sourceTills', 'destinationTills'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Till Transfer id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $tillTransfer = $this->TillTransfers->get($id);
        if ($this->TillTransfers->delete($tillTransfer)) {
            $this->Flash->success(__('The till transfer has been deleted.'));
        } else {
            $this->Flash->error(__('The till transfer could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
