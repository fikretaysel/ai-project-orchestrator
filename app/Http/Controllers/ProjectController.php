<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::withCount('tasks')
            ->latest()
            ->get();

        return response()->json([
            'projects' => $projects
        ]);
    }

    public function show(Project $project)
    {
        $project->load([
            'prompts',
            'tasks.logs'
        ]);

        $stats = [
            'total' => $project->tasks->count(),
            'pending' => $project->tasks->where('status', 'pending')->count(),
            'in_progress' => $project->tasks->where('status', 'in_progress')->count(),
            'completed' => $project->tasks->where('status', 'completed')->count(),
            'failed' => $project->tasks->where('status', 'failed')->count(),
            'review' => $project->tasks->where('status', 'review')->count(),
        ];

        return response()->json([
            'project' => $project,
            'stats' => $stats,
        ]);
    }

    public function stats(Project $project)
    {
        $tasks = $project->tasks;

        return response()->json([
            'project_id' => $project->id,
            'project_name' => $project->name,
            'stats' => [
                'total' => $tasks->count(),
                'pending' => $tasks->where('status', 'pending')->count(),
                'in_progress' => $tasks->where('status', 'in_progress')->count(),
                'completed' => $tasks->where('status', 'completed')->count(),
                'failed' => $tasks->where('status', 'failed')->count(),
                'review' => $tasks->where('status', 'review')->count(),
            ],
        ]);
    }
}
