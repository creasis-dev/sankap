<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AgenciesCustomer Entity
 *
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property int $agency_id
 * @property int $customer_id
 * @property int $status
 * @property string|null $discount_value
 * @property string $amount_due
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\Customer $customer
 */
class AgenciesCustomer extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'uuid' => true,
        'company_id' => true,
        'agency_id' => true,
        'customer_id' => true,
        'status' => true,
        'discount_value' => true,
        'amount_due' => true,
        'debt_limit' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'company' => true,
        'agency' => true,
        'customer' => true,
    ];/**
     * Déclaration des champs virtuels à inclure lors des conversions (toArray / toJson)
     */
    protected array $_virtual = [
        'order_amount_due',
    ];

    /**
     * Getter virtuel : Calcule la somme des restes dus des commandes en cours
     * pour ce client spécifique dans cette agence.
     *
     * @return float
     */
    /*protected function _getOrderAmountDue(): float
    {
        // Sécurité si les identifiants clés ne sont pas encore chargés dans l'entité
        if (empty($this->customer_id) || empty($this->agency_id)) {
            return 0.0;
        }

        // Récupération de la table Orders à la volée
        $ordersTable = TableRegistry::getTableLocator()->get('Orders');

        // Requête de somme optimisée
        $query = $ordersTable->find();
        $sum = $query->select([
                'total_due' => $query->func()->sum('amount_due')
            ])
            ->where([
                'customer_id' => $this->customer_id,
                'agency_id' => $this->agency_id,
                'amount_due >' => 0 // Uniquement les commandes avec un reste dû
            ])
            ->first();

        // Retourne la valeur convertie en float, ou 0.0 s'il n'y a aucune commande
        return $sum && $sum->total_due !== null ? (float)$sum->total_due : 0.0;
    }*/
}
