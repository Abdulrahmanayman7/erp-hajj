<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('contracts:expire')->daily();

Schedule::command('notifications:scan-contracts')->daily();
Schedule::command('notifications:scan-tasks')->daily();
Schedule::command('notifications:scan-custodies')->daily();
Schedule::command('notifications:scan-low-stock')->daily();
Schedule::command('notifications:scan-season-reminders')->daily();
Schedule::command('notifications:scan-meetings-soon')->everyFifteenMinutes();

Schedule::command('purchase-requests:reconcile-routing')->everyFiveMinutes();

// S10-A4 / T07=C — READY alert rules scanner (queue/cron ops prerequisite).
Schedule::command('executive-alerts:scan')->everyFiveMinutes();

// GPS hub pull sync (REST/Traccar/Simulator). Live outbound remains G4-gated.
Schedule::command('gps:sync-providers')->everyMinute();

// S06 E-Q05 — persist delay_state projection daily (authoritative calc on write + this job).
// External cron / scheduler runner remains an ops prerequisite; this only registers the app schedule.
Schedule::command('tasks:recompute-delay')->daily();

// P3-S01: expire shared idempotency keys (72h TTL).
Schedule::command('phase3:purge-idempotency')->hourly();
