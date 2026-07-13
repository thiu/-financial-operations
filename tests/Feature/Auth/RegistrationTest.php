<?php

use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;

test('registration screen can be rendered', function () {
    if (! Route::has('register')) {
        $this->markTestSkipped('Register route not defined.');
    }

    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    if (! Route::has('register')) {
        $this->markTestSkipped('Register route not defined.');
    }

    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(RouteServiceProvider::HOME);
});
