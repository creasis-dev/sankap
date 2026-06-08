<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Recipe Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property int $agency_id
 * @property string $name
 * @property string|null $code
 * @property string|null $note
 * @property string|null $status
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\Ingredient[] $ingredients
 */
class Recipe extends Entity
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
        'name' => true,
        'code' => true,
        'note' => true,
        'status' => true,
        'company' => true,
        'agency' => true,
        'ingredients' => true,
        'created' => true,
        'modified' => true,
        'recipes_ingredients' => true,
    ];
}
