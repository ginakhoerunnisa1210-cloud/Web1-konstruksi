<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSurveyInquiryRequest extends FormRequest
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
            'phone' => ['required', 'string', 'max:40'],
            'survey_date' => ['required', 'date', 'after_or_equal:today'],
            'service_type' => ['required', 'string', 'max:255'],
            'project_location' => ['nullable', 'string', 'max:255'],
            'project_scope' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap atau instansi',
            'phone' => 'nomor WhatsApp',
            'survey_date' => 'rencana tanggal survei',
            'service_type' => 'jenis layanan',
            'project_location' => 'lokasi proyek',
            'project_scope' => 'catatan proyek',
        ];
    }
}
