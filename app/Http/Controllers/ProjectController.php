<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $projects = Project::with('owner')->withCount('issues')->get();
        return view('projects.index', compact('projects'));
    }

    public function create() { return view('projects.create'); }

    public function store(StoreProjectRequest $request)
    {
        auth()->user()->projects()->create($request->validated());
        return redirect()->route('projects.index')->with('success', 'Project built successfully.');
    }

    public function show(Project $project)
    {
        $project->load('issues.tags');
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);
        return view('projects.edit', compact('project'));
    }

    public function update(StoreProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);
        $project->update($request->validated());
        return redirect()->route('projects.index')->with('success', 'Project updated configuration metrics.');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project purged.');
    }
}