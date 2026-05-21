# 🚀 Laravel ERP DDD Boilerplate API (Sanctum Edition)

Boilerplate Laravel API menggunakan **Domain-Driven Design (DDD)** + **Clean/Onion Architecture** dengan authentication berbasis **Laravel Sanctum Personal Access Token (PAT)** yang disimpan di **httpOnly Cookie**.

Dirancang untuk mempercepat development project ERP, admin panel, atau REST API skala menengah–besar dengan struktur yang scalable, maintainable, dan clean.

---

## ✨ Features

- ✅ Laravel API Boilerplate
- ✅ Domain-Driven Design (DDD)
- ✅ Onion / Clean Architecture
- ✅ Laravel Sanctum Authentication
- ✅ PAT Token via **httpOnly Cookie**
- ✅ Secure Auth (No localStorage)
- ✅ Middleware auto inject Bearer token
- ✅ Google OAuth (ID Token)
- ✅ reCAPTCHA v3 support
- ✅ Repository Pattern
- ✅ Action / UseCase Pattern
- ✅ DTO (Data Transfer Object)
- ✅ Export Excel
- ✅ PDF Export
- ✅ API Resource
- ✅ Request Validation
- ✅ Service Provider Registration
- ✅ Ready for ERP / CRUD System

---

## 🏗 Architecture

Project ini menggunakan pendekatan **Onion Architecture / Clean Architecture (DDD)**.

### Layer Structure

```txt
app/
├── Domain/             # Pure business logic
│   ├── Entities/
│   ├── Repositories/
│   └── Services/
│
├── Application/        # Use cases
│   ├── Actions/
│   └── DTOs/
│
├── Infrastructure/     # External implementation
│   ├── Persistence/
│   ├── Exports/
│   └── PDF/
│
└── Presentation/       # HTTP layer
    ├── Controllers/
    ├── Requests/
    └── Resources/
```

### Dependency Rule

```txt
Presentation
      ↓
Application
      ↓
Domain
      ↑
Infrastructure
```

### Layer Responsibility

| Layer | Responsibility |
|--------|----------------|
| Domain | Business logic tanpa dependency external |
| Application | Action / UseCase + DTO |
| Infrastructure | Implementasi repository, Eloquent, PDF, Excel |
| Presentation | Controller, Request, Resource |

---

## 🔐 Authentication Strategy

Boilerplate ini menggunakan:

### Laravel Sanctum Personal Access Token (PAT)

Berbeda dengan JWT stateless, token Sanctum:

- ✅ Disimpan di database (`personal_access_tokens`)
- ✅ Bisa revoke token kapan saja
- ✅ Bisa set expiration
- ✅ Tidak expose token ke JavaScript
- ✅ Aman dari XSS (httpOnly cookie)

### Token Storage

Token disimpan di:

```txt
httpOnly + Secure + SameSite=Strict Cookie
```

**No localStorage.**  
**No sessionStorage.**  
**No token access from JavaScript.**

---

## 🔄 Authentication Flow

```txt
Login
   ↓
Generate Sanctum Token
   ↓
Store Token in HttpOnly Cookie
   ↓
CheckSanctumCookie Middleware
   ↓
Inject Authorization Bearer
   ↓
auth:sanctum
   ↓
Authenticated User
```

---

## 📦 Required Packages

Install package berikut:

```bash
composer require maatwebsite/excel \
    barryvdh/laravel-dompdf \
    laravel/sanctum
```

---

## ⚙️ Installation

### 1. Clone Repository

```bash
git clone <your-repository-url>
cd your-project
```

---

### 2. Install Dependencies

```bash
composer install
```

---

### 3. Install Required Packages

```bash
composer require maatwebsite/excel \
    barryvdh/laravel-dompdf \
    laravel/sanctum
```

---

### 4. Publish Sanctum Config

```bash
php artisan vendor:publish \
--provider="Laravel\Sanctum\SanctumServiceProvider"
```

---

### 5. Run Migration

```bash
php artisan migrate
```

Ini akan membuat table:

```txt
personal_access_tokens
```

---

### 6. Register Middleware Alias

#### Laravel 11

Register di:

```php
bootstrap/app.php
```

#### Laravel 10

Register di:

```php
app/Http/Kernel.php
```

Alias:

```php
'auth.sanctum' => App\Http\Middleware\CheckSanctumCookie::class,
```

---

### 7. Configure Token Lifetime (Optional)

Di:

```php
config/sanctum.php
```

```php
'expiration' => 120,
```

Contoh:

```txt
120 = 2 jam
null = tidak expired
```

---

### 8. Exclude Cookie Encryption

Exclude cookie token dari CSRF encryption:

```php
encryptCookiesExcept([
    'sanctum_token'
]);
```

---

### 9. Configure Auth Guard

Pastikan:

```php
config/auth.php
```

menggunakan:

```php
'defaults' => [
    'guard' => 'sanctum',
],
```

Atau pastikan route dapat resolve:

```php
auth()->user()
```

dengan benar.

---

### 10. Configure Services

Tambahkan di:

```php
config/services.php
```

```php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
],

'recaptcha' => [
    'secret_key' => env('RECAPTCHA_SECRET_KEY'),
],
```

Tambahkan juga di `.env`:

```env
GOOGLE_CLIENT_ID=
RECAPTCHA_SECRET_KEY=
```

---

### 11. User Migration

Tambahkan column berikut pada table `users`:

```php
$table->string('google_sub')->nullable();
$table->string('avatar')->nullable();
```

---

### 12. Register Service Providers

Tambahkan provider di:

```php
bootstrap/providers.php
```

---

### 13. Dump Autoload

```bash
composer dump-autoload
```

---

### 14. Set Carbon Locale

Di:

```php
AppServiceProvider::boot()
```

Tambahkan:

```php
Carbon::setLocale('id');
```

---

## 🧩 Request Flow

```txt
Route
   ↓
CheckSanctumCookie Middleware
   ↓
Inject Bearer Header
   ↓
auth:sanctum
   ↓
Controller
   ↓
Action / UseCase
   ↓
Domain Service
   ↓
Repository Interface
   ↓
Eloquent Repository
```

---

## 📁 Example Module Structure

```txt
Product
├── Domain
│   ├── Entities
│   ├── Repositories
│   └── Services
│
├── Application
│   ├── Actions
│   └── DTOs
│
├── Infrastructure
│   └── Persistence
│
└── Presentation
    ├── Controllers
    ├── Requests
    └── Resources
```

---

## 🎯 Suitable For

Cocok untuk:

- ERP System
- Admin Dashboard
- Enterprise CRUD
- Multi-module API
- SaaS Backend
- Internal Company System

---

## 🔒 Security Notes

This boilerplate intentionally avoids:

❌ Bearer token in frontend JavaScript  
❌ localStorage token storage  
❌ sessionStorage token storage

Instead, authentication uses:

✅ httpOnly Cookie  
✅ Secure Cookie  
✅ SameSite=Strict  
✅ Sanctum Token Revocation  
✅ Server-side Token Validation

---

## 🤝 Contributing

Pull request are welcome.

For major changes, please open an issue first to discuss what you would like to change.

---

## 📄 License

Open-sourced software licensed under the MIT license.
