<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily 6:00 AM Philippine Time (Asia/Manila) automatic rent billing, overdue detection, reminders, and reservation expiry
Schedule::command('quickstay:run-billing-cycle')
    ->dailyAt('06:00')
    ->timezone('Asia/Manila')
    ->withoutOverlapping();
