<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coursework extends Model
{
    protected $table = 'courseworks';

    protected $fillable = [
        'code',
        'course_name',
        'assignment_title',
        'description',
        'semester',
        'grade',
        'tech_stack',
        'code_url',
        'demo_url',
        'pdf_path',
        'pdf_url',
        'sort_order',
    ];

    protected $casts = [
        'tech_stack' => 'array',
    ];
}