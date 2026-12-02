<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $obrigatorio = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'artist_id'    => [$obrigatorio, 'exists:artists,id'],
            'title'        => [$obrigatorio, 'string', 'max:255'],
            'release_year' => [$obrigatorio, 'integer', 'between:1900,' . date('Y')],
            'cover_image'  => ['nullable', 'image', 'max:2048'],
        ];
    }
}