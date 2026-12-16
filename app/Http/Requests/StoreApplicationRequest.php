<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'applicant_name' => ['required', 'string', 'max:120'],
            'applicant_phone' => ['required', 'string', 'min:9', 'max:20'],
            'area_id' => ['required', 'exists:areas,id'],
            'financing_product_id' => ['required', 'exists:financing_products,id'],
            'address' => ['nullable', 'string', 'max:255'],
            'estimated_amount' => ['nullable', 'integer', 'min:500000'],
            'tenor_months' => ['nullable', 'integer', 'min:6', 'max:60'],
        ];
    }

    public function messages(): array
    {
        return [
            'applicant_name.required' => 'Nama lengkap sesuai KTP wajib diisi.',
            'applicant_phone.required' => 'Nomor WhatsApp aktif wajib diisi agar petugas AO bisa menghubungi.',
            'area_id.required' => 'Silakan pilih kecamatan/area tempat tinggal kamu.',
            'financing_product_id.required' => 'Silakan pilih jenis pembiayaan yang diinginkan.',
        ];
    }
}
