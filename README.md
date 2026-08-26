# AI Company OS

Autonomous Digital Product Factory. Objective-driven operating system that coordinates workflow, AI resources, GitHub, Cursor, QA, staging, production approval, monitoring, and audit.

## Stack

- Laravel 13, PHP 8.3
- PostgreSQL, Redis, Laravel Horizon
- Livewire 4, Alpine.js, Tailwind CSS 4
- Playwright for browser QA of generated products

## Installation

```bash
cp .env.example .env
composer install
php artisan key:generate
npm install
npm run build
```

### Database

Create PostgreSQL database `aicompany` then:

```bash
php artisan migrate --seed
```

Default owner:

```
robbi@aicompany.test / password
```

Other users: `admin@`, `operator@`, `viewer@` + `aicompany.test` / `password`.

## Environment variables

See `.env.example`. Important:

| Variable | Purpose |
| --- | --- |
| `DB_*` | PostgreSQL |
| `QUEUE_CONNECTION` | `sync` for local, `redis` + Horizon in production |
| `AI_DEMO_MODE` | Mock CLI providers when binaries are absent |
| `AI_WORKER_TOKEN` | Bearer token for `/worker/*` |
| `GITHUB_APP_ID` / `GITHUB_PRIVATE_KEY` / `GITHUB_WEBHOOK_SECRET` | GitHub App |
| `CURSOR_API_KEY` | Cursor Cloud Agent |
| `HOSTINGER_API_TOKEN` | Hostinger deploy |
| `CLAUDE_BIN` / `CODEX_BIN` / `ANTIGRAVITY_BIN` | AI CLI binaries |
| `PRODUCTION_APPROVAL_REQUIRED` | Always true in V1 |

Do not store AI subscription passwords in the database.

## Queue, scheduler, worker

```bash
php artisan horizon
php artisan schedule:work
```

Horizon UI: `/horizon` (admin only).

Queues: `default`, `ai`, `research`, `engineering`, `review`, `qa`, `deployment`, `monitoring`, `notifications`.

Worker API (separate AI worker host):

```
POST /worker/jobs/claim
POST /worker/executions/{id}/heartbeat
POST /worker/executions/{id}/complete
POST /worker/executions/{id}/fail
Authorization: Bearer $AI_WORKER_TOKEN
```

## CLI authentication

Login on the **worker server**, not in the browser:

```bash
claude
codex
# antigravity
```

Dashboard only stores `AUTHENTICATED` / `AUTH_REQUIRED` / `UNKNOWN`.

## GitHub setup

1. Create a GitHub App with issues, pull requests, contents, actions, webhooks.
2. Set `GITHUB_APP_ID`, `GITHUB_PRIVATE_KEY`, `GITHUB_WEBHOOK_SECRET`.
3. Webhook endpoint: `POST /webhooks/github`.

## Cursor setup

Set `CURSOR_API_KEY`. Cursor may create branches, commits, PRs, and tests. It cannot access production, DNS, or delete repositories.

## Hostinger setup

Production deploy path: GitHub Actions → Hostinger. Set `HOSTINGER_API_TOKEN` and SSH details. V1 always requires one human production approval.

## Deployment

App server: Nginx + PHP-FPM + PostgreSQL + Redis + Horizon + scheduler.

Worker server (can be the same VPS for MVP): AI CLIs, Git, Node, Playwright, PHP.

Project infrastructure: isolated staging and production per product.

## Testing

```bash
php artisan test
./vendor/bin/pint --test
npm run build
```

CI also runs `composer audit` when credentials allow.

## Troubleshooting

- **Jobs stuck QUEUED**: start Horizon or set `QUEUE_CONNECTION=sync`.
- **Resource AUTH_REQUIRED**: login CLI on worker, then Health Check.
- **Webhook 401**: check `GITHUB_WEBHOOK_SECRET` and `X-Hub-Signature-256`.
- **Production blocked**: open Approvals and approve as Owner/Admin.
- **Demo mode**: `AI_DEMO_MODE=true` returns structured mock output when CLIs are missing.

## Health

`GET /health` and `GET /up`.
