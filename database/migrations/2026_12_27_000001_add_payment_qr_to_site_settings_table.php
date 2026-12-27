<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    if (Schema::hasColumn('site_settings', 'payment_qr')) {
        return;
    }

    Schema::table('site_settings', function (Blueprint $table) {
        $table->string('payment_qr')->nullable();
    });
}

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('payment_qr');
        });
    }
};
