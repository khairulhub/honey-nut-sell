<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label_en');
            $table->string('label_bn');
            $table->text('value')->nullable();
            $table->text('instructions_en')->nullable();
            $table->text('instructions_bn')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('group')->default('payment');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_settings');
    }
};
