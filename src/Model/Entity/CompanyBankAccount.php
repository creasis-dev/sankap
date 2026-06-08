<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
// C'EST CETTE LIGNE QU'IL FAUT AJOUTER :
use Cake\Utility\Security;
use Cake\Core\Configure;

/**
 * CompanyBankAccount Entity
 *
 * @property int $id
 * @property string|null $uuid
 * @property int $company_id
 * @property int $bank_id
 * @property string|resource $account_number_encrypted
 * @property string $account_number_masked
 * @property string|resource $account_number_hash
 * @property string|null $account_holder_name
 * @property int|null $account_holder_user_id
 * @property string|null $account_type
 * @property string|null $currency
 * @property string $currency_long
 * @property string $balance
 * @property string|null $iban
 * @property string|null $bic_swift
 * @property string|null $branch_code
 * @property string|null $bank_branch_name
 * @property bool|null $is_primary
 * @property string|null $verification_status
 * @property string|null $verification_document_url
 * @property string|null $notes
 * @property string|null $anonymity_code
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Cake\I18n\DateTime|null $deleted_at
 *
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\Bank $bank
 * @property \App\Model\Entity\User $account_holder_user
 * @property \App\Model\Entity\Expense[] $expenses
 */
class CompanyBankAccount extends Entity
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
        'bank_id' => true,
        'account_number_encrypted' => true,
        'account_number_masked' => true,
        'account_number_hash' => true,
        'account_holder_name' => true,
        'account_holder_user_id' => true,
        'account_type' => true,
        'currency' => true,
        'currency_long' => true,
        'balance' => true,
        'iban' => true,
        'bic_swift' => true,
        'branch_code' => true,
        'bank_branch_name' => true,
        'is_primary' => true,
        'verification_status' => true,
        'verification_document_url' => true,
        'notes' => true,
        'anonymity_code' => true,
        'created_at' => true,
        'updated_at' => true,
        'created_by' => true,
        'updated_by' => true,
        'deleted_at' => true,
        'company' => true,
        'bank' => true,
        'account_holder_user' => true,
        'expenses' => true,
        // On autorise l'entité à intercepter ce champ virtuel du formulaire
        'raw_account_number' => true,
    ];

     /**
     * Mutateur magique : Traite le numéro de compte brut envoyé par le formulaire
     */
    protected function _setRawAccountNumber(string $number): string
    {
        // Nettoyage du numéro (suppression des espaces et mise en majuscules)
        $cleanNumber = strtoupper(str_replace(' ', '', $number));

        // 1. Version Masquée (Garde uniquement les 4 derniers chiffres)
        $length = strlen($cleanNumber);
        $visibleCount = 4;
        $masked = $length > $visibleCount 
            ? str_repeat('•', $length - $visibleCount) . substr($cleanNumber, -$visibleCount)
            : $cleanNumber;
            
        // Séparation par blocs de 4 pour la lisibilité et injection directe
        $this->account_number_masked = implode(' ', str_split($masked, 4));

        // 2. Version Hashée (SHA-256 binaire pour l'index unique de la BDD) et injection directe
        $this->account_number_hash = hash('sha256', $cleanNumber, true);
        
        // 3. Récupération de la clé et Chiffrement sécurisé
        $encryptionKey = Configure::read('Security.salt') ?: (env('SECURITY_SALT') ?: 'SankapSecureCryptoKeyDefaultSalt32Chrs!');
        $this->account_number_encrypted = Security::encrypt($cleanNumber, (string)$encryptionKey);

        // Un setter magique CakePHP doit TOUJOURS retourner la valeur nettoyée du champ d'origine
        return $cleanNumber;
    }
}
