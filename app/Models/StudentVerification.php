<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentVerification extends Model
{
    protected $fillable = [
        'reference_code',
        'user_id',
        'plan_id',
        'full_name',
        'email',
        'university_name',
        'university_domain',
        'date_of_birth',
        'country_code',
        'verification_method',
        'status',
        'document_disk',
        'document_path',
        'document_original_name',
        'notes',
        'ip_address',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'landing_variant',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
