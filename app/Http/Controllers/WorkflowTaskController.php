<?php

namespace App\Http\Controllers;

use App\Models\WorkflowTask;
use Illuminate\Http\Request;
use App\Models\WorkflowTaskLog;


class WorkflowTaskController extends Controller
{

    public function index()
    {
        $tasks = WorkflowTask::with('project')
            ->latest()
            ->get();

        return response()->json([
            'tasks' => $tasks
        ]);
    }

    public function show(WorkflowTask $workflowTask)
    {
        $workflowTask->load([
            'project',
            'logs'
        ]);

        return response()->json([
            'task' => $workflowTask
        ]);
    }

    public function update(Request $request, WorkflowTask $workflowTask)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,in_progress,completed,failed,review'
            ],
            'note' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        $oldStatus = $workflowTask->status;

        $workflowTask->update([
            'status' => $validated['status'],
        ]);

        WorkflowTaskLog::create([
            'workflow_task_id' => $workflowTask->id,
            'old_status' => $oldStatus,
            'new_status' => $validated['status'],
            'note' => $validated['note'] ?? null,
        ]);

        return response()->json([
            'message' => 'Task updated successfully',
            'task' => $workflowTask,
        ]);
    }
}
