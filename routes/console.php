<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();


Schedule::call(function () {

    DB::table('carts')
        ->where('status', 'pending')
        ->update([
            'status' => 'abandoned',
        ]);
\Illuminate\Support\Facades\Log::info('log');
})->everySecond();
