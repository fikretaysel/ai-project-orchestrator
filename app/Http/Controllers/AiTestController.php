<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OllamaService;
use App\Models\Project;
use App\Models\ProjectPrompt;
use App\Models\WorkflowTask;



class AiTestController extends Controller
{
    public function index(OllamaService $ollama){
        $prompt = '
            Sen bir yazılım mimarısın.

            Kullanıcının uygulama fikrini analiz et ve SADECE geçerli JSON döndür.

            JSON formatı şu olsun:

            {
              "app_type": "string",
              "summary": "string",
              "modules": [
                {
                  "name": "string",
                  "description": "string",
                  "tasks": [
                    "string"
                  ]
                }
              ]
            }

            Uygulama fikri:
            Laravel ile kullanıcı kayıt, giriş ve admin paneli olan basit bir sistem yap.
            ';

        $answer=$ollama->generate($prompt);

        // markdown temizleme
        $clean = str_replace([
            '```json',
            '```'
        ], '', $answer);

        $data = json_decode(trim($clean), true);

        $project = Project::create([
            'name' => 'AI Generated Project',
            'app_type' => $data['app_type'] ?? null,
            'summary' => $data['summary'] ?? null,
        ]);

        // PROMPT KAYDI
        ProjectPrompt::create([
            'project_id' => $project->id,
            'prompt' => $prompt,
            'ai_response' => $data,
        ]);

        foreach ($data['modules'] as $module)
        {
            foreach ($module['tasks'] as $task)
            {
                WorkflowTask::create([
                    'project_id' => $project->id,
                    'module_name' => $module['name'],
                    'module_description' => $module['description'],
                    'title' => $task,
                    'status' => 'pending',
                ]);
            }
        }

        return response()->json([
            'message' => 'Project created successfully',
            'project_id' => $project->id,
        ]);

    }
}
