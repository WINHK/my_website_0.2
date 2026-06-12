<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Coursework extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'course_name',
        'assignment_title',
        'description',
        'tech_stack',
        'semester',
        'pdf_url',
        'code_url',
        'demo_url',
        'sort_order',
    ];

    protected $casts = [
        'tech_stack' => 'array',
    ];
}