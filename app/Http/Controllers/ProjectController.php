<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // total task, completed (done) task
        $projects = Project::withCount([
            'tasks',
            'tasks as tasks_done_count' => function ($q) {
                $q->where('status', 4);
            },
        ])->get();

        // total task by project + by status
        $tasksByStatus = Task::select(
            'project_id',
            'status',
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('project_id', 'status')
            ->get()
            ->groupBy('project_id');

        // task done monthly
        $tasksDonePerMonth = Task::where('status', 4)
            ->selectRaw("substr(deadline, 1, 7) as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('projects.index', compact('projects', 'tasksByStatus', 'tasksDonePerMonth'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'status'     => 'required|integer|in:1,2,3',
        ]);

        Project::create($data);

        return redirect()->route('projects.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'status'     => 'required|integer|in:1,2,3',
        ]);

        $project->update($data);

        return redirect()->route('projects.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index');
    }
}
