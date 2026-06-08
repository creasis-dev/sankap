<?php
declare(strict_types=1);

namespace App\Controller;


/**
 * Products Controller
 *
 * @property \App\Model\Table\ProductsTable $Products
 */
class ProductsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $session = $this->request->getSession();
        $companyId = $session->read('Config.company_id');
        $agencyId = $session->read('Config.agency_id'); // Sera null pour un Owner global

        $query = $this->Products->find()->where(['Products.company_id' => $companyId]);

        $isContextAgency = !empty($agencyId);

        if ($isContextAgency) {
            // Un utilisateur d'agence voit uniquement ses produits et son prix spécifique
            $query->matching('AgenciesProducts', function ($q) use ($agencyId) {
                return $q->where(['AgenciesProducts.agency_id' => $agencyId]);
            });
        } else {
            // Un administrateur voit tout le catalogue global avec les liaisons
            $query->contain(['AgenciesProducts']);
        }

        $products = $query->all();
        $collection = collection($products);

        // Calcul dynamique des KPI
        $stats = [
            'total' => $collection->count(),
            'active' => $collection->filter(fn($p) => $p->status === 'active')->count(),
            'avg_price' => $collection->avg(function ($product) use ($isContextAgency) {
                if ($isContextAgency) {
                    return $product->_matchingData['AgenciesProducts']->price ?? 0;
                }
                return $product->average_price ?? 0;
            }) ?: 0,
        ];

        $this->set(compact('products', 'stats', 'isContextAgency'));
    }

    /**
     * View method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($uuid = null)
    {
        $product = $this->Products->findByUuid($uuid)
            ->contain([
                'Companies',
                'AgenciesProducts.Agencies', // Pour voir les détails de prix par agence
                'Productions.Ingredients',       // Pour voir la composition
            ])
            ->firstOrFail();

        // Statistiques rapides pour le dashboard
        $stats = [
            'total_agencies' => count($product->agencies_products),
            'avg_price' => $product->average_price,
            'total_produced' => 0, // À lier avec tes tables de production
        ];

        $this->set(compact('product', 'stats'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $session = $this->request->getSession();
        $companyId = $session->read('Config.company_id');

        $product = $this->Products->newEmptyEntity();
        if ($this->request->is('post')) {
            $product = $this->Products->patchEntity($product, $this->request->getData());
            $product->company_id = $companyId;
            
            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }
        $companies = $this->Products->Companies->find('list', limit: 200)->all();
        $agencies = $this->Products->Agencies->find('list', limit: 200)->all();
        $productionSessions = $this->Products->ProductionSessions->find('list', limit: 200)->all();
        $productions = $this->Products->Productions->find('list', limit: 200)->all();
        $this->set(compact('product', 'companies', 'agencies', 'productionSessions', 'productions'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($uuid = null)
    {
        $product = $this->Products->findByUuid($uuid)
                                ->contain(['Agencies', 'ProductionSessions', 'Productions'])
                                ->first();
        if ($this->request->is(['patch', 'post', 'put'])) {
            $product = $this->Products->patchEntity($product, $this->request->getData());
            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }
        $companies = $this->Products->Companies->find('list', limit: 200)->all();
        $agencies = $this->Products->Agencies->find('list', limit: 200)->all();
        $productionSessions = $this->Products->ProductionSessions->find('list', limit: 200)->all();
        $productions = $this->Products->Productions->find('list', limit: 200)->all();
        $this->set(compact('product', 'companies', 'agencies', 'productionSessions', 'productions'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $product = $this->Products->get($id);
        if ($this->Products->delete($product)) {
            $this->Flash->success(__('The product has been deleted.'));
        } else {
            $this->Flash->error(__('The product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
