<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ProductionShifts Controller
 *
 * @property \App\Model\Table\ProductionShiftsTable $ProductionShifts
 */
class ProductionShiftsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $companyId = $this->request->getSession()->read('Config.company_id');
        
        $query = $this->ProductionShifts->find()
            ->contain(['Agencies'])
            ->where(['ProductionShifts.company_id' => $companyId])
            ->orderBy(['ProductionShifts.agency_id' => 'ASC', 'ProductionShifts.start_hour' => 'ASC']);

        $productionShifts = $this->paginate($query);

        $this->set(compact('productionShifts'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $productionShift = $this->ProductionShifts->newEmptyEntity();
        
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $agencyIds = $data['agency_ids'] ?? []; // Tableau d'IDs
            $companyId = $this->request->getSession()->read('Config.company_id');

            if (!empty($agencyIds)) {
                $successCount = 0;
                foreach ($agencyIds as $agencyId) {
                    // On crée une nouvelle entité pour chaque agence
                    $newShift = $this->ProductionShifts->newEmptyEntity();
                    $newShift = $this->ProductionShifts->patchEntity($newShift, $data);
                    $newShift->company_id = $companyId;
                    $newShift->agency_id = $agencyId; // On assigne l'agence spécifique
                    
                    if ($this->ProductionShifts->save($newShift)) {
                        $successCount++;
                    }
                }

                if ($successCount > 0) {
                    $this->Flash->success(__("{0} shift(s) de production créé(s) avec succès.", $successCount));
                    return $this->redirect(['action' => 'index']);
                }
            }
            $this->Flash->error(__('Veuillez sélectionner au moins une agence.'));
        }

        $agencies = $this->ProductionShifts->Agencies->find('list')->where(['company_id' => $this->request->getSession()->read('Config.company_id')])->all();
        
        $this->set(compact('productionShift', 'agencies'));
    }

    /**
     * Edit method
     *
     * @param string|null $uuid Production Shift uuid.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($uuid = null)
    {
        $companyId = $this->request->getSession()->read('Config.company_id');

        // Récupération sécurisée par UUID et Company
        $productionShift = $this->ProductionShifts->find()
            ->where([
                'ProductionShifts.uuid' => $uuid,
                'ProductionShifts.company_id' => $companyId
            ])
            ->contain(['Agencies'])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $productionShift = $this->ProductionShifts->patchEntity($productionShift, $this->request->getData());
            
            // Sécurité : on empêche le changement de company_id via le formulaire
            $productionShift->company_id = $companyId;

            if ($this->ProductionShifts->save($productionShift)) {
                $this->Flash->success(__('Le shift "{0}" a été mis à jour.', h($productionShift->name)));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Erreur lors de la mise à jour. Veuillez réessayer.'));
        }

        // On récupère la liste des agences au cas où le patron veut déplacer le shift
        $agencies = $this->ProductionShifts->Agencies->find('list')->where(['company_id' => $companyId])->all();

        $this->set(compact('productionShift', 'agencies'));
    }

    /**
     * View method
     *
     * @param string|null $id Production Shift id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($uuid = null)
    {
        $session = $this->request->getSession();
        $companyId = $session->read('Config.company_id');

        // 1. Récupération du Shift avec son Agence
        $productionShift = $this->ProductionShifts->find()
            ->where([
                'ProductionShifts.uuid' => $uuid,
                'ProductionShifts.company_id' => $companyId
            ])
            ->contain(['Agencies'])
            ->firstOrFail();

        $shiftId = $productionShift->id;

        // 2. Statistiques des COMMANDES (Orders)
        $ordersTable = $this->fetchTable('Orders');
        $salesStats = $ordersTable->find()
            ->select([
                'total_sales' => $ordersTable->find()->func()->sum('total_amount'),
                'order_count' => $ordersTable->find()->func()->count('id')
            ])
            ->where(['production_shift_id' => $shiftId])
            ->first();

        // 3. Statistiques de PRODUCTION (ProductionSessions)
        $prodSessionsTable = $this->fetchTable('ProductionSessions');
        $prodStats = $prodSessionsTable->find()
            ->select([
                'total_produced' => $prodSessionsTable->find()->func()->sum('total_session_qty'),
                'session_count' => $prodSessionsTable->find()->func()->count('id')
            ])
            ->where(['production_shift_id' => $shiftId])
            ->first();

        // 4. Liste des dernières sessions pour le tableau
        $recentSessions = $prodSessionsTable->find()
            ->contain(['Users'])
            ->where(['ProductionSessions.production_shift_id' => $shiftId])
            ->orderByDesc('ProductionSessions.start_time')
            ->limit(10)
            ->all();

        $this->set(compact('productionShift', 'salesStats', 'prodStats', 'recentSessions'));
    }




    /**
     * Delete method
     *
     * @param string|null $id Production Shift id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $productionShift = $this->ProductionShifts->get($id);
        if ($this->ProductionShifts->delete($productionShift)) {
            $this->Flash->success(__('The production shift has been deleted.'));
        } else {
            $this->Flash->error(__('The production shift could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
