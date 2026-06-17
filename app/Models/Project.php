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
        'thumbnail',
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

    /**
     * Get the thumbnail URL (supports both external URLs and local storage paths)
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->thumbnail) {
            return null;
        }

        if (filter_var($this->thumbnail, FILTER_VALIDATE_URL)) {
            return $this->thumbnail;
        }

        return asset('storage/' . $this->thumbnail);
    }

    /**
     * Get screenshot URLs (supports both external URLs and local storage paths)
     */
    public function getScreenshotUrlsAttribute(): array
    {
        if (!$this->screenshots) {
            return [];
        }

        return array_map(function ($screenshot) {
            if (filter_var($screenshot, FILTER_VALIDATE_URL)) {
                return $screenshot;
            }
            return asset('storage/' . $screenshot);
        }, $this->screenshots);
    }
}