<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateParameterRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:50', 'unique:parameters,code,' . $this->route('parameter')->id],
            'name' => ['required', 'string', 'max:150', 'unique:parameters,name,' . $this->route('parameter')->id],
            'default_unit' => ['nullable', 'string', 'max:50'],
            'test_method' => ['nullable', 'string', 'max:150'],
            'default_formula_type' => ['required', 'in:direct,dilution,titration,gravimetry,spectrophotometry,custom'],
            'formula_schema' => ['nullable', 'json'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'code' => 'kode parameter',
            'name' => 'nama parameter',
            'default_unit' => 'satuan default',
            'test_method' => 'metode uji',
            'default_formula_type' => 'tipe rumus default',
            'formula_schema' => 'skema rumus',
            'is_active' => 'status aktif',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode parameter wajib diisi.',
            'code.unique' => 'Kode parameter sudah digunakan.',
            'name.required' => 'Nama parameter wajib diisi.',
            'name.unique' => 'Nama parameter sudah digunakan.',
            'default_formula_type.required' => 'Tipe rumus default wajib dipilih.',
            'default_formula_type.in' => 'Tipe rumus default tidak valid.',
        ];
    }
}
