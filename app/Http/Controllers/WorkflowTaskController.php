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

    public function run(WorkflowTask $workflowTask)
    {
        if ($workflowTask->depends_on_task_id) {
            $dependency = $workflowTask->dependency;

            if (!$dependency || $dependency->status !== 'completed') {
                return response()->json([
                    'message' => 'This task cannot run before its dependency is completed.',
                    'dependency_status' => $dependency?->status,
                ], 422);
            }
        }

        $workflowTask->logs()->create([
            'message' => 'Task started.',
            'new_status' => 'in_progress',
        ]);

        $workflowTask->update([
            'status' => 'in_progress',
        ]);

        $workflowTask->logs()->create([
            'message' => 'Task completed successfully.',
            'new_status' => 'completed',
        ]);

        $input = [];

        if ($workflowTask->dependency) {
            $input = $workflowTask->dependency->output ?? [];
        }

        $generatedOutput = [
            'result' => 'Task completed successfully',
            'task_title' => $workflowTask->title,
            'received_input' => $input,
        ];

        $workflowTask->update([
            'input' => $input,
            'status' => 'completed',
            'output' => $generatedOutput,
        ]);

        return response()->json([
            'message' => 'Task completed.',
            'task' => $workflowTask->load('logs'),
        ]);
    }


}
