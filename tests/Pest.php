<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(
    Tests\TestCase::class,
    RefreshDatabase::class,
)->in('Feature', 'Unit');

function actingAsUser(): User
{
    $user = User::factory()->create();

    test()->actingAs($user);

    return $user;
}
