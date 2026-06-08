<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * AgencySpendingLimits Controller
 *
 * @property \App\Model\Table\AgencySpendingLimitsTable $AgencySpendingLimits
 */
class AgencySpendingLimitsController extends AppController
{
    /**
     * Tableau de bord des limites de l'agence connectée
     */
    public function dashboard()
    {
        $identity = $this->request->getAttribute('identity');
        $agencyId = $identity->get('current_agency_id'); // Utilisation de votre champ de session actif

        // Récupération via le Custom Finder
        $limitStatus = $this->AgencySpendingLimits
            ->find('currentStatus', ['agency_id' => $agencyId])
            ->first();

        $limitAmount = $limitStatus ? (float)$limitStatus->limit_amount : 0.00;
        $totalConsumed = $limitStatus ? (float)$limitStatus->total_consumed : 0.00;
        
        $remaining = max(0, $limitAmount - $totalConsumed);
        $percentage = $limitAmount > 0 ? ($totalConsumed / $limitAmount) * 100 : 0;

        // Historique des anciennes enveloppes
        $history = $this->AgencySpendingLimits->find()
            ->where(['agency_id' => $agencyId])
            ->orderBy(['effective_from' => 'DESC'])
            ->all();

        $this->set(compact('limitStatus', 'limitAmount', 'totalConsumed', 'remaining', 'percentage', 'history'));
    }

    public function index()
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity->get('current_company_id');

        $limits = $this->AgencySpendingLimits->find()
            ->where(['AgencySpendingLimits.company_id' => $companyId])
            ->contain(['Agencies', 'Creators'])
            ->orderBy(['Agencies.name' => 'ASC', 'AgencySpendingLimits.effective_from' => 'DESC'])
            ->all();

        $this->set(compact('limits'));
    }

    /**
     * Vue détaillée basée sur l'UUID
     */
    public function view(string $uuid = null)
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity->get('current_company_id');

        $limit = $this->AgencySpendingLimits->find()
            ->where([
                'AgencySpendingLimits.uuid' => $uuid, // Recherche par UUID
                'AgencySpendingLimits.company_id' => $companyId
            ])
            ->contain(['Agencies', 'Creators', 'Updaters'])
            ->firstOrFail();

        $this->set(compact('limit'));
    }

    /**
     * Modification basée sur l'UUID
     */
    public function edit(string $uuid = null)
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity->get('current_company_id');
        $userId = $identity->get('id');

        $limit = $this->AgencySpendingLimits->find()
            ->where([
                'AgencySpendingLimits.uuid' => $uuid, // Recherche par UUID
                'AgencySpendingLimits.company_id' => $companyId
            ])
            ->contain(['Agencies'])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $data['updated_by'] = $userId;

            $limit = $this->AgencySpendingLimits->patchEntity($limit, $data, [
                'accessibleFields' => ['company_id' => false, 'agency_id' => false]
            ]);

            if ($this->AgencySpendingLimits->save($limit)) {
                $this->Flash->success(__("Le plafond de dépenses a été mis à jour."));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__("Modifications impossibles à enregistrer."));
        }

        $this->set(compact('limit'));
    }
    
    public function add()
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity->get('current_company_id');
        $userId = $identity->get('id');

        $agencySpendingLimit = $this->AgencySpendingLimits->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $agencyIds = (array)($data['agency_ids'] ?? []);

            if (empty($agencyIds)) {
                $this->Flash->error(__("Veuillez sélectionner au moins une agence."));
            } else {
                $successCount = 0;
                // Boucle pour l'attribution simultanée à plusieurs agences
                foreach ($agencyIds as $agencyId) {
                    $newLimit = $this->AgencySpendingLimits->newEmptyEntity();
                    $limitData = [
                        'company_id' => $companyId,
                        'agency_id' => $agencyId,
                        'limit_amount' => $data['limit_amount'],
                        'effective_from' => $data['effective_from'] ?: null,
                        'effective_to' => $data['effective_to'] ?: null,
                        'created_by' => $userId
                    ];
                    
                    $newLimit = $this->AgencySpendingLimits->patchEntity($newLimit, $limitData);
                    if ($this->AgencySpendingLimits->save($newLimit)) {
                        $successCount++;
                    }
                }

                if ($successCount > 0) {
                    $this->Flash->success(__("{0} plafond(s) d'agence enregistré(s) avec succès.", $successCount));
                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__("Impossible d'enregistrer les plafonds."));
            }
        }

        $agencies = $this->AgencySpendingLimits->Agencies->find('list', keyPath: 'id', valuePath: 'name')
            ->where(['company_id' => $companyId])
            ->orderBy(['name' => 'ASC'])
            ->toArray();

        $this->set(compact('agencySpendingLimit', 'agencies'));
    }


    /**
     * Delete method
     *
     * @param string|null $id Agency Spending Limit id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $agencySpendingLimit = $this->AgencySpendingLimits->get($id);
        if ($this->AgencySpendingLimits->delete($agencySpendingLimit)) {
            $this->Flash->success(__('The agency spending limit has been deleted.'));
        } else {
            $this->Flash->error(__('The agency spending limit could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
