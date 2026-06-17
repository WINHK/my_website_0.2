<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('sort_order')->get();
        return view('admin.projects', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:projects',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'overview' => 'nullable|string',
            'role_description' => 'nullable|string',
            'tech_stack' => 'nullable|array',
            'tech_stack.*' => 'string|max:50',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'challenges' => 'nullable|array',
            'challenges.*' => 'string|max:255',
            'github_url' => 'nullable|url|max:255',
            'live_url' => 'nullable|url|max:255',
            'report_url' => 'nullable|url|max:255',
            'course' => 'nullable|string|max:255',
            'team_size' => 'nullable|integer|min:1',
            'duration' => 'nullable|string|max:100',
            'semester' => 'nullable|string|max:100',
            'thumbnail' => 'nullable|image|max:2048',
            'thumbnail_url' => 'nullable|url|max:500',
            'screenshots' => 'nullable|array',
            'screenshots.*' => 'nullable|image|max:2048',
            'screenshot_urls' => 'nullable|array',
            'screenshot_urls.*' => 'nullable|url|max:500',
            'status' => 'required|in:draft,published',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        // Handle thumbnail
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        } elseif ($request->filled('thumbnail_url')) {
            $validated['thumbnail'] = $request->input('thumbnail_url');
        }
        unset($validated['thumbnail_url']);

        // Handle screenshots
        $screenshotPaths = [];

        // File uploads
        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $screenshot) {
                $screenshotPaths[] = $screenshot->store('projects/screenshots', 'public');
            }
        }

        // URL inputs
        if ($request->filled('screenshot_urls')) {
            foreach ($request->input('screenshot_urls') as $url) {
                if (!empty($url)) {
                    $screenshotPaths[] = $url;
                }
            }
        }

        if (!empty($screenshotPaths)) {
            $validated['screenshots'] = $screenshotPaths;
        }
        unset($validated['screenshot_urls']);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', '專案已成功建立！');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:projects,slug,' . $project->id,
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'overview' => 'nullable|string',
            'role_description' => 'nullable|string',
            'tech_stack' => 'nullable|array',
            'tech_stack.*' => 'string|max:50',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'challenges' => 'nullable|array',
            'challenges.*' => 'string|max:255',
            'github_url' => 'nullable|url|max:255',
            'live_url' => 'nullable|url|max:255',
            'report_url' => 'nullable|url|max:255',
            'course' => 'nullable|string|max:255',
            'team_size' => 'nullable|integer|min:1',
            'duration' => 'nullable|string|max:100',
            'semester' => 'nullable|string|max:100',
            'thumbnail' => 'nullable|image|max:2048',
            'thumbnail_url' => 'nullable|url|max:500',
            'screenshots' => 'nullable|array',
            'screenshots.*' => 'nullable|image|max:2048',
            'screenshot_urls' => 'nullable|array',
            'screenshot_urls.*' => 'nullable|url|max:500',
            'status' => 'required|in:draft,published',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        // Handle thumbnail
        if ($request->hasFile('thumbnail')) {
            $this->deleteLocalFile($project->thumbnail);
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        } elseif ($request->filled('thumbnail_url')) {
            // Only update if the URL is different from the current one
            $currentThumbnailIsUrl = filter_var($project->thumbnail, FILTER_VALIDATE_URL);
            if (!$currentThumbnailIsUrl || $request->input('thumbnail_url') !== $project->thumbnail) {
                $this->deleteLocalFile($project->thumbnail);
                $validated['thumbnail'] = $request->input('thumbnail_url');
            } else {
                unset($validated['thumbnail']);
            }
        } else {
            unset($validated['thumbnail']);
        }
        unset($validated['thumbnail_url']);

        // Handle screenshots
        $hasNewFiles = $request->hasFile('screenshots');

        // Get submitted URLs (filter out empty ones)
        $submittedUrls = [];
        if ($request->has('screenshot_urls')) {
            $submittedUrls = array_values(array_filter($request->input('screenshot_urls'), function ($url) {
                return !empty(trim($url));
            }));
        }

        // Get existing external URLs from the database
        $existingExternalUrls = collect($project->screenshots ?? [])
            ->filter(function ($s) {
                return filter_var($s, FILTER_VALIDATE_URL);
            })
            ->values()
            ->toArray();

        // Get existing local files from the database
        $existingLocalFiles = collect($project->screenshots ?? [])
            ->filter(function ($s) {
                return !filter_var($s, FILTER_VALIDATE_URL);
            })
            ->values()
            ->toArray();

        // Determine if URLs have changed
        $urlsChanged = $submittedUrls != $existingExternalUrls;

        if ($hasNewFiles || $urlsChanged) {
            // Something changed, rebuild the screenshots array

            $screenshotPaths = [];

            if ($hasNewFiles) {
                // New files uploaded — delete old local files
                foreach ($existingLocalFiles as $oldFile) {
                    $this->deleteLocalFile($oldFile);
                }

                foreach ($request->file('screenshots') as $screenshot) {
                    $screenshotPaths[] = $screenshot->store('projects/screenshots', 'public');
                }
            } else {
                // No new files uploaded — keep existing local files
                $screenshotPaths = $existingLocalFiles;
            }

            // Add the submitted URLs (which may have been added/removed/changed)
            foreach ($submittedUrls as $url) {
                $screenshotPaths[] = $url;
            }

            $validated['screenshots'] = $screenshotPaths;
        }
        // If nothing changed, don't touch screenshots at all
        unset($validated['screenshot_urls']);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', '專案已成功更新！');
    }

    public function destroy(Project $project)
    {
        $this->deleteLocalFile($project->thumbnail);

        if ($project->screenshots) {
            foreach ($project->screenshots as $screenshot) {
                $this->deleteLocalFile($screenshot);
            }
        }

        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', '專案已成功刪除！');
    }

    /**
     * Delete a file from local storage (skip if it's an external URL)
     */
    private function deleteLocalFile(?string $path): void
    {
        if ($path && !filter_var($path, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function toggleFeatured(Project $project)
    {
        $project->update([
            'is_featured' => !$project->is_featured,
        ]);

        $status = $project->is_featured ? '已設為精選' : '已取消精選';
        return redirect()->route('admin.projects.index')->with('success', "{$project->title} {$status}！");
    }
}