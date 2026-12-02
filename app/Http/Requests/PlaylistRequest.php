<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlaylistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $obrigatorio = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'name'  => [$obrigatorio, 'string', 'max:255'],
            'genre' => [$obrigatorio, 'string', 'max:100'],
        ];
    }
}