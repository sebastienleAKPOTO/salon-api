<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;

class UpdateSalonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => 'nullable', 'string', 'max:150',
            'adresse' => 'nullable', 'string',
            'telephone' => 'nullable', 'string', 'max:20',
            'email' => 'nullable', 'email', 'max:255',
            'description' => 'nullable', 'string',
            'horaire_ouverture' => 'nullable', 'date_format:H:i',
            'horaire_fermeture' => 'nullable', 'date_format:H:i', 'after:horaire_ouverture',
            'photo' => 'nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048',
            'actif' => 'nullable', 'boolean',
        ];
    }
}