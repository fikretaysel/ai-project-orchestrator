# AI Project Orchestrator

AI Project Orchestrator is a Laravel-based backend project that converts a software idea into a structured project plan using a local AI model through Ollama.

The application stores generated projects, modules, workflow tasks, task statuses, dependency rules, task inputs, task outputs, and execution logs.

## Current Features

- Generate a project plan from a text prompt
- Store generated project metadata
- Store the original prompt and AI response
- Create workflow tasks from AI-generated modules
- List projects and tasks
- View project details with task logs
- Update task status manually
- Track task status changes with logs
- Define task dependencies
- Run a task only after its dependency is completed
- Pass a dependency task output into the next task input
- Keep workflow execution logic inside a helper/service class

## Tech Stack

- PHP 8.2+
- Laravel 12
- MySQL
- Ollama
- qwen2.5-coder:1.5b

## Architecture Overview

```text
Project
 ├── ProjectPrompt
 └── WorkflowTask
      ├── dependency
      ├── input
      ├── output
      └── logs
```

### Important Classes

```text
app/Services/OllamaService.php
```

Sends prompts to the local Ollama API and returns the AI response.

```text
app/Services/ProjectGenerationService.php
```

Parses the AI JSON response, creates the project, stores the prompt, and creates workflow tasks.

```text
app/Helpers/WorkflowTaskRunner.php
```

Handles workflow execution logic:

- checks task dependencies
- creates execution logs
- moves task status from pending to in_progress to completed
- prepares task input from dependency output
- stores generated task output

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env`:

```env
DB_DATABASE=ai_orchestrator
DB_USERNAME=root
DB_PASSWORD=
```

Then run migrations:

```bash
php artisan migrate
```

## Ollama Setup

Install and run Ollama locally, then pull the model:

```bash
ollama pull qwen2.5-coder:1.5b
```

Make sure Ollama is running on:

```text
http://localhost:11434
```

## Run the Project

```bash
php artisan serve
```

Default local URL:

```text
http://127.0.0.1:8000
```

## API Endpoints

### Generate a Project

```http
POST /api/projects/generate
```

Example body:

```json
{
  "prompt": "Create a Laravel CRM system with customers, tasks, and admin management."
}
```

### List Projects

```http
GET /api/projects
```

### Show Project Details

```http
GET /api/projects/{project}
```

### Project Stats

```http
GET /api/projects/{project}/stats
```

### List Tasks

```http
GET /api/tasks
```

### Show Task

```http
GET /api/tasks/{workflowTask}
```

### Update Task Status

```http
PATCH /api/tasks/{workflowTask}
```

Example body:

```json
{
  "status": "completed",
  "note": "Task finished manually."
}
```

### Run Task

```http
POST /api/tasks/{workflowTask}/run
```

This endpoint checks dependency rules, creates logs, prepares input, generates output, and completes the task.

## Example Workflow Logic

```text
Task 1: Database Design
  output: { tables: ["users", "orders", "payments"] }

Task 2: API Development
  depends_on_task_id: Task 1
  input: Task 1 output
```

Task 2 cannot run until Task 1 has status `completed`.

## Test with Curl

Run first task:

```bash
curl -X POST http://127.0.0.1:8000/api/tasks/1/run
```

Run dependent task:

```bash
curl -X POST http://127.0.0.1:8000/api/tasks/2/run
```

If Task 2 depends on Task 1 and Task 1 is not completed, the API returns a validation error.

## Git Update Commands

After applying changes locally:

```bash
git status
git add README.md app/Helpers/WorkflowTaskRunner.php app/Models/WorkflowTask.php app/Http/Controllers/WorkflowTaskController.php routes/api.php database/migrations/2026_05_26_221000_add_workflow_fields_to_workflow_tasks_table.php
git commit -m "Add workflow task runner and update README"
git push
```

## Next Steps

- Replace simulated output with real AI-generated task execution
- Add queue jobs for long-running AI tasks
- Add automatic workflow execution
- Add authentication and role-based access
- Add frontend dashboard
- Add tests for task dependency and task execution
