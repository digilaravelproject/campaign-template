<?php

use App\Support\ThemeRegistry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('version')->nullable();
            $table->text('description')->nullable();
            $table->timestamp('catalog_imported_at')->nullable();
            $table->timestamps();
        });

        foreach (['categories', 'brands', 'attributes', 'offers', 'products'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('theme_slug')->default('veena-new')->index();
            });
        }

        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique('categories_slug_unique');
            $table->unique(['theme_slug', 'slug']);
        });
        Schema::table('brands', function (Blueprint $table) {
            $table->dropUnique('brands_slug_unique');
            $table->unique(['theme_slug', 'slug']);
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_slug_unique');
            $table->unique(['theme_slug', 'slug']);
        });

        $now = now();
        foreach (ThemeRegistry::themes() as $slug => $theme) {
            DB::table('themes')->insert([
                'slug' => $slug,
                'name' => $theme['name'],
                'category' => $theme['category'] ?? null,
                'version' => $theme['version'] ?? null,
                'description' => $theme['description'] ?? null,
                'catalog_imported_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['theme_slug', 'slug']);
            $table->unique('slug');
        });
        Schema::table('brands', function (Blueprint $table) {
            $table->dropUnique(['theme_slug', 'slug']);
            $table->unique('slug');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['theme_slug', 'slug']);
            $table->unique('slug');
        });
        foreach (['categories', 'brands', 'attributes', 'offers', 'products'] as $tableName) {
            Schema::table($tableName, fn (Blueprint $table) => $table->dropColumn('theme_slug'));
        }
        Schema::dropIfExists('themes');
    }
};
