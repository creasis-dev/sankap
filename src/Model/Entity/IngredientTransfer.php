<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * IngredientTransfer Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property int $source_agency_id
 * @property int $destination_agency_id
 * @property string $status
 * @property string|null $notes
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property int|null $created_by
 * @property int|null $modified_by
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $source_agency
 * @property \App\Model\Entity\Agency $destination_agency
 * @property \App\Model\Entity\Ingredient $ingredient
 * @property \App\Model\Entity\IngredientTransferLog[] $ingredient_transfer_logs
 */
class IngredientTransfer extends Entity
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
        'source_agency_id' => true,
        'destination_agency_id' => true,
        'status' => true,
        'notes' => true,
        'created' => true,
        'modified' => true,
        'created_by' => true,
        'modified_by' => true,
        'company' => true,
        'source_agency' => true,
        'destination_agency' => true,
        'ingredient' => true,
        'ingredient_transfer_logs' => true,
        'ingredient_transfer_items' => true,
    ];
}
