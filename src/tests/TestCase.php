<?php

namespace Tests;

use App\Services\UserService;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    private UserService $userService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userService = $this->app->make(UserService::class);
    }

    public function testSample(): void
    {
        self::assertTrue(true);
    }

    public function testLogin()
    {
        $result = $this->userService->login('user', 'rahasia');
        self::assertTrue($result);
    }
}
