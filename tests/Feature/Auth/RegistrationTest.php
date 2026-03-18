<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'full_name' => 'Test User',
        'email' => 'test@example.com',
        'phone' => '0912345678',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect(route('login'));

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'full_name' => 'Test User',
        'role_id' => User::ROLE_CUSTOMER,
    ]);
});
