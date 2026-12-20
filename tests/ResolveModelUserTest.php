<?php

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use LuisML\AccountsClient\Actions\ResolveModelUser;
use LuisML\AccountsClient\Identity;
use LuisML\AccountsClient\Tests\Fixtures\User;

function identity(string $subject = 'sub-1', string $email = 'ana@example.test'): Identity
{
    return new Identity((string) config('accounts_client.issuer'), $subject, 'Ana', $email, true);
}

test('the second of two simultaneous first sign-ins recovers the row the first one created', function () {
    // Simulates the race: the other request inserts the same (issuer, sub) between our lookup and our insert.
    User::creating(function () {
        User::unguarded(fn () => DB::table('users')->insert([
            'name' => 'Ana', 'email' => 'other@example.test', 'password' => 'x',
            'accounts_issuer' => config('accounts_client.issuer'), 'accounts_sub' => 'sub-1',
        ]));
    });

    $user = app(ResolveModelUser::class)(identity());

    expect($user->email)->toBe('other@example.test')
        ->and(User::count())->toBe(1);
});

test('a uniqueness violation on anything but the linked pair is not hidden', function () {
    Schema::table('users', fn ($table) => $table->unique('email'));
    DB::table('users')->insert(['name' => 'Otra', 'email' => 'ana@example.test', 'password' => 'x']);

    app(ResolveModelUser::class)(identity());
})->throws(UniqueConstraintViolationException::class);
