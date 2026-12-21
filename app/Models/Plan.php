<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'model_badge',
        'tagline',
        'badge',
        'monthly_price',
        'annual_price',
        'student_price',
        'currency',
        'storage_label',
        'is_featured',
        'sort_order',
        'features',
        'cta_label',
        'terms_note',
    ];

    protected function casts(): array
    {
        return [
            'monthly_price' => 'decimal:2',
            'annual_price' => 'decimal:2',
            'student_price' => 'decimal:2',
            'is_featured' => 'boolean',
            'features' => 'array',
        ];
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(StudentVerification::class);
    }

    public function getAnnualMonthlyEquivalentAttribute(): float
    {
        return round(((float) $this->annual_price) / 12, 2);
    }
}
