<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

class PaymentMethodsSummariesTable extends Table
{
    /**
     * @param array<string, mixed> $config Configuration
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        // Liaison avec la vue SQL
        $this->setTable('v_payment_methods_summaries');

        // Définition de la clé primaire virtuelle
        $this->setPrimaryKey('id');
    }
}