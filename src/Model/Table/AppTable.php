<?php
// src/Model/Table/AppTable.php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Routing\Router;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\Validation\Validator;
use Cake\Datasource\ConnectionManager;
use Exception;
use Cake\Database\Expression\QueryExpression;

class AppTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        // On récupère le company_id depuis la session via Router
        $session = Router::getRequest()?->getSession();
        $companyId = $session?->read('Auth.current_company_id');

        if ($companyId) {
            $this->addBehavior('Multitenant', [
                'scope_value' => $companyId,
                'field' => 'company_id'
            ]);
        }
    }
}