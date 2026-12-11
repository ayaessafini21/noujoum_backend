<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class MessagePostRequest extends FormRequest
{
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
            'turnstile_token' => ['required', 'string'],
            'fullname' => ['required', 'string', 'max:100', 'regex:/^\p{L}+(?:[\'-]\p{L}+)*(?:\s+\p{L}+(?:[\'-]\p{L}+)*)+$/u'],
            'category' => [
                'required',
                'string',
                Rule::in([
                    'Bénéficiaire',
                    'Partenaire',
                    'Bénévole',
                    'Journaliste',
                    'Autre',
                ]),
            ],

            'otherProfile' => [
                'nullable',
                'required_if:category,Autre',
                'string',
                'max:100',
            ],
            'email'    => ['required', 'email', 'max:255'],
            'subject'  => ['required', 'string', 'min:3', 'max:100'],
            'message'  => ['required', 'string', 'min:10', 'max:500'],
        ];
    }
}
