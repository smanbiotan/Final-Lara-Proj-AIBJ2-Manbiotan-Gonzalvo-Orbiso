<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->string('specialty', 100)->index();
            $table->string('display_name', 200)->unique();
            $table->unsignedSmallInteger('slot_duration_minutes')->default(30);
            $table->boolean('is_active')->default(true)->index();
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        Schema::create('doctor_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->time('start_time')->default('08:00:00');
            $table->time('end_time')->default('17:00:00');
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->unique(['doctor_id', 'day_of_week']);
        });

        Schema::create('doctor_unavailabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->date('unavailable_date')->index();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('reason', 255)->nullable();
            $table->timestamps();

            $table->index(['doctor_id', 'unavailable_date']);
        });

        Schema::table('appointments', function (Blueprint $table) {
            if (! Schema::hasColumn('appointments', 'doctor_id')) {
                $table->foreignId('doctor_id')
                    ->nullable()
                    ->after('patient_id')
                    ->constrained('doctors')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('appointments', 'urgency')) {
                $table->string('urgency', 20)->default('normal')->after('status')->index();
            }
            if (! Schema::hasColumn('appointments', 'booked_via')) {
                $table->string('booked_via', 20)->default('staff')->after('urgency');
            }
            if (! Schema::hasColumn('appointments', 'ai_prompt')) {
                $table->text('ai_prompt')->nullable()->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'doctor_id')) {
                $table->dropConstrainedForeignId('doctor_id');
            }
            foreach (['urgency', 'booked_via', 'ai_prompt'] as $col) {
                if (Schema::hasColumn('appointments', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('doctor_unavailabilities');
        Schema::dropIfExists('doctor_schedules');
        Schema::dropIfExists('doctors');
    }
};
