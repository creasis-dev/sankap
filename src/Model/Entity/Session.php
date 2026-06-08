<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\ORM\TableRegistry;

/**
 * Session Entity
 */
class Session extends Entity
{
    protected array $_accessible = [
        'uuid' => true,
        'user_id' => true,
        'agency_id' => true,
        'company_id' => true,
        'till_id' => true,
        'opening_date' => true,
        'open_by' => true,
        'closing_date' => true,
        'close_by' => true,
        'opening_balance' => true,
        'expected_balance' => true,
        'closing_balance' => true,
        'cash_error' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'user' => true,
        'agency' => true,
        'company' => true,
        'payments' => true,
    ];

    protected array $_virtual = ['opener', 'closer', 'agent_name', 'status_badge', 'agency_name'];

    /**
     * Retourne le nom de l'utilisateur ayant ouvert la session
     */
    protected function _getOpener(): string
    {
        // PROTECTION : Si open_by n'est pas défini, on s'arrête
        if (empty($this->open_by)) {
            return 'Non défini';
        }

        try {
            $UserTable = TableRegistry::getTableLocator()->get('Users');
            $user = $UserTable->get($this->open_by);
            return $user->last_name . ' ' . $user->first_name;
        } catch (\Cake\Datasource\Exception\RecordNotFoundException $e) {
            return 'Inconnu';
        }
    }

    /**
     * Retourne le nom de l'utilisateur ayant fermé la session
     */
    protected function _getCloser(): string
    {
        // PROTECTION : Si close_by n'est pas défini ou session encore ouverte
        if ($this->status !== 2 || empty($this->close_by)) {
            return $this->status === 1 ? 'Session ouverte' : 'N/A';
        }
        
        try {
            $UserTable = TableRegistry::getTableLocator()->get('Users');
            $user = $UserTable->get($this->close_by);
            return $user->last_name . ' ' . $user->first_name;
        } catch (\Cake\Datasource\Exception\RecordNotFoundException $e) {
            return 'Inconnu';
        }
    }

    /**
     * Nom de l'agent responsable (User associé)
     */
    protected function _getAgentName(): string
    {
        // PROTECTION : Si pas de user_id
        if (empty($this->user_id)) {
            return 'Non assigné';
        }

        try {
            $UserTable = TableRegistry::getTableLocator()->get('Users');
            $user = $UserTable->get($this->user_id);
            return h($user->first_name . ' ' . $user->last_name);
        } catch (\Cake\Datasource\Exception\RecordNotFoundException $e) {
            return 'Inconnu';
        }
    }

    /**
     * Badge de statut HTML
     */
    protected function _getStatusBadge(): string
    {
        if ($this->status === 1) {
            return '<span class="badge" style="color:#27ae60; background:#eafaf1; padding:2px 8px; border-radius:4px;">OUVERTE</span>';
        }
        return '<span class="badge" style="color:#7f8c8d; background:#f8f9fa; padding:2px 8px; border-radius:4px;">CLÔTURÉE</span>';
    }

    /**
     * verification de statut
     */
    protected function _getIsLocked(): bool
    {
        if ($this->status === 2 && $this->close_by === null && $this->closing_date === null) {
            return true;
        }
        return false;
    }

    protected function _getIsOpened(): bool
    {
        if ($this->status === 1 && $this->close_by === null && $this->closing_date === null) {
            return true;
        }
        return false;
    }

    protected function _getIsClosed(): bool
    {
        if ($this->status === 2 && $this->close_by != null && $this->closing_date != null) {
            return true;
        }
        return false;
    }

    /**
     * Nom de l'agence sécurisé
     */
    protected function _getAgencyName(): string
    {
        // PROTECTION : Si pas d'agency_id
        if (empty($this->agency_id)) {
            return 'Non spécifiée';
        }

        try {
            $AgencyTable = TableRegistry::getTableLocator()->get('Agencies');
            $agency = $AgencyTable->get($this->agency_id);
            return h($agency->name);
        } catch (\Cake\Datasource\Exception\RecordNotFoundException $e) {
            return 'Inconnu';
        }
    }
}