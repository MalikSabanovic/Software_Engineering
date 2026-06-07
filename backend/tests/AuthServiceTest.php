<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/TestCase.php';

class TestableAuthService extends AuthService
{
    public function __construct($dao)
    {
        setObjectProperty($this, BaseService::class, 'dao', $dao);
        setObjectProperty($this, AuthService::class, 'auth_dao', $dao);
    }
}

class FakeAuthDao
{
    public array $usersByEmail = [];
    public array $usersByPhone = [];

    public function __construct(array $usersByEmail = [], array $usersByPhone = [])
    {
        $this->usersByEmail = $usersByEmail;
        $this->usersByPhone = $usersByPhone;
    }

    public function get_user_by_email($email)
    {
        return $this->usersByEmail[$email] ?? null;
    }

    public function get_user_by_phone($phone)
    {
        return $this->usersByPhone[$phone] ?? null;
    }

    public function insert($data)
    {
        return true;
    }

    public function setVerificationToken($email, $token)
    {
        return true;
    }
}

class AuthServiceTest extends TestCase
{
    public function testRegisterRejectsDuplicateEmail(): void
    {
        $dao = new FakeAuthDao([
            'existing@example.com' => ['id' => 1, 'username' => 'existing@example.com']
        ]);
        $service = new TestableAuthService($dao);

        $result = $service->register([
            'name' => 'Malik',
            'surname' => 'Sabanovic',
            'username' => 'existing@example.com',
            'password' => 'Password123!',
            'phone' => '061111111'
        ]);

        $this->assertFalse($result['success']);
        $this->assertSame('Email is already in use.', $result['error']);
    }

    public function testLoginRejectsUnverifiedUser(): void
    {
        $hashedPassword = password_hash('Password123!', PASSWORD_BCRYPT);
        $dao = new FakeAuthDao([
            'user@example.com' => [
                'id' => 7,
                'username' => 'user@example.com',
                'password' => $hashedPassword,
                'email_verified' => 0,
                'role' => 'user'
            ]
        ]);
        $service = new TestableAuthService($dao);

        $result = $service->login([
            'username' => 'user@example.com',
            'password' => 'Password123!'
        ]);

        $this->assertFalse($result['success']);
        $this->assertStringContains('verifikujte email', $result['error']);
    }
}
