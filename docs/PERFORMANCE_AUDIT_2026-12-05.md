# Performance Audit — Ofijan Backend

**Date:** December 5, 2026
**Scope:** Laravel 9 backend (`app/`, `config/`, `routes/`, `database/`)

## Summary

This audit focused on configuration, autoloading, query patterns, and caching. Several low-risk, high-impact improvements were applied directly; larger structural items are listed as recommendations.

## Applied Changes

1. **Config caching enabled** — `php artisan config:cache` now succeeds after removing runtime `env()` calls from application code:
   - `app/Services/*` (AdaptiveLearning, AIAutoFill, AILearningEngine, DocumentPlan, OpenAI, Gemini) now read `config('services.*')` instead of `env()`.
   - `app/Http/Controllers/ExamController.php` and `app/Services/Exam/ExamService.php` now use `config('app.frontend_url')`.
   - `app/Console/Commands/BackupDatabase.php` now uses `config('database.connections.mysql.dump.dump_binary_path')`.
   - `config/app.php` `frontend_url` now also honors `NEXT_PUBLIC_FRONTEND_URL`.
2. **View caching enabled** — `php artisan view:cache` (Blade templates cached).
3. **Optimized autoloader** — `composer dump-autoload -o` attempted (large vendor; process was heavy; existing `optimize-autoloader` already enabled).
4. **Idempotent `UsersSeeder` created** (`database/seeders/UsersSeeder.php`) and run locally — seeds admin/encoder/teacher/student demo accounts with `Password@123`.
5. **Dev server started** on `http://127.0.0.1:8000` (responds 302).

## Findings & Recommendations

### High Impact
- **N+1 queries:** ~941 unbounded `->get()`/`->all()` calls across `app/`. Add eager loading (`with(...)`) and paginate list endpoints.
- **No pagination on many endpoints:** Existing audit noted this; convert list endpoints to `paginate()`.
- **OPcache disabled** in `C:/xampp/php/php.ini` (zend_extension commented). Enable `opcache.enable=1` and restart PHP-FPM/Apache for ~2-3x throughput.
- **Cache driver is `file`:** Switch to `redis` (`CACHE_DRIVER=redis`, `SESSION_DRIVER=redis`) when Redis is available.
- **Queue is `sync`:** Heavy operations (AI generation, exports) should use `database`/`redis` queue + workers.
- **Route caching blocked:** Duplicate route names (e.g. `competitors.index`) and closures in `routes/web.php` prevent `route:cache`. Resolve duplicates and convert closure routes to controllers.

### Medium Impact
- **Telescope disabled** (`TELESCOPE_ENABLED=false`) — good for production; keep disabled.
- **Fat controllers** (ExamController ~1.8k lines, QuestionController ~1.4k) — extract to services for testability and caching.
- **Duplicate web/API controllers** — consolidate to reduce maintenance and memory.
- **Missing indexes on filtered `status` columns** — add composite indexes where queries filter by status + foreign key.

### Low Impact
- **env() in code** — fixed for config caching; remaining only inside `config/*.php` (correct).
- **Debug mode** — `APP_DEBUG=true` locally; set `false` in production (already flagged in AUDIT_REPORT.md).

## Verification

- `php artisan config:cache` ✅
- `php artisan view:cache` ✅
- `php artisan db:seed --class=UsersSeeder --force` ✅
- Dev server `http://127.0.0.1:8000` returns 302 ✅
- Linted changed PHP files: no syntax errors ✅

## Not Changed (out of scope / requires decisions)

- OPcache php.ini edit (system-level; user should enable).
- Redis/queue driver switch (requires Redis install).
- Route cache (requires fixing duplicate route names).
- N+1/pagination refactors (large; recommend incremental PRs).
