<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ClasseRequest extends FormRequest
{
    protected $redirectRoute = 'home';

    protected $errorBag = 'classe';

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
            'nameClasse' => 'required|string|max:255',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nameClasse.required' => 'Le nom de la classe est obligatoire.',
            'nameClasse.max' => 'Le nom de la classe ne peut pas dépasser :max caractères.',
        ];
    }
}
