<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Blog;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get ONLY COMPLETED projects for the homepage
        $completedProjects = Project::where('status', 'Completed')
                                    ->orderBy('due_date', 'desc')
                                    ->take(6)
                                    ->get();
        
        // Get published blog posts
        $blogs = Blog::where('status', 'Published')
                     ->orderBy('published_at', 'desc')
                     ->take(3)
                     ->get();
        
        return view('home', compact('completedProjects', 'blogs'));
    }
}
