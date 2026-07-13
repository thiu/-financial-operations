<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

test('users controller endpoints: index, store, update, password, destroy', function () {
    // Prepare roles and permissions required by the controller/middleware
    Permission::firstOrCreate(['name' => 'show user']);
    Permission::firstOrCreate(['name' => 'manage user']);
    Permission::firstOrCreate(['name' => 'system access']);
    Role::firstOrCreate(['name' => 'super-admin']);
    Role::firstOrCreate(['name' => 'system-access']);

    // Admin user that will perform protected actions
    $admin = User::factory()->create();
    $admin->givePermissionTo(['show user', 'manage user', 'system access']);
    $admin->assignRole('system-access');

    // 1) Index (requires 'show user')
    $response = $this->actingAs($admin)->get(route('users.index'));
    $response->assertStatus(200);

    // 2) Store (create a new user)
    $email = 'user_'.Str::random(6).'@example.com';
    $response = $this->actingAs($admin)->post(route('users.store'), [
        'name' => 'Test User',
        'email' => $email,
        'password' => 'password',
        // provide minimal role inputs expected by controller
        'admin' => 0,
        'show_roles' => null,
        'manage_roles' => null,
    ]);

    $response->assertRedirect(route('users.index'));
    $this->assertDatabaseHas('users', ['email' => $email]);

    $user = User::where('email', $email)->firstOrFail();

    // 3) Update (requires 'manage user') — controller returns JSON
    $response = $this->actingAs($admin)->put(route('users.update', ['id' => $user->id]), [
        'id' => $user->id,
        'name' => 'Updated Name',
        'email' => $email,
        'admin' => 0,
        'show_roles' => null,
        'manage_roles' => null,
    ]);

    $response->assertStatus(200);
    $this->assertSame('Updated Name', $user->fresh()->name);

    // 4) Password update
    $response = $this->actingAs($admin)->put(route('users.password', ['id' => $user->id]), [
        'password' => 'new-password',
    ]);

    $response->assertStatus(200);
    $this->assertTrue(Hash::check('new-password', $user->fresh()->password));

    // 5) Destroy
    $response = $this->actingAs($admin)->delete(route('users.destroy', ['id' => $user->id]));

    $response->assertStatus(200);
    $this->assertSoftDeleted('users', ['id' => $user->id]);
});
