<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkflowTaskLog extends Model
{
    protected $fillable = [
        'workflow_task_id',
        'old_status',
        'new_status',
        'note',
    ];

    public function task()
    {
        return $this->belongsTo(WorkflowTask::class, 'workflow_task_id');
    }
}
