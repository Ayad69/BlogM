<?php

namespace App\Http\Requests;

use App\Models\Bulletin;
use App\Models\Eleve;
use App\Models\Skill;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulletinRequest extends FormRequest
{
    protected $errorBag = 'bulletin';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Compter un retour à la ligne comme un seul caractère, comme le fait le navigateur.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->commentaire)) {
            $this->merge(['commentaire' => str_replace("\r\n", "\n", $this->commentaire)]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // En modification, l'adresse contient le bulletin ; en création, l'élève.
        $bulletin = Bulletin::find($this->route('bulletin'));

        $rules = [
            // Un seul bulletin par élève et par trimestre.
            'trimestre_id' => [
                'required',
                'exists:trimestres,id',
                Rule::unique('bulletins')->where('eleve_id', $bulletin?->eleve_id ?? $this->route('eleve'))->ignore($bulletin),
            ],
            'commentaire' => 'required|string|max:2000',
            'statuts' => 'required|array',
        ];

        // Un statut pour chaque compétence.
        foreach (Skill::pluck('id') as $id) {
            $rules["statuts.$id"] = ['required', Rule::in(array_keys(Skill::NIVEAUX))];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'trimestre_id.required' => 'Choisissez un trimestre.',
            'trimestre_id.exists' => "Ce trimestre n'existe pas.",
            'trimestre_id.unique' => 'Cet élève a déjà un bulletin pour ce trimestre.',
            'commentaire.required' => 'Le commentaire est obligatoire.',
            'commentaire.max' => 'Le commentaire ne peut pas dépasser :max caractères.',
            'statuts.required' => 'Choisissez un niveau pour chaque compétence.',
            'statuts.*.required' => 'Choisissez un niveau pour chaque compétence.',
            'statuts.*.in' => 'Un des niveaux choisis est invalide.',
        ];
    }

    /**
     * En cas d'erreur, rouvrir la pop-up du même élève.
     */
    protected function getRedirectUrl(): string
    {
        $bulletin = Bulletin::find($this->route('bulletin'));
        $eleve = $bulletin?->eleve ?? Eleve::find($this->route('eleve'));

        return route('home', ['classe' => $eleve?->classe_id, 'bulletin' => $eleve?->id, 'modifier' => $bulletin?->id]);
    }
}
