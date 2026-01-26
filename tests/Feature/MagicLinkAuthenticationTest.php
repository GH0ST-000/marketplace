<?php

use App\Models\MagicLoginToken;
use App\Models\User;
use App\Notifications\MagicLinkNotification;
use Illuminate\Support\Facades\Notification;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('shows the magic link login form', function () {
    get('/login')
        ->assertSuccessful()
        ->assertSee('Sign in to your account');
});

it('sends a magic link to a registered user', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'test@example.com',
    ]);

    post('/login', [
        'email' => 'test@example.com',
    ])
        ->assertRedirect()
        ->assertSessionHas('status', 'We have sent you a login link! Please check your email.');

    assertDatabaseHas('magic_login_tokens', [
        'email' => 'test@example.com',
    ]);

    Notification::assertSentTo($user, MagicLinkNotification::class);
});

it('does not send magic link for non-existent user', function () {
    post('/login', [
        'email' => 'nonexistent@example.com',
    ])
        ->assertRedirect()
        ->assertSessionHasErrors('email');
});

it('validates email is required', function () {
    post('/login', [
        'email' => '',
    ])
        ->assertRedirect()
        ->assertSessionHasErrors('email');
});

it('validates email format', function () {
    post('/login', [
        'email' => 'not-an-email',
    ])
        ->assertRedirect()
        ->assertSessionHasErrors('email');
});

it('logs in user with valid magic link token', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
    ]);

    $token = MagicLoginToken::generateToken('test@example.com');

    get("/magic-link/{$token->token}")
        ->assertRedirect('/admin');

    expect(auth()->check())->toBeTrue();
    expect(auth()->user()->email)->toBe('test@example.com');
});

it('does not log in with expired token', function () {
    User::factory()->create([
        'email' => 'test@example.com',
    ]);

    $token = MagicLoginToken::create([
        'email' => 'test@example.com',
        'token' => 'expired-token',
        'expires_at' => now()->subHour(),
    ]);

    get("/magic-link/{$token->token}")
        ->assertRedirect('/login')
        ->assertSessionHas('error', 'This login link has expired or is invalid.');

    expect(auth()->check())->toBeFalse();
});

it('does not log in with used token', function () {
    User::factory()->create([
        'email' => 'test@example.com',
    ]);

    $token = MagicLoginToken::create([
        'email' => 'test@example.com',
        'token' => 'used-token',
        'expires_at' => now()->addMinutes(15),
        'used_at' => now(),
    ]);

    get("/magic-link/{$token->token}")
        ->assertRedirect('/login')
        ->assertSessionHas('error', 'This login link has expired or is invalid.');

    expect(auth()->check())->toBeFalse();
});

it('logs out user successfully', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    post('/logout')
        ->assertRedirect('/');

    expect(auth()->check())->toBeFalse();
});
