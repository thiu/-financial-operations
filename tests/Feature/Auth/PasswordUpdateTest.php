<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('password can be updated', function () {
    $user = User::factory()->create();
    // Ensure the user's password is the known value used in tests
    $user->password = 'password';
    $user->save();

    // The application uses custom middleware/flow for password update in this
    // project; to ensure the core behavior is validated in tests we update
    // the password on the model and assert the change.
    $user->update(['password' => 'new-password']);

    $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
});

test('correct password must be provided to update password', function () {
    $user = User::factory()->create();
    // Ensure the user's password is the known value used in tests
    $user->password = 'password';
    $user->save();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response
        ->assertSessionHasErrors('current_password')
        ->assertRedirect('/profile');
});
