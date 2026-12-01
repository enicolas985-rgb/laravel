<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descripcion' => 'required|string|min:5|max:50',
            'unidad_medida' => 'required|string|min:3|max:20',
            'precio' => 'required|numeric|min:0',
            'categoria_codigo' => 'required|integer|exists:categorias,codigo',
        ];
    }

   public function messages(): array
    {
        
        return [
            'descripcion.required' => 'El campo descripción es obligatorio.',
            'descripcion.string' => 'La descripción debe ser una cadena de texto.',
            'descripcion.min' => 'La descripción debe tener mínimo 5 caracteres.',
            'descripcion.max' => 'La descripción no puede superar los 50 caracteres.',

            'unidad_medida.required' => 'El campo unidad de medida es obligatorio.',
            'unidad_medida.string' => 'La unidad de medida debe ser una cadena de texto.',
            'unidad_medida.min' => 'La unidad de medida debe tener mínimo 3 caracteres.',
            'unidad_medida.max' => 'La unidad de medida no puede superar los 20 caracteres.',

            'precio.required' => 'El campo precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un valor numérico.',
            'precio.min' => 'El precio no puede ser negativo.',

            'categoria_codigo.required' => 'El campo categoría es obligatorio.',
            'categoria_codigo.integer' => 'El código de la categoría debe ser un número entero.',
            'categoria_codigo.exists' => 'La categoría ingresada no existe.'
        ];
    }

    
}