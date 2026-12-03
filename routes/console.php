<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Free-trial reminder emails (3 days before the end and on the day it ends); idempotent.
Schedule::command('gymnast:trial-reminders')->dailyAt('09:00')->withoutOverlapping();
