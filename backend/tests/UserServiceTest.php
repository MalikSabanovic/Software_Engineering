<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/TestCase.php';

class TestableUserService extends UserService
{
    public function __construct($dao)
    {
        setObjectProperty($this, BaseService::class, 'dao', $dao);
    }
}

class FakeUserDao
{
    public array $usersByEmail = [];
    public array $insertedInstructor = [];

    public function __construct(array $usersByEmail = [])
    {
        $this->usersByEmail = $usersByEmail;
    }

    public function get_user_by_email($email)
    {
        return $this->usersByEmail[$email] ?? null;
    }

    public function addInstructor($name, $surname, $licence, $username, $password, $role, $emailVerified)
    {
        $this->insertedInstructor = compact('name', 'surname', 'licence', 'username', 'password', 'role', 'emailVerified');
        $this->usersByEmail[$username] = ['id' => 42, 'username' => $username];
    }
}

class UserServiceTest extends TestCase
{
    public function testAddInstructorRejectsDuplicateEmail(): void
    {
        $dao = new FakeUserDao([
            'instructor@example.com' => ['id' => 3, 'username' => 'instructor@example.com']
        ]);
        $service = new TestableUserService($dao);

        $this->expectException(function () use ($service) {
            $service->addInstructor([
                'name' => 'Tin',
                'surname' => 'Marincic',
                'username' => 'instructor@example.com',
                'password' => 'Password123!',
                'licence' => 'LIC-123',
                'role' => 'instructor'
            ]);
        }, 'already in use');
    }

    public function testAddInstructorCreatesVerifiedInstructor(): void
    {
        $dao = new FakeUserDao();
        $service = new TestableUserService($dao);

        $newId = $service->addInstructor([
            'name' => 'Amila',
            'surname' => 'Test',
            'username' => 'new.instructor@example.com',
            'password' => 'Password123!',
            'licence' => 'LIC-777',
            'role' => 'instructor'
        ]);

        $this->assertSame(42, $newId);
        $this->assertSame(true, $dao->insertedInstructor['emailVerified']);
        $this->assertTrue(password_verify('Password123!', $dao->insertedInstructor['password']));
    }
}
