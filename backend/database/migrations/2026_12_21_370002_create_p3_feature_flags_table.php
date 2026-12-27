<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 3 feature activation flags (P3-S01 / GAP-003). Fail-closed defaults.
 *
 * @see docs/00-project/phase3-sprints/P3-S01/DATABASE.md
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('p3_feature_flags', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->unsignedBigInteger('season_id')->nullable();
            $table->string('flag_key', 100);
            $table->boolean('enabled')->default(false);
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            // NULL season_id uniqueness: generated season_key = COALESCE(season_id, 0).
            $table->unsignedBigInteger('season_key')->storedAs('IFNULL(`season_id`, 0)');

            $table->unique(['tenant_id', 'flag_key', 'season_key'], 'p3_feature_flags_tenant_flag_season_unique');
            $table->index(['tenant_id', 'enabled'], 'p3_feature_flags_tenant_enabled_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p3_feature_flags');
    }
};
