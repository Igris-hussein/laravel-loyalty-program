# BabiBeauty — Customer Loyalty & Rewards API
## Full Requirements Document

| Field | Value |
|---|---|
| Project | Customer Loyalty & Rewards API |
| Technology | Laravel (PHP) + MySQL |
| Admin Dashboard | Blade (Laravel MVC) |
| Document Version | 1.0 |

---

## Table of Contents

1. [Executive Summary](#1-executive-summary)
2. [Project Scope](#2-project-scope)
3. [Functional Requirements](#3-functional-requirements)
4. [Non-Functional Requirements](#4-non-functional-requirements)
5. [Database Design](#5-database-design)
6. [API Endpoint Specification](#6-api-endpoint-specification)
7. [Input Validation Rules](#7-input-validation-rules)
8. [Eloquent Models & Relationships](#8-eloquent-models--relationships)
9. [Repository & Project Setup](#9-repository--project-setup)
10. [Database Migration Order](#10-database-migration-order)
11. [Postman Collection Plan](#11-postman-collection-plan)
12. [Admin Back-Office Dashboard (Blade)](#12-admin-back-office-dashboard-blade)
13. [Deliverable Checklist](#13-deliverable-checklist)
14. [Suggested Development Timeline](#14-suggested-development-timeline)
15. [Glossary](#15-glossary)

---

## 1. Executive Summary

BabiBeauty is launching a Customer Loyalty & Rewards API to power a gamified loyalty programme. The system allows customers to earn points on purchases, progress through tiers, and redeem rewards. This document defines all requirements needed to design, build, and document the API.

### Project Objective

Deliver a secure, well-documented RESTful API built with Laravel that enables:

- User registration and token-based authentication
- A tiered points system (Bronze → Silver → Gold → Platinum)
- Reward creation and user redemption tracking
- Full Postman documentation with all endpoints
- A Blade admin back-office dashboard to manage tiers, multipliers, and rewards

---

## 2. Project Scope

### 2.1 In Scope

- **Authentication:** User registration, login, logout with Laravel Sanctum tokens
- **Points Engine:** Award points per transaction with configurable tier multipliers
- **Tier System:** Automatic tier promotion/demotion based on lifetime points
- **Rewards Catalogue:** CRUD APIs for reward management
- **Redemption:** Users unlock/redeem rewards; tracked in `reward_user` pivot table
- **Validation:** All inputs validated server-side with structured error responses
- **API Docs:** Postman collection covering all endpoints
- **Admin Dashboard:** Blade back-office for managing tiers, rewards, and redemptions

### 2.2 Out of Scope

- Payment processing or real transaction capture
- Mobile or frontend application (API only, plus admin Blade dashboard)
- Email or SMS notification services
- Third-party loyalty integrations (e.g. Smile.io)

---

## 3. Functional Requirements

### 3.1 User Management

| ID | Requirement | Notes |
|---|---|---|
| FR-U01 | Users can register with name, email, and password | Email must be unique |
| FR-U02 | Registration response includes a Sanctum access token | Client sends token as Bearer on every request; token stored in DB enabling revocation |
| FR-U03 | Users can log in and receive a fresh token | Optionally invalidate previous tokens |
| FR-U04 | Users can log out (revoke current token) | `DELETE /logout` |
| FR-U05 | Users can retrieve their own profile | `GET /me` — authenticated only |
| FR-U06 | Users can update name or password | `PATCH /me` |

### 3.2 Tier System

| ID | Requirement | Notes |
|---|---|---|
| FR-T01 | System has at least 4 tiers: Bronze, Silver, Gold, Platinum | Seeded in DB |
| FR-T02 | Each tier has a name, `required_points` threshold, and `multiplier` | e.g. Gold = 1.5× points |
| FR-T03 | User tier auto-updates when lifetime points cross a threshold | Triggered on every transaction save |
| FR-T04 | Tiers are manageable via admin dashboard | CRUD in Blade admin |

### 3.3 Transactions (Points Earned)

| ID | Requirement | Notes |
|---|---|---|
| FR-X01 | Authenticated users can record a transaction (purchase amount) | `POST /transactions` |
| FR-X02 | Points awarded = `floor(amount × tier.multiplier)` | Calculated server-side |
| FR-X03 | Transaction stores: `user_id`, `amount`, `points_earned`, `description`, `created_at` | |
| FR-X04 | Users can list their own transactions (paginated) | `GET /transactions` |
| FR-X05 | Admin can view all transactions | Blade admin dashboard |

### 3.4 Rewards

| ID | Requirement | Notes |
|---|---|---|
| FR-R01 | Rewards have: `name`, `description`, `points_required`, `stock`, `is_active` | |
| FR-R02 | Public listing of active rewards | `GET /rewards` — no auth required |
| FR-R03 | Admin can create, update, and activate/deactivate rewards | `POST` / `PATCH /rewards` |
| FR-R04 | Admin can view reward redemption counts | Via pivot table aggregate |

### 3.5 Reward Redemption

| ID | Requirement | Notes |
|---|---|---|
| FR-RD01 | Authenticated users can redeem a reward | `POST /rewards/{id}/redeem` |
| FR-RD02 | System checks: sufficient points AND reward is active AND stock > 0 | Return 422 if any check fails |
| FR-RD03 | On redemption: deduct points, decrement stock, record in `reward_user` | Wrapped in `DB::transaction()` |
| FR-RD04 | `reward_user` pivot stores: `user_id`, `reward_id`, `redeemed_at`, `status` | status: `pending` / `fulfilled` / `cancelled` |
| FR-RD05 | Users can list their redeemed rewards | `GET /my-rewards` |

---

## 4. Non-Functional Requirements

| Category | Requirement |
|---|---|
| Security | All protected routes use Laravel Sanctum bearer tokens |
| Security | Passwords hashed with bcrypt (Laravel default) |
| Security | No sensitive data (plaintext passwords) in any API response |
| Validation | All request inputs validated using Laravel Form Requests |
| Validation | Validation errors return HTTP 422 with structured field-level messages |
| Performance | All foreign key columns indexed in migrations |
| Performance | List endpoints paginated (default 15 per page) |
| Reliability | Redemptions wrapped in `DB::transaction()` to prevent race conditions |
| Code Quality | Eloquent models used throughout — no raw SQL queries |
| Code Quality | API Resource classes (`JsonResource`) used to format all API responses |
| Documentation | Postman collection exported and committed to `/docs/postman_collection.json` |

---

## 5. Database Design

### 5.1 Entities & Attributes

#### `tiers`

| Column | Type / Constraint |
|---|---|
| `id` | `BIGINT UNSIGNED` — Primary Key, Auto Increment |
| `name` | `VARCHAR(50)` — NOT NULL (Bronze / Silver / Gold / Platinum) |
| `required_points` | `INT UNSIGNED` — NOT NULL |
| `multiplier` | `DECIMAL(4,2)` — NOT NULL, DEFAULT `1.00` |
| `color_hex` | `VARCHAR(7)` — NULLABLE (UI hint for admin panel) |
| `created_at` / `updated_at` | `TIMESTAMP` |

#### `users`

| Column | Type / Constraint |
|---|---|
| `id` | `BIGINT UNSIGNED` — Primary Key, Auto Increment |
| `name` | `VARCHAR(255)` — NOT NULL |
| `email` | `VARCHAR(255)` — NOT NULL, UNIQUE |
| `password` | `VARCHAR(255)` — NOT NULL (hashed) |
| `points_balance` | `INT UNSIGNED` — DEFAULT `0` (spendable) |
| `lifetime_points` | `INT UNSIGNED` — DEFAULT `0` (used for tier calculation only) |
| `tier_id` | `BIGINT UNSIGNED` — FK → `tiers.id`, DEFAULT `1` (Bronze) |
| `is_admin` | `BOOLEAN` — DEFAULT `false` |
| `email_verified_at` | `TIMESTAMP` — NULLABLE |
| `remember_token` | `VARCHAR(100)` — NULLABLE |
| `created_at` / `updated_at` | `TIMESTAMP` |

#### `transactions`

| Column | Type / Constraint |
|---|---|
| `id` | `BIGINT UNSIGNED` — Primary Key, Auto Increment |
| `user_id` | `BIGINT UNSIGNED` — FK → `users.id`, ON DELETE CASCADE |
| `amount` | `DECIMAL(10,2)` — NOT NULL |
| `points_earned` | `INT UNSIGNED` — NOT NULL |
| `description` | `VARCHAR(255)` — NULLABLE |
| `created_at` / `updated_at` | `TIMESTAMP` |

#### `rewards`

| Column | Type / Constraint |
|---|---|
| `id` | `BIGINT UNSIGNED` — Primary Key, Auto Increment |
| `name` | `VARCHAR(255)` — NOT NULL |
| `description` | `TEXT` — NULLABLE |
| `points_required` | `INT UNSIGNED` — NOT NULL |
| `stock` | `INT UNSIGNED` — NOT NULL, DEFAULT `0` |
| `is_active` | `BOOLEAN` — DEFAULT `true` |
| `image_url` | `VARCHAR(500)` — NULLABLE |
| `created_at` / `updated_at` | `TIMESTAMP` |

#### `reward_user` (Pivot / Associative Entity)

| Column | Type / Constraint |
|---|---|
| `id` | `BIGINT UNSIGNED` — Primary Key, Auto Increment |
| `user_id` | `BIGINT UNSIGNED` — FK → `users.id`, ON DELETE CASCADE |
| `reward_id` | `BIGINT UNSIGNED` — FK → `rewards.id`, ON DELETE CASCADE |
| `status` | `ENUM('pending','fulfilled','cancelled')` — DEFAULT `'pending'` |
| `redeemed_at` | `TIMESTAMP` — NOT NULL |
| `fulfilled_at` | `TIMESTAMP` — NULLABLE |

### 5.2 Entity Relationships

- **users ↔ tiers:** Many-to-One — many users belong to one tier; a tier has many users
- **users ↔ transactions:** One-to-Many — a user has many transactions; each transaction belongs to one user
- **users ↔ rewards:** Many-to-Many through `reward_user` — a user can redeem many rewards; a reward can be redeemed by many users
- 
<img width="1780" height="2830" alt="ERD-diagram png" src="https://github.com/user-attachments/assets/84b18015-8cf6-4ace-a386-14bc8ac6c697" />

> **ERD note:** The `reward_user` pivot carries additional payload columns (`status`, `redeemed_at`, `fulfilled_at`) making it an associative entity, not a simple junction table.

---

## 6. API Endpoint Specification

```
Base URL:    /api/v1
Auth header: Authorization: Bearer {token}
```

### 6.1 Authentication Endpoints

| Method + Route | Auth Required | Description |
|---|---|---|
| `POST /register` | No | Register new user; returns token + user object |
| `POST /login` | No | Login; returns token + user object |
| `POST /logout` | Yes | Revoke current token |
| `GET /me` | Yes | Get authenticated user profile |
| `PATCH /me` | Yes | Update own profile (name / password) |

### 6.2 Transaction Endpoints

| Method + Route | Auth Required | Description |
|---|---|---|
| `POST /transactions` | Yes | Record a purchase, award points, auto-update tier |
| `GET /transactions` | Yes | List own transactions (paginated) |
| `GET /transactions/{id}` | Yes | Show a single transaction |

### 6.3 Reward Endpoints

| Method + Route | Auth Required | Description |
|---|---|---|
| `GET /rewards` | No | List all active rewards |
| `GET /rewards/{id}` | No | Show a single reward |
| `POST /rewards` | Admin | Create a new reward |
| `PATCH /rewards/{id}` | Admin | Update a reward |
| `DELETE /rewards/{id}` | Admin | Deactivate / soft-delete a reward |
| `POST /rewards/{id}/redeem` | Yes | Redeem a reward (atomic transaction) |
| `GET /my-rewards` | Yes | List rewards redeemed by the authenticated user |

### 6.4 Tier Endpoints

| Method + Route | Auth Required | Description |
|---|---|---|
| `GET /tiers` | No | List all tiers with thresholds and multipliers |
| `GET /tiers/{id}` | No | Show a single tier |
| `POST /tiers` | Admin | Create a tier |
| `PATCH /tiers/{id}` | Admin | Update a tier |
| `DELETE /tiers/{id}` | Admin | Delete a tier |

### 6.5 Request & Response Format

All requests must send `Content-Type: application/json`.
All responses follow this standard envelope:

**Success (200 / 201)**
```json
{
  "success": true,
  "data": { },
  "message": "Operation successful"
}
```

**Validation Error (422)**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

**Unauthenticated (401)**
```json
{
  "success": false,
  "message": "Unauthenticated."
}
```

**Forbidden (403)**
```json
{
  "success": false,
  "message": "You do not have permission to perform this action."
}
```

**Not Found (404)**
```json
{
  "success": false,
  "message": "Resource not found."
}
```

---

## 7. Input Validation Rules

All validation is implemented using Laravel **Form Request** classes.

### 7.1 Registration (`POST /register`)

| Field | Rules |
|---|---|
| `name` | `required \| string \| max:255` |
| `email` | `required \| email \| unique:users \| max:255` |
| `password` | `required \| string \| min:8 \| confirmed` (requires `password_confirmation` field) |

### 7.2 Login (`POST /login`)

| Field | Rules |
|---|---|
| `email` | `required \| email` |
| `password` | `required \| string` |

### 7.3 Create Transaction (`POST /transactions`)

| Field | Rules |
|---|---|
| `amount` | `required \| numeric \| min:0.01 \| max:999999.99` |
| `description` | `nullable \| string \| max:255` |

### 7.4 Create / Update Reward (`POST` or `PATCH /rewards`)

| Field | Rules |
|---|---|
| `name` | `required \| string \| max:255` |
| `description` | `nullable \| string` |
| `points_required` | `required \| integer \| min:1` |
| `stock` | `required \| integer \| min:0` |
| `is_active` | `boolean` |
| `image_url` | `nullable \| url \| max:500` |

### 7.5 Create / Update Tier (`POST` or `PATCH /tiers`)

| Field | Rules |
|---|---|
| `name` | `required \| string \| max:50` |
| `required_points` | `required \| integer \| min:0` |
| `multiplier` | `required \| numeric \| min:1.00` |
| `color_hex` | `nullable \| string \| regex:/^#[0-9A-Fa-f]{6}$/` |

### 7.6 Redeem Reward — Server-Side Checks (`POST /rewards/{id}/redeem`)

These checks happen in the controller / service layer after validation:

1. Reward exists and `is_active = true` → else 404 / 422
2. `reward.stock > 0` → else 422 "This reward is out of stock"
3. `user.points_balance >= reward.points_required` → else 422 "Insufficient points"
4. (Optional business rule) User has not already redeemed this specific reward → else 422

---

## 8. Eloquent Models & Relationships

### Model Definitions

#### `User` model

```php
// Relationships
public function tier(): BelongsTo         // belongsTo(Tier::class)
public function transactions(): HasMany    // hasMany(Transaction::class)
public function rewards(): BelongsToMany  // belongsToMany(Reward::class)
                                          //   ->withPivot('status','redeemed_at','fulfilled_at')
                                          //   ->withTimestamps()

// Helper method
public function upgradeTier(): void
// Query tiers ordered by required_points DESC
// Set tier_id to the first tier where lifetime_points >= required_points
```

#### `Tier` model

```php
public function users(): HasMany  // hasMany(User::class)
```

#### `Transaction` model

```php
public function user(): BelongsTo  // belongsTo(User::class)
```

#### `Reward` model

```php
public function users(): BelongsToMany  // belongsToMany(User::class)
                                        //   ->withPivot('status','redeemed_at','fulfilled_at')
                                        //   ->withTimestamps()
```

### Model Events / Observers

Implement a `TransactionObserver` and register it in `AppServiceProvider`:

```php
// TransactionObserver::creating()
// Calculate points before saving
$transaction->points_earned = (int) floor(
    $transaction->amount * $transaction->user->tier->multiplier
);

// TransactionObserver::created()
// After saving, update user points and tier
$user = $transaction->user;
$user->increment('points_balance', $transaction->points_earned);
$user->increment('lifetime_points', $transaction->points_earned);
$user->upgradeTier();
```

### Redemption Logic (in controller or dedicated service)

```php
// RewardRedemptionService::redeem(User $user, Reward $reward)
DB::transaction(function () use ($user, $reward) {
    // 1. Re-check stock and balance inside the transaction (prevent race conditions)
    $reward->decrement('stock');
    $user->decrement('points_balance', $reward->points_required);
    $user->rewards()->attach($reward->id, [
        'status'      => 'pending',
        'redeemed_at' => now(),
    ]);
});
```

---

## 9. Repository & Project Setup

### 9.1 GitHub Repository Checklist

1. Create a public GitHub repository named `babibeauty-loyalty-api`
2. Add a `README.md` covering: project description, setup instructions, environment variables, how to run migrations and seeders
3. Add a `.gitignore` (Laravel's default — confirm `.env` is excluded)
4. Branch strategy: `main` (production-ready) and `develop` (active work)
5. Commit frequently with meaningful messages following Conventional Commits, e.g. `feat: add reward redemption endpoint`, `fix: tier upgrade not triggering on first transaction`

### 9.2 Laravel Project Initialisation Steps

```bash
# 1. Create project
composer create-project laravel/laravel babibeauty-loyalty-api
cd babibeauty-loyalty-api

# 2. Install Sanctum
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# 3. Configure .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=babibeauty_loyalty
DB_USERNAME=root
DB_PASSWORD=your_password

# 4. Add Sanctum middleware to the api group in app/Http/Kernel.php
#    'api' => [ \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class, ... ]

# 5. Push initial commit
git init && git add . && git commit -m "chore: initialise Laravel project"
git remote add origin https://github.com/your-username/babibeauty-loyalty-api.git
git push -u origin main
```

### 9.3 Recommended Directory Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── AuthController.php
│   │   │   ├── TransactionController.php
│   │   │   ├── RewardController.php
│   │   │   └── TierController.php
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── UserController.php
│   │       ├── TierController.php
│   │       ├── RewardController.php
│   │       ├── TransactionController.php
│   │       └── RedemptionController.php
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   └── Requests/
│       ├── RegisterRequest.php
│       ├── LoginRequest.php
│       ├── StoreTransactionRequest.php
│       ├── StoreRewardRequest.php
│       ├── UpdateRewardRequest.php
│       ├── StoreTierRequest.php
│       └── UpdateTierRequest.php
├── Models/
│   ├── User.php
│   ├── Tier.php
│   ├── Transaction.php
│   └── Reward.php
├── Observers/
│   └── TransactionObserver.php
├── Services/
│   └── RewardRedemptionService.php
└── Http/Resources/
    ├── UserResource.php
    ├── TierResource.php
    ├── TransactionResource.php
    ├── RewardResource.php
    └── RedemptionResource.php
resources/
└── views/
    └── admin/
        ├── layouts/
        │   └── app.blade.php
        ├── dashboard.blade.php
        ├── users/
        │   ├── index.blade.php
        │   └── show.blade.php
        ├── tiers/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   └── edit.blade.php
        ├── rewards/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   └── edit.blade.php
        ├── transactions/
        │   └── index.blade.php
        └── redemptions/
            └── index.blade.php
routes/
├── api.php
└── web.php
docs/
├── postman_collection.json
└── erd.png
```

---

## 10. Database Migration Order

Migrations **must be created and run in this exact order** to satisfy foreign key constraints:

| Order | Migration File Name | Creates Table |
|---|---|---|
| 1 | `create_tiers_table` | `tiers` |
| 2 | `create_users_table` | `users` (adds `tier_id` FK + `is_admin` column) |
| 3 | `create_personal_access_tokens_table` | `personal_access_tokens` (Sanctum — auto-published) |
| 4 | `create_transactions_table` | `transactions` (adds `user_id` FK) |
| 5 | `create_rewards_table` | `rewards` |
| 6 | `create_reward_user_table` | `reward_user` pivot (adds `user_id` + `reward_id` FKs) |

### Seeders

Run in this order via `DatabaseSeeder`:

```php
$this->call([
    TierSeeder::class,        // Bronze / Silver / Gold / Platinum
    AdminUserSeeder::class,   // One default admin account
    RewardSeeder::class,      // Sample rewards
]);
```

**TierSeeder data:**

| Name | required_points | multiplier |
|---|---|---|
| Bronze | 0 | 1.00 |
| Silver | 500 | 1.25 |
| Gold | 2000 | 1.50 |
| Platinum | 5000 | 2.00 |

**RewardSeeder sample data:**

| Name | points_required | stock |
|---|---|---|
| Free Lipstick | 200 | 50 |
| 10% Off Voucher | 150 | 100 |
| Free Mascara | 350 | 30 |
| Birthday Gift Set | 800 | 20 |

---

## 11. Postman Collection Plan

Export the collection to `/docs/postman_collection.json` and commit it to the repository.

### Environment Variables

```
base_url  = http://localhost:8000/api/v1
token     = (auto-set by post-login pre-request script)
```

### Pre-request Script (on Login request)

```javascript
pm.test("Save token", function () {
    const json = pm.response.json();
    pm.environment.set("token", json.data.token);
});
```

### Collection Folder Structure

| Folder | Endpoints | 
|---|---|
| Auth | `POST /register`, `POST /login`, `POST /logout`, `GET /me`, `PATCH /me` |
| Transactions | `POST /transactions`, `GET /transactions`, `GET /transactions/{id}` |
| Rewards | `GET /rewards`, `GET /rewards/{id}`, `POST /rewards`, `PATCH /rewards/{id}`, `DELETE /rewards/{id}` |
| Redemption | `POST /rewards/{id}/redeem`, `GET /my-rewards` |
| Tiers | `GET /tiers`, `GET /tiers/{id}`, `POST /tiers`, `PATCH /tiers/{id}`, `DELETE /tiers/{id}` |

### Each Request Must Include

- Sample request body (where applicable)
- Expected **success** response (200 / 201) with example JSON
- Expected **error** responses: 401 Unauthenticated, 422 Validation Error, 404 Not Found, 403 Forbidden
- The Bearer token pre-set via the `{{token}}` environment variable for protected routes

---

## 12. Admin Back-Office Dashboard (Blade)

A web-based admin dashboard built using Laravel's Blade templating engine, following the standard MVC pattern. It is a **core deliverable**. All admin routes are protected by an `AdminMiddleware` that checks `is_admin = true` on the authenticated user.

### 12.1 Routing

Define admin routes in `routes/web.php`:

```php
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class)->only(['index', 'show']);
        Route::resource('tiers', TierController::class);
        Route::resource('rewards', RewardController::class);
        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::resource('redemptions', RedemptionController::class)->only(['index', 'update']);
    });
```

### 12.2 AdminMiddleware

```php
// app/Http/Middleware/AdminMiddleware.php
public function handle(Request $request, Closure $next)
{
    if (!auth()->check() || !auth()->user()->is_admin) {
        abort(403, 'Access denied.');
    }
    return $next($request);
}
```

Register in `app/Http/Kernel.php` under `$routeMiddleware`:

```php
'admin' => \App\Http\Middleware\AdminMiddleware::class,
```

### 12.3 Blade Views to Implement

| View / Route | Features |
|---|---|
| `admin/dashboard` | Summary stats: total users, total points awarded, active rewards count, pending redemptions count |
| `admin/users/index` | Paginated list of all users; shows name, email, tier badge, points balance |
| `admin/users/show` | Single user detail; full redemption history, transaction history |
| `admin/tiers/index` | List all tiers with action buttons |
| `admin/tiers/create` + `edit` | Form to create/edit tier: name, required_points, multiplier, color_hex |
| `admin/rewards/index` | List all rewards; activate/deactivate toggle; stock display |
| `admin/rewards/create` + `edit` | Form to create/edit reward: name, description, points_required, stock, is_active, image_url |
| `admin/transactions/index` | Read-only list of all transactions; filterable by user and date range |
| `admin/redemptions/index` | List all redemptions; inline status update (pending → fulfilled → cancelled) |

### 12.4 Dashboard Stats (DashboardController)

```php
$stats = [
    'total_users'        => User::count(),
    'total_points'       => Transaction::sum('points_earned'),
    'active_rewards'     => Reward::where('is_active', true)->count(),
    'pending_redemptions'=> DB::table('reward_user')->where('status', 'pending')->count(),
    'users_by_tier'      => Tier::withCount('users')->get(),
    'top_reward'         => Reward::withCount('users')->orderByDesc('users_count')->first(),
];
```

### 12.5 Shared Blade Layout

Create `resources/views/admin/layouts/app.blade.php` with:

- Top navigation bar (logo, admin user name, logout button)
- Sidebar with links: Dashboard, Users, Tiers, Rewards, Transactions, Redemptions
- `@yield('content')` main area
- Flash message display (`session('success')` / `session('error')`)

---

## 13. Deliverable Checklist

| Task | Deliverable | Done? |
|---|---|---|
| Task 1 | Project proposal / requirements document (this file) | ☐ |
| Task 2 | ERD diagram committed to `/docs/erd.png` or `/docs/erd.pdf` | ☐ |
| Task 3 | GitHub repo created with initialised Laravel project | ☐ |
| Task 4 | 6 migration files created and passing `php artisan migrate` | ☐ |
| Task 5 | `User`, `Tier`, `Transaction`, `Reward` models with all relationships | ☐ |
| Task 6 | `POST /register` endpoint working | ☐ |
| Task 7 | `POST /login` + `POST /logout` with Sanctum tokens | ☐ |
| Task 8 | Postman collection exported to `/docs/` | ☐ |
| Task 9 | Form Request validation on all `POST` / `PATCH` routes | ☐ |
| Task 10 | Blade admin dashboard (users, tiers, rewards, redemptions) | ☐ |

---

## 14. Suggested Development Timeline

| Week | Focus | Deliverables |
|---|---|---|
| Week 1 | Setup & Design | GitHub repo, Laravel init, ERD, migrations, seeders |
| Week 2 | Core API | Models, Auth endpoints (Tasks 3–7), basic validation |
| Week 3 | Rewards & Points | Transaction logic, tier auto-upgrade, reward redemption |
| Week 4 | Polish & Docs | Full validation, Postman collection, error handling, API Resources |
| Week 5 | Admin Dashboard | Blade admin views, AdminMiddleware, dashboard stats, CRUD for tiers & rewards |
| Week 6 (buffer) | QA & Handoff | End-to-end testing, bug fixes, final README, submission |

---

## 15. Glossary

| Term | Definition |
|---|---|
| `points_balance` | Spendable points a user currently holds — decremented on redemption |
| `lifetime_points` | Cumulative points ever earned — used only for tier determination, never decremented |
| Multiplier | A decimal factor applied to a purchase amount to calculate points earned |
| Pivot Table | A join table in a Many-to-Many relationship; here `reward_user` |
| Sanctum | Laravel's lightweight token-based authentication package for SPAs and APIs |
| Blade | Laravel's built-in server-side templating engine for rendering HTML views |
| ERD | Entity-Relationship Diagram — a visual representation of the database schema |
| Form Request | A Laravel class that encapsulates validation and authorisation logic for a single endpoint |
| Observer | A Laravel class that listens to Eloquent model lifecycle events (creating, created, updating, etc.) |
| `DB::transaction()` | Wraps multiple DB operations atomically — rolls back all if any step fails |
