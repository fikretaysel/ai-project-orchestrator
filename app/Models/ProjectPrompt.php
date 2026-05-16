<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectPrompt extends Model
{
    protected $fillable = [
        'project_id',
        'prompt',
        'ai_response',
    ];

    protected $casts = [
        'ai_response' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
