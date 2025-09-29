<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('city')
            ->orderBy('start_date', 'desc')
            ->get(['project_code', 'name', 'status', 'start_date', 'city_id']);

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $cities = City::orderBy('name')->get(['id','name']);
        return view('projects.create', compact('cities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_code' => ['required','string','max:255','unique:projects,project_code'],
            'name' => ['required','string','max:255'],
            'status' => ['required','in:planned,active,on_hold,completed,cancelled'],
            'start_date' => ['required','date'],
            'city_id' => ['required','exists:cities,id'],
        ]);

        Project::create($data);
        return redirect()->route('projects.index');
    }

    public function show(Project $project)
    {
        $project->load('city');
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $cities = City::orderBy('name')->get(['id','name']);
        return view('projects.edit', compact('project','cities'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'project_code' => ['required','string','max:255','unique:projects,project_code,'.$project->id],
            'name' => ['required','string','max:255'],
            'status' => ['required','in:planned,active,on_hold,completed,cancelled'],
            'start_date' => ['required','date'],
            'city_id' => ['required','exists:cities,id'],
        ]);

        $project->update($data);
        return redirect()->route('projects.show', $project);
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index');
    }
}
