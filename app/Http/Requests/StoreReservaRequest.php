<?php

namespace App\Http\Requests;

use App\Http\Controllers\ReservaController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer' => ['required', 'string', 'max:100', 'regex:/^[\pL][\pL\s.\'’-]*$/u'],
            'date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
                'before_or_equal:'.now()->addYear()->toDateString(),
            ],
            'time' => ['required', 'date_format:H:i'],
            'people' => ['required', 'integer', 'min:1', 'max:'.ReservaController::MAX_PEOPLE],
            'event_type' => ['required', Rule::in(ReservaController::EVENT_TYPES)],
            'notes' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer.required' => 'Escribe tu nombre.',
            'customer.regex' => 'El nombre solo puede tener letras y espacios, sin números.',
            'date.required' => 'Elige la fecha del evento.',
            'date.date_format' => 'La fecha no es válida.',
            'date.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'date.before_or_equal' => 'La fecha no puede ser mayor a un año desde hoy.',
            'time.required' => 'Elige la hora.',
            'time.date_format' => 'La hora no es válida.',
            'people.required' => 'Indica la cantidad de personas.',
            'people.integer' => 'La cantidad de personas debe ser un número entero.',
            'people.min' => 'Debe ser al menos 1 persona.',
            'people.max' => 'El máximo es '.ReservaController::MAX_PEOPLE.' personas.',
            'event_type.required' => 'Elige el tipo de evento.',
            'event_type.in' => 'El tipo de evento no es válido.',
        ];
    }
}