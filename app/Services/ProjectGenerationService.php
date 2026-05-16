<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectPrompt;
use App\Models\WorkflowTask;
use RuntimeException;

class ProjectGenerationService
{
    public function generate(string $prompt, OllamaService $ollama): Project
    {
        $answer = $ollama->generate($prompt);

        $clean = str_replace([
            '```json',
            '```'
        ], '', $answer);

        $data = json_decode(trim($clean), true);

        if (! is_array($data)) {
            throw new RuntimeException('AI response is not valid JSON: ' . $answer);
        }

        $project = Project::create([
            'name' => $data['project_name'] ?? 'AI Generated Project',
            'app_type' => $data['app_type'] ?? null,
            'summary' => $data['summary'] ?? null,
        ]);

        ProjectPrompt::create([
            'project_id' => $project->id,
            'prompt' => $prompt,
            'ai_response' => $data,
        ]);

        foreach (($data['modules'] ?? []) as $module) {
            foreach (($module['tasks'] ?? []) as $task) {
                WorkflowTask::create([
                    'project_id' => $project->id,
                    'module_name' => $module['name'] ?? 'General',
                    'module_description' => $module['description'] ?? null,
                    'title' => $task['title'] ?? 'Untitled task',
                    'description' => $task['description'] ?? null,
                    'type' => $task['type'] ?? null,
                    'priority' => $task['priority'] ?? 'medium',
                    'status' => 'pending',
                ]);
            }
        }

        return $project;
    }
}
