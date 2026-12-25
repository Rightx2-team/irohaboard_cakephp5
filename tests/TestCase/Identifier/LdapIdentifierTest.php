<?php
declare(strict_types=1);

namespace App\Test\TestCase\Identifier;

use App\Identifier\LdapIdentifier;
use App\Model\Entity\User;
use Cake\TestSuite\TestCase;
use ReflectionMethod;
use RuntimeException;

class LdapIdentifierTest extends TestCase
{
    protected array $fixtures = ['app.Users'];

    public function testLocalCredentialsReturnAUser(): void
    {
        $user = (new LdapIdentifier())->identify([
            'username' => 'learner',
            'password' => 'TestPass123',
        ]);

        $this->assertInstanceOf(User::class, $user);
        $this->assertSame('learner', $user->username);
    }

    public function testInvalidPasswordReturnsNull(): void
    {
        $this->assertNull((new LdapIdentifier())->identify([
            'username' => 'learner',
            'password' => 'wrong',
        ]));
    }

    public function testUnknownUserReturnsNull(): void
    {
        $this->assertNull((new LdapIdentifier())->identify([
            'username' => 'unknown',
            'password' => 'TestPass123',
        ]));
    }

    public function testMalformedCredentialsReturnNull(): void
    {
        $identifier = new LdapIdentifier();
        $this->assertNull($identifier->identify(['username' => [], 'password' => 'TestPass123']));
        $this->assertNull($identifier->identify(['username' => 'learner', 'password' => []]));
        $this->assertNull($identifier->identify([]));
    }

    public function testServerHostsAreConvertedToLdapUris(): void
    {
        $identifier = new LdapIdentifier();
        $method = new ReflectionMethod(LdapIdentifier::class, 'buildLdapUri');

        $this->assertSame('ldap://192.0.2.1:389', $method->invoke($identifier, '192.0.2.1', 389));
        $this->assertSame('ldap://[2001:db8::1]:389', $method->invoke($identifier, '2001:db8::1', 389));
        $this->assertSame('ldaps://dc.example:636', $method->invoke($identifier, 'ldaps://dc.example:636', 389));
    }

    public function testOperationWarningsBecomeFailedAttemptsAndRestoreTheHandler(): void
    {
        $method = new ReflectionMethod(LdapIdentifier::class, 'attemptLdapOperation');
        $handler = static fn(): bool => false;
        set_error_handler($handler);

        try {
            $result = $method->invoke(new LdapIdentifier(), static fn() => fopen('invalid://ldap-test', 'r'));
            $restoredHandler = set_error_handler($handler);
            restore_error_handler();

            $this->assertFalse($result);
            $this->assertSame($handler, $restoredHandler);
        } finally {
            restore_error_handler();
        }
    }

    public function testSuccessfulOperationReturnsItsResult(): void
    {
        $method = new ReflectionMethod(LdapIdentifier::class, 'attemptLdapOperation');

        $this->assertSame('connected', $method->invoke(new LdapIdentifier(), static fn(): string => 'connected'));
    }

    public function testUnexpectedExceptionsAreNotConvertedToAuthenticationFailures(): void
    {
        $method = new ReflectionMethod(LdapIdentifier::class, 'attemptLdapOperation');
        $this->expectException(RuntimeException::class);

        $method->invoke(new LdapIdentifier(), static function (): never {
            throw new RuntimeException('Unexpected failure');
        });
    }
}
