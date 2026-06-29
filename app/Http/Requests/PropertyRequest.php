<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tipo' => 'required|in:torre,casa',
            'torre' => 'required_if:tipo,torre|nullable|string|max:50',
            'apartamento' => 'required_if:tipo,torre|nullable|string|max:50',
            'casa_numero' => 'required_if:tipo,casa|nullable|string|max:50',
        ];
    }
}
