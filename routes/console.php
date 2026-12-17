<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


/*
|--------------------------------------------------------------------------
| النسخ الاحتياطي التلقائي
|--------------------------------------------------------------------------
| يتطلب مهمة Cron على الاستضافة تشغّل `php artisan schedule:run` كل دقيقة.
*/
Schedule::command('store:backup database')
    ->dailyAt('03:00')
    ->withoutOverlapping();

Schedule::command('store:backup full')
    ->weeklyOn(0, '03:30')
    ->withoutOverlapping();

Schedule::command('store:health-check')
    ->everyTenMinutes()
    ->withoutOverlapping();
