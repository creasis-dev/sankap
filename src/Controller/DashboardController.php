<?php 
namespace App\Controller;

use Cake\I18n\FrozenTime;

class DashboardController extends AppController
{
    public function index()
    {
        $session = $this->request->getSession();
        $identity = $this->Authentication->getIdentity();
        
        $companyId = $session->read('Config.company_id');
        $agencyId = $session->read('Config.agency_id');
        $role = $identity->get('role');

        $productionsTable = $this->fetchTable('Productions');
        $sessionsTable = $this->fetchTable('ProductionSessions');

        // Initialisation de la requête principale
        $query = $productionsTable->find();
        $statsQuery = $sessionsTable->find();
        $activeSessionsQuery = $sessionsTable->find()->where(['ProductionSessions.status' => 'open']);

        // LOGIQUE DE FILTRE (Le Middleware de l'entreprise/agence)
        if ($role === 'super_admin') {
            $viewType = 'global'; 
        } elseif ($agencyId) {
            $viewType = 'agency';
            $query->where(['Productions.agency_id' => $agencyId]);
            $statsQuery->where(['ProductionSessions.agency_id' => $agencyId]);
            $activeSessionsQuery->where(['ProductionSessions.agency_id' => $agencyId]);
        } else {
            $viewType = 'company';
            $query->where(['Productions.company_id' => $companyId]);
            $statsQuery->where(['ProductionSessions.company_id' => $companyId]);
            $activeSessionsQuery->where(['ProductionSessions.company_id' => $companyId]);
        }

        // 1. Statistiques de production (via production_sessions)
        $sessionStats = $statsQuery->select([
            // 'total_dough' => $statsQuery->func()->sum('total_price'),
            // 'total_produced' => $statsQuery->func()->sum('avg_produced_qty'),
            // On peut calculer un rendement moyen de la pâte transformée
        ])->first();

        // 2. Les dernières productions unitaires avec leurs produits
        // Attention : On passe par 'ProductionsProducts' car c'est une relation HasMany
        $recentProductions = $query
            ->contain([
                'Agencies', 
                'ProductionSessions', 
                'Products' // Jointure vers les produits finis
            ])
            ->orderBy(['Productions.created' => 'DESC']) // Ton schéma utilise `created`
            ->limit(10)
            ->all();

        // 3. Sessions ouvertes actuellement
        $activeSessions = $activeSessionsQuery
            ->contain(['Agencies'])
            ->all();

        $this->set(compact('recentProductions', 'viewType', 'sessionStats', 'activeSessions'));
    }
}