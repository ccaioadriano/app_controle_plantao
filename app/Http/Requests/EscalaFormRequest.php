<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EscalaFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:100',
            'tipo_escala' => 'required|in:12_36,12_60,customizado',
            'ciclo_dias' => 'nullable|integer|min:2',
            'data_inicio' => 'required|date',
            'cor' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
        ];
    }
}
