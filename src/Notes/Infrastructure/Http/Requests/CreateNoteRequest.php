<?php

declare(strict_types=1);

namespace Notes\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

final class CreateNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'        => ['required', 'string', 'uuid'],
            'client_id' => ['required', 'string', 'uuid'],
            'content'   => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'        => 'El campo id es obligatorio.',
            'id.uuid'            => 'El campo id debe ser un UUID v4 válido.',
            'client_id.required' => 'El campo client_id es obligatorio.',
            'client_id.uuid'     => 'El campo client_id debe ser un UUID v4 válido.',
            'content.required'   => 'El campo content es obligatorio.',
            'content.min'        => 'El content debe tener al menos :min caracteres.',
            'content.max'        => 'El content no puede superar los :max caracteres.',
        ];
    }

    /**
     * Devuelve un JSON limpio con formato de errores estándar en lugar
     * del redirect por defecto de Laravel cuando falla la validación.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'Los datos proporcionados no son válidos.',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}
