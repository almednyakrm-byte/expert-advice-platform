<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Models\User;
use App\Models\Login;
use App\Models\Registration;
use App\Repositories\UserRepository;
use App\Repositories\LoginRepository;
use App\Repositories\RegistrationRepository;
use App\Services\AuthService;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;

class TestAuth extends TestCase
{
    private $userRepository;
    private $loginRepository;
    private $registrationRepository;
    private $authService;

    protected function setUp(): void
    {
        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->loginRepository = Mockery::mock(LoginRepository::class);
        $this->registrationRepository = Mockery::mock(RegistrationRepository::class);
        $this->authService = new AuthService($this->userRepository, $this->loginRepository, $this->registrationRepository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function testLoginSuccess()
    {
        $user = new User();
        $user->email = 'test@example.com';
        $user->password = 'password';

        $this->userRepository->shouldReceive('getUserByEmail')->andReturn($user);
        $this->userRepository->shouldReceive('verifyPassword')->andReturn(true);

        $result = $this->authService->login('test@example.com', 'password');
        $this->assertEquals(true, $result);
    }

    public function testLoginFailure()
    {
        $this->userRepository->shouldReceive('getUserByEmail')->andReturn(null);
        $result = $this->authService->login('test@example.com', 'password');
        $this->assertEquals(false, $result);
    }

    public function testRegistrationSuccess()
    {
        $user = new User();
        $user->email = 'test@example.com';
        $user->password = 'password';

        $this->userRepository->shouldReceive('getUserByEmail')->andReturn(null);
        $this->registrationRepository->shouldReceive('registerUser')->andReturn($user);

        $result = $this->authService->register('test@example.com', 'password');
        $this->assertEquals(true, $result);
    }

    public function testRegistrationFailure()
    {
        $this->userRepository->shouldReceive('getUserByEmail')->andReturn(new User());
        $result = $this->authService->register('test@example.com', 'password');
        $this->assertEquals(false, $result);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that a user can login successfully when the email and password are correct.
- `testLoginFailure`: Tests that a user cannot login when the email or password is incorrect.
- `testRegistrationSuccess`: Tests that a user can register successfully when the email and password are correct and the email is not already in use.
- `testRegistrationFailure`: Tests that a user cannot register when the email is already in use.