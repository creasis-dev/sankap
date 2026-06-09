<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CompanyBankAccountsFixture
 */
class CompanyBankAccountsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'uuid' => 'Lorem ipsum dolor sit amet',
                'company_id' => 1,
                'bank_id' => 1,
                'account_number_encrypted' => 'Lorem ipsum dolor sit amet',
                'account_number_masked' => 'Lorem ipsum dolor sit amet',
                'account_number_hash' => 'Lorem ipsum dolor sit amet',
                'account_holder_name' => 'Lorem ipsum dolor sit amet',
                'account_holder_user_id' => 1,
                'account_type' => 'Lorem ipsum dolor sit amet',
                'currency' => '',
                'currency_long' => '',
                'balance' => 1.5,
                'iban' => 'Lorem ipsum dolor sit amet',
                'bic_swift' => 'Lorem ips',
                'branch_code' => 'Lorem ipsum dolor sit amet',
                'bank_branch_name' => 'Lorem ipsum dolor sit amet',
                'is_primary' => 1,
                'verification_status' => 'Lorem ipsum dolor ',
                'verification_document_url' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'notes' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'anonymity_code' => 'Lorem ipsum dolor sit amet',
                'created_at' => 1778896016,
                'updated_at' => 1778896016,
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => 1778896016,
            ],
        ];
        parent::init();
    }
}
