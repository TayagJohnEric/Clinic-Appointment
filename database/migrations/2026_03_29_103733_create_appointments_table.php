<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
              $table->string('patient_name');
                $table->string('patient_contact');
            
             $table->foreignId('doctor_id')
            ->nullable()
            ->constrained()
            ->nullOnDelete();

             $table->foreignId('schedule_id')
            ->nullable()
            ->constrained()
            ->nullOnDelete();

             $table->enum('status', ['pending', 'approved', 'completed', 'canceled'])->default('pending');
             $table->text('notes')->nullable();

            $table->timestamps();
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
