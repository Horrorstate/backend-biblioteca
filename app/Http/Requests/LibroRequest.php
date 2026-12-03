<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LibroRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo'   => 'required|string|max:255',
            'genero'   => 'required|string|max:100',
            'anio'     => 'nullable|integer|min:1|max:' . date('Y'),
            'paginas'  => 'nullable|integer|min:1',
            'portada'  => 'nullable|string',
            'sinopsis' => 'nullable|string',
            'stock'    => 'nullable|integer|min:0',
            'autor_id' => 'required|exists:autores,id',
            //
        ];
    }
}
