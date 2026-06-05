<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This creates the "interviews" table.
     * Each interview is linked to one application (application_id foreign key).
     */
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Foreign key linking to the applications table
            // cascadeOnDelete() = if an application is deleted, its interviews are also deleted
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();

            // Type of interview
            // e.g. "téléphone", "technique", "RH", "sur site"
            $table->string('type');

            // When the interview is scheduled
            $table->dateTime('scheduled_at');

            // Notes to prepare for the interview (optional)
            $table->text('preparation_notes')->nullable();

            // Result after the interview (optional)
            // e.g. "réussi", "échoué", "en attente"
            $table->string('result')->nullable();

            // created_at and updated_at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
