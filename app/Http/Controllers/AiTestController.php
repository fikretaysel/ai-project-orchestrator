<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OllamaService;
use App\Services\ProjectGenerationService;
use App\Models\Project;
use App\Models\ProjectPrompt;
use App\Models\WorkflowTask;



class AiTestController extends Controller
{
    public function index(
        OllamaService $ollama,
        ProjectGenerationService $generator
    )
    {
        $prompt = '
                Sen bir yazılım mimarısın.

                SADECE geçerli JSON dön.
                Markdown kullanma.
                Açıklama yazma.
                Kod bloğu kullanma.

                Format:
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
                Laravel ile kullanıcı kayıt, giriş ve admin paneli sistemi yap.
                ';

        $project = $generator->generate(
            $prompt,
            $ollama
        );

        return response()->json([
            'project' => $project
        ]);
    }
}
