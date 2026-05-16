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
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function logs()
    {
        return $this->hasMany(WorkflowTaskLog::class);
    }
}
