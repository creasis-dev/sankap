<?php
namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\ORM\Locator\TableLocator;

class CashEnforcerComponent extends Component
{
    /**
     * Blocage strict des opérations si la session de caisse n'est pas ouverte (status = 1)
     */
    public function startup($event)
    {
        $controller = $this->getController();
        $request = $controller->getRequest();
        $session = $request->getSession();
        $user = $session->read('Auth');

        if (!$user) {
            return;
        }

        // On laisse passer les Owners (Pas de caisse physique obligatoire)
        if ((empty($user['agency_id']) && empty($user['current_agency_id'])) || (isset($user['role']) && $user['role'] === 'owner')) {
            return;
        }

        // Contrôleurs et actions critiques à verrouiller
        $criticalControllers = ['Expenses', 'Payments'];
        $criticalActions = ['add', 'edit', 'delete'];

        if (in_array($request->getParam('controller'), $criticalControllers) && 
            in_array($request->getParam('action'), $criticalActions)) {
            
            $tableLocator = new TableLocator();
            $sessionsTable = $tableLocator->get('Sessions');

            // Vérification de la session active selon TES colonnes SQL
            $activeSession = $sessionsTable->find()
                ->where([
                    'Sessions.user_id' => $user['id'],
                    'Sessions.agency_id' => $user['current_agency_id'] ?? $user['agency_id'],
                    'Sessions.company_id' => $user['company_id'],
                    'Sessions.status' => 1, // 1 = Ouverte selon ton COMMENT
                    'Sessions.deleted_at IS' => null
                ])
                ->first();

            if (!$activeSession) {
                $controller->Flash->error(__('Opération refusée : Vous devez ouvrir une session de caisse avant de pouvoir enregistrer un mouvement financier.'));
                return $controller->redirect(['controller' => 'Sessions', 'action' => 'open']);
            }

            // Injection de la session active dans l'objet Request pour s'en servir dans les add/edit
            $request = $request->withAttribute('active_cash_session', $activeSession);
            $controller->setRequest($request);
        }
    }
}