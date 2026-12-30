<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EleveRequest extends FormRequest
{
    protected $errorBag = 'eleve';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nomEleve' => 'required|string|max:255',
            'prenomEleve' => 'required|string|max:255',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nomEleve.required' => "Le nom de l'élève est obligatoire.",
            'prenomEleve.required' => "Le prénom de l'élève est obligatoire.",
            'max' => 'Un champ ne peut pas dépasser :max caractères.',
        ];
    }

    /**
     * En cas d'erreur, revenir sur la classe ouverte.
     */
    protected function getRedirectUrl(): string
    {
        return route('home', ['classe' => $this->route('classe')]);
    }
}
