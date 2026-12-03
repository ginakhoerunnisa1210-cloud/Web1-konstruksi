<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfileSetting extends Model
{
    protected $fillable = [
        'company_name',
        'tagline',
        'description',
        'about',
        'logo_path',
        'address',
        'phone',
        'email',
        'whatsapp',
        'business_hours',
        'instagram_url',
        'facebook_url',
        'linkedin_url',
        'tiktok_url',
        'public_information',
    ];
}
