<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('theme_slug')->default('veena-new')->index();
            $table->dropUnique('users_email_unique');
            $table->unique(['theme_slug', 'email']);
        });
        Schema::table('carts', fn (Blueprint $table) => $table->string('theme_slug')->default('veena-new')->index());
        Schema::table('orders', fn (Blueprint $table) => $table->string('theme_slug')->default('veena-new')->index());
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['theme_slug', 'email']);
            $table->unique('email');
            $table->dropColumn('theme_slug');
        });
        Schema::table('carts', fn (Blueprint $table) => $table->dropColumn('theme_slug'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn('theme_slug'));
    }
};
