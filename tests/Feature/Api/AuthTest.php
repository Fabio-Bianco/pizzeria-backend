<?php

use App\Models\User;

beforeEach(fn () => $this->withHeader('Referer', 'http://localhost'));

it('logs in, returns the user and logs out', function () {
    $user = User::factory()->admin()->create(['email' => 'chef@example.com']);

    $this->postJson('/api/v1/auth/login', ['email' => 'chef@example.com', 'password' => 'password'])
        ->assertOk()
        ->assertExactJson(['data' => ['id' => $user->id, 'name' => $user->name, 'email' => 'chef@example.com']]);

    $this->getJson('/api/v1/auth/me')->assertOk()->assertJsonPath('data.id', $user->id);

    $this->postJson('/api/v1/auth/logout')->assertNoContent();
});

it('rejects wrong credentials with 422', function () {
    User::factory()->create(['email' => 'chef@example.com']);

    $this->postJson('/api/v1/auth/login', ['email' => 'chef@example.com', 'password' => 'wrong'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email');
});

it('rejects non-admin users with the generic credentials error', function () {
    User::factory()->create(['email' => 'guest@example.com']);

    $this->postJson('/api/v1/auth/login', ['email' => 'guest@example.com', 'password' => 'password'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email' => __('auth.failed')]);

    $this->getJson('/api/v1/auth/me')->assertUnauthorized();
});

it('returns 401 json for guests even without an Accept header', function () {
    $this->get('/api/v1/auth/me')->assertUnauthorized()->assertJson(['message' => 'Unauthenticated.']);
});

it('throttles login attempts', function () {
    foreach (range(1, 5) as $attempt) {
        $this->postJson('/api/v1/auth/login', ['email' => 'x@example.com', 'password' => 'wrong'])->assertUnprocessable();
    }

    $this->postJson('/api/v1/auth/login', ['email' => 'x@example.com', 'password' => 'wrong'])->assertTooManyRequests();
});
