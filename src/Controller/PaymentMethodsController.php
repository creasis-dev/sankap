<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\I18n\FrozenTime;

/**
 * PaymentMethods Controller
 *
 * @property \App\Model\Table\PaymentMethodsTable $PaymentMethods
 */
class PaymentMethodsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */

    public function index()
    {
        $paymentMethods = $this->PaymentMethods->find()->all();
        // $paymentMethods = $this->paginate($query);



        $this->set('paymentMethods' = $paymentMethods);
    }


    /**
     * View method
     *
     * @param string|null $id Payment Method id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($uuid = null)
    {
        $companyId = $this->request->getSession()->read('Config.company_id');
        
        // 1. Récupération par UUID avec sécurité Company
        $paymentMethod = $this->PaymentMethods->find()
            ->where([
                'PaymentMethods.uuid' => $uuid,
                'PaymentMethods.company_id' => $companyId
            ])
            ->firstOrFail();

        // 2. Récupération des paiements récents
        $PaymentsTable = $this->fetchTable('Payments');
        $recentPayments = $PaymentsTable->find()
            ->contain(['Orders', 'Users'])
            ->where(['Payments.payment_method_id' => $paymentMethod->id])
            ->orderByDesc('Payments.created') // Syntaxe plus courte Cake5
            ->limit(10)
            ->all();

        // 3. Statistiques Globales (Optimisées pour CakePHP 5.3)
        // On utilise une seule requête pour le count et le sum pour plus de rapidité
        $statsData = $PaymentsTable->find()
            ->select([
                'total' => $PaymentsTable->find()->func()->sum('amount'),
                'count' => $PaymentsTable->find()->func()->count('id')
            ])
            ->where(['payment_method_id' => $paymentMethod->id])
            ->first();

        $stats = [
            'total_ever' => $statsData->total ?? 0,
            'transaction_count' => $statsData->count ?? 0
        ];

        $this->set(compact('paymentMethod', 'recentPayments', 'stats'));
    }

    public function add()
    {
        $paymentMethod = $this->PaymentMethods->newEmptyEntity();
        
        // Récupération des infos de session
        $session = $this->request->getSession();
        $companyId = $session->read('Config.company_id');
        $userId = $this->request->getAttribute('identity')->getOriginalData()->id;

        if ($this->request->is('post')) {
            $paymentMethod = $this->PaymentMethods->patchEntity($paymentMethod, $this->request->getData());
            
            // Sécurité : On force les IDs de session (ne pas faire confiance au POST)
            $paymentMethod->company_id = $companyId;
            $paymentMethod->created_by = $userId;

            if ($this->PaymentMethods->save($paymentMethod)) {
                $this->Flash->success(__('Le mode de paiement a été enregistré.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Impossible d\'ajouter le mode. Veuillez corriger les erreurs.'));
        }
        
        $this->set(compact('paymentMethod'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Payment Method id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($uuid = null)
    {
        $paymentMethod = $this->PaymentMethods->findByUuid($uuid)->first();
        if ($this->request->is(['patch', 'post', 'put'])) {
            $paymentMethod = $this->PaymentMethods->patchEntity($paymentMethod, $this->request->getData());
            if ($this->PaymentMethods->save($paymentMethod)) {
                $this->Flash->success(__('The payment method has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The payment method could not be saved. Please, try again.'));
        }
        $companies = $this->PaymentMethods->Companies->find('list', limit: 200)->all();
        $this->set(compact('paymentMethod', 'companies'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Payment Method id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $paymentMethod = $this->PaymentMethods->get($id);
        if ($this->PaymentMethods->delete($paymentMethod)) {
            $this->Flash->success(__('The payment method has been deleted.'));
        } else {
            $this->Flash->error(__('The payment method could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
