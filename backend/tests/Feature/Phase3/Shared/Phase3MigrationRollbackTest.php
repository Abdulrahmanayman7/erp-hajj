<?php

use Illuminate\Support\Facades\Schema;

test('s01 migrations roll back and reapply the two approved tables', function (): void {
    expect(Schema::hasTable('p3_idempotency_keys'))->toBeTrue()
        ->and(Schema::hasTable('p3_feature_flags'))->toBeTrue();

    $this->artisan('migrate:rollback', ['--step' => 2])->assertSuccessful();

    expect(Schema::hasTable('p3_idempotency_keys'))->toBeFalse()
        ->and(Schema::hasTable('p3_feature_flags'))->toBeFalse();

    $this->artisan('migrate')->assertSuccessful();

    expect(Schema::hasTable('p3_idempotency_keys'))->toBeTrue()
        ->and(Schema::hasTable('p3_feature_flags'))->toBeTrue();
});
