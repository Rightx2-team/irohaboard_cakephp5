<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use Cake\TestSuite\TestCase;

class UsersTableTest extends TestCase
{
    protected array $fixtures = ['app.Users'];

    public function testPasswordUpdateIsHashedBeforeSaving(): void
    {
        $users = $this->getTableLocator()->get('Users');
        $user = $users->patchEntity($users->get(1), ['password' => 'NewPass456']);

        $this->assertNotFalse($users->save($user));
        $this->assertTrue(password_verify('NewPass456', $users->get(1)->password));
    }
}
