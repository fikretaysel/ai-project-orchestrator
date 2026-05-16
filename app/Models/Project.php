<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'app_type',
        'summary',
    ];

    public function prompts()
    {
        return $this->hasMany(ProjectPrompt::class);
    }

    public function tasks()
    {
        return $this->hasMany(WorkflowTask::class);
    }

}
