<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('backup:run')->dailyAt('22:00')->withoutOverlapping();
Schedule::command('backup:clean')->dailyAt('22:30');
Schedule::command('backup:monitor')->dailyAt('23:00');
