<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:200'],
            'origin_type' => ['required', 'in:PT/CV,RSUD,Klinik,Puskesmas,Rumah Makan,Hotel,Lain-lain'],
            'address' => ['required', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'external_ref_id' => ['nullable', 'string', 'max:100'],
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
            'name' => 'nama customer',
            'origin_type' => 'asal sampel',
            'address' => 'alamat',
            'phone' => 'nomor telepon',
            'external_ref_id' => 'referensi eksternal',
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
            'name.required' => 'Nama customer wajib diisi.',
            'origin_type.required' => 'Asal sampel wajib dipilih.',
            'origin_type.in' => 'Asal sampel yang dipilih tidak valid.',
            'address.required' => 'Alamat customer wajib diisi.',
        ];
    }
}
