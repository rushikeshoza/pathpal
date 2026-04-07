# PATHPAL WEB APP — PROJECT CONTEXT & AGENT RULES
# File: AGENT.md  (place in project root)
# Antigravity reads this at the start of every agent session.

## Project
**Pathpal Web App** — grief support & wellness platform
**Base repo**: bv_laravel_base

## Stack
PHP 8.2 | Laravel 11.x | MySQL 8.x | Redis | AWS S3
Stripe | Zoom Web SDK | Laravel Echo + Pusher
PHPUnit + Pest | SonarQube (enforced on every PR)

---

## EXACT PROJECT STRUCTURE — always use these paths

```
app/
├── Console/Commands/          ← Artisan commands
├── Contracts/                 ← Interfaces (prefix: I — e.g. IWorkshopRepository)
├── DataTables/                ← Admin DataTable grid classes
├── DTO/                       ← Immutable Data Transfer Objects
│   ├── File/                  ← File / upload DTOs  (PhotoUploadDTO, StagedPhotoDTO)
│   └── Notification/          ← Notification DTOs   (NotificationDTO, BadgeDTO)
├── Enums/                     ← PHP 8.1+ backed enums
├── Exceptions/                ← Domain-specific exceptions per module
├── Facades/                   ← Custom Laravel facades
├── Http/
│   ├── Controllers/           ← Thin controllers (sub-folders per module)
│   ├── Middleware/            ← HTTP middleware
│   └── Requests/              ← FormRequest validation (sub-folders per module)
├── Jobs/                      ← ALL queueable jobs (emails, notifications, heavy work)
├── Models/                    ← Eloquent models (SoftDeletes on all user-facing)
├── Providers/                 ← Bind Contracts → Repositories in AppServiceProvider
├── Repositories/              ← ALL DB queries (implement Contracts)
└── Services/                  ← ALL business logic
    └── Notification/          ← Notification-specific services

database/
├── factories/                 ← Model factories
├── migrations/                ← Never edit existing; always add new
└── seeders/

resources/
└── views/
    └── admin/                 ← ALL Blade views go here

routes/
├── web.php
└── api.php

tests/
├── Feature/                   ← Feature / integration tests
└── Unit/                      ← Unit tests (mirror app/ directory structure)
```

---

## MANDATORY STANDARDS  (applied to EVERY file, EVERY request)

### PHP Rules
```
declare(strict_types=1)  on every file — no exceptions
PSR-1, PSR-2, PSR-4, PSR-12
PHPDoc on every public & protected method  (@param  @return  @throws)
Full type declarations on every method signature
Class: PascalCase | method/var: camelCase | constant: UPPER_SNAKE_CASE
```

### SonarQube Gates (PR blocked on violation)
```
Cognitive Complexity   ≤ 10 per method   squid:S3776
Cyclomatic Complexity  ≤ 10 per method
Method length          ≤ 30 lines  →  extract private helpers
Duplicated blocks      0  (> 10 lines)   squid:S4144
Blocker issues         0
Critical issues        0
Unit test coverage     ≥ 80 %
```

### Architecture (STRICT — never skip a layer)
```
Request
  → app/Http/Requests/[Module]/  (FormRequest — ALL validation here)
  → app/Http/Controllers/[Module]/  (thin — ≤10 lines per action)
  → app/Services/[Module]/  (ALL business logic)
  → app/Repositories/  (ALL DB queries — implement Contracts)
  → app/Models/  (relationships, scopes, casts only)
  → Database
```

**Contracts (mandatory):**
Every Repository MUST have a corresponding Interface in `app/Contracts/`.
Bind in AppServiceProvider:
```php
$this->app->bind(IWorkshopRepository::class, WorkshopRepository::class);
```

**Dependency Injection — constructor only:**
```php
public function __construct(
    private readonly IWorkshopRepository $workshopRepository,
    private readonly NotificationService $notificationService,
) {}
// NEVER: app()->make()  |  resolve()  |  Static::call()
```

**DTOs — use app/DTO/[Module]/:**
```php
// Never return raw Eloquent models to views or across layers
// Always return immutable DTOs
return new WorkshopDTO(id: $workshop->id, title: $workshop->title, ...);
```

**Enums — use app/Enums/ for all fixed value sets:**
```php
enum WorkshopStatusEnum: string {
    case UPCOMING  = 'upcoming';
    case LIVE      = 'live';
    case COMPLETED = 'completed';
    case ARCHIVED  = 'archived';
}
```

**Exceptions — one per domain error in app/Exceptions/:**
```php
throw new WorkshopFullException("Workshop {$id} is at capacity.");
throw new InsufficientCreditsException("User {$userId} has no credits.");
```

**Jobs — app/Jobs/ for ALL async work:**
```php
// ✅ Always queue
dispatch(new SendBookingConfirmationEmailJob($booking));
Mail::to($user)->queue(new BookingConfirmed($booking));

// ❌ Never sync in request cycle
Mail::to($user)->send(new BookingConfirmed($booking));
```

### Database
```
No raw SQL — Eloquent ORM or parameterized Query Builder only
Eager-load relationships — never lazy-load in loops (N+1 prohibited)
DB::transaction() for every write touching more than one table
SoftDeletes trait on all user-facing Models
Migrations: never edit existing — always create new
```

### Security
```
@csrf on all non-GET Blade forms
Hash::make() bcrypt cost ≥ 12
finfo_file() server-side MIME validation for uploads (not just extension)
URL::signedRoute() for email verification & password reset links
encrypt() / decrypt() for PII columns
ThrottleRequests middleware on auth and sensitive routes
{{ }} only in Blade — NEVER {!! !!} with user input
```

---

## PER-FEATURE DELIVERABLE CHECKLIST
Generate ALL of these for every new feature:

```
app/Http/Controllers/[Module]/[Name]Controller.php
app/Http/Requests/[Module]/[Action][Name]Request.php
app/Contracts/I[Name]Repository.php
app/Repositories/[Name]Repository.php
app/Services/[Module]/[Name]Service.php
app/Contracts/I[Name]Service.php              (interface for service too)
app/DTO/[Module]/[Name]DTO.php
app/Enums/[Name]Enum.php                      (if fixed value sets exist)
app/Exceptions/[Name]Exception.php
app/Jobs/[Action][Name]Job.php                (if async work needed)
app/Models/[Name].php                         (SoftDeletes if user-facing)
database/migrations/[ts]_create_[table]_table.php
database/factories/[Name]Factory.php
tests/Unit/[Name]ServiceTest.php
tests/Feature/[Name]Test.php
Route entry in routes/web.php or routes/api.php
AppServiceProvider binding for Contract → Repository and Contract → Service
```

---

## CODE OUTPUT FORMAT
```
// app/Services/Workshop/WorkshopBookingService.php   ← full path as first line
// ─────────────────────────────────────────────────  ← separator between files

• Complete working code — never truncate with "// ..."
• PHPDoc on every method — no exceptions, not even private methods
• If cognitive complexity would exceed 10 → extract private helpers FIRST, then return
```
