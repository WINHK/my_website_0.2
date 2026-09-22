<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');

        $projects = Project::where('status', 'published')
            ->when($category, fn($q) => $q->where('category', $category))
            ->orderBy('sort_order')
            ->get();

        $categories = Project::where('status', 'published')
            ->distinct()
            ->pluck('category');

        return view('projects.index', compact('projects', 'categories', 'category'));
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    public function home()
    {
        $featuredProjects = Project::where('is_featured', true)
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('pages.home', compact('featuredProjects'));
    }

}