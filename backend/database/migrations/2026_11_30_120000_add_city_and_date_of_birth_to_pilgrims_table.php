<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Owner CR 2026-11-30: supervisor-sheet import requires city + date of birth
 * on stable pilgrim identity.
 *
 * @see docs/00-project/CHANGE_REQUEST_PILGRIM_SUPERVISOR_SHEET_IMPORT.md
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pilgrims', function (Blueprint $table): void {
            $table->string('city', 120)->nullable()->after('nationality');
            $table->date('date_of_birth')->nullable()->after('city');
        });
    }

    public function down(): void
    {
        Schema::table('pilgrims', function (Blueprint $table): void {
            $table->dropColumn(['city', 'date_of_birth']);
        });
    }
};
