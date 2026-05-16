# Agents.md

Laravel 12 + PHP 8.2 app (Tailwind CSS 4, Vite 7, Pest 3).

## Quick start

```bash
composer setup          # full bootstrap: install -> .env -> key -> migrate -> npm -> build
composer dev            # parallel: php artisan serve + queue:listen + vite
composer test           # runs `artisan config:clear && artisan test` (Pest)
```

## Testing (Pest, not PHPUnit)

- Test framework is **Pest 3** (`vendor/bin/pest`). Do not use `vendor/bin/phpunit`.
- Tests live in `tests/Unit/` and `tests/Feature/`.
- `composer test` runs both suites via `artisan test`.
- Test DB: SQLite `:memory:` (see `phpunit.xml`). Feature tests extend `Tests\TestCase` (Laravel base).
- `RefreshDatabase` is commented out in `tests/Pest.php` — opt in per test file if needed.
- Code style: `./vendor/bin/pint` (Laravel Pint).

## Architecture

- Standard Laravel structure: `app/Http/Controllers/`, `app/Models/`, `app/Providers/`.
- Routes: `routes/web.php` (web) and `routes/console.php` (artisan commands).
- DB config: MySQL for local (`praktik_5` DB), session/queue/cache all default to `database` driver.
- Frontend: Vite entry points at `resources/css/app.css`, `resources/js/app.js`.
- Tailwind 4 via `@tailwindcss/vite` plugin (no `tailwind.config.js` — uses CSS `@import 'tailwindcss'` + `@source` directives).

## Tooling

- **Laravel Boost**: enabled (`boost.json`). Provides `artisan boost:mcp` MCP server for IDE agents (`.amp/settings.json`).
- **Laravel Pail**: `php artisan pail` for tailing logs.
- **Laravel Pint**: `./vendor/bin/pint` for PHP CS fixes (PSR-12 + Laravel conventions).

## Notable quirks

- `database/session`driver and `database` driver for queue — migration files `create_cache_table` and `create_jobs_table` exist.
- `.env.example` expects MySQL (`praktik_5` DB) but tests override to SQLite in-memory.
- The `@source` directives in `resources/css/app.css` are required for Tailwind 4 class scanning — do not remove them.
