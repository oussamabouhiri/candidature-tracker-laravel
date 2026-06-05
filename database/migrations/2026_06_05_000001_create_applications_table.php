<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This creates the "applications" table where users store their job applications.
     * Each application belongs to one user (user_id foreign key).
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            // Primary key - auto-incrementing ID
            $table->id();

            // Foreign key linking to the users table
            // constrained() = adds a foreign key constraint to users.id
            // cascadeOnDelete() = if a user is deleted, all their applications are also deleted
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Application details
            $table->string('company_name');        // e.g. "Google"
            $table->string('job_title');            // e.g. "Junior Developer"
            $table->string('offer_url')->nullable(); // Link to the job offer (optional)

            // Status of the application
            // e.g. "en attente", "entretien", "acceptée", "refusée"
            $table->string('status')->default('en attente');

            // Priority level
            // e.g. "basse", "moyenne", "haute"
            $table->string('priority')->default('moyenne');

            // Additional notes (optional)
            $table->text('notes')->nullable();

            // The date the user applied
            $table->date('applied_at');

            // Soft Deletes - instead of permanently deleting, we set a deleted_at timestamp
            // This allows us to "archive" applications and restore them later
            $table->softDeletes();

            // created_at and updated_at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * This drops the applications table if we need to rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
