<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArtistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $obrigatorio = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'name'            => [$obrigatorio, 'string', 'max:255'],
            'genre'           => [$obrigatorio, 'string', 'max:100'],
            'profile_pic_url' => [$obrigatorio, 'url', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do artista é obrigatório.',
        ];
    }
}