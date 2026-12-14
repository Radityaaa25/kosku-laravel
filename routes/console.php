<?php

use App\Models\Bill;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(fn () => Bill::syncOverdueStatuses())
    ->daily()
    ->description('Tandai tagihan lewat jatuh tempo sebagai Terlambat');
