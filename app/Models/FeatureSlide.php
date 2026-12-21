<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureSlide extends Model
{
    protected $fillable = [
        'section',
        'title',
        'description',
        'image_path',
        'badge',
        'meta',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }
}
