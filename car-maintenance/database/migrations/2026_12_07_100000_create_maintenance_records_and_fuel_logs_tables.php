<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained('cars')->cascadeOnDelete();
            $table->string('type');
            $table->date('performed_at');
            $table->unsignedInteger('mileage')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->unsignedSmallInteger('interval_months')->nullable();
            $table->unsignedInteger('interval_mileage')->nullable();
            $table->date('next_due_date')->nullable();
            $table->unsignedInteger('next_due_mileage')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['car_id', 'type', 'performed_at']);
        });

        Schema::create('fuel_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained('cars')->cascadeOnDelete();
            $table->date('filled_at');
            $table->unsignedInteger('mileage');
            $table->decimal('liters', 8, 2);
            $table->decimal('cost', 10, 2);
            $table->timestamps();

            $table->index(['car_id', 'filled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_logs');
        Schema::dropIfExists('maintenance_records');
    }
};
