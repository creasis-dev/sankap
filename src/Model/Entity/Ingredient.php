<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Ingredient Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property string $name
 * @property string|null $packaging
 * @property string $unit
 * @property string|null $note
 * @property string|null $status
 * @property bool|null $is_mandatory
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\I18n\DateTime|null $deleted_at
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $deleted_by
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\ProductionSession[] $production_sessions
 * @property \App\Model\Entity\Production[] $productions
 * @property \App\Model\Entity\ProductionsIngredient[] $productions_ingredients
 * @property \App\Model\Entity\Recipe[] $recipes
 * @property \App\Model\Entity\Agency[] $agencies
 */
class Ingredient extends Entity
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
        'name' => true,
        'packaging' => true,
        'unit' => true,
        'note' => true,
        'status' => true,
        'is_mandatory' => true,
        'created' => true,
        'modified' => true,
        'deleted_at' => true,
        'created_by' => true,
        'modified_by' => true,
        'deleted_by' => true,
        'company' => true,
        'production_sessions' => true,
        'productions' => true,
        'productions_ingredients' => true,
        'recipes' => true,
        'agencies' => true,
    ];
}
