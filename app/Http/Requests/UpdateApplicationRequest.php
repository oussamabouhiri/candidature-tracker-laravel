<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * UpdateApplicationRequest
 *
 * This class validates the form data when EDITING an existing application.
 *
 * WHY IS THIS SEPARATE FROM StoreApplicationRequest?
 *
 * In this project, the rules are the same for create and edit.
 * But in real-world projects, update rules can differ (e.g., some fields
 * might be optional on update but required on create).
 * Having separate classes follows best practices and makes your code
 * easier to modify later.
 */
class UpdateApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * We return true here. Authorization (checking if the user owns
     * this application) will be handled by Policies in a later step.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Same rules as StoreApplicationRequest — both create and edit
     * require the same fields and validations.
     */
    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'job_title' => ['required', 'string', 'max:255'],
            'offer_url' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'in:en attente,entretien,acceptée,refusée'],
            'priority' => ['required', 'in:basse,moyenne,haute'],
            'notes' => ['nullable', 'string'],
            'applied_at' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    /**
     * Custom error messages in French.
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
