<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pengingat email H-1 untuk jadwal TTD besok.
Schedule::command('ttd:kirim-pengingat --hari=1')
    ->dailyAt('18:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

// Cadangan untuk jadwal yang baru dibuat setelah 18.00: kirim pada pagi hari-H
// jika belum pernah menerima pengingat.
Schedule::command('ttd:kirim-pengingat --hari=0')
    ->dailyAt('06:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();
