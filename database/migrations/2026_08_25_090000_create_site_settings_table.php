<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->text('address')->nullable();
            $table->string('days_label')->nullable()->comment('e.g. Mon – Sat');
            $table->time('opening_time')->nullable();
            $table->time('closing_time')->nullable();
            $table->string('closed_note')->nullable()->comment('e.g. Sunday: Closed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
