<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactInquiryRequest;
use App\Http\Requests\StoreSurveyInquiryRequest;
use App\Models\ProjectInquiry;
use Illuminate\Http\RedirectResponse;

class ProjectInquiryController extends Controller
{
    public function storeContact(StoreContactInquiryRequest $request): RedirectResponse
    {
        ProjectInquiry::create([
            ...$request->validated(),
            'survey_consent' => $request->boolean('survey_consent'),
            'source' => 'contact',
        ]);

        return back()->with('success', 'Permintaan konsultasi Anda berhasil disimpan.');
    }

    public function storeSurvey(StoreSurveyInquiryRequest $request): RedirectResponse
    {
        ProjectInquiry::create([
            ...$request->validated(),
            'source' => 'survey',
        ]);

        return back()->with('success', 'Permintaan jadwal survei Anda berhasil disimpan.');
    }
}
