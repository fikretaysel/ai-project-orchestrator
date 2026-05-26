<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkflowTask extends Model
{
    protected $fillable = [
        'project_id',
        'module_name',
        'module_description',
        'title',
        'description',
        'type',
        'priority',
        'status',
        'depends_on_task_id',
        'input',
        'output',
        'workflow_task_id',
        'message',
        'status',
    ];

    protected $casts = [
        'input' => 'array',
        'output' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function logs()
    {
        return $this->hasMany(WorkflowTaskLog::class);
    }

    public function dependency()
    {
        return $this->belongsTo(
            WorkflowTask::class,
            'depends_on_task_id'
        );
    }
}
