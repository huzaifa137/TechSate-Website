<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;

class ProjectController extends Controller
{
    
     public function index()
    {
        $projects = Project::with(['assignedTo', 'creator'])->orderBy('due_date')->paginate(10);
        $stats = [
            'total' => Project::count(),
            'completed' => Project::where('status', 'Completed')->count(),
            'in_progress' => Project::where('status', 'In Progress')->count(),
            'planning' => Project::where('status', 'Planning')->count(),
        ];
        return view('admin.projects.index', compact('projects', 'stats'));
    }

      public function create()
    {
        return view('admin.projects.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'client_email' => 'nullable|email',
            'due_date' => 'required|date',
            'status' => 'required|in:Planning,In Progress,Completed,On Hold',
            'progress' => 'required|integer|min:0|max:100',
        ]);

        Project::create([
            'name' => $request->name,
            'client_name' => $request->client_name,
            'client_email' => $request->client_email,
            'description' => $request->description,
            'status' => $request->status,
            'progress' => $request->progress,
            'due_date' => $request->due_date,
            'technologies' => $request->technologies,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully!');
    }

     public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'due_date' => 'required|date',
            'status' => 'required|in:Planning,In Progress,Completed,On Hold',
            'progress' => 'required|integer|min:0|max:100',
        ]);

        $project->update($request->all());

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully!');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully!');
    }
}
