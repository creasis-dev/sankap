<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProductionShift Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property string $name
 * @property \Cake\I18n\Time $start_hour
 * @property \Cake\I18n\Time $end_hour
 * @property int $company_id
 * @property int $agency_id
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Agency $agency
 * @property \App\Model\Entity\ProductionSession[] $production_sessions
 */
class ProductionShift extends Entity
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
        'name' => true,
        'start_hour' => true,
        'end_hour' => true,
        'company_id' => true,
        'agency_id' => true,
        'company' => true,
        'agency' => true,
        'production_sessions' => true,
    ];
}
