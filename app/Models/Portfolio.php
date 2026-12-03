<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'location',
        'description',
        'supporting_information',
        'image_path',
        'project_date',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'project_date' => 'date',
        ];
    }

    /**
     * @param  Builder<Portfolio>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }
}
