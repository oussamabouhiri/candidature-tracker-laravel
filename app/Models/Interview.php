<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Interview Model
 *
 * Represents an interview linked to a job application.
 *
 * KEY CONCEPTS FOR YOUR ORAL DEFENSE:
 *
 * 1. Each interview belongs to exactly ONE application.
 * 2. Through the application, we can also access the user:
 *    $interview->application->user->name
 *
 * 3. We do NOT use SoftDeletes here because when a user deletes
 *    an interview, we want it permanently removed.
 *    (Only applications use archiving/soft deletes.)
 */
#[Fillable([
    'application_id',
    'type',
    'scheduled_at',
    'preparation_notes',
    'result',
])]
class Interview extends Model
{
    // ──────────────────────────────────────────────
    // CASTING
    // ──────────────────────────────────────────────

    /**
     * Cast attributes to specific types.
     *
     * 'scheduled_at' is cast to a datetime so we can easily format it.
     * Example: $interview->scheduled_at->format('d/m/Y H:i')
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }

    // ──────────────────────────────────────────────
    // RELATIONSHIPS
    // ──────────────────────────────────────────────

    /**
     * An interview belongs to one application.
     *
     * This is the inverse of Application::hasMany(Interview::class).
     * Example usage: $interview->application->company_name
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
