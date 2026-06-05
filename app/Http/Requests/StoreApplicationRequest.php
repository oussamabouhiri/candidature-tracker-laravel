<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreApplicationRequest
 *
 * This class validates the form data when CREATING a new application.
 *
 * WHY USE A FORM REQUEST? (for your oral defense)
 *
 * 1. Your school requires it: "Do NOT use $request->validate() inside controllers."
 * 2. It separates validation logic from the controller (clean code).
 * 3. Laravel automatically redirects back with errors if validation fails.
 * 4. The authorize() method lets us check if the user is allowed to perform this action.
 */
class StoreApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * We return true because any authenticated user can create an application.
     * (The auth middleware already checks if the user is logged in.)
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Each key = a form field name
     * Each value = an array of rules that the field must pass
     *
     * If ANY rule fails, Laravel automatically:
     * - Redirects back to the form
     * - Flashes the error messages to the session
     * - Repopulates the old input values
     */
    public function rules(): array
    {
        return [
            // Required, must be a string, max 255 characters
            'company_name' => ['required', 'string', 'max:255'],

            // Required, must be a string, max 255 characters
            'job_title' => ['required', 'string', 'max:255'],

            // Optional (nullable), but if provided must be a valid URL
            'offer_url' => ['nullable', 'url', 'max:255'],

            // Required, must be one of these exact values
            // "in:" ensures the user can't send a fake status
            'status' => ['required', 'in:en attente,entretien,acceptée,refusée'],

            // Required, must be one of these exact values
            'priority' => ['required', 'in:basse,moyenne,haute'],

            // Optional, but if provided must be a string
            'notes' => ['nullable', 'string'],

            // Required, must be a valid date, cannot be in the future
            'applied_at' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    /**
     * Custom error messages in French.
     *
     * This is optional but makes the error messages more user-friendly.
     * Format: 'field.rule' => 'Custom message'
     */
    public function messages(): array
    {
        return [
            'company_name.required' => 'Le nom de l\'entreprise est obligatoire.',
            'company_name.max' => 'Le nom de l\'entreprise ne doit pas dépasser 255 caractères.',
            'job_title.required' => 'Le titre du poste est obligatoire.',
            'job_title.max' => 'Le titre du poste ne doit pas dépasser 255 caractères.',
            'offer_url.url' => 'Le lien de l\'offre doit être une URL valide.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut sélectionné est invalide.',
            'priority.required' => 'La priorité est obligatoire.',
            'priority.in' => 'La priorité sélectionnée est invalide.',
            'applied_at.required' => 'La date de candidature est obligatoire.',
            'applied_at.date' => 'La date de candidature doit être une date valide.',
            'applied_at.before_or_equal' => 'La date de candidature ne peut pas être dans le futur.',
        ];
    }
}
