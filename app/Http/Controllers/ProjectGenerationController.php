<?php

namespace App\Http\Controllers;

use App\Services\OllamaService;
use App\Services\ProjectGenerationService;
use Illuminate\Http\Request;

class ProjectGenerationController extends Controller
{
    public function store(
        Request $request,
        OllamaService $ollama,
        ProjectGenerationService $generator
    ) {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'min:10'],
        ]);

        $systemPrompt = '
                Sen bir yazılım mimarısın.

                SADECE geçerli JSON dön.
                Markdown kullanma.
                Açıklama yazma.
                Kod bloğu kullanma.

                Format:
                    {
                      "project_name": "string",
                      "app_type": "string",
                      "summary": "string",
                      "modules": [
                        {
                          "name": "string",
                          "description": "string",
                          "tasks": [
                            {
                              "title": "string",
                              "description": "string",
                              "type": "backend|frontend|database|api|testing|devops",
                              "priority": "low|medium|high"
                            }
                          ]
                        }
                      ]
                    }

                Uygulama fikri:
                ' . $validated['prompt'];

        $project = $generator->generate($systemPrompt, $ollama);

        return response()->json([
            'message' => 'Project generated successfully',
            'project' => $project,
        ], 201);
    }
}
