<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactInquiryRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'service_type' => ['required', 'string', 'max:255'],
            'project_location' => ['required', 'string', 'max:255'],
            'project_budget' => ['nullable', 'string', 'max:255'],
            'project_scope' => ['required', 'string', 'max:5000'],
            'survey_consent' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'company_name' => 'nama perusahaan atau instansi',
            'email' => 'email resmi',
            'phone' => 'nomor WhatsApp',
            'service_type' => 'jenis layanan',
            'project_location' => 'lokasi proyek',
            'project_budget' => 'estimasi luas atau anggaran',
            'project_scope' => 'rincian kebutuhan proyek',
        ];
    }
}
