<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pricing_plan_id')->nullable()->constrained()->nullOnDelete();
            // Snapshots, so later price changes don't rewrite history
            $table->string('plan_name');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 10)->default('Rs');
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone', 20);
            $table->string('receipt_path');
            $table->string('status')->default('pending')->index();
            $table->text('reject_reason')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
