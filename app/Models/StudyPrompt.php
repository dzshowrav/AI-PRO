<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyPrompt extends Model
{
    protected $fillable = [
        'category',
        'category_title',
        'category_description',
        'prompt_text',
        'sample_response',
        'sort_order',
    ];
}
