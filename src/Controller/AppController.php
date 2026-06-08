<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use Cake\Controller\Controller;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link https://book.cakephp.org/5/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{
    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('FormProtection');`
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');
        /*
         * Enable the following component for recommended CakePHP form protection settings.
         * see https://book.cakephp.org/5/en/controllers/components/form-protection.html
         */
        //$this->loadComponent('FormProtection');
    }

    /**
     * Vérifie si l'utilisateur connecté possède un rôle autorisé.
     * Sinon, le redirige vers le tableau de bord avec un message d'erreur.
     *
     * @param array $allowedRoles Liste des rôles autorisés (ex: ['admin', 'manager'])
     * @return \Cake\Http\Response|null Retourne une Réponse de redirection ou null si autorisé
     */
    protected function allowOnlyRoles(array $allowedRoles): ?\Cake\Http\Response
    {
        // 1. Récupérer l'identité de l'utilisateur connecté
        $identity = $this->Authentication->getIdentity();
        
        // 2. Si l'utilisateur n'est pas connecté ou si son rôle n'est pas dans la liste
        if (!$identity || !in_array($identity->get('role'), $allowedRoles)) {
            $this->Flash->error(__('Accès refusé. Vous n\'avez pas les permissions nécessaires pour accéder à cette page.'));
            
            // Redirection vers le tableau de bord (Ajuste le controller/action selon ton application)
            return $this->redirect([
                'controller' => 'Dashboard', 
                'action' => 'index'
            ]);
        }

        // L'utilisateur a le bon rôle, on continue normalement
        return null;
    }
    

    public function beforeRender(\Cake\Event\EventInterface $event)
    {
        parent::beforeRender($event);

        // On charge la table des modes de paiement
        $paymentMethodsTable = $this->fetchTable('PaymentMethods');
        
        // Récupération de la session pour filtrer par entreprise si nécessaire
        $session = $this->getRequest()->getSession();
        $user = $session->read('Auth');
        $companyId = $user['current_company_id'] ?? $user['company_id'] ?? null;

        $query = $paymentMethodsTable->find('list', keyField: 'id', valueField: 'name');

        // Si votre application gère le multi-entreprise
        if ($companyId) {
            $query->where(['PaymentMethods.company_id' => $companyId]);
        }
        
        // Uniquement les méthodes actives (si vous avez un champ status)
        // $query->where(['PaymentMethods.status' => 1]);

        $paymentMethods = $query->orderBy(['PaymentMethods.name' => 'ASC'])->toArray();

        // On envoie la variable à TOUTES les vues et éléments (dont la modale)
        $this->set('paymentMethods', $paymentMethods);
        $this->set('thisUser', $this->request->getAttribute('identity'));
    }

    
    protected function userCan(array|string $requiredActions): bool
    {
        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            return false; // pas connecté
        }

        $userId = $identity->get('id');
        $connectionStatus = $identity->get('connection_status');

        // 🔑 Super admin bypass
        if ($userId === 1 && $connectionStatus === 'online') {
            return true;
        }

        // Normaliser en tableau
        $requiredActions = (array)$requiredActions;

        // Connexion DB
        $conn = ConnectionManager::get('default');

        // Récupérer les actions via les rôles
        $rows = $conn->execute(
            "SELECT DISTINCT a.name AS action_name
             FROM user_roles ur
             JOIN roles r ON ur.role_id = r.id
             JOIN role_actions ra ON r.id = ra.role_id
             JOIN actions a ON ra.action_id = a.id
             WHERE ur.user_id = :uid",
            ['uid' => $userId]
        )->fetchAll('assoc');

        $userActions = array_map(fn($row) => strtolower($row['action_name']), $rows);

        // Vérifier si au moins une action requise est présente
        foreach ($requiredActions as $action) {
            if (in_array(strtolower($action), $userActions, true)) {
                return true;
            }
        }

        return false;
    }
}
