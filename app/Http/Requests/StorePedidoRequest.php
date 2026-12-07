<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePedidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer' => ['required', 'string', 'max:100', 'regex:/^[\pL][\pL\s.\'’-]*$/u'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:20'],
            'notes' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer.required' => 'Escribe tu nombre.',
            'customer.regex' => 'El nombre solo puede tener letras y espacios, sin números.',
            'items.*.integer' => 'Las cantidades deben ser números enteros.',
            'items.*.max' => 'La cantidad máxima por plato es 20.',
        ];
    }
}