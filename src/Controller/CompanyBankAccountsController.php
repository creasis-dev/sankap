<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * CompanyBankAccounts Controller
 *
 * @property \App\Model\Table\CompanyBankAccountsTable $CompanyBankAccounts
 */
class CompanyBankAccountsController extends AppController
{

    public function index()
    {
        $companyId = $this->request->getAttribute('identity')->get('current_company_id');

        $accounts = $this->CompanyBankAccounts->find()
            ->where(['CompanyBankAccounts.company_id' => $companyId])
            ->contain(['Banks'])
            ->orderBy(['CompanyBankAccounts.is_primary' => 'DESC', 'Banks.name' => 'ASC'])
            ->all();

        $this->set(compact('accounts'));
    }

    public function view(string $uuid = null)
    {
        $companyId = $this->request->getAttribute('identity')->get('current_company_id');

        $account = $this->CompanyBankAccounts->find()
            ->where([
                'CompanyBankAccounts.uuid' => $uuid,
                'CompanyBankAccounts.company_id' => $companyId
            ])
            ->contain(['Banks', 'AccountHolders'])
            ->firstOrFail();

        $this->set(compact('account'));
    }
    

    public function add()
    {
        $companyId = $this->request->getAttribute('identity')->get('current_company_id');
        $userId = $this->request->getAttribute('identity')->get('id');

        $account = $this->CompanyBankAccounts->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            // Injection des paramètres de contexte
            $data['company_id'] = $companyId;
            $data['created_by'] = $userId;
            $company = $this->CompanyBankAccounts->Companies->get($companyId);
            $bank = $this->CompanyBankAccounts->Banks->get($data['bank_id']);
            $data['account_holder_user_id'] = $company->owner_id;
            $data['anonymity_code'] = 'ANON-' . strtoupper(bin2hex(random_bytes(4)));

            // Le patchEntity va déclencher _setRawAccountNumber() de manière transparente
            $account = $this->CompanyBankAccounts->patchEntity($account, $data);
            // debug($account);
            // debug($bank);
            // exit;
            
            if ($this->CompanyBankAccounts->save($account)) {
                $this->Flash->success(__("Le compte bancaire a été enregistré avec succès."));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__("Impossible d'enregistrer le compte bancaire."));
        }

        $banks = $this->CompanyBankAccounts->Banks->find('list', keyPath: 'id', valuePath: 'name')->orderBy(['name' => 'ASC']);
        $users = $this->CompanyBankAccounts->AccountHolders->find('list', keyPath: 'id', valuePath: 'username')->orderBy(['username' => 'ASC']);
        
        $this->set(compact('account', 'banks', 'users'));
    }

    public function edit(string $uuid = null)
    {
        $companyId = $this->request->getAttribute('identity')->get('current_company_id');
        $userId = $this->request->getAttribute('identity')->get('id');

        $account = $this->CompanyBankAccounts->find()
            ->where(['CompanyBankAccounts.uuid' => $uuid, 'CompanyBankAccounts.company_id' => $companyId])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $data['updated_by'] = $userId;

            // Bloquer la ré-altération des champs de base non modifiables en édition simple
            $account = $this->CompanyBankAccounts->patchEntity($account, $data, [
                'accessibleFields' => ['company_id' => false, 'account_number_hash' => false]
            ]);

            if ($this->CompanyBankAccounts->save($account)) {
                $this->Flash->success(__("Coordonnées bancaires mises à jour."));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__("Erreur lors de la modification."));
        }

        $users = $this->CompanyBankAccounts->AccountHolders->find('list', keyPath: 'id', valuePath: 'username')->orderBy(['username' => 'ASC']);
        $this->set(compact('account', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Company Bank Account id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $companyBankAccount = $this->CompanyBankAccounts->get($id);
        if ($this->CompanyBankAccounts->delete($companyBankAccount)) {
            $this->Flash->success(__('The company bank account has been deleted.'));
        } else {
            $this->Flash->error(__('The company bank account could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
