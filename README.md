# AI Project Orchestrator

AI-powered workflow orchestration backend built with Laravel and local LLMs.

This project uses local AI models through Ollama to analyze software ideas, generate project plans, create workflow tasks, and manage task lifecycles.

---

# Features

- Local AI integration with Ollama
- AI-powered project generation
- Dynamic workflow task generation
- Task lifecycle management
- Workflow task logs
- Project statistics
- REST API architecture
- Service-based backend architecture
- JSON AI response parsing
- Modular workflow structure

---

# Tech Stack

- PHP 8.2
- Laravel 12
- MySQL
- Ollama
- Qwen2.5-Coder
- REST API

---

# System Flow

```text
User Prompt
↓
Laravel API
↓
ProjectGenerationService
↓
OllamaService
↓
Local AI Model
↓
JSON Project Plan
↓
Database Storage
↓
Workflow Management
```

---

# Installation

## Clone Repository

```bash
git clone https://github.com/YOUR_USERNAME/ai-project-orchestrator.git
```

## Enter Project Directory

```bash
cd ai-project-orchestrator
```

## Install Dependencies

```bash
composer install
```

## Environment Setup

```bash
cp .env.example .env
```

## Generate Application Key

```bash
php artisan key:generate
```

---

# Database Configuration

Update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_orchestrator
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations:

```bash
php artisan migrate
```

---

# Ollama Setup

## Install Ollama

https://ollama.com

## Pull AI Model

```bash
ollama pull qwen2.5-coder:1.5b
```

## Test Model

```bash
ollama run qwen2.5-coder:1.5b
```

---

# Run Laravel Server

```bash
php artisan serve
```

Base URL:

```text
http://127.0.0.1:8000
```

---

# API Endpoints

## Generate AI Project

```http
POST /api/projects/generate
```

### Request Example

```json
{
  "prompt": "Build a Laravel CRM system with customer and task management."
}
```

---

## List Projects

```http
GET /api/projects
```

---

## Show Project

```http
GET /api/projects/{id}
```

---

## Project Statistics

```http
GET /api/projects/{id}/stats
```

---

## List Tasks

```http
GET /api/tasks
```

---

## Show Task

```http
GET /api/tasks/{id}
```

---

## Update Task Status

```http
PATCH /api/tasks/{id}
```

### Request Example

```json
{
  "status": "completed",
  "note": "Task completed successfully."
}
```

---

# Workflow Status Types

```text
pending
in_progress
review
completed
failed
```

---

# Architecture

```text
Controllers
↓
Services
↓
AI Layer
↓
Database
```

## Core Services

- OllamaService
- ProjectGenerationService

---

# Current Capabilities

- AI-generated project planning
- AI-generated workflow tasks
- Task status tracking
- Workflow logging
- Project statistics
- REST API backend
- Local AI execution
- JSON-based orchestration

---

# Planned Features

- GitHub integration
- Queue system
- AI dependency graph
- Automatic code generation
- Multi-agent orchestration
- Docker support
- Frontend dashboard
- WebSocket realtime updates
- AI code review system

---

# Author

Fikret Aysel

Backend Developer focused on Laravel, AI workflows, and system architecture.

GitHub:
https://github.com/fikretaysel