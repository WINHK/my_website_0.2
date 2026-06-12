<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'overview',
        'role_description',
        'tech_stack',
        'features',
        'challenges',
        'screenshots',
        'github_url',
        'live_url',
        'report_url',
        'course',
        'team_size',
        'duration',
        'semester',
        'status',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'tech_stack' => 'array',
        'features' => 'array',
        'challenges' => 'array',
        'screenshots' => 'array',
        'is_featured' => 'boolean',
    ];
}