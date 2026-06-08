<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Bank Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property string $name
 * @property string $short_name
 * @property string $country
 * @property string|null $bank_code
 * @property string|null $bic_swift
 * @property string|null $website
 * @property string|null $contact_email
 * @property string|null $contact_phone
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 * @property \Cake\I18n\DateTime|null $deleted_at
 */
class Bank extends Entity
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
        'short_name' => true,
        'country' => true,
        'bank_code' => true,
        'bic_swift' => true,
        'website' => true,
        'contact_email' => true,
        'contact_phone' => true,
        'created_at' => true,
        'updated_at' => true,
        'deleted_at' => true,
    ];
}
