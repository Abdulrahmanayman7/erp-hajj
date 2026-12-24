<?php

use App\Core\Shared\Idempotency\CanonicalRequestHasher;
use Tests\TestCase;

uses(TestCase::class);

test('canonical hash is independent of key order', function (): void {
    $hasher = new CanonicalRequestHasher;

    expect($hasher->hash(['enabled' => true, 'season_id' => null]))
        ->toBe($hasher->hash(['season_id' => null, 'enabled' => true]));
});

test('canonical hash changes when payload changes', function (): void {
    $hasher = new CanonicalRequestHasher;

    expect($hasher->hash(['enabled' => true]))
        ->not->toBe($hasher->hash(['enabled' => false]));
});
