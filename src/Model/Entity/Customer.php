<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\ORM\TableRegistry;
use Cake\I18n\DateTime;

/**
 * Customer Entity
 *
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property string $first_name
 * @property string $last_name
 * @property string|null $email
 * @property string|null $phone
 * @property int $status
 * @property string|null $discount_value
 * @property string $amount_due
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $deleted_by
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Order[] $orders
 * @property \App\Model\Entity\Agency[] $agencies
 */
class Customer extends Entity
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
        'first_name' => true,
        'last_name' => true,
        'email' => true,
        'phone' => true,
        'status' => true,
        'discount_value' => true,
        'discount_enabled' => true,
        'amount_due' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_by' => true,
        'company' => true,
        'orders' => true,
        'agencies' => true,
    ];    

    // peux recevoir les ristournes
    protected function _getCanReceiveDiscount(): bool
    {
        return (bool)$this->discount_enabled;
    }

    protected function _getName(): string
    {
        return $this->last_name .' '. $this->first_name;
    }

    /**
     * Mutateur (Setter) pour le champ email
     * Transforme automatiquement une chaîne vide en valeur NULL
     */
    protected function _setEmail(?string $email): ?string
    {
        if ($email === null || trim($email) === '') {
            return null;
        }

        return trim($email);
    }

    /**
     * Mutateur (Setter) pour le champ discount_enabled
     * Force la conversion de n'importe quelle entrée en un booléen strict (true/false)
     */
    protected function _setDiscountEnabled($value): int
    {
        if ($value === null || $value === '' || $value === 0 || $value === '0') {
            return 0;
        }

        // Si c'est coché, filter_var renverra true, qu'on transforme en 1 (int)
        return filter_var($value, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
    }

    /**
     * Ajuste la limite de dette d'un client dans une agence spécifique
     * si le nombre de ses commandes livrées au cours des 30 derniers jours est >= 11.
     *
     * @param int $agencyId L'ID de l'agence concernée
     * @return bool True si un ajustement a été fait, False sinon
     */
    public function adjustAgencyDebtLimit(int $agencyId): bool
    {
        $ordersTable = TableRegistry::getTableLocator()->get('Orders');
        $acTable = TableRegistry::getTableLocator()->get('AgenciesCustomers');

        // Calcul de la date charnière : "Il y a 30 jours à partir de maintenant"
        $thirtyDaysAgo = new DateTime('-30 days');

        // 1. Compter les commandes livrées (statut 4) de ce client dans cette agence DEPUIS 30 jours
        $deliveredOrdersCount = $ordersTable->find()
            ->where([
                'Orders.customer_id' => $this->id,
                'Orders.agency_id' => $agencyId,
                'Orders.status' => 4,
                // On vérifie que la commande a été créée (ou livrée) il y a moins de 30 jours
                'Orders.created >=' => $thirtyDaysAgo 
            ])
            ->count();

        // Récupérer la relation Agence-Client
        $agencyCustomerLink = $acTable->find()
                ->where([
                    'customer_id' => $this->id,
                    'agency_id' => $agencyId
                ])
                ->first();

        if ($agencyCustomerLink) {
            // 2. Si le client a atteint le palier des 11 commandes sur les 30 derniers jours
            if ($deliveredOrdersCount >= 11) {
                // RÈGLE MÉTIER : 1/4 du chiffre d'affaires (total_amount) global de cette agence
                $currentTotalAmount = (float)$agencyCustomerLink->total_amount;
                $newDebtLimit = $currentTotalAmount / 4;
                // On applique et sauvegarde la nouvelle limite de dette
                $agencyCustomerLink->debt_limit = $newDebtLimit;
            }else{
                $agencyCustomerLink->debt_limit = 25000;
            }
            return (bool)$acTable->save($agencyCustomerLink);
        }

        return false;
    }
}
