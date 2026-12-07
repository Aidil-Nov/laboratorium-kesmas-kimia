<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateTestRequestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'fpps_number' => 'required|string|max:100|unique:test_requests,fpps_number',
            'customer_id' => 'required|exists:customers,id',
            'delivery_type' => 'required|in:antar_sendiri,sampling_lokasi',
            'request_date' => 'required|date',
            'sampling_date' => 'nullable|date',
            'planned_date' => 'required_if:delivery_type,sampling_lokasi|date',
            'location_address' => 'required_if:delivery_type,sampling_lokasi|string|min:10',
            'officer_id' => 'nullable|exists:users,id',
            'officer_name' => 'nullable|string',
            'total_samples' => 'required|integer|min:1|max:20',
            'sample_category_id' => 'required|array|min:1|each:exists:sample_categories,id',
            'sample_code' => 'required|array|string|unique:sample,test_request_id',
            'sample_label' => 'nullable|array|string',
            'parameter_ids' => 'nullable|array|each:exists:parameters,id',
            'assigned_analyst_id' => 'nullable|array|each:exists:users,id',
        ];
    }

    /**
     * Get the validation messages for the defined rules.
     *
     * @return array<string, string>
     */
    public function messages()
    {
        return [
            'fpps_number.required' => 'No. FPBS wajib diisi.',
            'fpps_number.unique' => 'No. FPBS sudah digunakan.',
            'customer_id.required' => 'Customer wajib dipilih.',
            'delivery_type.required' => 'Jenis pengantaran wajib dipilih.',
            'delivery_type.in' => 'Jenis pengantaran tidak valid.',
            'request_date.required' => 'Tanggal input wajib diisi.',
            'request_date.date' => 'Format tanggal tidak valid.',
            'total_samples.required' => 'Total sampel wajib diisi.',
            'total_samples.integer' => 'Total sampel harus berupa angka.',
            'total_samples.min' => 'Minimal 1 sampel.',
            'total_samples.max' => 'Maksimal 20 sampel.',
            'sample_category_id.required' => 'Kategori sampel wajib dipilih.',
            'sample_category_id.array' => 'Kategori sampel harus berupa daftar.',
            'sample_category_id.min' => 'Minimal 1 kategori sampel.',
            'sample_code.required' => 'Kode sampel wajib diisi.',
            'sample_code.array' => 'Kode sampel harus berupa daftar.',
            'sample_code.unique' => 'Kode sampel harus unik dalam FPBS ini.',
            'parameter_ids.array' => 'Parameter harus berupa daftar.',
        ];
    }
}