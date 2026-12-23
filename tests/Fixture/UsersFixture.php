<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class UsersFixture extends TestFixture
{
    public string $table = 'ib_users';

    public function init(): void
    {
        $this->records = [[
            'id' => 1,
            'username' => 'learner',
            'password' => password_hash('TestPass123', PASSWORD_BCRYPT),
            'name' => 'Test Learner',
            'role' => 'user',
            'auth_type' => 'local',
        ]];
        parent::init();
    }
}
