<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * AgenciesProducts Controller
 *
 * @property \App\Model\Table\AgenciesProductsTable $AgenciesProducts
 */
class AgenciesProductsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $companyId = $this->request->getSession()->read('Config.company_id');
        $productUuid = $this->request->getQuery('product_uuid');

        $query = $this->AgenciesProducts->find()
            ->contain(['Agencies', 'Products'])
            ->where([
                'Products.company_id' => $companyId,
                'Agencies.company_id' => $companyId
            ]);

        if ($productUuid) {
            $query->where(['Products.uuid' => $productUuid]);
        }

        $agenciesProducts = $this->paginate($query);

        // Liste des produits pour le filtre (avec UUID en clé pour tes URLs)
        $productsList = $this->AgenciesProducts->Products->find('list', keyField: 'uuid',
            valueField: 'name'
        )->where(['company_id' => $companyId])->all();

        $this->set(compact('agenciesProducts', 'productUuid', 'productsList'));
    }

    /**
     * View method
     *
     * @param string|null $id Agencies Product id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $agenciesProduct = $this->AgenciesProducts->get($id, contain: ['Companies', 'Agencies', 'Products']);
        $this->set(compact('agenciesProduct'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add($uuid = null)
    {
        $session = $this->request->getSession();
        $companyId = $session->read('Config.company_id');

        $product = $this->AgenciesProducts->Products->findByUuid($uuid)->first();

        if (!$product) {
            $this->Flash->error(__('Veuillez fournir le produit à assigner.'));
            return $this->redirect($this->request->referer());
        }

        $agenciesProduct = $this->AgenciesProducts->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $agencyIds = $data['agency_ids'] ?? [];

            if (empty($agencyIds)) {
                $this->Flash->error(__('Veuillez sélectionner au moins une agence.'));
            } else {
                $successCount = 0;
                foreach ($agencyIds as $agencyId) {
                    // On crée une nouvelle entité pour chaque agence
                    $newAssignment = $this->AgenciesProducts->newEmptyEntity();
                    $newAssignment = $this->AgenciesProducts->patchEntity($newAssignment, $data);
                    
                    $newAssignment->product_id = $product->id;
                    $newAssignment->agency_id = $agencyId;
                    $newAssignment->company_id = $companyId;

                    if ($this->AgenciesProducts->save($newAssignment)) {
                        $successCount++;
                    }
                }

                if ($successCount > 0) {
                    $this->Flash->success(__('{0} assignations effectuées avec succès pour {1}.', $successCount, $product->name));
                    return $this->redirect(['controller' => 'Products', 'action' => 'index']);
                }
                $this->Flash->error(__('Aucune assignation n\'a pu être enregistrée.'));
            }
        }

        // On récupère uniquement les agences de la compagnie
        $agencies = $this->AgenciesProducts->Agencies->find('list')
            ->where(['company_id' => $companyId])
            ->all();

        $this->set(compact('agenciesProduct', 'agencies', 'product'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Agencies Product id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($uuid = null)
    {
        // On charge l'assignation avec le produit et l'agence pour l'affichage
        $agenciesProduct = $this->AgenciesProducts->findByUuid($uuid)->contain(['Products', 'Agencies'])->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            // On ne permet de modifier que les colonnes métier
            $agenciesProduct = $this->AgenciesProducts->patchEntity($agenciesProduct, $this->request->getData(), [
                'fields' => ['price', 'mass_grams', 'discount_value', 'to_be_produced']
            ]);

            if ($this->AgenciesProducts->save($agenciesProduct)) {
                $this->Flash->success(__('Les tarifs pour {0} ont été mis à jour.', $agenciesProduct->product->name));
                
                // Retour direct vers le dashboard du produit
                return $this->redirect(['controller' => 'Products', 'action' => 'view', $agenciesProduct->product->uuid]);
            }
            $this->Flash->error(__('Impossible de mettre à jour les tarifs. Veuillez réessayer.'));
        }

        $this->set(compact('agenciesProduct'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Agencies Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $agenciesProduct = $this->AgenciesProducts->get($id);
        if ($this->AgenciesProducts->delete($agenciesProduct)) {
            $this->Flash->success(__('The agencies product has been deleted.'));
        } else {
            $this->Flash->error(__('The agencies product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
