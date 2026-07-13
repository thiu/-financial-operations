<?php

use App\Models\User;

use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Route;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    // Ensure the user has the permission required by the routes
    if (! Permission::where('name', 'system access')->exists()) {
        Permission::create(['name' => 'system access']);
    }
    $user->givePermissionTo('system access');

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    if (! Permission::where('name', 'system access')->exists()) {
        Permission::create(['name' => 'system access']);
    }
    $user->givePermissionTo('system access');

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put(route('profile.update'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    // Make sure the user is already verified for this test
    $user->email_verified_at = now();
    $user->save();

    if (! Permission::where('name', 'system access')->exists()) {
        Permission::create(['name' => 'system access']);
    }
    $user->givePermissionTo('system access');

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put(route('profile.update'), [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    if (! Route::has('profile.destroy')) {
        $this->markTestSkipped('Profile destroy route not defined.');
    }

    $user = User::factory()->create();

    if (! Permission::where('name', 'system access')->exists()) {
        Permission::create(['name' => 'system access']);
    }
    $user->givePermissionTo('system access');

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    if (! Route::has('profile.destroy')) {
        $this->markTestSkipped('Profile destroy route not defined.');
    }

    $user = User::factory()->create();

    if (! Permission::where('name', 'system access')->exists()) {
        Permission::create(['name' => 'system access']);
    }
    $user->givePermissionTo('system access');

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrors('password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});
