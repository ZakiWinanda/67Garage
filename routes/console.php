<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Jadwal Pengiriman Email Pengingat H-1 Servis Setiap Hari Pukul 08:00 Pagi
Schedule::command('booking:send-reminders')->dailyAt('08:00');

