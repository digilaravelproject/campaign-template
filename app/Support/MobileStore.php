<?php

namespace App\Support;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class MobileStore
{
    public static function theme(): string
    {
        return app(ThemeContext::class)->current();
    }

    public static function settings(): array
    {
        return json_decode(DB::table('mobile_settings')->where('theme', self::theme())->value('config') ?? '{}', true) + [
            'pickup_address' => null, 'pickup_eta' => null, 'disable_pickup' => false, 'support_email' => null, 'support_phone' => null,
            'android_min' => '1.0.0', 'ios_min' => '1.0.0', 'android_url' => null, 'ios_url' => null, 'faqs' => [],
        ];
    }

    public static function config(): array
    {
        $config = self::settings();
        if ($config['disable_pickup']) {
            $config['pickup_address'] = null;
        } elseif (self::theme() === 'veena-new' && blank($config['pickup_address'])) {
            $config['pickup_address'] = Setting::getValue('store_address');
        }
        $config['support_email'] ??= Setting::getValue('contact_email');
        $config['support_phone'] ??= Setting::getValue('contact_phone');

        return $config;
    }

    public static function notify(int $user, string $title, string $message, string $theme): void
    {
        DB::table('mobile_notices')->insert(['user_id' => $user, 'theme' => $theme, 'title' => $title, 'message' => $message, 'created_at' => now(), 'updated_at' => now()]);
    }

    public static function paid(Order $order): void
    {
        if (! $order->user_id) {
            return;
        }
        foreach ($order->checkout_data['cart'] as $row) {
            DB::table('carts')->where('theme_slug', $order->theme_slug)->where('user_id', $order->user_id)
                ->where('id', $row['id'])->where('quantity', $row['quantity'])->delete();
        }
        self::notify($order->user_id, $order->order_number, 'Payment received. Your order is being processed.', $order->theme_slug);
    }
}
