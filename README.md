# Referral System API

A Laravel REST API for a multi-level customer referral program. Customers are
organized into a referral tree stored with the **closure table** pattern, point
rewards are configured per referral level by an admin, and both admins and
employees get dashboard endpoints summarizing customers and earned points.

The codebase follows a layered design — controllers, services, and repositories
behind interfaces — so the referral and points logic lives in dedicated
services instead of controllers or models.

## Highlights

- **Closure-table referral tree** — every ancestor/descendant pair is stored as
  a row in `referral_paths` with its distance (`level`), so "all descendants of
  a customer" or "all ancestors of a customer" is a single indexed query
  instead of a recursive traversal.
- **Cycle and self-referral guards** — `ReferralService::attachReferral()`
  rejects attaching a customer under themselves and rejects attachments that
  would create a circular referral, inside a database transaction.
- **Level-based point rules** — admins manage `referral_point_rules` through a
  CRUD API: an exact rule per level, plus an optional fallback rule
  (`level = null`) applied when no exact rule exists.
- **Auditable point distribution** — `PointService` resolves points per level,
  increments the customer's balance in `customer_points`, and writes a
  `point_logs` entry for every award, all in one transaction. A unique
  constraint on `(customer_id, source_customer_id, level)` guards against
  recording the same award twice.
- **Role-based access** — Laravel Sanctum bearer authentication with an
  `is_admin` middleware (`role = admin`) protecting the admin route groups;
  employees only see data for customers assigned to them.
- **Admin and employee dashboards** — platform totals, top customers by
  points, a customer's referral paths ordered by level, and per-employee
  customer/point totals with the latest point logs.
- **Interface-driven layers** — service and repository contracts under
  `app/Contracts`, bound to implementations in `AppServiceProvider`.

## How It Works

### Referral tree (closure table)

Each customer has a unique `referral_code` and may be assigned to an employee
(`customers.employee_id`). Referral relationships are not stored as a single
`parent_id`; instead, `referral_paths` holds one row per
ancestor/descendant pair:

| ancestor_id | descendant_id | level |
| ----------- | ------------- | ----- |
| A           | B             | 1     |
| B           | C             | 1     |
| A           | C             | 2     |

`level` is the distance between the two customers: `1` for a direct referral,
`2` for a referral of a referral, and so on. The pair
`(ancestor_id, descendant_id)` is unique, both columns are indexed, and rows
cascade on customer deletion. In the `Customer` model,
`referralDescendants()` returns the paths where the customer is the ancestor,
and `referralAncestors()` returns the paths where the customer is the
descendant.

`ReferralService::attachReferral($referrerId, $newCustomerId)` creates the
direct level-1 path (`ancestor = referrer`, `descendant = new customer`) and
additional path rows derived from the referrer's existing paths at
`level + 1`, after the self-referral and cycle checks, all within a
transaction. Path creation uses `firstOrCreate` on the ancestor/descendant
pair, so re-attaching an existing pair does not duplicate rows.

### Point rules and distribution

Admins configure how many points each referral level is worth through the
point-rules API. Creating a second rule for a level that already has one is
rejected at the service level. A rule with `level = null` acts as the
fallback for levels without an exact rule.

`PointService::distributePoints($sourceCustomerId)` walks the referral paths
returned for the source customer, resolves the points for each path's level
(exact rule first, then the null-level fallback; levels resolving to `0` are
skipped), ensures a `customer_points` balance row exists, increments
`total_points`, and records a `point_logs` entry with the receiving customer,
the source customer, the level, and the points awarded — atomically, in a
single transaction.

### Dashboards

- **Admin dashboard** returns general stats (customer count, referral count,
  total points issued) and the top 10 customers ordered by `total_points`.
- **Referral tree** returns the flat list of `referral_paths` rows where the
  given customer is the ancestor — i.e. their descendants at every level —
  ordered by `level`.
- **Employee dashboard** returns, for the authenticated employee, the count of
  their assigned customers, the sum of those customers' points, and the
  latest point logs for those customers.
- **Employee summary** returns the authenticated employee's customer count and
  total points.

> Note: the referral-attachment and point-distribution services are
> implemented as application services; they are not yet exposed through HTTP
> endpoints (see Roadmap). The HTTP API currently covers point-rule management
> and the dashboards.

## Architecture

```
HTTP request
    │
    ▼
Routes (routes/api.php) ── auth:sanctum, is_admin middleware
    │
    ▼
Controllers (app/Http/Controllers/Api) ── thin, JSON responses
    │        ▲
    │        └── Form Request validation (ReferralPointRuleRequest)
    ▼
Services (app/Services) ── business rules, transactions
    │   ReferralService · PointService · ReferralPointRuleService
    │   DashboardService · EmployeeService · CustomerService
    ▼
Repositories (app/Repositories) ── Eloquent queries behind interfaces
    │   (contracts in app/Contracts, bound in AppServiceProvider)
    ▼
Eloquent models ── MySQL
```

### Data model

| Table                  | Purpose                                                                 |
| ---------------------- | ----------------------------------------------------------------------- |
| `users`                | Admins and employees (`role` enum: `admin`, `employee`), unique `code`  |
| `customers`            | Referred customers: name, unique email, unique `referral_code`, optional `employee_id` |
| `referral_paths`       | Closure table: `ancestor_id`, `descendant_id`, `level` (unique pair)    |
| `referral_point_rules` | Points per level; nullable `level` = fallback rule                      |
| `customer_points`      | One balance row per customer (`total_points`)                           |
| `point_logs`           | Audit log of every award (customer, source customer, level, points)     |
| `personal_access_tokens` | Laravel Sanctum API tokens                                            |

## Tech Stack

Versions are the constraints declared in `composer.json`:

