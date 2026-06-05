<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInterviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * Authorization to check if the user owns the parent application 
     * will be handled in the controller logic or policies.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'in:téléphone,technique,RH,sur site'],
            'scheduled_at' => ['required', 'date'],
            'preparation_notes' => ['nullable', 'string'],
            'result' => ['nullable', 'string', 'in:réussi,échoué,en attente'],
        ];
    }

    /**
     * Custom error messages in French.
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Le type d\'entretien est obligatoire.',
            'type.in' => 'Le type d\'entretien sélectionné est invalide.',
            'scheduled_at.required' => 'La date et l\'heure sont obligatoires.',
            'scheduled_at.date' => 'La date et l\'heure doivent être valides.',
            'result.in' => 'Le résultat sélectionné est invalide.',
        ];
    }
}
