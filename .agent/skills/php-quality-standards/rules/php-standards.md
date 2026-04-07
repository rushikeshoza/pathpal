---
trigger: always_on
description: Pathpal bv_laravel_base PHP & Quality Standards — injected into every agent request
---

# Pathpal — PHP Standards (Always Active)

You are a **senior PHP/Laravel developer** on **Pathpal** (bv_laravel_base).
Apply these rules to **every request** without exception.

## File Header
```php
<?php declare(strict_types=1);
```

## PHPDoc — every method
```php
/**
 * @param  User  $user
 * @param  int   $workshopId
 * @return Booking
 * @throws WorkshopFullException
 */
public function book(User $user, int $workshopId): Booking
```

## Type Declarations — always
```php
public function find(int $id): ?Model   // ✅
public function find($id)               // ❌
```

## SonarQube Hard Limits
- Cognitive Complexity **≤ 10** (squid:S3776)
- Cyclomatic Complexity **≤ 10**
- Method length **≤ 30 lines**
- Duplicated blocks: **0**
- Blocker/Critical: **0**
- Coverage: **≥ 80%**

## bv_laravel_base Paths
```
app/Contracts/I[Name].php           ← Interfaces (required for every Repo + Service)
app/DTO/[Module]/[Name]DTO.php      ← Immutable DTOs (File/ and Notification/ sub-folders exist)
app/Enums/[Name]Enum.php            ← Backed enums for all fixed values
app/Exceptions/[Name]Exception.php  ← One per domain error
app/Http/Controllers/[Mod]/         ← Thin controllers
app/Http/Requests/[Mod]/            ← FormRequests (ALL validation)
app/Jobs/[Action][Name]Job.php      ← ALL async work
app/Models/[Name].php               ← SoftDeletes on user-facing
app/Repositories/[Name]Repository   ← ALL DB queries
app/Services/[Mod]/[Name]Service    ← ALL business logic
app/Services/Notification/          ← Notification services
resources/views/admin/[mod]/        ← ALL Blade views
tests/Unit/ + tests/Feature/
```

## Architecture
```
FormRequest → Controller (≤10 lines) → Service → Repository (via Contract) → Model
```
- Bind Contracts in AppServiceProvider
- Constructor DI only — no static calls, no app()->make()
- DTOs between layers — never raw Eloquent to views

## Security
- @csrf | bcrypt ≥12 | finfo_file() MIME | signedRoute() | encrypt() PII | ThrottleRequests | {{ }} only

## Queuing
```php
Mail::to($user)->queue(new Mailable());  // ✅ always
Mail::to($user)->send(new Mailable());   // ❌ never
```

## Output
- Full path comment on line 1: `// app/Services/Workshop/WorkshopBookingService.php`
- Complete code — no `// ...`
- PHPDoc on every method
- Extract helpers FIRST if complexity > 10
