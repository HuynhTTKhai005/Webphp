<?php

use App\Models\User;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'full_name' => 'Test User',
            'phone' => '0911111111',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->full_name);
    $this->assertSame('0911111111', $user->phone);
});

test('user can delete their account', function () {
    $this->markTestSkipped('Tính năng xóa tài khoản không được bật trong dự án hiện tại.');
});

test('correct password must be provided to delete account', function () {
    $this->markTestSkipped('Tính năng xóa tài khoản không được bật trong dự án hiện tại.');
});
