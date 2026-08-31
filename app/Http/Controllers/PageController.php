<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use App\Models\Coursework;

class PageController extends Controller
{
    public function home()
    {
        $featuredProjects = Project::where('is_featured', true)
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        $skills = Skill::orderBy('sort_order')->get()->groupBy('category');

        return view('pages.home', compact('featuredProjects', 'skills'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function skills()
    {
        $skills = Skill::orderBy('sort_order')->get()->groupBy('category');
        return view('pages.skills', compact('skills'));
    }

    public function coursework()
    {
        $courses = Coursework::orderBy('sort_order')->get();
        return view('pages.coursework', compact('courses'));
    }

    public function resume()
    {
        return view('pages.resume');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function deep()
    {
        return view('pages.deep');
    }
}
