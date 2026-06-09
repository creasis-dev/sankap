<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UserAgenciesFixture
 */
class UserAgenciesFixture extends TestFixture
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
                'user_id' => 1,
                'agency_id' => 1,
                'company_id' => 1,
                'assigned_at' => 1776973113,
                'assigned_by' => 1,
                'role_in_agency' => 'Lorem ipsum dolor sit amet',
                'status' => 'Lorem ipsum dolor ',
                'created' => 1776973113,
                'modified' => 1776973113,
                'deleted_at' => 1776973113,
                'created_by' => 1,
                'modified_by' => 1,
                'deleted_by' => 1,
            ],
        ];
        parent::init();
    }
}
