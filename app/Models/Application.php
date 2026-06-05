<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Application Model
 *
 * Represents a job application created by a user.
 *
 * KEY CONCEPTS FOR YOUR ORAL DEFENSE:
 *
 * 1. #[Fillable] - Lists the columns that can be mass-assigned (filled via a form).
 *    This protects against users injecting unwanted data.
 *
 * 2. SoftDeletes - Instead of permanently deleting a row from the database,
 *    Laravel sets the "deleted_at" column to the current date.
 *    The application is "archived" but still exists in the database.
 *    We can restore it later with $application->restore().
 *
 * 3. Relationships - belongsTo() and hasMany() define how tables are connected.
 */
#[Fillable([
    'company_name',
    'job_title',
    'offer_url',
    'status',
    'priority',
    'notes',
    'applied_at',
])]
class Application extends Model
{
    // SoftDeletes adds the ability to "archive" instead of permanently delete
    use SoftDeletes;

    // ──────────────────────────────────────────────
    // CASTING
    // ──────────────────────────────────────────────

    /**
     * Cast attributes to specific types.
     *
     * 'applied_at' is stored as a string in the database,
     * but Laravel will automatically convert it to a Carbon date object.
     * This makes it easy to format: $application->applied_at->format('d/m/Y')
     */
    protected function casts(): array
    {
        return [
            'applied_at' => 'date',
        ];
    }

    // ──────────────────────────────────────────────
    // RELATIONSHIPS
    // ──────────────────────────────────────────────

    /**
     * An application belongs to one user.
     *
     * This is the inverse of User::hasMany(Application::class).
     * Example usage: $application->user->name (gets the user's name)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * An application has many interviews.
     *
     * One job application can have multiple interviews (phone, technical, HR, etc.)
     * Example usage: $application->interviews (returns a collection of Interview models)
     */
    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }
}
