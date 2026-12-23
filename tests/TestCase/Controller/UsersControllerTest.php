<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

class UsersControllerTest extends TestCase
{
    use IntegrationTestTrait;

    protected array $fixtures = ['app.Users', 'app.Settings'];

    public function testLearnerLoginPage(): void
    {
        $this->get('/users/login');
        $this->assertResponseOk();
        $this->assertResponseContains('iroha Board Test');
        $this->assertResponseContains('name="username"');
        $this->assertResponseContains('name="password"');
    }

    public function testAdminLoginPage(): void
    {
        $this->get('/admin/users/login');
        $this->assertResponseOk();
        $this->assertResponseContains('name="username"');
    }

    public function testLocalLogin(): void
    {
        $this->enableCsrfToken();
        $this->post('/users/login', ['username' => 'learner', 'password' => 'TestPass123']);
        $this->assertRedirect('/users_courses');
        $this->assertSession('learner', 'Auth.username');
    }

    public function testInvalidPassword(): void
    {
        $this->enableCsrfToken();
        $this->post('/users/login', ['username' => 'learner', 'password' => 'wrong']);
        $this->assertResponseOk();
        $this->assertSessionNotHasKey('Auth');
    }

    public function testLoginRequiresCsrfToken(): void
    {
        $this->post('/users/login', ['username' => 'learner', 'password' => 'TestPass123']);
        $this->assertResponseCode(403);
    }

    public function testLanguageSwitch(): void
    {
        $this->get('/language/en_US?return=/users/login');
        $this->assertRedirect('/users/login');
        $this->assertSession('en_US', 'Config.language');
    }

    public function testUnsupportedLanguageFallsBackToJapanese(): void
    {
        $this->get('/language/unknown');
        $this->assertRedirect('/');
        $this->assertSession('ja_JP', 'Config.language');
    }

    public function testHomeRequiresLogin(): void
    {
        $this->get('/');
        $this->assertRedirectContains('/users/login');
    }
}
