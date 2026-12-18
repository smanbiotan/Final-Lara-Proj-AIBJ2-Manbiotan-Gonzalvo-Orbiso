<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Owned by Member 3 — Anthony Josh Orbiso (Appointment Management Module).
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('appointment_code', 20)->unique();
            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();
            $table->date('appointment_date')->index();
            $table->time('appointment_time');
            $table->string('doctor_name', 150)->index();
            $table->string('reason_for_visit', 255);
            $table->string('status', 20)->default('Pending')->index();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['doctor_name', 'appointment_date', 'appointment_time'], 'idx_provider_schedule');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
