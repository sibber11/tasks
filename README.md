# Dayonesoft Tasks

Built with Laravel 12 and Inertia.js, this application has role-based access control (RBAC) with predefined roles and permissions. This README will guide you through the setup process, environment configuration, and provide API documentation for authentication and RBAC features.

## Table of Contents

- [Requirements](#requirements)
- [Setup Instructions](#setup-instructions)
- [Test Users](#test-user-credentials)
- [Logout Instructions](#how-to-logout)
- [API Documentation](#api-documentation)
- [Role-Based Access Control (RBAC)](#role-based-access-control-rbac)

## Requirements

- PHP 8.2 or higher
- Composer 2.x
- Node.js 18.x or higher
- npm or yarn
- SQLite, MySQL 8.0+, or PostgreSQL 13+
- Git

## Setup Instructions

### 1. Clone the Repository

```bash
git clone https://github.com/sibber11/tasks.git
cd tasks
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install JavaScript Dependencies

```bash
npm install
```

### 4. Environment Setup

Copy the example environment file and generate an application key:

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Database Setup

#### Using SQLite (Default)

```bash
touch database/database.sqlite
```

#### Using MySQL

Create a new database:

```sql
CREATE DATABASE dayonesoft_tasks CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Update your `.env` file with MySQL credentials.

### 6. Run Migrations and Seeders

```bash
php artisan migrate --seed
```

This will create all necessary tables and seed the database with:
- Default roles (Super Admin, Admin)
- Default permissions
- Test user accounts

### 7. Build Frontend Assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

### 8. Start the Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Test user credentials

### How to logout

click on the user avatar in the top right corner.


### Super Admin

```
user_email: superadmin@gmail.com
password: password
```

after login super admin will be redirected to `/dashboard`

### Admin

```
user_email: admin@gmail.com
password: password
```

after login super admin will be redirected to `/admin-dashboard`

## API Documentation

### Authentication

The application uses Laravel session authentication with XSRF protection using inertia.js for frontend interactions.

#### Authentication Flow

All API requests require CSRF token protection and authenticated sessions.

### Authentication Endpoints

#### 1. Login

Authenticate a user and create a session.

**Endpoint:** `POST /login`

**Request Body:**

```json
{
  "email": "john@example.com",
  "password": "password123",
  "remember": true
}
```

**Validation Rules:**
- `email`: required, valid email
- `password`: required
- `remember`: optional, boolean

**Response (302 OK):**

Redirects to the intended page after successful login.

**Error Response:**

```json
{
    "errors": {
        "email": "Email or password in incorrect"
    }
}
```

---

#### 3. Logout

End the current user session.

**Endpoint:** `POST /logout`

**Response (200 OK):**

### Role-Based Access Control (RBAC)

#### Default Roles

1. **Super Admin**
   - Full system access
   - Can perform all operations

2. **Admin**
   - cannot see dashboard statistics, demographic and recent orders.

#### Permission Checking

In your API requests, permissions are automatically checked based on the authenticated user's roles.

### RoleMiddleware
You can protect routes using the `RoleMiddleware` to ensure only users with specific roles can access certain endpoints.
Example:

```php
Route::middleware(['auth', 'role:super-admin'])->group(function () {
    Route::get('/admin-only', [AdminController::class, 'index']);
});
```

### HasRole trait
You can use the `HasRole` trait in your User model to check for roles programmatically

```php
use App\Models\Traits\HasRole;

class User extends Authenticatable
{
    use HasRole;
    
    // ...
}
```

then you can check roles like this:

```php
if ($user->hasRole('admin')) {
    // User is an admin
}

//or 

if ($user->hasRole(['admin', 'super-admin'])) {
    // User is either admin or super-admin
}
```

permission can be checked similarly using `hasPermission` method.

```php

if ($user->hasPermission('dashboard statistics')) {
    // User has permission to edit articles
}

```
