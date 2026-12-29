<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->json('checkout_data')->nullable();
            $t->string('cancel_reason', 500)->nullable();
        });
        Schema::create('order_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('type');
            $t->string('reason', 500);
            $t->string('status')->default('requested');
            $t->string('response', 500)->nullable();
            $t->timestamps();
        });
        Schema::create('mobile_settings', function (Blueprint $t) {
            $t->string('theme')->primary();
            $t->json('config');
        });
        foreach (['mobile_devices', 'mobile_notices', 'support_tickets'] as $name) {
            Schema::create($name, function (Blueprint $t) use ($name) {
                $t->id();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->string('theme');
                if ($name === 'mobile_devices') {
                    $t->string('token_hash', 64)->unique();
                    $t->text('token');
                    $t->string('platform');
                } else {
                    $t->string('title');
                    $t->text('message');
                    if ($name === 'mobile_notices') {
                        $t->timestamp('read_at')->nullable();
                    } else {
                        $t->text('reply')->nullable();
                    }
                }
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach (['support_tickets', 'mobile_notices', 'mobile_devices', 'mobile_settings', 'order_requests'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['checkout_data', 'cancel_reason']));
    }
};
