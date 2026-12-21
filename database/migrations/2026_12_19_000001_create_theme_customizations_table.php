<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('theme_customizations', function (Blueprint $table) {
            $table->id();
            $table->string('theme', 64)->index();
            $table->string('page_slug', 120)->index();
            $table->longText('payload')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['theme', 'page_slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('theme_customizations');
    }
};