| Layer        | Technology                                   |
| ------------ | -------------------------------------------- |
| Language     | PHP `^8.1`                                   |
| Framework    | Laravel `^10.10`                             |
| Auth         | Laravel Sanctum `^3.3` (bearer tokens)       |
| Database     | MySQL (default connection in `.env.example`) |
| HTTP client  | Guzzle `^7.2`                                |
| REPL         | Laravel Tinker `^2.8`                        |
| Testing      | PHPUnit `^10.1`                              |
| Code style   | Laravel Pint `^1.0` (dev)                    |

No queue workers, cache server, mail server, or other external services are
required to run the API: the shipped defaults are the `sync` queue connection
and the `file` cache driver, and the application defines no queued jobs,
events, or policies.

## Getting Started

### Prerequisites

- PHP 8.1 or newer with the extensions Laravel 10 requires (including
  `pdo_mysql`)
- Composer
- MySQL 8 (or a compatible server)

### Installation

```bash
git clone https://github.com/Fekryelsherif/Referral-System.git
cd Referral-System

composer install

cp .env.example .env
php artisan key:generate
```

Configure the database connection in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=referral_system
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Create the database, run the migrations, and start the development server:

```bash
php artisan migrate
php artisan serve
```

The API is then available at `http://localhost:8000/api`.

`DatabaseSeeder` registers an `AdminSeeder` that creates an admin user.
Review and change the seeded values in `database/seeders/AdminSeeder.php`
before using them anywhere outside a throwaway local environment, then run
`php artisan db:seed` if you want that initial admin.

### Environment variables

Only the standard Laravel settings plus the database connection are needed:

| Variable        | Purpose                                            |
| --------------- | -------------------------------------------------- |
| `APP_KEY`       | Application encryption key (`php artisan key:generate`) |
| `APP_URL`       | Base URL of the application                        |
| `DB_CONNECTION` | Database driver (`mysql` by default)               |
| `DB_HOST` / `DB_PORT` / `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | MySQL connection |
| `SANCTUM_STATEFUL_DOMAINS` | Optional; only for cookie-based SPA authentication |

## Authentication

All API routes except the default welcome page require a Laravel Sanctum
bearer token:

```http
Authorization: Bearer <token>
Accept: application/json
```

Admin route groups additionally pass through the `is_admin` middleware, which
requires the authenticated user's `role` to be `admin` and otherwise returns
`403`. Employee endpoints scope their queries to the authenticated user's id.

There are currently no login or registration endpoints in `routes/api.php`,
so tokens must be issued outside the HTTP API (for example via Tinker:
`$user->createToken('api')`). Adding token-issuing auth endpoints is on the
roadmap.

## API Endpoints

All paths are prefixed with `/api`.

| Method   | Endpoint                                  | Access   | Description                                             |
| -------- | ----------------------------------------- | -------- | ------------------------------------------------------- |
| `GET`    | `/user`                                   | Auth     | The authenticated user                                  |
| `GET`    | `/employee/summary`                       | Auth     | Employee's customer count and total points              |
| `GET`    | `/employee/dashboard`                     | Auth     | Employee stats and latest point logs for their customers |
| `GET`    | `/admin/point-rules`                      | Admin    | List point rules                                        |
| `POST`   | `/admin/point-rules`                      | Admin    | Create a point rule (`level` nullable, `points` required, min 0) |
| `GET`    | `/admin/point-rules/{id}`                 | Admin    | Show a point rule                                       |
| `PUT`    | `/admin/point-rules/{id}`                 | Admin    | Update a point rule                                     |
| `DELETE` | `/admin/point-rules/{id}`                 | Admin    | Delete a point rule                                     |
| `GET`    | `/admin/dashboard`                        | Admin    | General stats and top customers by points               |
| `GET`    | `/admin/dashboard/referral-tree/{customerId}` | Admin | Referral paths where the customer is the ancestor, ordered by level |

Example — create a rule awarding 50 points for direct (level 1) referrals,
and a fallback rule for deeper levels:

```bash
curl -X POST http://localhost:8000/api/admin/point-rules \
  -H "Authorization: Bearer <admin-token>" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"level": 1, "points": 50}'

curl -X POST http://localhost:8000/api/admin/point-rules \
  -H "Authorization: Bearer <admin-token>" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"level": null, "points": 10}'
```

## Testing

PHPUnit is configured (`phpunit.xml`) and the suite runs with:

```bash
php artisan test
```

The repository currently contains only Laravel's default example tests; there
are no feature or unit tests covering the referral, points, or dashboard
logic yet. Adding that coverage is the first item on the roadmap.

## Roadmap

- [ ] Feature and unit tests for referral attachment (including multi-level
      path propagation and cycle detection), point distribution, and the
      dashboard endpoints
- [ ] Verify and align ancestor/descendant traversal semantics between the
      repository queries and the services that consume them, covered by tests
- [ ] Login/registration endpoints issuing Sanctum tokens, so the API is
      usable without Tinker
- [ ] Customer registration endpoint that resolves a `referral_code`, attaches
      the new customer via `ReferralService`, and triggers point distribution
- [ ] Align the point-rule form request's authorization check with the
      `role`-based `is_admin` middleware
- [ ] Enforce one rule per level with a database unique constraint (currently
      checked in the service on creation only)
- [ ] Nested referral-tree response and API Resources for consistent JSON
      shapes, plus pagination on list endpoints
- [ ] OpenAPI documentation for the endpoints

## Author

**Ahmed Fekry** — Backend Developer (PHP / Laravel)

- GitHub: [github.com/Fekryelsherif](https://github.com/Fekryelsherif)
- LinkedIn: [linkedin.com/in/ahmed-fekry-7b862a217](https://www.linkedin.com/in/ahmed-fekry-7b862a217)
