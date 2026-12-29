<?php

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('mobile:expire-orders', function () {
    Order::whereNotNull('checkout_data')->where('order_status', 'pending')
        ->whereIn('payment_status', ['pending', 'failed'])->where('created_at', '<=', now()->subHour())
        ->chunkById(100, function ($orders) {
            foreach ($orders as $order) {
                DB::transaction(function () use ($order) {
                    $pending = Order::whereKey($order->id)->where('order_status', 'pending')
                        ->whereIn('payment_status', ['pending', 'failed'])->lockForUpdate()->first();
                    if ($pending) {
                        app(OrderService::class)->updateStatus($pending, ['order_status' => 'cancelled', 'cancel_reason' => 'Payment window expired']);
                    }
                });
            }
        });
})->purpose('Release unpaid mobile checkout reservations after one hour');

Schedule::command('mobile:expire-orders')->everyFiveMinutes()->withoutOverlapping();
