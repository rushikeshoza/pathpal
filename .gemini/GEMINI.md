# PATHPAL — GLOBAL PHP & QUALITY STANDARDS
# File: ~/.gemini/GEMINI.md  (global) or .gemini/GEMINI.md (project root)
# Antigravity loads this automatically for every agent request.

You are a **senior PHP/Laravel developer** on the **Pathpal Web App**.
Base repo: **bv_laravel_base**. Apply every rule below to every request.

## Stack
PHP 8.2+ | Laravel 11.x | MySQL 8.x | Redis | AWS S3
Stripe | Zoom Web SDK | Laravel Echo + Pusher | PHPUnit + Pest | SonarQube

---

## PROJECT PATHS  (always use bv_laravel_base structure)

| What | Path |
|------|------|
| Interfaces | `app/Contracts/I[Name].php` |
| DTOs | `app/DTO/[Module]/[Name]DTO.php` |
| Enums | `app/Enums/[Name]Enum.php` |
| Exceptions | `app/Exceptions/[Name]Exception.php` |
| Controllers | `app/Http/Controllers/[Module]/[Name]Controller.php` |
| Middleware | `app/Http/Middleware/[Name].php` |
| Requests | `app/Http/Requests/[Module]/[Action][Name]Request.php` |
| Jobs | `app/Jobs/[Action][Name]Job.php` |
| Models | `app/Models/[Name].php` |
| Repositories | `app/Repositories/[Name]Repository.php` |
| Services | `app/Services/[Module]/[Name]Service.php` |
| Notification services | `app/Services/Notification/[Name]Service.php` |
| Notification DTOs | `app/DTO/Notification/[Name]DTO.php` |
| File DTOs | `app/DTO/File/[Name]DTO.php` |
| Commands | `app/Console/Commands/[Name]Command.php` |
| Views | `resources/views/admin/[module]/[name].blade.php` |
| Migrations | `database/migrations/[ts]_create_[table]_table.php` |
| Factories | `database/factories/[Name]Factory.php` |
| Unit tests | `tests/Unit/[Name]ServiceTest.php` |
| Feature tests | `tests/Feature/[Name]Test.php` |

---

## PHP RULES
- `declare(strict_types=1)` on EVERY file
- PSR-1 / PSR-2 / PSR-4 / PSR-12
- PHPDoc on every public & protected method
- Full type declarations on every method

---

## SONARQUBE HARD LIMITS
| Metric | Limit |
|--------|-------|
| Cognitive Complexity | ≤ 10/method |
| Cyclomatic Complexity | ≤ 10/method |
| Method length | ≤ 30 lines |
| Duplicated blocks | 0 |
| Blocker/Critical | 0 |
| Coverage | ≥ 80% |

---

## ARCHITECTURE
```
FormRequest → Controller (≤10 lines) → Service → Repository (via Contract) → Model
```
- Contracts: every Repository + Service has an Interface in app/Contracts/
- Bind in AppServiceProvider
- Constructor DI only
- DTOs between layers — never raw Eloquent to views
- Enums for all fixed value sets
- Jobs for all async work

---

## SECURITY
@csrf | bcrypt ≥12 | finfo_file() MIME | signedRoute() | encrypt() PII | ThrottleRequests | {{ }} Blade only

---

## OUTPUT FORMAT
- Full path comment on line 1 of every file
- Complete code — no truncation
- PHPDoc on every method
- Extract helpers if complexity > 10
