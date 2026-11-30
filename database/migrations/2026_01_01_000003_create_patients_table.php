<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Owned by Member 2 — Gerald EJ Gonzalvo (Patient Management Module).
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('patient_code', 20)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->date('date_of_birth');
            $table->string('sex', 30);
            $table->string('contact_number', 30);
            $table->string('email')->nullable()->unique();
            $table->text('address');
            $table->string('emergency_contact_name', 120)->nullable();
            $table->string('emergency_contact_number', 30)->nullable();
            $table->timestamps();

            $table->index(['last_name', 'first_name']);
            $table->index('contact_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
