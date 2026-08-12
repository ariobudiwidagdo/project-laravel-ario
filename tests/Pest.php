<?php

declare(strict_types=1);

uses(
    Tests\TestCase::class,
    Illuminate\Foundation\Testing\RefreshDatabase::class,
)->in('Feature', 'Unit');

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/
function asAdmin(): Tests\TestCase
{
    $user = App\Models\User::factory()->admin()->create();

    return test()->actingAs($user);
}

function asEditor(): Tests\TestCase
{
    $user = App\Models\User::factory()->editor()->create();

    return test()->actingAs($user);
}

function asUser(): Tests\TestCase
{
    $user = App\Models\User::factory()->create();

    return test()->actingAs($user);
}
