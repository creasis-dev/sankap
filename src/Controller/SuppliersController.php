<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\ORM\TableRegistry;

/**
 * Suppliers Controller
 *
 * @property \App\Model\Table\SuppliersTable $Suppliers
 */
class SuppliersController extends AppController
{

    /**
     * Tableau de bord général des performances fournisseurs et achats
     */
    public function dashboard()
    {
        $identity = $this->request->getAttribute('identity');
        $userRole = $identity ? $identity->get('role') : 'manager';
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        // -------------------------------------------------------------------------
        // 1. STATISTIQUES FINANCIÈRES GLOBALES (Basées sur les Fournisseurs)
        // -------------------------------------------------------------------------
        $statsFinancieres = $this->Suppliers->find()
            ->select([
                'total_achats' => 'SUM(total_purchases)',
                'total_dettes' => 'SUM(amount_due)',
                'nombre_fournisseurs' => 'COUNT(id)'
            ])
            ->where([
                'company_id' => $companyId,
                'deleted_at IS' => null
            ])
            ->first();

        // -------------------------------------------------------------------------
        // 2. STATISTIQUES LOGISTIQUES (Basées sur SupplyOrders)
        // -------------------------------------------------------------------------
        $SupplyOrdersTable = TableRegistry::getTableLocator()->get('SupplyOrders');
        
        $orderConditions = ['SupplyOrders.company_id' => $companyId];
        // Si c'est un manager local, on limite l'analyse des commandes à son agence
        if ($userRole !== 'owner' && !empty($userAgencyId)) {
            $orderConditions['SupplyOrders.agency_id'] = $userAgencyId;
        }

        $statsCommandes = $SupplyOrdersTable->find()
            ->select([
                'total_commandes' => 'COUNT(id)',
                'en_attente' => 'SUM(CASE WHEN delivery_status = "pending" THEN 1 ELSE 0 END)',
                'recues' => 'SUM(CASE WHEN delivery_status = "received" THEN 1 ELSE 0 END)',
                'annulees' => 'SUM(CASE WHEN delivery_status = "cancelled" THEN 1 ELSE 0 END)'
            ])
            ->where($orderConditions)
            ->first();

        // -------------------------------------------------------------------------
        // 3. TOP 5 FOURNISSEURS (Par volume d'achats)
        // -------------------------------------------------------------------------
        $topSuppliers = $this->Suppliers->find()
            ->where([
                'company_id' => $companyId,
                'total_purchases >' => 0,
                'deleted_at IS' => null
            ])
            ->orderBy(['total_purchases' => 'DESC'])
            ->limit(5)
            ->all();

        // -------------------------------------------------------------------------
        // 4. TOP 5 DETTES FOURNISSEURS (À surveiller en trésorerie)
        // -------------------------------------------------------------------------
        $topDettes = $this->Suppliers->find()
            ->where([
                'company_id' => $companyId,
                'amount_due >' => 0,
                'deleted_at IS' => null
            ])
            ->orderBy(['amount_due' => 'DESC'])
            ->limit(5)
            ->all();

        // Envoi des variables à la vue
        $this->set(compact('statsFinancieres', 'statsCommandes', 'topSuppliers', 'topDettes', 'userRole'));
    }

    /**
     * Gestion des Fournisseurs Extérieurs
     */
    public function index()
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity ? $identity->get('company_id') : null;

        // 1. Récupération des fournisseurs actifs (non supprimés)
        $suppliers = $this->Suppliers->find()
            ->where([
                'company_id' => $companyId,
                'deleted_at IS' => null
            ])
            ->orderBy(['name' => 'ASC'])
            ->all();

        // 2. Calcul des totaux financiers pour les compteurs de la vue
        $totals = $this->Suppliers->find()
            ->select([
                'total_achats' => 'SUM(total_purchases)',
                'total_dettes' => 'SUM(amount_due)'
            ])
            ->where([
                'company_id' => $companyId,
                'deleted_at IS' => null
            ])
            ->first();

        $this->set(compact('suppliers', 'totals'));
    }

    /**
     * Ajouter un nouveau fournisseur extérieur
     */
    public function add()
    {
        $supplier = $this->Suppliers->newEmptyEntity();
        
        if ($this->request->is('post')) {
            $identity = $this->request->getAttribute('identity');
            $companyId = $identity ? $identity->get('company_id') : null;
            $userId = $identity ? $identity->get('id') : null;

            // Récupération et sécurisation des données
            $supplier = $this->Suppliers->patchEntity($supplier, $this->request->getData());
            
            // Forçage des métadonnées de structure
            $supplier->company_id = $companyId;
            $supplier->created_by = $userId;
            $supplier->status = 'active'; // Statut initial par défaut

            if ($this->Suppliers->save($supplier)) {
                $this->Flash->success(__('Le fournisseur extérieur a été enregistré avec succès.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Impossible d\'enregistrer le fournisseur. Veuillez vérifier les erreurs du formulaire.'));
        }
        
        $this->set(compact('supplier'));
    }

    /**
     * Modifier un fournisseur via son UUID
     */
    public function edit($uuid = null)
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity ? $identity->get('company_id') : null;
        $userId = $identity ? $identity->get('id') : null;

        // Recherche par UUID et cloisonnement par entreprise
        $supplier = $this->Suppliers->find()
            ->where([
                'Suppliers.uuid' => $uuid,
                'Suppliers.company_id' => $companyId,
                'Suppliers.deleted_at IS' => null
            ])
            ->firstOrFail();

        if ($this->request->is(['post', 'put', 'patch'])) {
            $supplier = $this->Suppliers->patchEntity($supplier, $this->request->getData());
            $supplier->modified_by = $userId;

            if ($this->Suppliers->save($supplier)) {
                $this->Flash->success(__('Les informations du fournisseur ont été mises à jour.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Impossible de modifier la fiche fournisseur. Veuillez corriger les erreurs.'));
        }

        $this->set(compact('supplier'));
    }

    /**
     * Détails d'un fournisseur (Fiche complète + Historique des bons de commande)
     */
    public function view($uuid = null)
    {
        $identity = $this->request->getAttribute('identity');
        $companyId = $identity ? $identity->get('company_id') : null;

        // Récupération de la fiche complète du fournisseur via son UUID
        $supplier = $this->Suppliers->find()
            ->where([
                'Suppliers.uuid' => $uuid,
                'Suppliers.company_id' => $companyId,
                'Suppliers.deleted_at IS' => null
            ])
            ->firstOrFail();

        // Récupération de l'historique de ses commandes (SupplyOrders)
        $SupplyOrdersTable = TableRegistry::getTableLocator()->get('SupplyOrders');
        $orders = $SupplyOrdersTable->find()
            ->contain(['Agencies'])
            ->where(['SupplyOrders.supplier_id' => $supplier->id]) // Liaison interne par ID entier
            ->orderBy(['SupplyOrders.created' => 'DESC'])
            ->all();

        $this->set(compact('supplier', 'orders'));
    }


    /**
     * Delete method
     *
     * @param string|null $id Supplier id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $supplier = $this->Suppliers->get($id);
        if ($this->Suppliers->delete($supplier)) {
            $this->Flash->success(__('The supplier has been deleted.'));
        } else {
            $this->Flash->error(__('The supplier could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
