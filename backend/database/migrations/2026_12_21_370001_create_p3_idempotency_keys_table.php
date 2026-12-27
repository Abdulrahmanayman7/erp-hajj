<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Shared Phase 3 idempotency store (P3-S01 / GAP-002).
 *
 * @see docs/00-project/phase3-sprints/P3-S01/DATABASE.md
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('p3_idempotency_keys', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('key', 128);
            $table->char('request_hash', 64);
            $table->string('route', 191);
            $table->unsignedSmallInteger('response_code');
            $table->json('response_body')->nullable();
            $table->timestamp('expires_at');
            $table->timestamp('created_at')->useCurrent();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['tenant_id', 'key'], 'p3_idempotency_keys_tenant_key_unique');
            $table->index(['tenant_id', 'expires_at'], 'p3_idempotency_keys_tenant_expires_idx');
            $table->index(['tenant_id', 'route', 'created_at'], 'p3_idempotency_keys_tenant_route_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p3_idempotency_keys');
    }
};
