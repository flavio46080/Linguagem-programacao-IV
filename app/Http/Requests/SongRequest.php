<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $obrigatorio = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'albuns_id'        => [$obrigatorio, 'exists:albuns,id'],
            'title'            => [$obrigatorio, 'string', 'max:255'],
            'is_explict'       => ['sometimes', 'boolean'],
            'duration_seconds' => [$obrigatorio, 'integer', 'min:1'],
            'track_number'     => ['nullable', 'integer', 'min:1'],
            'audio'            => ['nullable', 'file', 'mimes:mp3', 'max:20480'],
        ];
    }
}