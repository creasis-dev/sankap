<?php
namespace App\Model\Behavior;

use Cake\ORM\Behavior;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use ArrayObject;

class MultitenantBehavior extends Behavior
{
    // Configuration par défaut
    protected array $_defaultConfig = [
        'field' => 'company_id',
        'scope_value' => null, // L'ID de l'entreprise actuelle
    ];

    /**
     * Intercepte avant chaque lecture (find)
     */
    public function beforeFind(EventInterface $event, SelectQuery $query, ArrayObject $options, $primary): void
    {
        $scopeValue = $this->getConfig('scope_value');
        $field = $this->getConfig('field');

        // Si on a un ID d'entreprise en session, on filtre
        if ($scopeValue) {
            // On vérifie si la table possède bien la colonne pour éviter les erreurs SQL
            if ($this->_table->getSchema()->hasColumn($field)) {
                $query->where([$this->_table->getAlias() . '.' . $field => $scopeValue]);
            }
        }
    }

    /**
     * Intercepte avant chaque insertion pour forcer le company_id
     */
    public function beforeSave(EventInterface $event, $entity, ArrayObject $options): void
    {
        $scopeValue = $this->getConfig('scope_value');
        $field = $this->getConfig('field');

        if ($scopeValue && $this->_table->getSchema()->hasColumn($field)) {
            $entity->set($field, $scopeValue);
        }
    }
}