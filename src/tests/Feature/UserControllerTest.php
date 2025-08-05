<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function testLoginSuccess(): void
    {
        $response = $this->post('/login', [
            'username' => 'user',
            'password' => 'rahasia',
        ]);

        $response->assertRedirect('/');
        $this->assertTrue(session()->has('username'));
    }

    public function testLoginValidationError(): void
    {
        $response = $this->post('/login', []);

        $response->assertSeeText('Username and password are required.');
    }
    public function testLoginFailure(): void
    {
        $response = $this->post('/login', [
            'username' => 'user',
            'password' => 'wrongpassword',
        ]);

        $response->assertSeeText('Invalid username or password.');
    }
}
