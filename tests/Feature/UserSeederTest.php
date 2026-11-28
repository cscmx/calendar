<?php

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates the initial user with a valid password', function () {
    $this->seed(UserSeeder::class);
    $user = User::where('email', 'eleanor@mail.com')->firstOrFail();

    expect($user->name)->toBe('Eleanor')
        ->and(Hash::check('12345678', $user->password))->toBeTrue();
});

it('is idempotent and does not duplicate the user', function () {
    $this->seed(UserSeeder::class);
    $first = User::where('email', 'eleanor@mail.com')->firstOrFail();
    $originalPassword = $first->password;

    $this->seed(UserSeeder::class);

    expect(User::where('email', 'eleanor@mail.com')->count())->toBe(1)
        ->and(User::where('email', 'eleanor@mail.com')->firstOrFail()->password)
        ->toBe($originalPassword);

});