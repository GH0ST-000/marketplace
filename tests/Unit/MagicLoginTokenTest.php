<?php

use App\Models\MagicLoginToken;

it('generates a valid token', function () {
    $token = MagicLoginToken::generateToken('test@example.com');

    expect($token->email)->toBe('test@example.com');
    expect($token->token)->not->toBeNull();
    expect(strlen($token->token))->toBe(64);
    expect($token->expires_at)->toBeInstanceOf(DateTime::class);
    expect($token->expires_at->isFuture())->toBeTrue();
});

it('is valid when not used and not expired', function () {
    $token = MagicLoginToken::create([
        'email' => 'test@example.com',
        'token' => 'valid-token',
        'expires_at' => now()->addMinutes(15),
    ]);

    expect($token->isValid())->toBeTrue();
});

it('is invalid when expired', function () {
    $token = MagicLoginToken::create([
        'email' => 'test@example.com',
        'token' => 'expired-token',
        'expires_at' => now()->subMinute(),
    ]);

    expect($token->isValid())->toBeFalse();
});

it('is invalid when already used', function () {
    $token = MagicLoginToken::create([
        'email' => 'test@example.com',
        'token' => 'used-token',
        'expires_at' => now()->addMinutes(15),
        'used_at' => now(),
    ]);

    expect($token->isValid())->toBeFalse();
});

it('marks token as used', function () {
    $token = MagicLoginToken::create([
        'email' => 'test@example.com',
        'token' => 'token',
        'expires_at' => now()->addMinutes(15),
    ]);

    expect($token->used_at)->toBeNull();

    $token->markAsUsed();

    expect($token->fresh()->used_at)->not->toBeNull();
});
