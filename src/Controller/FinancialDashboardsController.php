<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\ORM\TableRegistry;

class FinancialDashboardsController extends AppController
{
    /**
     * Tableau de bord financier dynamique et cloisonné
     */
    public function index()
    {
        // 1. Récupération de l'utilisateur connecté
        $identity = $this->request->getAttribute('identity');
        $user = $identity ? $identity->getOriginalData() : null;

        if (!$user) {
            $this->Flash->error(__("Session expirée. Veuillez vous reconnecter."));
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $role = $user->role;
        $companyId = $user->company_id;
        $agencyId = $user->agency_id;

        $agenciesTable = $this->fetchTable('Agencies');
        $tillsTable = $this->fetchTable('Tills');

        // 2. Traitement des données selon le rôle (Aiguillage)
        switch ($role) {
            case 'owner':
                // VISION MACRO : Toutes les agences de la compagnie
                $agencies = $agenciesTable->find()
                    ->where(['company_id' => $companyId, 'deleted_at IS' => null])
                    ->all();

                // Agrégations globales de l'entreprise via l'API SelectQuery de CakePHP 5
                $statsQuery = $agenciesTable->find();
                $globalStats = $statsQuery->select([
                    'total_cash' => $statsQuery->func()->sum('balance'),
                    'total_receivables' => $statsQuery->func()->sum('total_receivables'),
                    'total_payables' => $statsQuery->func()->sum('total_payables'),
                    'total_net_cash' => $statsQuery->func()->sum('net_cash'),
                    'total_gains' => $statsQuery->func()->sum('gain'),
                    'total_expenses' => $statsQuery->func()->sum('expense')
                ])->where(['company_id' => $companyId, 'deleted_at IS' => null])->first();

                $this->set(compact('agencies', 'globalStats'));
                return $this->render('owner'); // Redirige vers templates/FinancialDashboards/owner.php

            case 'manager':
                if (!$agencyId) {
                    $this->Flash->error(__("Erreur : Votre compte manager n'est rattaché à aucune agence."));
                    return $this->redirect('/');
                }

                // VISION PERFORMANCE : L'agence du manager et toutes ses caisses
                $agency = $agenciesTable->find()->where(['id' => $agencyId, 'deleted_at IS' => null])->firstOrFail();
                $tills = $tillsTable->find()->where(['agency_id' => $agencyId, 'deleted_at IS' => null])->all();

                $this->set(compact('agency', 'tills'));
                return $this->render('manager'); // Redirige vers templates/FinancialDashboards/manager.php

            case 'cashier':
                if (!$agencyId) {
                    $this->Flash->error(__("Erreur : Votre compte caissier n'est rattaché à aucune agence."));
                    return $this->redirect('/');
                }

                // VISION FLUX & LOGISTIQUE : Recherche de la caisse assignée au caissier (ou principale par défaut)
                $till = $tillsTable->find()
                    ->where([
                        'agency_id' => $agencyId, 
                        'deleted_at IS' => null
                    ])
                    ->order(['is_main' => 'DESC']) // Priorité à la caisse principale si aucune n'est affectée
                    ->first();

                $this->set(compact('till'));
                return $this->render('cashier'); // Redirige vers templates/FinancialDashboards/cashier.php

            default:
                $this->Flash->error(__("Accès refusé. Profil non autorisé à consulter les finances."));
                return $this->redirect('/');
        }
    }
}