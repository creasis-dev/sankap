<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\I18n\FrozenTime;
use Cake\Datasource\ConnectionManager;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Exception;

/**
 * IngredientInventories Controller
 *
 * @property \App\Model\Table\IngredientInventoriesTable $IngredientInventories
 */
class IngredientInventoriesController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        // Chargement des modèles nécessaires
        $this->Agencies = $this->fetchTable('Agencies');
        $this->Ingredients = $this->fetchTable('Ingredients');
        $this->AgenciesIngredients = $this->fetchTable('AgenciesIngredients');
        $this->IngredientTransfers = $this->fetchTable('IngredientTransfers');
        $this->IngredientInventories = $this->fetchTable('IngredientInventories');
        $this->IngredientInventoryItems = $this->fetchTable('IngredientInventoryItems');
    }

    public function add()
    {
        $ingredientInventory = $this->IngredientInventories->newEmptyEntity();
        $identity = $this->request->getAttribute('identity');
        $agencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            // Forçage des clés de sécurité et du statut initial
            $data['agency_id'] = $agencyId;
            $data['user_id'] = $identity->get('id');
            $data['company_id'] = $companyId;
            $data['status'] = 'draft';
            $data['uuid'] = \Cake\Utility\Text::uuid();

            // Si la date est saisie dans le formulaire, CakePHP 5 la convertira automatiquement.
            // Sinon, on applique la date et l'heure actuelle par sécurité.
            if (empty($data['inventory_date'])) {
                $data['inventory_date'] = FrozenTime::now();
            }

            $ingredientInventory = $this->IngredientInventories->patchEntity($ingredientInventory, $data, [
                'associated' => ['IngredientInventoryItems']
            ]);

            if ($this->IngredientInventories->save($ingredientInventory)) {
                $this->Flash->success(__('Le brouillon de l\'inventaire a été sauvegardé. Veuillez vérifier les écarts.'));
                return $this->redirect(['action' => 'view', $ingredientInventory->uuid]);
            }
            $this->Flash->error(__('Impossible d\'enregistrer l\'inventaire. Veuillez réessayer.'));
        }

        // Pour le premier affichage, on pré-remplit l'entité avec l'heure actuelle
        if (!$this->request->is('post')) {
            $ingredientInventory->inventory_date = FrozenTime::now();
        }

        $agencyIngredients = $this->AgenciesIngredients->find()
            ->contain(['Ingredients'])
            ->where(['AgenciesIngredients.agency_id' => $agencyId])
            ->all();

        if ($agencyIngredients->isEmpty()) {
            $this->Flash->warning(__('Votre agence n\'a aucun ingrédient configuré.'));
            return $this->redirect(['controller' => 'IngredientDashboards', 'action' => 'index']);
        }

        $this->set(compact('ingredientInventory', 'agencyIngredients'));
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->IngredientInventories->find()
            ->contain(['Companies', 'Agencies']);
        $ingredientInventories = $this->paginate($query);

        $this->set(compact('ingredientInventories'));
    }

    /**
     * View method
     *
     * @param string|null $id Ingredient Inventory id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($uuid = null)
    {
        $ingredientInventory = $this->IngredientInventories->findByUuid($uuid)->contain(['Companies', 'Agencies', 'Users', 'IngredientInventoryItems' => ['Ingredients']])->firstOrFail();
        $this->set(compact('ingredientInventory'));
    }

    /**
     * Modifier un brouillon d'inventaire
     *
     * @param string|null $id ID de l'inventaire.
     * @return \Cake\Http\Response|null|void Redirige en cas de succès.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Si l'inventaire n'existe pas.
     */
    public function edit($uuid = null)
    {
        // 1. Récupération de l'inventaire avec ses lignes d'ingrédients associées
        $ingredientInventory = $this->IngredientInventories->findByUuid($uuid)->contain(['IngredientInventoryItems' => ['Ingredients']])->firstOrFail();

        // 2. SÉCURITÉ : Bloquer la modification si l'inventaire est déjà clôturé/validé
        if ($ingredientInventory->status === 'completed') {
            $this->Flash->error(__('Cet inventaire a été validé et clôturé. Il est définitivement verrouillé contre toute modification.'));
            return $this->redirect(['action' => 'view', $id]);
        }

        $identity = $this->request->getAttribute('identity');
        $agencyId = $identity ? $identity->get('agency_id') : null;

        // 3. SÉCURITÉ SUPPLÉMENTAIRE : Un chef d'agence ne peut modifier que l'inventaire de sa propre agence
        if ($identity && $identity->get('role') === 'agency_chief' && $ingredientInventory->agency_id !== $agencyId) {
            $this->Flash->error(__('Vous n\'avez pas l\'autorisation de modifier l\'inventaire d\'une autre agence.'));
            return $this->redirect(['controller' => 'IngredientDashboards', 'action' => 'index']);
        }

        // 4. Traitement de la soumission du formulaire (POST ou PUT)
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $data['modified_by'] = $identity ? $identity->get('id') : null;

            // On associe les données reçues à l'entité existante
            $ingredientInventory = $this->IngredientInventories->patchEntity($ingredientInventory, $data, [
                'associated' => ['IngredientInventoryItems']
            ]);

            if ($this->IngredientInventories->save($ingredientInventory)) {
                $this->Flash->success(__('Le brouillon de l\'inventaire a été mis à jour avec succès.'));
                return $this->redirect(['action' => 'view', $ingredientInventory->id]);
            }
            $this->Flash->error(__('Impossible de mettre à jour l\'inventaire. Veuillez corriger les erreurs.'));
        }

        $this->set(compact('ingredientInventory'));
    }

    /**
     * Valide un inventaire via son UUID et réaligne le stock physique
     *
     * @param string|null $uuid UUID de l'inventaire (ex: "123e4567-e89b-12d3-a456-426614174000")
     * @return \Cake\Http\Response|null|void Redirige vers la vue de l'inventaire.
     */
    public function validateInventory(?string $uuid = null)
    {
        // 1. Sécurité : Limiter strictement l'accès aux requêtes POST ou PUT
        $this->request->allowMethod(['post', 'put']);
        
        if (empty($uuid)) {
            $this->Flash->error(__('UUID d\'inventaire invalide ou manquant.'));
            return $this->redirect(['controller' => 'IngredientDashboards', 'action' => 'index']);
        }
        
        // 2. Récupération de l'inventaire via son UUID
        $inventory = $this->IngredientInventories->findByUuid($uuid)->contain(['IngredientInventoryItems'])->firstOrFail();

        // 3. Sécurité : Empêcher une double validation
        if ($inventory->status === 'completed') {
            $this->Flash->error(__('Cet inventaire a déjà été validé et clôturé.'));
            return $this->redirect(['action' => 'view', $inventory->id]);
        }

        // Début de la transaction SQL sécurisée
        $connection = ConnectionManager::get('default');
        $connection->begin();

        try {

            foreach ($inventory->ingredient_inventory_items as $item) {
                // Recherche du stock actuel (liaison composite agence + ingrédient)
                $stock = $this->AgenciesIngredients->find()
                    ->where([
                        'agency_id' => $item->agency_id,
                        'ingredient_id' => $item->ingredient_id
                    ])
                    ->first();

                if (!$stock) {
                    $stock = $this->AgenciesIngredients->newEmptyEntity();
                    $stock->agency_id = $item->agency_id;
                    $stock->ingredient_id = $item->ingredient_id;
                }

                // Enregistrement de l'écart historique sur la ligne
                $item->discrepancy = $item->actual_quantity - $item->theoretical_quantity;
                $this->IngredientInventories->IngredientInventoryItems->saveOrFail($item);

                // Écrasement du stock par la valeur réelle du terrain
                $stock->quantity = $item->actual_quantity;
                $this->AgenciesIngredients->saveOrFail($stock);
            }

            // Clôture définitive de la session d'inventaire
            $inventory->status = 'completed';
            $inventory->modified_by = $this->request->getAttribute('identity')?->get('id');
            $this->IngredientInventories->saveOrFail($inventory);

            // Validation de la transaction
            $connection->commit();
            $this->Flash->success(__('L\'inventaire a été clôturé avec succès. Les stocks ont été réalignés.'));
            
        } catch (Exception $e) {
            // Annulation de tous les changements en cas d'erreur
            $connection->rollback();
            $this->Flash->error(__('Erreur lors de la validation des stocks : ') . $e->getMessage());
        }

        return $this->redirect(['action' => 'view', $inventory->uuid]);
    }

    /**
     * Action 1 : Télécharger le modèle de fichier d'import (Format CSV UTF-8)
     */
    public function downloadTemplate()
    {
        $this->request->allowMethod(['get']);
        $identity = $this->request->getAttribute('identity');
        $agencyId = $identity ? $identity->get('agency_id') : null;

        $ingredients = $this->AgenciesIngredients->find()
            ->contain(['Ingredients'])
            ->where(['AgenciesIngredients.agency_id' => $agencyId])
            ->all();

        // 1. Préparation de la réponse avec le bon type MIME
        $response = $this->response->withType('csv')
            ->withHeader('Content-Disposition', 'attachment; filename="modele_initialisation_stocks.csv"')
            ->withHeader('Cache-Control', 'max-age=0');

        // 2. Écriture du CSV en mémoire
        $stream = fopen('php://memory', 'w+');
        // BOM UTF-8 pour Excel
        fprintf($stream, chr(0xEF).chr(0xBB).chr(0xBF));

        // En-têtes du modèle
        fputcsv($stream, ['ID_INGREDIENT', 'NOM_INGREDIENT', 'UNITE', 'QUANTITE_REELLE'], ';');

        // Remplissage des données
        foreach ($ingredients as $item) {
            fputcsv($stream, [
                $item->ingredient_id,
                $item->ingredient->name,
                $item->ingredient->unit,
                '' // Colonne vide à remplir
            ], ';');
        }

        rewind($stream);
        $csvContent = stream_get_contents($stream);
        fclose($stream);

        // 3. Utilisation du CallbackStream natif de CakePHP (Propre, conforme et ultra-léger)
        $body = new \Cake\Http\CallbackStream(function () use ($csvContent) {
            return $csvContent;
        });

        return $response->withBody($body);
    }

    /**
     * Action 2 : Traiter l'import du fichier Excel/CSV complété
     */
    public function importExcel()
    {
        $identity = $this->request->getAttribute('identity');
        $agencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        if ($this->request->is('post')) {
            $file = $this->request->getData('excel_file');

            // Validation sommaire du fichier
            if (!$file || $file->getError() !== UPLOAD_ERR_OK) {
                $this->Flash->error(__('Fichier invalide ou manquant.'));
                return $this->redirect(['action' => 'importExcel']);
            }

            $filePath = $file->getStream()->getMetadata('uri');
            $connection = ConnectionManager::get('default');
            $connection->begin();

            try {
                // Lecture automatique du format (Excel, LibreOffice, ou CSV) via PhpSpreadsheet
                $spreadsheet = IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray();

                $importCount = 0;

                // On boucle sur les lignes (on saute l'en-tête à l'index 0)
                for ($i = 1; $i < count($rows); $i++) {
                    $row = $rows[$i];
                    
                    // Si la ligne est vide ou s'il manque l'ID, on passe
                    if (empty($row[0]) || !isset($row[3]) || $row[3] === '') {
                        continue; 
                    }

                    $ingredientId = $row[0];
                    // Gestion du séparateur décimal (remplace la virgule par un point pour PHP)
                    $quantity = floatval(str_replace(',', '.', (string)$row[3]));

                    // Recherche ou création de la liaison de stock
                    $stock = $this->AgenciesIngredients->find()
                        ->where(['agency_id' => $agencyId, 'ingredient_id' => $ingredientId])
                        ->first();

                    if (!$stock) {
                        $stock = $this->AgenciesIngredients->newEmptyEntity();
                        $stock->agency_id = $agencyId;
                        $stock->ingredient_id = $ingredientId;
                    }

                    $stock->quantity = $quantity;
                    $this->AgenciesIngredients->saveOrFail($stock);
                    $importCount++;
                }

                $connection->commit();
                $this->Flash->success(__('{0} ingrédient(s) ont été mis à jour avec succès.', $importCount));
                return $this->redirect(['controller' => 'IngredientDashboards', 'action' => 'index']);

            } catch (Exception $e) {
                $connection->rollback();
                $this->Flash->error(__('Erreur lors de la lecture du fichier : ') . $e->getMessage());
            }
        }
    }

    /**
     * Fiche de Stock - Vue Filtrée par Rôle
     */
    public function myStock()
    {
        $identity = $this->request->getAttribute('identity');
        $userRole = $identity ? $identity->get('role') : 'manager'; 
        $userAgencyId = $identity ? $identity->get('agency_id') : null;
        $companyId = $identity ? $identity->get('company_id') : null;

        // Récupération des filtres de recherche (Query string)
        $selectedIngredientId = $this->request->getQuery('ingredient_id');
        $selectedAgencyId = $this->request->getQuery('agency_id');

        // Initialisation des conditions de base pour le catalogue de stock actuel
        $stockConditions = [];

        // -----------------------------------------------------------------
        // DROITS & FILTRES SÉCURISÉS
        // -----------------------------------------------------------------
        if ($userRole === 'owner') {
            // Le Owner voit tout par défaut, ou filtre sur une agence spécifique choisie
            if (!empty($selectedAgencyId)) {
                $stockConditions['AgenciesIngredients.agency_id'] = $selectedAgencyId;
            } else {
                // Par sécurité, on limite au périmètre de son entreprise globale
                $stockConditions['Agencies.company_id'] = $companyId;
            }
            // Liste des agences pour le menu déroulant du Owner
            $agencies = $this->Agencies->find('list', limit: 200)->where(['company_id' => $companyId])->all();
            $this->set(compact('agencies'));
        } else {
            // Le Manager (Chef d'agence) est STRICTEMENT confiné à son agence
            $stockConditions['AgenciesIngredients.agency_id'] = $userAgencyId;
            $selectedAgencyId = $userAgencyId; // Écrase toute tentative de triche via l'URL
        }

        if (!empty($selectedIngredientId)) {
            $stockConditions['AgenciesIngredients.ingredient_id'] = $selectedIngredientId;
        }

        // 1. Récupération des stocks physiques actuels correspondants
        $stocks = $this->AgenciesIngredients->find()
            ->contain(['Ingredients', 'Agencies'])
            ->where($stockConditions)
            ->orderBy(['Agencies.name' => 'ASC', 'Ingredients.name' => 'ASC'])
            ->all();

        // 2. HISTORIQUE DES MOUVEMENTS (Uniquement si un ingrédient précis est ciblé)
        $history = [];
        if (!empty($selectedIngredientId) && !empty($selectedAgencyId)) {
            
            // A. Récupération des transferts validés liés à cet ingrédient pour cette agence
            $transfers = $this->IngredientTransfers->find()
                ->where([
                    'ingredient_id' => $selectedIngredientId,
                    'status' => 'completed', // Uniquement les flux finalisés
                    'OR' => [
                        'source_agency_id' => $selectedAgencyId,
                        'destination_agency_id' => $selectedAgencyId
                    ]
                ])->all();

            foreach ($transfers as $t) {
                $isSource = ($t->source_agency_id == $selectedAgencyId);
                $history[] = [
                    'date' => $t->created,
                    'type' => $isSource ? '🔴 Sortie (Transfert)' : '🟢 Entrée (Transfert)',
                    'reference' => 'TRF-' . substr((string)$t->id, 0, 8),
                    'quantity' => $isSource ? -$t->quantity : $t->quantity,
                    'description' => $isSource ? 'Expédié vers une autre agence' : 'Reçu d\'une autre agence'
                ];
            }

            // B. Récupération des ajustements d'inventaires validés
            $inventories = $this->IngredientInventoryItems->find()
                ->contain(['IngredientInventories'])
                ->where([
                    'IngredientInventoryItems.ingredient_id' => $selectedIngredientId,
                    'IngredientInventoryItems.agency_id' => $selectedAgencyId,
                    'IngredientInventories.status' => 'completed'
                ])->all();

            foreach ($inventories as $i) {
                if ($i->discrepancy != 0) {
                    $history[] = [
                        'date' => $i->ingredient_inventories->inventory_date,
                        'type' => $i->discrepancy < 0 ? '🔴 Perte (Inventaire)' : '🟢 Surplus (Inventaire)',
                        'reference' => 'INV-' . substr((string)$i->ingredient_inventory_id, 0, 8),
                        'quantity' => $i->discrepancy,
                        'description' => 'Réalignement suite à contrôle physique'
                    ];
                }
            }

            // Tri de l'historique fusionné par date décroissante
            usort($history, function ($a, $b) {
                return $b['date']->getTimestamp() <=> $a['date']->getTimestamp();
            });
        }

        // Liste de tous les ingrédients pour le filtre de recherche
        $ingredients = $this->Ingredients->find('list', keyField: 'id', valueField: 'name')->orderBy(['name' => 'ASC'])->all();

        $this->set(compact('stocks', 'ingredients', 'history', 'userRole', 'selectedIngredientId', 'selectedAgencyId'));
    }

    /**
     * downloadTemplate method
     *
     * @return \Cake\Http\Response|null|void
     * Génère et propulse instantanément le téléchargement d'un fichier CSV propre contenant la liste des ingrédients de l'agence avec une colonne "quantite_reelle" vide.
     */
    /*public function add()
    {
        $ingredientInventory = $this->IngredientInventories->newEmptyEntity();
        if ($this->request->is('post')) {
            $ingredientInventory = $this->IngredientInventories->patchEntity($ingredientInventory, $this->request->getData());
            if ($this->IngredientInventories->save($ingredientInventory)) {
                $this->Flash->success(__('The ingredient inventory has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The ingredient inventory could not be saved. Please, try again.'));
        }
        $companies = $this->IngredientInventories->Companies->find('list', limit: 200)->all();
        $agencies = $this->IngredientInventories->Agencies->find('list', limit: 200)->all();
        $this->set(compact('ingredientInventory', 'companies', 'agencies'));
    }*/

    /**
     * Edit method
     *
     * @param string|null $id Ingredient Inventory id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    /*public function edit($id = null)
    {
        $ingredientInventory = $this->IngredientInventories->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $ingredientInventory = $this->IngredientInventories->patchEntity($ingredientInventory, $this->request->getData());
            if ($this->IngredientInventories->save($ingredientInventory)) {
                $this->Flash->success(__('The ingredient inventory has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The ingredient inventory could not be saved. Please, try again.'));
        }
        $companies = $this->IngredientInventories->Companies->find('list', limit: 200)->all();
        $agencies = $this->IngredientInventories->Agencies->find('list', limit: 200)->all();
        $this->set(compact('ingredientInventory', 'companies', 'agencies'));
    }*/

    /**
     * Delete method
     *
     * @param string|null $id Ingredient Inventory id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $ingredientInventory = $this->IngredientInventories->get($id);
        if ($this->IngredientInventories->delete($ingredientInventory)) {
            $this->Flash->success(__('The ingredient inventory has been deleted.'));
        } else {
            $this->Flash->error(__('The ingredient inventory could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
