<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add new product badge columns
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_favorite')->default(false)->after('is_featured');
            $table->boolean('is_new')->default(false)->after('is_favorite');
            $table->boolean('is_upcoming')->default(false)->after('is_new');
        });

        // Site settings table — for admin-editable homepage content
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('label_en')->nullable();
            $table->string('label_bn')->nullable();
            $table->string('group')->default('homepage'); // homepage, hero, contact, etc.
            $table->string('type')->default('text'); // text, textarea, image, color
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_favorite', 'is_new', 'is_upcoming']);
        });
    }
};
