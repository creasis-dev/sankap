<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Credits Controller
 *
 * @property \App\Model\Table\CreditsTable $Credits
 */
class CreditsController extends AppController
{

    /**
     * Vue centrée uniquement sur les avoirs (Crédits) des clients
     * Conformément aux spécifications CakePHP 5.3+
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $session = $this->request->getSession();
        $isContextAgency = $session->check('Config.agency_id');

        // 1. Initialisation de la requête de base
        $query = $this->Credits->Customers->find()
            ->where(['Customers.credit_balance >' => 0]);

        if ($isContextAgency) {
            $agencyId = $session->read('Config.agency_id');
            $query->contain(['Agencies'])
                  ->innerJoinWith('Agencies', function ($q) use ($agencyId) {
                      return $q->where(['Agencies.id' => $agencyId]);
                  });
        } else {
            $query->contain(['Agencies']);
        }

        // 2. Extraction des données (Clonage pour préserver la requête d'origine pour les stats)
        $customers = $query->all();

        // 3. Calcul des statistiques en base de données selon l'API CakePHP 5.x
        $totalClients = $query->count();
        
        $globalCreditAmount = 0;
        $maxCreditAllocated = 0;

        if ($totalClients > 0) {
            // Utilisation correcte des fonctions SQL de CakePHP 5 pour éviter le sumOf() obsolète
            $statsQuery = $this->Credits->Customers->find();
            $statsQuery->select([
                'total_sum' => $statsQuery->func()->sum('Customers.credit_balance'),
                'max_val' => $statsQuery->func()->max('Customers.credit_balance')
            ])->where(['Customers.credit_balance >' => 0]);
            
            if ($isContextAgency) {
                $agencyId = $session->read('Config.agency_id');
                $statsQuery->innerJoinWith('Agencies', function ($q) use ($agencyId) {
                    return $q->where(['Agencies.id' => $agencyId]);
                });
            }

            $statsResult = $statsQuery->first();
            if ($statsResult) {
                $globalCreditAmount = $statsResult->get('total_sum') ?? 0;
                $maxCreditAllocated = $statsResult->get('max_val') ?? 0;
            }
        }

        $stats = [
            'total_clients_with_credit' => $totalClients,
            'global_credit_amount' => $globalCreditAmount,
            'max_credit_allocated' => $maxCreditAllocated
        ];

        $this->set(compact('customers', 'stats', 'isContextAgency'));
    }

    /**
     * Liste des avoirs - Étanche en agence, libre au siège
     */
    public function list()
    {
        $identity = $this->Authentication->getIdentity();
        $companyId = (int)$identity->get('company_id');
        $userRole = $identity->get('role');
        $userAgencyId = $identity->get('agency_id');

        // 1. Définition des conditions de base (Multi-tenant)
        $conditions = [
            'Credits.company_id' => $companyId,
            'Credits.deleted_at IS' => null
        ];

        // 2. FORCE L'ÉTANCHÉITÉ : Si c'est un manager, on restreint STRICTEMENT à son agence
        $isManager = ($userRole === 'manager' && !empty($userAgencyId));
        if ($isManager) {
            $conditions['Credits.agency_id'] = (int)$userAgencyId;
        } else {
            // Contexte siège (Libre) : On permet de filtrer par agence via un formulaire GET
            $filterAgencyId = $this->request->getQuery('agency_id');
            if (!empty($filterAgencyId)) {
                $conditions['Credits.agency_id'] = (int)$filterAgencyId;
            }
        }

        // 3. Récupération des données avec pagination ou liste simple
        $query = $this->Credits->find()
            ->contain(['Customers', 'Agencies', 'Users']) // Jointures nécessaires
            ->where($conditions)
            ->orderBy(['Credits.created' => 'DESC']);

        $credits = $this->paginate($query, ['limit' => 25]);

        // 4. Si contexte siège, on récupère la liste des agences pour le menu déroulant de filtrage
        $agencies = [];
        if (!$isManager) {
            $agencies = $this->Credits->Agencies->find('list', keyField: 'id', valueField: 'name')
                ->where(['company_id' => $companyId])
                ->toArray();
        }

        $this->set(compact('credits', 'agencies', 'isManager'));
    }

    /**
     * View method
     *
     * @param string|null $id Credit id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $credit = $this->Credits->get($id, contain: ['Companies', 'Agencies', 'Customers', 'Sessions', 'Payments', 'Users']);
        $this->set(compact('credit'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $credit = $this->Credits->newEmptyEntity();
        if ($this->request->is('post')) {
            $credit = $this->Credits->patchEntity($credit, $this->request->getData());
            if ($this->Credits->save($credit)) {
                $this->Flash->success(__('The credit has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The credit could not be saved. Please, try again.'));
        }
        $companies = $this->Credits->Companies->find('list', limit: 200)->all();
        $agencies = $this->Credits->Agencies->find('list', limit: 200)->all();
        $customers = $this->Credits->Customers->find('list', limit: 200)->all();
        $sessions = $this->Credits->Sessions->find('list', limit: 200)->all();
        $payments = $this->Credits->Payments->find('list', limit: 200)->all();
        $users = $this->Credits->Users->find('list', limit: 200)->all();
        $this->set(compact('credit', 'companies', 'agencies', 'customers', 'sessions', 'payments', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Credit id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $credit = $this->Credits->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $credit = $this->Credits->patchEntity($credit, $this->request->getData());
            if ($this->Credits->save($credit)) {
                $this->Flash->success(__('The credit has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The credit could not be saved. Please, try again.'));
        }
        $companies = $this->Credits->Companies->find('list', limit: 200)->all();
        $agencies = $this->Credits->Agencies->find('list', limit: 200)->all();
        $customers = $this->Credits->Customers->find('list', limit: 200)->all();
        $sessions = $this->Credits->Sessions->find('list', limit: 200)->all();
        $payments = $this->Credits->Payments->find('list', limit: 200)->all();
        $users = $this->Credits->Users->find('list', limit: 200)->all();
        $this->set(compact('credit', 'companies', 'agencies', 'customers', 'sessions', 'payments', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Credit id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $credit = $this->Credits->get($id);
        if ($this->Credits->delete($credit)) {
            $this->Flash->success(__('The credit has been deleted.'));
        } else {
            $this->Flash->error(__('The credit could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
